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
        
        .page-container {
            padding: 3rem 0;
        }
        
        .page-content {
            background: #fff;
            border-radius: 12px;
            padding: 3rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        
        .page-title {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #eee;
            line-height: 1.3;
        }
        
        .page-body {
            font-size: 1.1rem;
            color: #444;
            line-height: 1.9;
        }
        
        .page-body p {
            margin-bottom: 1.5rem;
        }
        
        .page-body h1,
        .page-body h2,
        .page-body h3 {
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .page-body ul,
        .page-body ol {
            margin-left: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .page-body img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1.5rem 0;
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
            .page-content {
                padding: 1.5rem;
            }
            
            .page-title {
                font-size: 1.8rem;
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

    <main class="page-container">
        <div class="container">
            <div class="page-content">
                <h1 class="page-title"><?php echo htmlspecialchars($page->post_title); ?></h1>
                <div class="page-body">
                    <?php echo $page->post_content; ?>
                </div>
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
