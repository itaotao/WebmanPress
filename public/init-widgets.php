<?php
/**
 * 创建 wp_widgets 表
 * 手动执行此脚本以创建小工具定义表
 */

require_once __DIR__ . '/../app/common/lib/Db.php';

echo "========================================\n";
echo "创建 wp_widgets 表\n";
echo "========================================\n\n";

try {
    $db = db();
    
    // 创建 wp_widgets 表（小工具定义表）
    $createWidgetsTable = "CREATE TABLE IF NOT EXISTS `wp_widgets` (
      `widget_id` INT AUTO_INCREMENT PRIMARY KEY,
      `widget_slug` VARCHAR(100) NOT NULL UNIQUE COMMENT '小工具唯一标识',
      `widget_name` VARCHAR(255) NOT NULL COMMENT '小工具名称',
      `widget_description` TEXT COMMENT '小工具描述',
      `widget_icon` VARCHAR(50) DEFAULT 'fa-cube' COMMENT '图标类名',
      `widget_category` VARCHAR(50) DEFAULT 'general' COMMENT '分类：general/content/interaction/advanced',
      `default_title` VARCHAR(255) DEFAULT '' COMMENT '默认标题',
      `supports_positions` VARCHAR(255) DEFAULT 'sidebar,footer,header' COMMENT '支持的位置，逗号分隔',
      `options_schema` TEXT COMMENT '配置选项JSON结构定义',
      `widget_version` VARCHAR(20) DEFAULT '1.0.0' COMMENT '小工具版本',
      `is_active` TINYINT(1) DEFAULT 1 COMMENT '是否启用',
      `is_system` TINYINT(1) DEFAULT 1 COMMENT '是否系统内置',
      `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
      `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      INDEX idx_slug (widget_slug),
      INDEX idx_category (widget_category),
      INDEX idx_active (is_active)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='小工具定义表';
    ";
    
    $db->query($createWidgetsTable);
    echo "✓ wp_widgets 表创建成功\n\n";
    
    // 系统默认小工具定义
    $systemWidgets = [
        [
            'widget_slug' => 'text',
            'widget_name' => '文本',
            'widget_description' => '显示任意文本或HTML内容',
            'widget_icon' => 'fa-file-text-o',
            'widget_category' => 'content',
            'default_title' => '自定义文本',
            'options_schema' => json_encode([
                'content' => ['type' => 'textarea', 'label' => '内容', 'required' => true]
            ])
        ],
        [
            'widget_slug' => 'recent_posts',
            'widget_name' => '最新文章',
            'widget_description' => '显示最近发布的文章列表',
            'widget_icon' => 'fa-newspaper-o',
            'widget_category' => 'content',
            'default_title' => '最新文章',
            'options_schema' => json_encode([
                'count' => ['type' => 'number', 'label' => '显示数量', 'default' => 10, 'min' => 1, 'max' => 100]
            ])
        ],
        [
            'widget_slug' => 'categories',
            'widget_name' => '分类目录',
            'widget_description' => '显示所有文章分类',
            'widget_icon' => 'fa-folder-o',
            'widget_category' => 'content',
            'default_title' => '分类目录',
            'options_schema' => json_encode([])
        ],
        [
            'widget_slug' => 'tags',
            'widget_name' => '标签云',
            'widget_description' => '以云形式展示标签，大小按使用频率',
            'widget_icon' => 'fa-tags',
            'widget_category' => 'content',
            'default_title' => '标签云',
            'options_schema' => json_encode([])
        ],
        [
            'widget_slug' => 'search',
            'widget_name' => '搜索框',
            'widget_description' => '提供站点搜索功能',
            'widget_icon' => 'fa-search',
            'widget_category' => 'interaction',
            'default_title' => '搜索',
            'options_schema' => json_encode([
                'placeholder' => ['type' => 'text', 'label' => '占位文本', 'default' => '搜索...']
            ])
        ],
        [
            'widget_slug' => 'calendar',
            'widget_name' => '日历',
            'widget_description' => '显示日历，标记有文章的日期',
            'widget_icon' => 'fa-calendar',
            'widget_category' => 'content',
            'default_title' => '日历',
            'options_schema' => json_encode([])
        ],
        [
            'widget_slug' => 'pages',
            'widget_name' => '页面链接',
            'widget_description' => '显示所有页面链接',
            'widget_icon' => 'fa-file-o',
            'widget_category' => 'content',
            'default_title' => '页面',
            'options_schema' => json_encode([])
        ],
        [
            'widget_slug' => 'recent_comments',
            'widget_name' => '最新评论',
            'widget_description' => '显示最近的评论',
            'widget_icon' => 'fa-comments-o',
            'widget_category' => 'interaction',
            'default_title' => '最新评论',
            'options_schema' => json_encode([
                'count' => ['type' => 'number', 'label' => '显示数量', 'default' => 5, 'min' => 1, 'max' => 50]
            ])
        ],
        [
            'widget_slug' => 'archives',
            'widget_name' => '文章归档',
            'widget_description' => '按月或按年归档文章',
            'widget_icon' => 'fa-archive',
            'widget_category' => 'content',
            'default_title' => '文章归档',
            'options_schema' => json_encode([
                'type' => ['type' => 'select', 'label' => '归档方式', 'options' => ['monthly' => '按月', 'yearly' => '按年'], 'default' => 'monthly']
            ])
        ],
        [
            'widget_slug' => 'custom_menu',
            'widget_name' => '自定义菜单',
            'widget_description' => '显示指定的导航菜单',
            'widget_icon' => 'fa-bars',
            'widget_category' => 'advanced',
            'default_title' => '菜单',
            'options_schema' => json_encode([
                'menu_name' => ['type' => 'text', 'label' => '菜单名称', 'required' => true]
            ])
        ],
        [
            'widget_slug' => 'rss',
            'widget_name' => 'RSS订阅',
            'widget_description' => '显示RSS订阅链接',
            'widget_icon' => 'fa-rss',
            'widget_category' => 'advanced',
            'default_title' => 'RSS订阅',
            'options_schema' => json_encode([])
        ],
        [
            'widget_slug' => 'meta',
            'widget_name' => '功能链接',
            'widget_description' => '管理后台、写文章等快捷链接',
            'widget_icon' => 'fa-cogs',
            'widget_category' => 'advanced',
            'default_title' => '功能',
            'options_schema' => json_encode([])
        ]
    ];
    
    echo "开始插入系统默认小工具定义...\n\n";
    
    $inserted = 0;
    $skipped = 0;
    
    foreach ($systemWidgets as $widget) {
        try {
            $existing = $db->fetchOne("SELECT widget_id FROM wp_widgets WHERE widget_slug = '" . $db->escape($widget['widget_slug']) . "'");
            
            if (!$existing) {
                $widget['is_active'] = 1;
                $widget['is_system'] = 1;
                $db->insert('wp_widgets', $widget);
                $inserted++;
                echo "✓ 插入: " . $widget['widget_name'] . "\n";
            } else {
                $skipped++;
                echo "- 已存在: " . $widget['widget_name'] . "\n";
            }
        } catch (Exception $e) {
            echo "✗ 失败: " . $widget['widget_name'] . " - " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n========================================\n";
    echo "完成！\n";
    echo "新增: {$inserted} 个小工具定义\n";
    echo "已存在: {$skipped} 个\n";
    echo "========================================\n";
    
} catch (Exception $e) {
    echo "✗ 错误: " . $e->getMessage() . "\n";
    exit(1);
}