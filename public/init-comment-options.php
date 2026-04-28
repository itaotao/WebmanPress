<?php
/**
 * 评论设置选项初始化脚本
 * 用于在数据库中创建评论相关的默认选项
 * 运行方式: php public/init-comment-options.php
 */

// 检查是否已安装
if (!file_exists(__DIR__ . '/.env') && !file_exists(__DIR__ . '/../.env')) {
    die('系统未安装，请先运行 install.php' . PHP_EOL);
}

// 加载数据库配置
$envFile = file_exists(__DIR__ . '/.env') ? __DIR__ . '/.env' : __DIR__ . '/../.env';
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
echo "开始初始化评论设置选项...\n";
echo "========================================\n";

// 定义需要初始化的评论选项
$commentOptions = [
    'comment_order' => 'desc',
    'default_comment_status' => 'open'
];

$successCount = 0;
$skipCount = 0;

foreach ($commentOptions as $optionName => $defaultValue) {
    // 检查选项是否已存在
    $checkSql = "SELECT option_id FROM wp_options WHERE option_name = '{$mysqli->real_escape_string($optionName)}'";
    $result = $mysqli->query($checkSql);
    
    if ($result && $result->num_rows > 0) {
        echo "✓ 选项 '{$optionName}' 已存在，跳过\n";
        $skipCount++;
    } else {
        // 插入新选项
        $insertSql = "INSERT INTO wp_options (option_name, option_value, autoload) 
                     VALUES ('{$mysqli->real_escape_string($optionName)}', 
                            '{$mysqli->real_escape_string($defaultValue)}', 
                            'yes')";
        
        if ($mysqli->query($insertSql)) {
            echo "✓ 已创建选项 '{$optionName}' = '{$defaultValue}'\n";
            $successCount++;
        } else {
            echo "✗ 创建选项 '{$optionName}' 失败: " . $mysqli->error . "\n";
        }
    }
}

$mysqli->close();

echo "\n========================================\n";
echo "初始化完成！\n";
echo "成功创建: {$successCount} 个选项\n";
echo "已存在跳过: {$skipCount} 个选项\n";
echo "========================================\n";
echo "\n现在可以在后台「设置」->「评论设置」中配置评论相关选项了。\n";
