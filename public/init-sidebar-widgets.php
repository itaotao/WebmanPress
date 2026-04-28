<?php
/**
 * 初始化侧边栏小工具
 * 手动执行此脚本以添加默认的小工具
 */

echo "========================================\n";
echo "初始化侧边栏小工具\n";
echo "========================================\n\n";

try {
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
    $dbUser = $dbConfig['DB_USERNAME'] ?? 'root';
    $dbPass = $dbConfig['DB_PASSWORD'] ?? '';
    $dbName = $dbConfig['DB_DATABASE'] ?? 'webmanpress';

    // 连接数据库
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_error) {
        throw new Exception('数据库连接失败: ' . $mysqli->connect_error);
    }

    // 先检查是否已有小工具
    $result = $mysqli->query("SELECT option_value FROM wp_options WHERE option_name = 'sidebar_widgets'");
    $currentWidgets = [];
    
    if ($result && $row = $result->fetch_assoc()) {
        $currentWidgets = json_decode($row['option_value'], true) ?? [];
    }
    
    $sidebarWidgets = $currentWidgets['sidebar'] ?? [];
    
    echo "当前已有 " . count($sidebarWidgets) . " 个侧边栏小工具\n\n";
    
    if (empty($sidebarWidgets)) {
        echo "开始添加默认小工具...\n\n";
        
        // 创建默认小工具
        $newWidgets = [
            'sidebar' => [
                [
                    'type' => 'calendar',
                    'title' => '日历',
                    'options' => [],
                    'id' => uniqid('widget_')
                ],
                [
                    'type' => 'tag_cloud',
                    'title' => '标签云',
                    'options' => [],
                    'id' => uniqid('widget_')
                ]
            ]
        ];
        
        $widgetsJson = json_encode($newWidgets, JSON_UNESCAPED_UNICODE);
        
        if ($result && $result->num_rows > 0) {
            // 更新
            $stmt = $mysqli->prepare("UPDATE wp_options SET option_value = ?, autoload = 'yes' WHERE option_name = 'sidebar_widgets'");
            $stmt->bind_param('s', $widgetsJson);
            $stmt->execute();
            $stmt->close();
        } else {
            // 插入
            $stmt = $mysqli->prepare("INSERT INTO wp_options (option_name, option_value, autoload) VALUES (?, ?, 'yes')");
            $optionName = 'sidebar_widgets';
            $stmt->bind_param('ss', $optionName, $widgetsJson);
            $stmt->execute();
            $stmt->close();
        }
        
        echo "✓ 已添加: 日历小工具\n";
        echo "✓ 已添加: 标签云小工具\n";
        echo "\n小工具添加成功！\n";
    } else {
        echo "已有小工具，跳过初始化\n";
        echo "当前小工具:\n";
        foreach ($sidebarWidgets as $widget) {
            echo "- " . $widget['title'] . " (" . $widget['type'] . ")\n";
        }
    }
    
    $mysqli->close();
    
    echo "\n========================================\n";
    echo "完成！\n";
    echo "========================================\n";
    
} catch (Exception $e) {
    echo "✗ 错误: " . $e->getMessage() . "\n";
    echo "堆栈跟踪:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
