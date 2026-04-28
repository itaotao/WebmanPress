<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - WebmanPress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --wp-accent: #2271b1;
            --wp-accent-hover: #135e96;
            --wp-bg: #f0f0f1;
            --wp-card-bg: #fff;
            --wp-text: #1d2327;
            --wp-text-muted: #646970;
            --wp-border: #c3c4c7;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--wp-bg);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 480px;
            padding: 20px;
        }

        .login-box {
            background: var(--wp-card-bg);
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.13);
            padding: 40px 30px;
            border: 1px solid var(--wp-border);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-logo i {
            font-size: 60px;
            color: var(--wp-accent);
        }

        .login-title {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            text-align: center;
            margin-bottom: 10px;
        }

        .login-subtitle {
            font-size: 14px;
            color: #999;
            text-align: center;
            margin-bottom: 40px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            font-size: 16px;
            border: 1px solid var(--wp-border);
            border-radius: 4px;
            transition: all 0.1s ease;
            outline: none;
            line-height: 2;
        }

        .form-control:focus {
            border-color: var(--wp-accent);
            box-shadow: 0 0 0 3px rgba(34, 113, 177, 0.1);
        }

        .form-control::placeholder {
            color: #adb5bd;
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 20px;
            padding: 0;
        }

        .password-toggle:hover {
            color: var(--wp-accent);
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            background: var(--wp-accent);
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: all 0.1s ease;
            box-shadow: none;
        }

        .login-btn:hover {
            background: var(--wp-accent-hover);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .login-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .login-btn .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #ffffff;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-right: 8px;
        }

        .login-btn.loading .spinner {
            display: inline-block;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
            display: none;
            align-items: center;
            gap: 10px;
        }

        .error-message.show {
            display: flex;
        }

        .error-message i {
            font-size: 18px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .remember-me span {
            font-size: 14px;
            color: #666;
        }

        .footer-text {
            margin-top: 30px;
            text-align: center;
            color: var(--wp-text-muted);
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .login-box {
                padding: 40px 25px;
            }

            .login-title {
                font-size: 24px;
            }

            .login-logo i {
                font-size: 50px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-logo">
                <i class="bi bi-wordpress"></i>
            </div>
            <h1 class="login-title">WebmanPress</h1>
            <p class="login-subtitle">欢迎回来，请登录您的账号</p>

            <div class="error-message" id="errorMessage">
                <i class="bi bi-exclamation-circle"></i>
                <span id="errorText"></span>
            </div>

            <form id="loginForm" method="POST">
                <div class="form-group">
                    <label class="form-label">用户名</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="请输入用户名" autocomplete="username" required>
                </div>

                <div class="form-group">
                    <label class="form-label">密码</label>
                    <div class="password-wrapper">
                        <input type="password" class="form-control" id="password" name="password" placeholder="请输入密码" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="bi bi-eye-slash" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <label class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <span>记住我</span>
                </label>

                <button type="submit" class="login-btn" id="loginBtn">
                    <span class="spinner"></span>
                    <span class="btn-text">登录</span>
                </button>
            </form>
        </div>

        <p class="footer-text">© 2026 WebmanPress. 保留所有权利。</p>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const errorMessage = document.getElementById('errorMessage');
        const errorText = document.getElementById('errorText');
        const rememberCheckbox = document.getElementById('remember');
        const usernameInput = document.getElementById('username');

        // 页面加载时检查是否有记住的用户名
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🔹 登录页面加载');
            const savedUsername = localStorage.getItem('remember_username');
            console.log('📦 从 localStorage 获取的记住用户名:', savedUsername);
            
            if (savedUsername) {
                usernameInput.value = savedUsername;
                rememberCheckbox.checked = true;
                console.log('✅ 自动填充用户名并勾选记住我');
            }
            document.getElementById('username').focus();
        });

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.className = type === 'password' ? 'bi bi-eye-slash' : 'bi bi-eye';
        });

        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const username = usernameInput.value.trim();
            const password = passwordInput.value;
            const remember = rememberCheckbox.checked;
            
            console.log('🚀 开始登录');
            console.log('👤 用户名:', username);
            console.log('🔘 记住我:', remember);
            
            if (!username || !password) {
                showError('请输入用户名和密码');
                return;
            }
            
            // 处理"记住我"
            if (remember) {
                localStorage.setItem('remember_username', username);
                console.log('💾 用户名已保存到 localStorage');
            } else {
                localStorage.removeItem('remember_username');
                console.log('🗑️ 从 localStorage 移除记住的用户名');
            }
            
            loginBtn.classList.add('loading');
            loginBtn.disabled = true;
            hideError();
            
            try {
                const response = await fetch('/admin/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'username=' + encodeURIComponent(username) + '&password=' + encodeURIComponent(password) + '&remember=' + encodeURIComponent(remember)
                });
                
                const data = await response.json();
                console.log('📡 服务器响应:', data);
                
                if (data.code === 200) {
                    // 保存用户信息到 localStorage
                    if (data.user) {
                        localStorage.setItem('user_id', data.user.id || '');
                        localStorage.setItem('user_login', data.user.user_login || '');
                        localStorage.setItem('display_name', data.user.display_name || '');
                        localStorage.setItem('user_role', data.user.role || '');
                    }
                    console.log('✅ 登录成功，准备跳转');
                    window.location.href = data.redirect || '/admin/';
                } else {
                    showError(data.msg || '登录失败');
                }
            } catch (error) {
                console.error('❌ 登录错误:', error);
                showError('网络错误，请稍后重试');
            } finally {
                loginBtn.classList.remove('loading');
                loginBtn.disabled = false;
            }
        });
        
        function showError(message) {
            errorText.textContent = message;
            errorMessage.classList.add('show');
        }
        
        function hideError() {
            errorMessage.classList.remove('show');
        }
    </script>
</body>
</html>
