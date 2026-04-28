<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? '404 - 页面未找到'); ?></title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            width: 90%;
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
            padding: 6rem 0;
        }
        
        .error-icon {
            font-size: 8rem;
            color: rgba(255,255,255,0.3);
            margin-bottom: 1rem;
        }
        
        .error-code {
            font-size: 8rem;
            font-weight: bold;
            color: #fff;
            line-height: 1;
            margin-bottom: 1rem;
        }
        
        .error-message {
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: 0.5rem;
            opacity: 0.95;
        }
        
        .error-description {
            font-size: 1.1rem;
            color: #fff;
            margin-bottom: 3rem;
            opacity: 0.8;
        }
        
        .btn {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: #fff;
            color: #667eea;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        
        .btn i {
            margin-right: 0.5rem;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1.5rem;
            text-align: center;
            color: #fff;
            opacity: 0.7;
        }
        
        @media (max-width: 768px) {
            .error-code {
                font-size: 5rem;
            }
            
            .error-icon {
                font-size: 5rem;
            }
            
            .error-message {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-icon">
            <i class="fa fa-exclamation-triangle"></i>
        </div>
        <h1 class="error-code">404</h1>
        <h2 class="error-message">页面未找到</h2>
        <p class="error-description">抱歉，您访问的页面不存在或已被移除</p>
        <a href="/" class="btn">
            <i class="fa fa-home"></i> 返回首页
        </a>
    </div>
    
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> WebmanPress. All rights reserved.</p>
    </footer>
</body>
</html>
