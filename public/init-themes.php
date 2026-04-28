<?php
/**
 * 主题数据初始化脚本
 * 用于修复已安装系统但主题表为空的情况
 * 运行方式: php public/init-themes.php
 */

// 检查是否已安装
if (!file_exists(__DIR__ . '/../.env') || !file_exists(__DIR__ . '/../install.lock')) {
    die('系统未安装，请先运行 install.php' . PHP_EOL);
}

// 加载数据库配置
$envFile = __DIR__ . '/../.env';
$dbConfig = [];
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $dbConfig[trim($key)] = trim($value);
        }
    }
}

$dbHost = $dbConfig['DB_HOST'] ?? '127.0.0.1';
$dbPort = intval($dbConfig['DB_PORT'] ?? '3306');
$dbName = $dbConfig['DB_DATABASE'] ?? 'webmanpress';
$dbUser = $dbConfig['DB_USERNAME'] ?? 'root';
$dbPass = $dbConfig['DB_PASSWORD'] ?? '';

// 连接数据库
$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
if ($mysqli->connect_error) {
    die('数据库连接失败: ' . $mysqli->connect_error . PHP_EOL);
}

echo "========================================\n";
echo "开始初始化主题数据...\n";
echo "========================================\n";

// 扫描主题目录
$themeDir = __DIR__ . '/../themes';
$themeCount = 0;

if (is_dir($themeDir)) {
    $dirs = scandir($themeDir);
    foreach ($dirs as $dir) {
        if ($dir != '.' && $dir != '..' && is_dir($themeDir . '/' . $dir)) {
            echo "\n处理主题: {$dir}\n";
            
            // 读取主题信息
            $themeInfo = [
                'name' => $dir,
                'version' => '1.0.0',
                'author' => '未知',
                'description' => '暂无描述',
                'screenshot' => ''
            ];
            
            $styleCss = $themeDir . '/' . $dir . '/style.css';
            if (file_exists($styleCss)) {
                $content = file_get_contents($styleCss);
                preg_match('/Theme Name:\s*(.+)/i', $content, $matches);
                if (isset($matches[1])) {
                    $themeInfo['name'] = trim($matches[1]);
                    echo "  - 主题名称: {$themeInfo['name']}\n";
                }
                
                preg_match('/Version:\s*(.+)/i', $content, $matches);
                if (isset($matches[1])) {
                    $themeInfo['version'] = trim($matches[1]);
                    echo "  - 版本: {$themeInfo['version']}\n";
                }
                
                preg_match('/Author:\s*(.+)/i', $content, $matches);
                if (isset($matches[1])) {
                    $themeInfo['author'] = trim($matches[1]);
                    echo "  - 作者: {$themeInfo['author']}\n";
                }
                
                preg_match('/Description:\s*(.+)/i', $content, $matches);
                if (isset($matches[1])) {
                    $themeInfo['description'] = trim($matches[1]);
                    echo "  - 描述: {$themeInfo['description']}\n";
                }
            }
            
            // 检查截图
            if (file_exists($themeDir . '/' . $dir . '/screenshot.png')) {
                $themeInfo['screenshot'] = '/themes/' . $dir . '/screenshot.png';
                echo "  - 截图: 已找到\n";
            }
            
            // 插入数据库
            $themeData = json_encode($themeInfo);
            $sql = "INSERT INTO `wp_themes` (`theme_name`, `theme_slug`, `theme_version`, `theme_author`, `theme_status`, `theme_data`) VALUES
            ('" . $mysqli->real_escape_string($themeInfo['name']) . "',
             '" . $mysqli->real_escape_string($dir) . "',
             '" . $mysqli->real_escape_string($themeInfo['version']) . "',
             '" . $mysqli->real_escape_string($themeInfo['author']) . "',
             'inactive',
             '" . $mysqli->real_escape_string($themeData) . "')
            ON DUPLICATE KEY UPDATE
            `theme_name` = VALUES(`theme_name`),
            `theme_version` = VALUES(`theme_version`),
            `theme_author` = VALUES(`theme_author`),
            `theme_data` = VALUES(`theme_data`)";
            
            if ($mysqli->query($sql)) {
                echo "  ✓ 主题 '{$themeInfo['name']}' 已同步到数据库\n";
                $themeCount++;
            } else {
                echo "  ✗ 主题 '{$themeInfo['name']}' 同步失败: " . $mysqli->error . "\n";
            }
        }
    }
}

// 确保默认主题为激活状态
$currentThemeResult = $mysqli->query("SELECT option_value FROM wp_options WHERE option_name = 'template'");
$currentTheme = 'default';
if ($currentThemeResult && $row = $currentThemeResult->fetch_assoc()) {
    $currentTheme = $row['option_value'];
}

echo "\n设置主题状态...\n";
$mysqli->query("UPDATE `wp_themes` SET `theme_status` = 'inactive' WHERE `theme_status` = 'active'");
$mysqli->query("UPDATE `wp_themes` SET `theme_status` = 'active' WHERE `theme_slug` = '" . $mysqli->real_escape_string($currentTheme) . "'");

echo "\n========================================\n";
echo "✅ 主题数据初始化完成！共处理 {$themeCount} 个主题。\n";
echo "当前激活主题: {$currentTheme}\n";
echo "========================================\n";

$mysqli->close();