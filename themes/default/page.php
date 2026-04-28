<?php
// 前台页面模板

// 获取页面ID（从URL参数）
$pageId = isset($_GET['page_id']) ? intval($_GET['page_id']) : 0;
$pageSlug = isset($_GET['page_slug']) ? trim($_GET['page_slug']) : '';

// 加载数据库配置
$envFile = dirname(dirname(dirname(__FILE__))) . '/.env';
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
$dbPass = 'root'; // 直接设置密码
$dbName = $dbConfig['DB_DATABASE'] ?? 'webmanpress';

// 查询页面详情
$page = null;
try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_error) {
        throw new Exception('数据库连接失败');
    }
    
    // 根据ID或slug查询页面
    if ($pageId > 0) {
        $stmt = $mysqli->prepare("SELECT ID, post_title, post_content, post_date, post_name FROM wp_posts WHERE ID = ? AND post_status = 'publish' AND post_type = 'page'");
        $stmt->bind_param('i', $pageId);
    } elseif (!empty($pageSlug)) {
        $stmt = $mysqli->prepare("SELECT ID, post_title, post_content, post_date, post_name FROM wp_posts WHERE post_name = ? AND post_status = 'publish' AND post_type = 'page'");
        $stmt->bind_param('s', $pageSlug);
    }
    
    if (isset($stmt)) {
        $stmt->execute();
        $result = $stmt->get_result();
        $pageData = $result->fetch_assoc();
        
        // 设置为全局变量（对象格式），供SEO插件等使用
        if ($pageData) {
            global $post;
            $post = (object)$pageData;
            $GLOBALS['post'] = $post;
            $page = $post; // 保持向后兼容
        }
        
        $stmt->close();
    }
    
    $mysqli->close();
} catch (Exception $e) {
    $page = null;
}

// 页面不存在时会在 route.php 中处理 404 响应
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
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
        
        .nav-links {
            display: flex;
            list-style: none;
            flex-wrap: wrap;
        }
        
        .nav-links li {
            margin-left: 2rem;
        }
        
        .nav-links a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            color: #1E9FFF;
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
            
            .nav-links a:hover,
            .nav-links a.active {
                background: #555;
                color: #1E9FFF;
                text-decoration: none;
            }
        }
        
        .page-detail {
            padding: 3rem 0;
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            line-height: 1.3;
        }
        
        .page-meta {
            color: #666;
            font-size: 0.9rem;
        }
        
        .page-content {
            font-size: 1.1rem;
            line-height: 1.8;
        }
        
        .page-content p {
            margin-bottom: 1rem;
        }
        
        .page-content h1, .page-content h2, .page-content h3,
        .page-content h4, .page-content h5, .page-content h6 {
            margin: 1.5rem 0 1rem;
        }
        
        .page-content ul, .page-content ol {
            margin: 1rem 0;
            padding-left: 2rem;
        }
        

        
        .page-content code {
            background: #f4f4f4;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
        }
        
        .page-content pre {
            background: #f4f4f4;
            padding: 1rem;
            border-radius: 8px;
            overflow-x: auto;
        }
        
        .page-content pre code {
            background: none;
            padding: 0;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 2rem;
            padding: 0.8rem 1.5rem;
            background: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        .back-link:hover {
            background: #555;
        }
        
        .not-found {
            text-align: center;
            padding: 4rem 0;
        }
        
        .not-found h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .footer {
            background: #333;
            color: #fff;
            text-align: center;
            padding: 2rem 0;
            margin-top: 4rem;
        }
        
        @media (max-width: 768px) {
            .nav {
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav-links {
                justify-content: center;
            }
            
            .nav-links li {
                margin: 0 1rem;
            }
            
            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php 
    $currentPage = $page ? 'page-' . $page->ID : '';
    include __DIR__ . '/components/nav.php';
    ?>
    
    <?php if ($page): ?>
    <section class="page-detail">
        <div class="container">
            <article>
                <header class="page-header">
                    <h1 class="page-title"><?php echo htmlspecialchars($page->post_title); ?></h1>
                </header>
                <div class="page-content">
                    <?php echo nl2br(htmlspecialchars($page->post_content)); ?>
                </div>
            </article>
            <a href="/" class="back-link"><i class="fa fa-arrow-left"></i> 返回首页</a>
        </div>
    </section>
    <?php else: ?>
    <section class="not-found">
        <div class="container">
            <h1>404</h1>
            <p>页面不存在或已被删除</p>
            <a href="/" class="back-link" style="margin-top: 2rem;"><i class="fa fa-arrow-left"></i> 返回首页</a>
        </div>
    </section>
    <?php endif; ?>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> WebmanPress. 保留所有权利。</p>
        </div>
    </footer>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</body>
</html>
