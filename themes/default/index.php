<?php

// 主题主模板 - 从数据库获取文章数据

// 加载Theme类
require_once dirname(dirname(__DIR__)) . '/app/common/lib/Theme.php';
use app\common\lib\Theme;

// 加载小工具渲染函数
require_once dirname(dirname(__DIR__)) . '/app/common/lib/widgets.php';

// 加载公共函数（包含getPostUrl等辅助函数）
require_once dirname(dirname(__DIR__)) . '/app/common/lib/functions.php';

// 加载数据库配置
// __DIR__ = e:\Programs\WebmanPress\themes\default
// dirname(__DIR__) = e:\Programs\WebmanPress\themes
// dirname(dirname(__DIR__)) = e:\Programs\WebmanPress (项目根目录)
$envFile = dirname(dirname(__DIR__)) . '/.env';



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

// 获取主题自定义设置（从当前主题的 theme_data 中读取）
$siteTitle = getCustomize('site_title', 'WebmanPress');
$siteDescription = getCustomize('site_description', '一个简化版的 WordPress 内容管理系统');
$homeLayout = getCustomize('home_layout', 'default');
$postListLayout = getCustomize('post_list_layout', 'list');
$postLayout = getCustomize('post_layout', 'list');
$sidebarPosition = getCustomize('sidebar_position', 'right');
$footerText = getCustomize('footer_text', '&copy; ' . date('Y') . ' WebmanPress. 保留所有权利。');



// 处理日期参数
$date = null;
$tagName = null;
$categoryName = null;
$searchKeyword = null;

// 检查旧格式参数
if (isset($_GET['calendar_year']) && isset($_GET['calendar_month']) && isset($_GET['calendar_day'])) {
    $year = intval($_GET['calendar_year']);
    $month = intval($_GET['calendar_month']);
    $day = intval($_GET['calendar_day']);
    if ($year > 0 && $month >= 1 && $month <= 12 && $day >= 1 && $day <= 31) {
        $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
    }
}

// 检查URL模式
$tagSlug = null;
$categorySlug = null;

// 优先检查全局变量（从控制器设置）
if (isset($GLOBALS['tag_slug'])) {
    $tagSlug = $GLOBALS['tag_slug'];
    $tagName = isset($GLOBALS['tag_name']) ? $GLOBALS['tag_name'] : null;
}
if (isset($GLOBALS['category_slug'])) {
    $categorySlug = $GLOBALS['category_slug'];
    $categoryName = isset($GLOBALS['category_name']) ? $GLOBALS['category_name'] : null;
}

