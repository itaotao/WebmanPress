<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/database.php';

use app\common\model\Theme;
use app\common\model\Option;

echo "=== 测试主题设置 ===\n";

// 测试读取默认主题设置
echo "\n1. 读取 default 主题设置...\n";
$options = Theme::getThemeOptions('default');
echo "读取到的设置:\n";
print_r($options);

// 测试直接读取数据库选项
echo "\n2. 直接读取数据库中的 theme_default_site_title...\n";
$siteTitle = Option::get('theme_default_site_title', '未找到');
echo "theme_default_site_title = " . $siteTitle . "\n";

echo "\n测试完成！\n";
