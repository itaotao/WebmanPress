<?php
/**
 * WebmanPress 插件系统初始化
 * 确保 active_plugins 选项存在于数据库中
 */

// 定义 BASE_PATH
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

require_once BASE_PATH . '/app/common/lib/Db.php';
require_once BASE_PATH . '/app/common/model/Option.php';

echo "=== WebmanPress 插件系统初始化 ===\n\n";

try {
    $db = db();
    echo "✓ 数据库连接成功\n\n";
    
    // 检查 active_plugins 选项是否存在
    $option = \app\common\model\Option::get('active_plugins');
    
    if ($option === null) {
        echo "正在创建 active_plugins 选项...\n";
        \app\common\model\Option::set('active_plugins', json_encode([]));
        echo "✓ active_plugins 选项创建成功\n\n";
    } else {
        echo "✓ active_plugins 选项已存在\n\n";
        $activePlugins = json_decode($option, true) ?: [];
        echo "当前激活的插件: " . (empty($activePlugins) ? '无' : implode(', ', $activePlugins)) . "\n\n";
    }
    
    // 检查 sidebar_widgets 选项是否存在
    $widgetsOption = \app\common\model\Option::get('sidebar_widgets');
    
    if ($widgetsOption === null) {
        echo "正在创建 sidebar_widgets 选项...\n";
        \app\common\model\Option::set('sidebar_widgets', json_encode([]));
        echo "✓ sidebar_widgets 选项创建成功\n\n";
    } else {
        echo "✓ sidebar_widgets 选项已存在\n\n";
    }
    
    // 扫描 plugins 目录
    $pluginDir = BASE_PATH . '/plugins';
    if (is_dir($pluginDir)) {
        $pluginCount = 0;
        $dirs = scandir($pluginDir);
        foreach ($dirs as $dir) {
            if ($dir === '.' || $dir === '..') continue;
            if (is_dir($pluginDir . '/' . $dir)) {
                $pluginFile = $pluginDir . '/' . $dir . '/' . $dir . '.php';
                if (file_exists($pluginFile)) {
                    $pluginCount++;
                    echo "找到插件: {$dir}\n";
                }
            }
        }
        echo "\n共找到 {$pluginCount} 个插件\n\n";
    } else {
        echo "⚠️  plugins 目录不存在\n\n";
    }
    
    echo "✓ 插件系统初始化完成！\n";
    
} catch (\Exception $e) {
    echo "✗ 错误: " . $e->getMessage() . "\n";
    echo "堆栈跟踪:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
