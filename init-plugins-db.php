<?php
/**
 * 初始化插件数据到数据库
 * 
 * 此脚本会扫描 plugins 目录，将所有找到的插件信息插入到 wp_plugins 表中
 */

require_once __DIR__ . '/app/common/lib/Db.php';
require_once __DIR__ . '/app/common/lib/PluginManager.php';

// 定义BASE_PATH
if (!defined('BASE_PATH')) {
    define('BASE_PATH', __DIR__);
}

echo "=== WebmanPress 插件数据初始化 ===\n\n";

try {
    $db = db();
    echo "✓ 数据库连接成功\n\n";
    
    // 检查 wp_plugins 表是否存在
    $tables = $db->fetchAll("SHOW TABLES LIKE 'wp_plugins'");
    if (empty($tables)) {
        echo "✗ wp_plugins 表不存在，正在创建...\n";
        
        $createTableSQL = "
        CREATE TABLE IF NOT EXISTS wp_plugins (
            plugin_id INT AUTO_INCREMENT PRIMARY KEY,
            plugin_name VARCHAR(255) NOT NULL,
            plugin_slug VARCHAR(255) NOT NULL UNIQUE,
            plugin_version VARCHAR(50) DEFAULT '1.0.0',
            plugin_author VARCHAR(255),
            plugin_status ENUM('active', 'inactive') DEFAULT 'inactive',
            plugin_data TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_slug (plugin_slug),
            INDEX idx_status (plugin_status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";
        
        $db->execute($createTableSQL);
        echo "✓ wp_plugins 表创建成功\n\n";
    } else {
        echo "✓ wp_plugins 表已存在\n\n";
    }
    
    // 初始化 PluginManager
    \app\common\PluginManager::init();
    
    // 获取所有插件
    $plugins = \app\common\PluginManager::getAllPlugins();
    
    if (empty($plugins)) {
        echo "⚠️  未找到任何插件\n";
        exit(0);
    }
    
    echo "找到 " . count($plugins) . " 个插件，开始同步到数据库...\n\n";
    
    $inserted = 0;
    $updated = 0;
    $errors = 0;
    
    foreach ($plugins as $plugin) {
        try {
            $slug = $plugin['slug'];
            $name = $plugin['name'];
            $version = $plugin['version'] ?? '1.0.0';
            $author = $plugin['author'] ?? '';
            $description = $plugin['description'] ?? '';
            
            // 准备插件数据（JSON格式）
            $pluginData = json_encode([
                'description' => $description,
                'plugin_uri' => $plugin['plugin_uri'] ?? '',
                'author_uri' => $plugin['author_uri'] ?? '',
                'license' => $plugin['license'] ?? '',
                'text_domain' => $plugin['text_domain'] ?? '',
                'domain_path' => $plugin['domain_path'] ?? ''
            ], JSON_UNESCAPED_UNICODE);
            
            // 检查插件是否已存在于数据库中
            $existing = $db->fetchOne(
                "SELECT plugin_id, plugin_status FROM wp_plugins WHERE plugin_slug = '{$db->getConnection()->real_escape_string($slug)}'"
            );
            
            if ($existing) {
                // 更新现有记录
                $db->update('wp_plugins', [
                    'plugin_name' => $name,
                    'plugin_version' => $version,
                    'plugin_author' => $author,
                    'plugin_data' => $pluginData
                ], "plugin_slug = '{$db->getConnection()->real_escape_string($slug)}'");
                
                $updated++;
                echo "✓ 更新: {$name} (v{$version}) - 状态: {$existing['plugin_status']}\n";
            } else {
                // 插入新记录
                $db->insert('wp_plugins', [
                    'plugin_name' => $name,
                    'plugin_slug' => $slug,
                    'plugin_version' => $version,
                    'plugin_author' => $author,
                    'plugin_status' => 'inactive',
                    'plugin_data' => $pluginData
                ]);
                
                $inserted++;
                echo "✓ 新增: {$name} (v{$version}) - 状态: inactive\n";
            }
            
        } catch (\Exception $e) {
            $errors++;
            echo "✗ 错误 ({$plugin['slug']}): " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n=== 同步完成 ===\n";
    echo "新增: {$inserted} 个插件\n";
    echo "更新: {$updated} 个插件\n";
    echo "错误: {$errors} 个\n\n";
    
    // 显示当前数据库中的所有插件
    echo "=== 数据库中的插件列表 ===\n";
    $allPlugins = $db->fetchAll("SELECT * FROM wp_plugins ORDER BY plugin_name");
    
    if (empty($allPlugins)) {
        echo "数据库中没有插件记录\n";
    } else {
        foreach ($allPlugins as $p) {
            $statusBadge = $p['plugin_status'] === 'active' ? '[激活]' : '[未激活]';
            echo "{$statusBadge} {$p['plugin_name']} ({$p['plugin_slug']}) v{$p['plugin_version']}\n";
        }
    }
    
    echo "\n✓ 插件数据初始化完成！\n";
    
} catch (\Exception $e) {
    echo "✗ 错误: " . $e->getMessage() . "\n";
    echo "堆栈跟踪:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
