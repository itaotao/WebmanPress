<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>请先登录 - WebmanPress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f0f2f5;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        .login-required-container {
            text-align: center;
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }

        .login-required-box {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            padding: 60px 40px;
        }

        .shield-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 10px 30px rgba(255, 193, 7, 0.3);
        }

        .shield-icon i {
            font-size: 50px;
            color: #fff;
        }

        .login-required-title {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }

        .login-required-subtitle {
            font-size: 15px;
            color: #666;
            margin-bottom: 35px;
            line-height: 1.6;
        }

        .login-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: #fff;
            padding: 14px 40px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
            color: #fff;
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .login-btn i {
            font-size: 20px;
        }

        .footer-text {
            margin-top: 40px;
            color: #999;
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .login-required-box {
                padding: 40px 25px;
            }

            .login-required-title {
                font-size: 24px;
            }

            .shield-icon {
                width: 80px;
                height: 80px;
            }

            .shield-icon i {
                font-size: 40px;
            }
        }
    </style>
</head>
<body>
    <div class="login-required-container">
        <div class="login-required-box">
            <div class="shield-icon">
                <i class="bi bi-shield-lock"></i>
            </div>
            <h1 class="login-required-title">请先登录</h1>
            <p class="login-required-subtitle">您需要登录才能访问后台管理系统<br>请使用您的管理员账号登录</p>
            <a href="/admin/login" class="login-btn">
                <i class="bi bi-box-arrow-in-right"></i>
                前往登录
            </a>
        </div>
        <p class="footer-text">© 2026 WebmanPress</p>
    </div>

    <script>
    // 检查是否已经登录，如果已登录则跳转到仪表盘
    fetch('/admin/api/dashboard/check-auth')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.authenticated) {
                // 已登录，跳转到仪表盘
                window.location.href = '/admin/';
            }
        })
        .catch(error => {
            console.error('检查登录状态失败:', error);
        });
    </script>
</body>
</html>