// 如果没有全局变量，再尝试从URL检测
if (!$tagSlug && !$categorySlug && isset($_SERVER['REQUEST_URI'])) {
    $uri = $_SERVER['REQUEST_URI'];
    // 移除查询字符串（如果有）
    $uri = strtok($uri, '?');
    
    // 检查日期URL (例如: /2026/04/09)
    if (!$date) {
        $pattern = '/^\/(\d{4})\/(\d{2})\/(\d{2})/';
        if (preg_match($pattern, $uri, $matches)) {
            $year = intval($matches[1]);
            $month = intval($matches[2]);
            $day = intval($matches[3]);
            if ($year > 0 && $month >= 1 && $month <= 12 && $day >= 1 && $day <= 31) {
                $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }
    }
    
    // 检查标签URL (例如: /tag/php)
    if (!$tagSlug && preg_match('/^\/tag\/([^\/]+)/', $uri, $matches)) {
        $tagSlug = urldecode($matches[1]);
    }
    
    // 检查分类URL (例如: /category/php)
    if (!$categorySlug && preg_match('/^\/category\/([^\/]+)/', $uri, $matches)) {
        $categorySlug = urldecode($matches[1]);
    }
}

// 检查搜索关键词（优先从全局变量获取，然后从 $_GET['q'] 或 $_GET['s'] 获取）
if (isset($GLOBALS['search_keyword'])) {
    $searchKeyword = $GLOBALS['search_keyword'];
} elseif (isset($_GET['q'])) {
    $searchKeyword = $_GET['q'];
} elseif (isset($_GET['s'])) {
    $searchKeyword = $_GET['s'];
}

// 连接数据库并获取文章
$posts = [];
try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_error) {
        throw new Exception('数据库连接失败: ' . $mysqli->connect_error);
    }
    
    // 构建SQL查询
    if ($searchKeyword) {
        // 搜索文章（标题或内容）
        $searchKeywordEscaped = $mysqli->real_escape_string($searchKeyword);
        $sql = "SELECT ID, post_title, post_content, post_date FROM wp_posts 
                WHERE post_status = 'publish' AND post_type = 'post'
                AND (post_title LIKE '%" . $searchKeywordEscaped . "%' 
                    OR post_content LIKE '%" . $searchKeywordEscaped . "%')
                ORDER BY post_date DESC";
        
        $result = $mysqli->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $posts[] = $row;
            }
            $result->free();
        }
    } elseif ($tagSlug || $categorySlug) {
        // 根据标签或分类查询文章
        $taxonomy = $tagSlug ? 'post_tag' : 'category';
        $slug = $tagSlug ? $tagSlug : $categorySlug;
        
        // 获取term_id
        $sql = "SELECT t.term_id, t.name FROM wp_terms t 
                JOIN wp_term_taxonomy tt ON t.term_id = tt.term_id 
                WHERE t.slug = '" . $mysqli->real_escape_string($slug) . "' 
                AND tt.taxonomy = '" . $mysqli->real_escape_string($taxonomy) . "'";
        
        $result = $mysqli->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $termId = $row['term_id'];
            // 如果还没有设置名称，从数据库获取
            if ($tagSlug && !isset($tagName)) {
                $tagName = $row['name'];
            } elseif ($categorySlug && !isset($categoryName)) {
                $categoryName = $row['name'];
            }
            
            // 获取term_taxonomy_id
            $sql = "SELECT term_taxonomy_id FROM wp_term_taxonomy WHERE term_id = '" . intval($termId) . "' AND taxonomy = '" . $mysqli->real_escape_string($taxonomy) . "'";
            $result = $mysqli->query($sql);
            
            if ($result && $row = $result->fetch_assoc()) {
                $termTaxonomyId = $row['term_taxonomy_id'];
                
                // 获取关联的文章
                $sql = "SELECT p.ID, p.post_title, p.post_content, p.post_date FROM wp_posts p
                        JOIN wp_term_relationships tr ON p.ID = tr.object_id
                        WHERE tr.term_taxonomy_id = '" . intval($termTaxonomyId) . "'
                        AND p.post_status = 'publish' AND p.post_type = 'post'
                        ORDER BY p.post_date DESC";
                
                $result = $mysqli->query($sql);
                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        $posts[] = $row;
                    }
                    $result->free();
                }
            }
        }
    } elseif ($date) {
        // 根据日期过滤文章
        $sql = "SELECT ID, post_title, post_content, post_date FROM wp_posts WHERE post_status = 'publish' AND post_type = 'post' AND DATE(post_date) = '" . $mysqli->real_escape_string($date) . "' ORDER BY post_date DESC";
        
        $result = $mysqli->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $posts[] = $row;
            }
            $result->free();
        }
    } else {
        // 获取所有已发布的文章，按时间倒序
        $sql = "SELECT ID, post_title, post_content, post_date FROM wp_posts WHERE post_status = 'publish' AND post_type = 'post' ORDER BY post_date DESC LIMIT 10";
        
        $result = $mysqli->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $posts[] = $row;
            }
            $result->free();
        }
    }
    $mysqli->close();
} catch (Exception $e) {
    // 如果数据库连接失败，使用空数组
    $posts = [];
}


