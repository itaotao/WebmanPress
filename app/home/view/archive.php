<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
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
            max-width: 900px;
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
        
        .back-btn {
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: opacity 0.3s;
        }
        
        .back-btn:hover {
            opacity: 0.8;
        }
        
        .archive-container {
            padding: 3rem 0;
        }
        
        .archive-header {
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: center;
        }
        
        .archive-title {
            font-size: 2rem;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .archive-description {
            color: #888;
        }
        
        .posts-list {
            background: #fff;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        
        .post-item {
            padding: 1.5rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .post-item:last-child {
            border-bottom: none;
        }
        
        .post-item-title {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }
        
        .post-item-title a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .post-item-title a:hover {
            color: #667eea;
        }
        
        .post-item-meta {
            color: #888;
            font-size: 0.9rem;
        }
        
        .post-item-excerpt {
            color: #666;
            margin-top: 0.8rem;
            line-height: 1.8;
        }
        
        .no-posts {
            text-align: center;
            padding: 3rem;
        }
        
        .no-posts i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1rem;
        }
        
        .footer {
            background: #222;
            color: #fff;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        .footer p {
            opacity: 0.8;
        }
        
        @media (max-width: 768px) {
            .archive-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <a href="/">WebmanPress</a>
                </div>
                <a href="/" class="back-btn">
                    <i class="fa fa-arrow-left"></i> 返回首页
                </a>
            </nav>
        </div>
    </header>

    <main class="archive-container">
        <div class="container">
            <div class="archive-header">
                <h1 class="archive-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
                <p class="archive-description">
                    <?php if ($year && $month && $day): ?>
                        显示 <?php echo $year; ?> 年 <?php echo $month; ?> 月 <?php echo $day; ?> 日 的文章
                    <?php elseif ($year && $month): ?>
                        显示 <?php echo $year; ?> 年 <?php echo $month; ?> 月 的文章
                    <?php elseif ($year): ?>
                        显示 <?php echo $year; ?> 年 的文章
                    <?php else: ?>
                        所有文章归档
                    <?php endif; ?>
                </p>
            </div>
            
            <div class="posts-list">
                <?php if (empty($posts)): ?>
                <div class="no-posts">
                    <i class="fa fa-folder-open-o"></i>
                    <p>暂无文章</p>
                </div>
                <?php else: ?>
                <?php foreach ($posts as $post): ?>
                <article class="post-item">
                    <h2 class="post-item-title">
                        <a href="/post/<?php echo $post->ID; ?>"><?php echo htmlspecialchars($post->post_title); ?></a>
                    </h2>
                    <div class="post-item-meta">
                        <i class="fa fa-calendar"></i> <?php echo date('Y-m-d', strtotime($post->post_date)); ?>
                    </div>
                    <div class="post-item-excerpt">
                        <?php 
                        $excerpt = strip_tags($post->post_content);
                        if (mb_strlen($excerpt) > 120) {
                            $excerpt = mb_substr($excerpt, 0, 120) . '...';
                        }
                        echo htmlspecialchars($excerpt);
                        ?>
                    </div>
                </article>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> WebmanPress. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
