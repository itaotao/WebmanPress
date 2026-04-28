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
            line-height: 1.8;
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
            max-width: 800px;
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
        
        .article-container {
            padding: 3rem 0;
        }
        
        .article {
            background: #fff;
            border-radius: 12px;
            padding: 3rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        
        .article-header {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #eee;
        }
        
        .article-title {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 1rem;
            line-height: 1.3;
        }
        
        .article-meta {
            color: #888;
            font-size: 0.95rem;
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        
        .article-meta i {
            margin-right: 0.3rem;
        }
        
        .article-content {
            font-size: 1.1rem;
            color: #444;
            line-height: 1.9;
        }
        
        .article-content p {
            margin-bottom: 1.5rem;
        }
        
        .article-content h1,
        .article-content h2,
        .article-content h3 {
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .article-content ul,
        .article-content ol {
            margin-left: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1.5rem 0;
        }
        
        .article-footer {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #eee;
            text-align: center;
        }
        
        .footer-nav {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
        }
        
        .footer-nav a {
            color: #667eea;
            text-decoration: none;
            padding: 0.6rem 1.5rem;
            border: 2px solid #667eea;
            border-radius: 30px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .footer-nav a:hover {
            background: #667eea;
            color: #fff;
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
            .article {
                padding: 1.5rem;
            }
            
            .article-title {
                font-size: 1.8rem;
            }
            
            .footer-nav {
                flex-direction: column;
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

    <main class="article-container">
        <div class="container">
            <article class="article">
                <header class="article-header">
                    <h1 class="article-title"><?php echo htmlspecialchars($post->post_title); ?></h1>
                    <div class="article-meta">
                        <span><i class="fa fa-calendar"></i> 发布于 <?php echo date('Y-m-d', strtotime($post->post_date)); ?></span>
                        <span><i class="fa fa-clock-o"></i> <?php echo date('H:i', strtotime($post->post_date)); ?></span>
                    </div>
                </header>
                
                <div class="article-content">
                    <?php echo $post->post_content; ?>
                </div>
                
                <footer class="article-footer">
                    <div class="footer-nav">
                        <a href="/"><i class="fa fa-home"></i> 首页</a>
                        <a href="/admin"><i class="fa fa-cog"></i> 后台管理</a>
                    </div>
                </footer>
            </article>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> WebmanPress. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
