<?php
// 前台文章列表页面模板

// 加载数据库配置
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

// 连接数据库并获取文章
$posts = [];
try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_error) {
        throw new Exception('数据库连接失败');
    }
    
    // 获取已发布的文章，按时间倒序
    $result = $mysqli->query("SELECT ID, post_title, post_content, post_date FROM wp_posts WHERE post_status = 'publish' AND post_type = 'post' ORDER BY post_date DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $posts[] = $row;
        }
        $result->free();
    }
    $mysqli->close();
} catch (Exception $e) {
    $posts = [];
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>文章列表 - WebmanPress</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <?php 
    // 触发 wp_head 钩子，允许插件在头部添加内容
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
        
        .posts-list {
            padding: 3rem 0;
        }
        
        .page-title {
            font-size: 2rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #333;
        }
        
        .post-card {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: #fff;
        }
        
        .post-card:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .post-card h2 {
            margin-bottom: 0.5rem;
        }
        
        .post-card h2 a {
            color: #333;
            text-decoration: none;
        }
        
        .post-card h2 a:hover {
            color: #007bff;
        }
        
        .post-meta {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .post-excerpt {
            color: #555;
            margin-bottom: 1rem;
        }
        
        .read-more {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
        
        .read-more:hover {
            background: #555;
        }
        
        .no-posts {
            text-align: center;
            padding: 3rem 0;
            color: #666;
        }
        
        .footer {
            background: #333;
            color: #fff;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }
    </style>
</head>
<body>
    <?php 
    $currentPage = 'posts';
    include __DIR__ . '/components/nav.php'; 
    ?>
    
    <section class="posts-list">
        <div class="container">
            <h1 class="page-title">文章列表</h1>
            
            <?php if (empty($posts)): ?>
            <div class="no-posts">
                <p>暂无文章</p>
            </div>
            <?php else: ?>
            <?php foreach ($posts as $post): ?>
            <div class="post-card">
                <h2><a href="/post/<?php echo $post['ID']; ?>"><?php echo htmlspecialchars($post['post_title']); ?></a></h2>
                <div class="post-meta">
                    发布于 <?php echo date('Y-m-d H:i', strtotime($post['post_date'])); ?>
                </div>
                <div class="post-excerpt">
                    <?php 
                    $excerpt = strip_tags($post['post_content']);
                    if (mb_strlen($excerpt) > 200) {
                        $excerpt = mb_substr($excerpt, 0, 200) . '...';
                    }
                    echo htmlspecialchars($excerpt);
                    ?>
                </div>
                <a href="/post/<?php echo $post['ID']; ?>" class="read-more">阅读更多</a>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> WebmanPress. 保留所有权利。</p>
        </div>
    </footer>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</body>
</html>
