<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($siteDescription); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 1.5rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
            font-size: 1.8rem;
            font-weight: bold;
        }
        
        .logo a {
            color: #fff;
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        
        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
        }
        
        .nav-links a:hover {
            opacity: 0.8;
        }
        
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: #fff;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .nav-links {
                display: none;
                flex-direction: column;
                width: 100%;
                margin-top: 1rem;
                gap: 0;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .nav-links li {
                padding: 0.8rem 0;
                border-bottom: 1px solid rgba(255,255,255,0.2);
            }
        }
        
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 5rem 0;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .btn {
            display: inline-block;
            padding: 0.8rem 2rem;
            background: #fff;
            color: #667eea;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        
        .main-content {
            padding: 4rem 0;
        }
        
        .section-title {
            font-size: 2rem;
            margin-bottom: 2rem;
            color: #333;
            text-align: center;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 1rem auto;
            border-radius: 2px;
        }
        
        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        }
        
        .post-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .post-card-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 3rem;
        }
        
        .post-card-content {
            padding: 1.5rem;
        }
        
        .post-card-title {
            font-size: 1.3rem;
            margin-bottom: 0.8rem;
        }
        
        .post-card-title a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .post-card-title a:hover {
            color: #667eea;
        }
        
        .post-card-meta {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .post-card-excerpt {
            color: #666;
            line-height: 1.8;
            margin-bottom: 1rem;
        }
        
        .read-more {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .read-more:hover {
            color: #764ba2;
        }
        
        .no-posts {
            text-align: center;
            padding: 4rem;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        
        .footer {
            background: #222;
            color: #fff;
            text-align: center;
            padding: 2.5rem 0;
            margin-top: 4rem;
        }
        
        .footer p {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <a href="/"><?php echo htmlspecialchars($siteTitle); ?></a>
                </div>
                <button class="menu-toggle" onclick="toggleMenu()">
                    <i class="fa fa-bars"></i>
                </button>
                <ul class="nav-links" id="navLinks">
                    <li><a href="/">首页</a></li>
                    <li><a href="/admin">后台管理</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1><?php echo htmlspecialchars($siteTitle); ?></h1>
            <p><?php echo htmlspecialchars($siteDescription); ?></p>
            <a href="/admin" class="btn">进入后台</a>
        </div>
    </section>

    <main class="main-content">
        <div class="container">
            <h2 class="section-title">最新文章</h2>
            
            <?php if (empty($posts)): ?>
            <div class="no-posts">
                <i class="fa fa-file-text-o" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3>暂无文章</h3>
                <p>请前往后台发布文章</p>
                <a href="/admin" class="btn" style="margin-top: 1.5rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff;">发布文章</a>
            </div>
            <?php else: ?>
            <div class="posts-grid">
                <?php foreach ($posts as $post): ?>
                <article class="post-card">
                    <div class="post-card-image">
                        <i class="fa fa-file-text-o"></i>
                    </div>
                    <div class="post-card-content">
                        <h3 class="post-card-title">
                            <a href="/post/<?php echo $post->ID; ?>"><?php echo htmlspecialchars($post->post_title); ?></a>
                        </h3>
                        <div class="post-card-meta">
                            <i class="fa fa-calendar"></i> <?php echo date('Y-m-d', strtotime($post->post_date)); ?>
                        </div>
                        <div class="post-card-excerpt">
                            <?php 
                            $excerpt = strip_tags($post->post_content);
                            if (mb_strlen($excerpt) > 150) {
                                $excerpt = mb_substr($excerpt, 0, 150) . '...';
                            }
                            echo htmlspecialchars($excerpt);
                            ?>
                        </div>
                        <a href="/post/<?php echo $post->ID; ?>" class="read-more">
                            阅读更多 <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteTitle); ?>. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('active');
        }
    </script>
</body>
</html>