?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <?php
    // 直接渲染首页 SEO 信息
    $siteTitle = getCustomize('site_title', 'WebmanPress');
    $siteDescription = getCustomize('site_description', '基于 Webman 的轻量级 CMS 系统');
    ?>
    <title><?php echo esc_html($siteTitle); ?></title>
    <meta name="description" content="<?php echo esc_attr($siteDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo esc_html($siteTitle); ?>">
    <meta property="og:description" content="<?php echo esc_attr($siteDescription); ?>">
    <?php
    // 触发 wp_head 钩子，允许插件在头部添加内容（如SEO标签）
    \app\common\Hook::do_action('wp_head');
    ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }
        
        .header {
            background: #333;
            color: #fff;
            padding: 1rem 0;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .logo a {
            color: #fff;
            text-decoration: none;
        }
        
        .logo a:hover {
            color: #fff;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 2rem;
        }
        
        .nav-links a {
            color: #fff;
            text-decoration: none;
        }
        
        .nav-links a:hover {
            text-decoration: underline;
        }
        
        /* 汉堡菜单按钮 */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: #fff;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
        }
        
        /* 移动端响应式导航 */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .nav {
                flex-wrap: wrap;
                position: relative;
            }
            
            .nav-links {
                display: none;
                flex-direction: column;
                width: 100%;
                margin-top: 1rem;
                background: #444;
                border-radius: 4px;
                overflow: hidden;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .nav-links li {
                margin-left: 0;
                border-bottom: 1px solid #555;
            }
            
            .nav-links li:last-child {
                border-bottom: none;
            }
            
            .nav-links a {
                display: block;
                padding: 1rem;
                transition: background 0.3s;
            }
            
            .nav-links a:hover {
                background: #555;
                text-decoration: none;
            }
        }
        
        .hero {
            background: #f4f4f4;
            padding: 4rem 0;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #555;
        }
        
        .posts {
            padding: 4rem 0;
        }
        
        .posts h2 {
            margin-bottom: 2rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #333;
        }
        
        .post {
            background: #fff;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 4px;
        }
        
        /* 文章列表 - 网格布局 */
        .posts-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }
        
        .posts-grid .post {
            display: flex;
            flex-direction: column;
            background: #f9f9f9;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #eee;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .posts-grid .post:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .posts-grid .post h2 {
            margin-top: 0;
            margin-bottom: 0.5rem;
        }
        
        .posts-grid .post h2 a {
            font-size: 1.3rem;
        }
        
        .posts-grid .post .post-excerpt {
            flex: 1;
            margin: 1rem 0;
        }
        
        .posts-grid .post .btn {
            align-self: flex-start;
            margin-top: auto;
        }
        
        @media (max-width: 768px) {
            .posts-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* 文章列表 - 瀑布流布局 */
        .posts-masonry {
            column-count: 2;
            column-gap: 2rem;
        }
        
        .posts-masonry .post {
            break-inside: avoid;
            background: #f9f9f9;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #eee;
            margin-bottom: 2rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .posts-masonry .post:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .posts-masonry .post h2 {
            margin-top: 0;
            margin-bottom: 0.5rem;
        }
        
        .posts-masonry .post h2 a {
            font-size: 1.3rem;
        }
        
        .posts-masonry .post .post-excerpt {
            margin: 1rem 0;
        }
        
        @media (max-width: 768px) {
            .posts-masonry {
                column-count: 1;
            }
        }
        
        /* 文章列表 - 默认布局 */
        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .posts-grid .post {
            margin-bottom: 0;
        }
        
        .post h2 {
            margin-bottom: 1rem;
            border-bottom: none;
            padding-bottom: 0;
        }
        
        .post h2 a {
            color: #333;
            text-decoration: none;
        }
        
        .post h2 a:hover {
            color: #555;
        }
        
        .post-meta {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .post-excerpt {
            margin-bottom: 1rem;
            line-height: 1.8;
        }
        
        .no-posts {
            text-align: center;
            padding: 3rem;
            color: #666;
            font-size: 1.1rem;
        }
        
        .footer {
            background: #333;
            color: #fff;
            text-align: center;
            padding: 2rem 0;
            margin-top: 4rem;
        }
        
        /* 小工具样式 */
        .widgets-sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .widget {
            background: #fff;
            border: 1px solid #e6e6e6;
            border-radius: 4px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .widget-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            padding: 0 0 0.5rem 0;
            color: #333;
            position: relative;
        }
        
        .widget-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background-color: #1E9FFF;
        }
        
        .widget-content {
            color: #666;
            line-height: 1.8;
        }
        
        .widget ul {
            list-style: none;
            padding: 0;
        }
        
        .widget ul li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .widget ul li:last-child {
            border-bottom: none;
        }
        
        .widget ul li a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .widget ul li a:hover {
            color: #1E9FFF;
        }
        
        /* 最新文章小工具 */
        .widget-recent-posts ul li {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .widget-recent-posts ul li:before {
            content: '\f0a4';
            font-family: 'FontAwesome';
            color: #1E9FFF;
            font-size: 0.8rem;
        }
        
        /* 分类目录小工具 */
        .widget-categories ul li:before {
            content: '\f07b';
            font-family: 'FontAwesome';
            margin-right: 0.5rem;
            color: #1E9FFF;
        }
        
        /* 标签云小工具 */
        .widget-tags .widget-content {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .widget-tags a {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: #f5f5f5;
            border-radius: 20px;
            font-size: 0.85rem;
            color: #666;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .widget-tags a:hover {
            background: #1E9FFF;
            color: #fff;
        }
        
        /* 日历小工具样式 */
        .widget-calendar {
            width: 100%;
        }
        
        .calendar-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #1E9FFF;
        }
        
        .calendar-nav-prev,
        .calendar-nav-next {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: #f5f5f5;
            border-radius: 4px;
            color: #666;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .calendar-nav-prev:hover,
        .calendar-nav-next:hover {
            background: #1E9FFF;
            color: #fff;
        }
        
        .calendar-month-title {
            font-weight: 600;
            font-size: 1rem;
            color: #333;
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        
        /* 确保月份名称显示 */
        .calendar-month-title::before,
        .calendar-month-title::after {
            content: none !important;
            display: none !important;
        }
        
        .calendar-table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
        }
        
        .calendar-header {
            padding: 0.5rem 0.2rem;
            text-align: center;
            font-weight: 600;
            font-size: 0.85rem;
            color: #666;
            background: #f9f9f9;
        }
        
        .calendar-day {
            padding: 0.4rem 0.2rem;
            text-align: center;
            vertical-align: middle;
            font-size: 0.9rem;
            position: relative;
        }
        
        .calendar-day-empty {
            background: #fafafa;
        }
        
        .calendar-day-number {
            display: inline-block;
            color: #666;
        }
        
        .calendar-day-link {
            display: inline-block;
            color: #1E9FFF;
            font-weight: 600;
            text-decoration: none;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
            transition: all 0.3s;
            position: relative;
        }
        
        .calendar-day-link:hover {
            background: #1E9FFF;
            color: #fff;
            transform: scale(1.1);
        }
        
        .calendar-today {
            position: relative;
        }
        
        .calendar-today .calendar-day-number,
        .calendar-today .calendar-day-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background-color: #1E9FFF;
            color: #fff;
            font-weight: bold;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(30, 159, 255, 0.3);
        }
        
        .calendar-today .calendar-day-link:hover {
            color: #fff;
            opacity: 0.9;
            background-color: #1E9FFF;
        }
        
        .calendar-day.has-post {
            cursor: pointer;
        }
        
        /* 文章计数小圆点 */
        .calendar-day-dot {
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 5px;
            height: 5px;
            background-color: #1E9FFF;
            border-radius: 50%;
            display: block;
        }
        
        .calendar-day.calendar-today .calendar-day-dot {
            background-color: #fff;
        }
        
        @media (max-width: 768px) {
            .calendar-day {
                padding: 0.3rem 0.1rem;
                font-size: 0.8rem;
            }
            
            .calendar-header {
                font-size: 0.75rem;
                padding: 0.4rem 0.1rem;
            }
        }
        
        /* 搜索框小工具 */
        .search-form {
            display: flex;
            gap: 0.5rem;
        }
        
        .search-input {
            flex: 1;
            padding: 0.6rem 1rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .search-submit {
            padding: 0.6rem 1rem;
            background: #1E9FFF;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .search-submit:hover {
            background: #0d8deb;
        }
        
        /* 首页布局样式 */
        .main-content {
            display: flex;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 0;
        }
        
        /* 全宽布局 - 无侧边栏 */
        .main-content.full-width .content-area {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* 左侧边栏布局 */
        .main-content:not(.full-width) .content-area.content-right {
            order: 2;
            flex: 1;
        }
        
        .main-content:not(.full-width) .sidebar.sidebar-left {
            order: 1;
            width: 300px;
            flex-shrink: 0;
        }
        
        /* 右侧边栏布局（默认） */
        .main-content:not(.full-width) .content-area.content-left {
            order: 1;
            flex: 1;
        }
        
        .main-content:not(.full-width) .sidebar.sidebar-right {
            order: 2;
            width: 300px;
            flex-shrink: 0;
        }
        
        /* 全宽内容区 */
        .main-content:not(.full-width) .content-area.content-full {
            flex: 1;
        }
        
        @media (max-width: 768px) {
            .main-content {
                flex-direction: column;
            }
            
            .main-content:not(.full-width) .content-area.content-right,
            .main-content:not(.full-width) .content-area.content-left,
            .main-content:not(.full-width) .content-area.content-full {
                order: 1;
                width: 100%;
            }
            
            .main-content:not(.full-width) .sidebar.sidebar-left,
            .main-content:not(.full-width) .sidebar.sidebar-right {
                order: 2;
                width: 100%;
            }
        }
        
        /* 移动端侧边栏 */
        /* 移除竖线样式 */
        
    </style>
</head>
<body>
    <?php 
    $currentPage = 'home';
    include __DIR__ . '/components/nav.php'; 
    ?>
    
    <section class="hero">
        <div class="container">
            <h1><?php echo htmlspecialchars($siteTitle); ?></h1>
            <p><?php echo htmlspecialchars($siteDescription); ?></p>
            <a href="/admin/login.html" class="btn">进入后台</a>
        </div>
    </section>
    
    <section class="posts">
        <div class="main-content <?php echo ($homeLayout === 'full-width') ? 'full-width' : ''; ?>">
            <!-- 主内容区 -->
            <div class="content-area <?php echo ($homeLayout === 'with-sidebar' && $sidebarPosition === 'left') ? 'content-right' : ($homeLayout === 'with-sidebar' && $sidebarPosition === 'right' ? 'content-left' : 'content-full'); ?>">
                <div class="posts-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <?php if ($searchKeyword): ?>
                    <h2 id="posts-title">搜索结果："<?php echo htmlspecialchars($searchKeyword); ?>"</h2>
                    <?php elseif ($tagName): ?>
                    <h2 id="posts-title">标签：<?php echo htmlspecialchars($tagName); ?></h2>
                    <?php elseif ($categoryName): ?>
                    <h2 id="posts-title">分类：<?php echo htmlspecialchars($categoryName); ?></h2>
                    <?php elseif ($date): ?>
                    <h2 id="posts-title"><?php echo date('Y年m月d日', strtotime($date)) . ' 的文章'; ?></h2>
                    <?php else: ?>
                    <h2 id="posts-title">最新文章</h2>
                    <?php endif; ?>
                    <?php if ($searchKeyword || $date || $tagName || $categoryName): ?>
                    <a href="/" class="btn" style="font-size: 0.875rem; padding: 0.5rem 1rem;">查看全部</a>
                    <?php endif; ?>
                </div>
                
                <div id="posts-container">
                    <?php if (empty($posts)): ?>
                    <div class="no-posts">
                        <p>暂无文章，请前往后台发布文章。</p>
                        <a href="/admin/post-new.php" class="btn" style="margin-top: 1rem;">发布文章</a>
                    </div>
                    <?php else: ?>
                    <div id="posts-list" class="
                        <?php if ($postListLayout === 'grid'): ?>posts-grid<?php endif; ?>
                        <?php if ($postListLayout === 'masonry'): ?>posts-masonry<?php endif; ?>
                    ">
                    <?php foreach ($posts as $post): ?>
                    <div class="post">
                        <h2><a href="<?php echo getPostUrl($post['ID']); ?>"><?php echo htmlspecialchars($post['post_title']); ?></a></h2>
                        <div class="post-meta">
                            发布于 <?php echo isset($post['post_date']) ? date('Y-m-d', strtotime($post['post_date'])) : '未知日期'; ?>
                        </div>
                        <div class="post-excerpt">
                            <?php 
                            // 显示文章摘要（前200个字符）
                            $excerpt = strip_tags($post['post_content']);
                            if (mb_strlen($excerpt) > 200) {
                                $excerpt = mb_substr($excerpt, 0, 200) . '...';
                            }
                            echo htmlspecialchars($excerpt);
                            ?>
                        </div>
                        <a href="<?php echo getPostUrl($post['ID']); ?>" class="btn">阅读更多</a>
                    </div>
                    <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($homeLayout === 'with-sidebar'): ?>
            <!-- 侧边栏 -->
            <aside class="sidebar <?php echo ($sidebarPosition === 'left') ? 'sidebar-left' : 'sidebar-right'; ?>">
                <?php echo render_widgets('sidebar'); ?>
            </aside>
            <?php endif; ?>
        </div>
    </section>
    
    <footer class="footer">
        <div class="container">
            <!-- 页脚小工具 -->
            <?php echo render_widgets('footer'); ?>
            
            <p style="margin-top: 2rem;"><?php echo $footerText; ?></p>
        </div>
    </footer>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // 简单的交互效果
            $('.btn').hover(function() {
                $(this).css('transform', 'translateY(-2px)');
            }, function() {
                $(this).css('transform', 'translateY(0)');
            });
            
            // 日历月份切换
            $(document).on('click', '.calendar-nav-prev, .calendar-nav-next', function(e) {
                e.preventDefault();
                var year = $(this).data('year');
                var month = $(this).data('month');
                loadCalendar(year, month);
            });
            
            // 点击有文章的日期筛选文章
            $(document).on('click', '.calendar-day-link', function(e) {
                e.preventDefault();
                var date = $(this).data('date');
                loadPostsByDate(date);
            });
        });
        
        // 加载日历
        function loadCalendar(year, month) {
            // 确保参数是数字
            year = parseInt(year) || new Date().getFullYear();
            month = parseInt(month) || new Date().getMonth() + 1;
            
            console.log('加载日历:', year, month);
            
            $.ajax({
                url: '/api/calendar',
                type: 'GET',
                data: { year: year, month: month },
                success: function(response) {
                    console.log('API响应:', response);
                    if (response && response.success && response.html) {
                        // 找到 widget-content 并替换内容
                        var $widgetCalendar = $('.widget-calendar');
                        var $widgetContent = $widgetCalendar.find('.widget-content');
                        if ($widgetContent.length > 0) {
                            $widgetContent.html(response.html);
                            console.log('日历已更新');
                        } else {
                            console.error('没有找到 widget-content');
                        }
                    } else {
                        console.error('API响应格式不正确');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('加载日历失败:', error);
                    console.error('响应:', xhr.responseText);
                }
            });
        }
        
        // 按日期加载文章
        function loadPostsByDate(date) {
            // 确保 date 有值
            if (!date) {
                window.location.reload();
                return;
            }
            
            // 更新URL但不刷新页面
            var url = '/' + date.replace(/-/g, '/');
            window.history.pushState({date: date}, '', url);
            
            // 通过AJAX加载指定日期的文章
            $.ajax({
                url: '/api/posts-by-date',
                type: 'GET',
                data: { date: date },
                success: function(response) {
                    if (response.success) {
                        renderPosts(response.posts, date);
                    }
                },
                error: function() {
                    console.error('加载文章失败');
                }
            });
        }
        
        // 渲染文章列表
        function renderPosts(posts, date) {
            // 确保 date 有值
            if (!date) {
                window.location.reload();
                return;
            }
            
            var $postsContainer = $('#posts-container');
            
            // 格式化日期显示
            var formattedDate = date.substring(0, 4) + '年' + 
                parseInt(date.substring(5, 7)) + '月' + 
                parseInt(date.substring(8, 10)) + '日 的文章';
            
            // 先移除旧的 header
            $('.posts-header').remove();
            
            // 添加新的 header
            var headerHtml = '<div class="posts-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">';
            headerHtml += '<h2 id="posts-title">' + formattedDate + '</h2>';
            headerHtml += '<a href="/" class="btn" style="font-size: 0.875rem; padding: 0.5rem 1rem;">查看全部</a>';
            headerHtml += '</div>';
            $('.content-area').prepend(headerHtml);
            
            if (posts.length === 0) {
                $postsContainer.html(
                    '<div class="no-posts">' +
                    '<p>该日期暂无文章。</p>' +
                    '<a href="/" class="btn" style="margin-top: 1rem;">查看全部</a>' +
                    '</div>'
                );
            } else {
                var isGrid = '<?php echo $postListLayout === 'grid' ? 'true' : 'false'; ?>' === 'true';
                var isMasonry = '<?php echo $postListLayout === 'masonry' ? 'true' : 'false'; ?>' === 'true';
                var html = '<div id="posts-list" class="';
                if (isGrid) {
                    html += 'posts-grid';
                }
                if (isMasonry) {
                    html += 'posts-masonry';
                }
                html += '">';
                
                posts.forEach(function(post) {
                    html += '<div class="post">';
                    html += '<h2><a href="' + post.url + '">' + escapeHtml(post.title) + '</a></h2>';
                    html += '<div class="post-meta">发布于 ' + post.date_formatted + '</div>';
                    html += '<div class="post-excerpt">' + escapeHtml(post.excerpt) + '</div>';
                    html += '<a href="' + post.url + '" class="btn">阅读更多</a>';
                    html += '</div>';
                });
                
                html += '</div>';
                $postsContainer.html(html);
            }
        }
        
        // HTML转义
        function escapeHtml(text) {
            if (!text) return '';
            var div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // 处理浏览器前进后退
        window.addEventListener('popstate', function(e) {
            if (e.state && e.state.date) {
                loadPostsByDate(e.state.date);
            } else {
                // 回到首页，刷新页面
                window.location.reload();
            }
        });
    </script>
</body>
</html>
