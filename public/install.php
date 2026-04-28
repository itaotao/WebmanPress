<?php

/**
 * WebmanPress 安装程序
 * 参考 WordPress 风格的安装流程
 */

// 检查安装锁定文件
if (file_exists(__DIR__ . '/../install.lock')) {
    die('
    <!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>WebmanPress - 已安装</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
                background: #f1f1f1;
                color: #444;
                line-height: 1.6;
                padding: 50px 20px;
            }
            .install-container {
                max-width: 700px;
                margin: 0 auto;
                background: #fff;
                padding: 40px;
                border-radius: 8px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.13);
                text-align: center;
            }
            h1 {
                color: #1d2327;
                font-size: 24px;
                margin-bottom: 20px;
            }
            p { margin-bottom: 20px; }
            a {
                color: #2271b1;
                text-decoration: none;
            }
            a:hover { text-decoration: underline; }
            .button {
                display: inline-block;
                background: #2271b1;
                color: #fff;
                padding: 10px 20px;
                border-radius: 3px;
                text-decoration: none;
                font-size: 14px;
            }
            .button:hover { background: #135e96; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class="install-container">
            <h1>WebmanPress 已安装</h1>
            <p>系统已经成功安装，无法重复运行安装程序。</p>
            <p>
                <a href="index.php" class="button">访问网站</a>
                <a href="admin/index.php" class="button" style="margin-left: 10px; background: #135e96;">进入后台</a>
            </p>
        </div>
    </body>
    </html>
    ');
}

// 获取当前步骤
$step = isset($_REQUEST['step']) ? (int)$_REQUEST['step'] : 1;
$step = max(1, min(5, $step));

// 处理表单提交
$requestMethod = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
if ($requestMethod === 'POST') {
    handlePostRequest($step);
} else {
    showStep($step);
}

/**
 * 显示安装步骤
 */
function showStep($step) {
    switch ($step) {
        case 1:
            showStep1();
            break;
        case 2:
            showStep2();
            break;
        case 3:
            showStep3();
            break;
        case 4:
            showStep4();
            break;
        case 5:
            showStep5();
            break;
    }
}

/**
 * 处理POST请求
 */
function handlePostRequest($step) {
    switch ($step) {
        case 2:
            handleStep2();
            break;
        case 3:
            handleStep3();
            break;
        case 4:
            handleStep4();
            break;
    }
}

/**
 * 步骤1：欢迎页面
 */
function showStep1() {
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress &rsaquo; 安装</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            background: #f1f1f1;
            color: #444;
            line-height: 1.6;
        }
        .install-container {
            max-width: 700px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.13);
        }
        h1 {
            color: #1d2327;
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-icon {
            width: 80px;
            height: 80px;
            background: #2271b1;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 36px;
            font-weight: bold;
        }
        p { margin-bottom: 15px; font-size: 14px; }
        .form-table { width: 100%; margin-top: 20px; }
        .form-table th {
            text-align: left;
            width: 150px;
            padding: 15px 10px 15px 0;
            font-weight: 400;
            font-size: 14px;
            color: #1d2327;
        }
        .form-table td { padding: 10px 0; }
        .regular-text {
            width: 100%;
            padding: 8px 10px;
            font-size: 14px;
            border: 1px solid #c3c4c7;
            border-radius: 3px;
            background: #fff;
        }
        .regular-text:focus {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
            outline: none;
        }
        .button {
            background: #2271b1;
            color: #fff;
            padding: 8px 20px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        .button:hover { background: #135e96; }
        .button-primary {
            background: #2271b1;
        }
        .button-primary:hover { background: #135e96; }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #c3c4c7;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-size: 14px;
        }
        .step.active { background: #2271b1; }
        .step.completed { background: #00a32a; }
        .description {
            color: #646970;
            font-size: 13px;
            margin-top: 5px;
        }
        .success-message {
            background: #f0f6fc;
            border-left: 4px solid #2271b1;
            padding: 12px;
            margin: 15px 0;
        }
        .error-message {
            background: #fcf0f0;
            border-left: 4px solid #d63638;
            padding: 12px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <div class="logo-icon">W</div>
        </div>
        <h1>欢迎使用 WebmanPress</h1>
        <p>欢迎来到最流行的轻量级内容管理系统安装界面！</p>
        <p>在开始之前，我们需要收集一些数据库信息。请准备好以下信息：</p>
        <ul style="margin: 20px 0 20px 40px; font-size: 14px;">
            <li>数据库主机</li>
            <li>数据库名称</li>
            <li>数据库用户名</li>
            <li>数据库密码</li>
            <li>数据表前缀（如果想在一个数据库中安装多个 WebmanPress）</li>
        </ul>
        <p>好的，我们这就开始吧！</p>
        <p style="margin-top: 30px; text-align: center;">
            <a href="?step=2" class="button button-primary">现在就开始！</a>
        </p>
    </div>
</body>
</html>
<?php
}

/**
 * 步骤2：数据库配置
 */
function showStep2($error = '') {
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress &rsaquo; 安装</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            background: #f1f1f1;
            color: #444;
            line-height: 1.6;
        }
        .install-container {
            max-width: 700px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.13);
        }
        h1 {
            color: #1d2327;
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-icon {
            width: 80px;
            height: 80px;
            background: #2271b1;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 36px;
            font-weight: bold;
        }
        p { margin-bottom: 15px; font-size: 14px; }
        .form-table { width: 100%; margin-top: 20px; }
        .form-table th {
            text-align: left;
            width: 150px;
            padding: 15px 10px 15px 0;
            font-weight: 400;
            font-size: 14px;
            color: #1d2327;
        }
        .form-table td { padding: 10px 0; }
        .regular-text {
            width: 100%;
            padding: 8px 10px;
            font-size: 14px;
            border: 1px solid #c3c4c7;
            border-radius: 3px;
            background: #fff;
        }
        .regular-text:focus {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
            outline: none;
        }
        .button {
            background: #2271b1;
            color: #fff;
            padding: 8px 20px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        .button:hover { background: #135e96; }
        .button-primary {
            background: #2271b1;
        }
        .button-primary:hover { background: #135e96; }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #c3c4c7;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-size: 14px;
        }
        .step.active { background: #2271b1; }
        .step.completed { background: #00a32a; }
        .description {
            color: #646970;
            font-size: 13px;
            margin-top: 5px;
        }
        .success-message {
            background: #f0f6fc;
            border-left: 4px solid #2271b1;
            padding: 12px;
            margin: 15px 0;
        }
        .error-message {
            background: #fcf0f0;
            border-left: 4px solid #d63638;
            padding: 12px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <div class="logo-icon">W</div>
        </div>
        <h1>数据库连接信息</h1>
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <p>请在下方填写您的数据库连接信息。如果不确定，请联系您的主机提供商。</p>
        <form method="post" action="?step=3">
            <table class="form-table">
                <tr>
                    <th><label for="dbhost">数据库主机</label></th>
                    <td>
                        <input type="text" name="dbhost" id="dbhost" value="localhost" class="regular-text" />
                        <p class="description">您通常可以使用 "localhost"，如果这不起作用，请从您的主机提供商处获取信息。</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="dbname">数据库名称</label></th>
                    <td>
                        <input type="text" name="dbname" id="dbname" value="webmanpress" class="regular-text" />
                        <p class="description">要使用的数据库名称。</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="dbuser">用户名</label></th>
                    <td>
                        <input type="text" name="dbuser" id="dbuser" value="root" class="regular-text" />
                        <p class="description">您的数据库用户名。</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="dbpass">密码</label></th>
                    <td>
                        <input type="password" name="dbpass" id="dbpass" value="" class="regular-text" />
                        <p class="description">您的数据库密码。</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="dbprefix">数据表前缀</label></th>
                    <td>
                        <input type="text" name="dbprefix" id="dbprefix" value="wp_" class="regular-text" />
                        <p class="description">如果您想在一个数据库中运行多个 WebmanPress，请修改此项。</p>
                    </td>
                </tr>
            </table>
            <p style="margin-top: 30px; text-align: center;">
                <a href="?step=1" class="button" style="background: #dcdcde; color: #1d2327; margin-right: 10px;">上一步</a>
                <input type="submit" name="submit" class="button button-primary" value="提交" />
            </p>
        </form>
    </div>
</body>
</html>
<?php
}

/**
 * 处理步骤2的提交
 */
function handleStep2() {
    $dbhost = $_POST['dbhost'] ?? 'localhost';
    $dbname = $_POST['dbname'] ?? 'webmanpress';
    $dbuser = $_POST['dbuser'] ?? 'root';
    $dbpass = $_POST['dbpass'] ?? '';
    $dbprefix = $_POST['dbprefix'] ?? 'wp_';
    
    // 验证表前缀
    if (!preg_match('/^[a-z0-9_]+$/i', $dbprefix)) {
        showStep2('数据表前缀只能包含字母、数字和下划线。');
        return;
    }
    
    // 保存到Session或临时文件
    $config = [
        'dbhost' => $dbhost,
        'dbname' => $dbname,
        'dbuser' => $dbuser,
        'dbpass' => $dbpass,
        'dbprefix' => $dbprefix
    ];
    
    file_put_contents(__DIR__ . '/../runtime/install_config.json', json_encode($config));
    
    showStep3();
}

/**
 * 步骤3：数据库连接测试
 */
function showStep3() {
    // 读取配置
    $configFile = __DIR__ . '/../runtime/install_config.json';
    if (!file_exists($configFile)) {
        header('Location: ?step=1');
        exit;
    }
    
    $config = json_decode(file_get_contents($configFile), true);
    
    // 测试数据库连接
    $error = '';
    $connected = false;
    
    try {
        $mysqli = new mysqli($config['dbhost'], $config['dbuser'], $config['dbpass'], null, ini_get('mysqli.default_port'));
        if ($mysqli->connect_error) {
            $error = '无法连接到数据库服务器：' . $mysqli->connect_error;
        } else {
            $connected = true;
            
            // 尝试创建数据库
            if (!$mysqli->select_db($config['dbname'])) {
                if (!$mysqli->query("CREATE DATABASE `" . $mysqli->real_escape_string($config['dbname']) . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
                    $error = '无法创建数据库：' . $mysqli->error;
                    $connected = false;
                }
            }
        }
        $mysqli->close();
    } catch (Exception $e) {
        $error = '数据库连接错误：' . $e->getMessage();
    }
    
    if (!$connected) {
        showStep2($error);
        return;
    }
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress &rsaquo; 安装</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            background: #f1f1f1;
            color: #444;
            line-height: 1.6;
        }
        .install-container {
            max-width: 700px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.13);
        }
        h1 {
            color: #1d2327;
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-icon {
            width: 80px;
            height: 80px;
            background: #2271b1;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 36px;
            font-weight: bold;
        }
        p { margin-bottom: 15px; font-size: 14px; }
        .form-table { width: 100%; margin-top: 20px; }
        .form-table th {
            text-align: left;
            width: 150px;
            padding: 15px 10px 15px 0;
            font-weight: 400;
            font-size: 14px;
            color: #1d2327;
        }
        .form-table td { padding: 10px 0; }
        .regular-text {
            width: 100%;
            padding: 8px 10px;
            font-size: 14px;
            border: 1px solid #c3c4c7;
            border-radius: 3px;
            background: #fff;
        }
        .regular-text:focus {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
            outline: none;
        }
        .button {
            background: #2271b1;
            color: #fff;
            padding: 8px 20px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        .button:hover { background: #135e96; }
        .button-primary {
            background: #2271b1;
        }
        .button-primary:hover { background: #135e96; }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #c3c4c7;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-size: 14px;
        }
        .step.active { background: #2271b1; }
        .step.completed { background: #00a32a; }
        .description {
            color: #646970;
            font-size: 13px;
            margin-top: 5px;
        }
        .success-message {
            background: #f0f6fc;
            border-left: 4px solid #2271b1;
            padding: 12px;
            margin: 15px 0;
        }
        .error-message {
            background: #fcf0f0;
            border-left: 4px solid #d63638;
            padding: 12px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <div class="logo-icon">W</div>
        </div>
        <h1>数据库连接成功！</h1>
        <div class="success-message">
            <p><strong>太棒了！</strong> 数据库连接已建立。现在可以继续安装 WebmanPress。</p>
        </div>
        <p style="margin-top: 30px; text-align: center;">
            <a href="?step=2" class="button" style="background: #dcdcde; color: #1d2327; margin-right: 10px;">上一步</a>
            <a href="?step=4" class="button button-primary">运行安装程序</a>
        </p>
    </div>
</body>
</html>
<?php
}

/**
 * 步骤4：网站信息设置
 */
function showStep4($error = '') {
    // 读取配置
    $configFile = __DIR__ . '/../runtime/install_config.json';
    if (!file_exists($configFile)) {
        header('Location: ?step=1');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress &rsaquo; 安装</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            background: #f1f1f1;
            color: #444;
            line-height: 1.6;
        }
        .install-container {
            max-width: 700px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.13);
        }
        h1 {
            color: #1d2327;
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-icon {
            width: 80px;
            height: 80px;
            background: #2271b1;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 36px;
            font-weight: bold;
        }
        p { margin-bottom: 15px; font-size: 14px; }
        .form-table { width: 100%; margin-top: 20px; }
        .form-table th {
            text-align: left;
            width: 150px;
            padding: 15px 10px 15px 0;
            font-weight: 400;
            font-size: 14px;
            color: #1d2327;
        }
        .form-table td { padding: 10px 0; }
        .regular-text {
            width: 100%;
            padding: 8px 10px;
            font-size: 14px;
            border: 1px solid #c3c4c7;
            border-radius: 3px;
            background: #fff;
        }
        .regular-text:focus {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
            outline: none;
        }
        .button {
            background: #2271b1;
            color: #fff;
            padding: 8px 20px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        .button:hover { background: #135e96; }
        .button-primary {
            background: #2271b1;
        }
        .button-primary:hover { background: #135e96; }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #c3c4c7;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-size: 14px;
        }
        .step.active { background: #2271b1; }
        .step.completed { background: #00a32a; }
        .description {
            color: #646970;
            font-size: 13px;
            margin-top: 5px;
        }
        .success-message {
            background: #f0f6fc;
            border-left: 4px solid #2271b1;
            padding: 12px;
            margin: 15px 0;
        }
        .error-message {
            background: #fcf0f0;
            border-left: 4px solid #d63638;
            padding: 12px;
            margin: 15px 0;
        }
        .password-wrapper {
            position: relative;
        }
        .password-wrapper input {
            padding-right: 80px;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #2271b1;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <div class="logo-icon">W</div>
        </div>
        <h1>欢迎来到 WebmanPress</h1>
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <p>提供以下信息。不必担心以后可以再修改这些设置。</p>
        <form method="post" action="?step=5">
            <table class="form-table">
                <tr>
                    <th><label for="weblog_title">站点标题</label></th>
                    <td><input type="text" name="weblog_title" id="weblog_title" value="我的 WebmanPress 站点" class="regular-text" /></td>
                </tr>
                <tr>
                    <th><label for="user_login">用户名</label></th>
                    <td>
                        <input type="text" name="user_login" id="user_login" value="admin" class="regular-text" />
                        <p class="description">您将使用此用户名登录。</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="admin_email">您的电子邮件</label></th>
                    <td>
                        <input type="email" name="admin_email" id="admin_email" value="admin@example.com" class="regular-text" />
                        <p class="description">您的电子邮件地址。</p>
                    </td>
                </tr>
            </table>
            <p style="margin-top: 30px; text-align: center;">
                <a href="?step=3" class="button" style="background: #dcdcde; color: #1d2327; margin-right: 10px;">上一步</a>
                <input type="submit" name="submit" class="button button-primary" value="安装 WebmanPress" />
            </p>
        </form>
    </div>
</body>
</html>
<?php
}

/**
 * 处理步骤4的提交
 */
function handleStep4() {
    showStep4();
}

/**
 * 步骤5：完成安装
 */
function showStep5() {
    // 读取配置
    $configFile = __DIR__ . '/../runtime/install_config.json';
    if (!file_exists($configFile)) {
        header('Location: ?step=1');
        exit;
    }
    
    $config = json_decode(file_get_contents($configFile), true);
    
    // 获取站点信息
    $weblog_title = $_POST['weblog_title'] ?? '我的 WebmanPress 站点';
    $user_login = $_POST['user_login'] ?? 'admin';
    $admin_email = $_POST['admin_email'] ?? 'admin@example.com';
    
    // 生成随机密码
    $password = wp_generate_password(12, true);
    
    // 开始安装
    $result = installWebmanPress($config, $weblog_title, $user_login, $admin_email, $password);
    
    if (!$result['success']) {
        showStep4($result['message']);
        return;
    }
    
    // 清理临时文件
    if (file_exists(__DIR__ . '/../runtime/install_config.json')) {
        unlink(__DIR__ . '/../runtime/install_config.json');
    }
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress &rsaquo; 安装成功</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            background: #f1f1f1;
            color: #444;
            line-height: 1.6;
        }
        .install-container {
            max-width: 700px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.13);
        }
        h1 {
            color: #1d2327;
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-icon {
            width: 80px;
            height: 80px;
            background: #2271b1;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 36px;
            font-weight: bold;
        }
        p { margin-bottom: 15px; font-size: 14px; }
        .form-table { width: 100%; margin-top: 20px; }
        .form-table th {
            text-align: left;
            width: 150px;
            padding: 15px 10px 15px 0;
            font-weight: 400;
            font-size: 14px;
            color: #1d2327;
        }
        .form-table td { padding: 10px 0; }
        .regular-text {
            width: 100%;
            padding: 8px 10px;
            font-size: 14px;
            border: 1px solid #c3c4c7;
            border-radius: 3px;
            background: #fff;
        }
        .regular-text:focus {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
            outline: none;
        }
        .button {
            background: #2271b1;
            color: #fff;
            padding: 8px 20px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        .button:hover { background: #135e96; }
        .button-primary {
            background: #2271b1;
        }
        .button-primary:hover { background: #135e96; }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #c3c4c7;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-size: 14px;
        }
        .step.active { background: #2271b1; }
        .step.completed { background: #00a32a; }
        .description {
            color: #646970;
            font-size: 13px;
            margin-top: 5px;
        }
        .success-message {
            background: #f0f6fc;
            border-left: 4px solid #2271b1;
            padding: 12px;
            margin: 15px 0;
        }
        .error-message {
            background: #fcf0f0;
            border-left: 4px solid #d63638;
            padding: 12px;
            margin: 15px 0;
        }
        .login-box {
            background: #f6f7f7;
            padding: 20px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .login-box p {
            margin: 10px 0;
        }
        .login-box strong {
            color: #1d2327;
        }
        .password-display {
            background: #fff;
            border: 1px solid #c3c4c7;
            padding: 8px 12px;
            border-radius: 3px;
            font-family: monospace;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <div class="logo-icon">W</div>
        </div>
        <h1>成功！</h1>
        <div class="success-message">
            <p>WebmanPress 已安装。谢谢！</p>
        </div>
        <div class="login-box">
            <p><strong>用户名：</strong> <?php echo htmlspecialchars($user_login); ?></p>
            <p><strong>密码：</strong> <span class="password-display"><?php echo htmlspecialchars($password); ?></span></p>
            <p class="description">请记下此密码。如果您忘记密码，可以使用您的邮箱重置。</p>
        </div>
        <p style="margin-top: 30px; text-align: center;">
            <a href="admin/index.php" class="button button-primary">登录</a>
        </p>
    </div>
</body>
</html>
<?php
}

/**
 * 安装 WebmanPress
 */
function installWebmanPress($config, $title, $username, $email, $password) {
    try {
        // 连接数据库
        $mysqli = new mysqli($config['dbhost'], $config['dbuser'], $config['dbpass'], $config['dbname'], ini_get('mysqli.default_port'));
        
        if ($mysqli->connect_error) {
            return ['success' => false, 'message' => '数据库连接失败：' . $mysqli->connect_error];
        }
        
        $mysqli->set_charset('utf8mb4');
        
        // 创建表
        createTables($mysqli, $config['dbprefix']);
        
        // 插入默认数据
        insertDefaultData($mysqli, $config['dbprefix'], $title, $username, $email, $password);
        
        // 更新 .env 文件
        updateEnvFile($config);
        
        // 扫描并初始化主题
        initThemes($mysqli, $config['dbprefix']);
        
        // 扫描并初始化插件
        initPlugins($mysqli, $config['dbprefix']);
        
        // 创建安装锁定文件
        file_put_contents(__DIR__ . '/../install.lock', 'Installed on ' . date('Y-m-d H:i:s'));
        
        $mysqli->close();
        
        return ['success' => true];
    } catch (Exception $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * 创建数据表
 */
function createTables($mysqli, $prefix) {
    $sqls = [];
    
    // 系统选项表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}options` (
        `option_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `option_name` varchar(191) NOT NULL DEFAULT '',
        `option_value` longtext NOT NULL,
        `autoload` varchar(20) NOT NULL DEFAULT 'yes',
        PRIMARY KEY (`option_id`),
        UNIQUE KEY `option_name` (`option_name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 用户表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}users` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `user_login` varchar(60) NOT NULL DEFAULT '',
        `user_pass` varchar(255) NOT NULL DEFAULT '',
        `user_nicename` varchar(50) NOT NULL DEFAULT '',
        `user_email` varchar(100) NOT NULL DEFAULT '',
        `user_url` varchar(100) NOT NULL DEFAULT '',
        `user_registered` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        `user_activation_key` varchar(255) NOT NULL DEFAULT '',
        `user_status` int(11) NOT NULL DEFAULT 0,
        `display_name` varchar(250) NOT NULL DEFAULT '',
        PRIMARY KEY (`id`),
        KEY `user_login_key` (`user_login`),
        KEY `user_email` (`user_email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 用户元数据表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}usermeta` (
        `umeta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `user_id` bigint(20) unsigned NOT NULL DEFAULT 0,
        `meta_key` varchar(255) DEFAULT NULL,
        `meta_value` longtext,
        PRIMARY KEY (`umeta_id`),
        KEY `user_id` (`user_id`),
        KEY `meta_key` (`meta_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 用户角色表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}roles` (
        `role_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `role_name` varchar(255) NOT NULL,
        `role_capabilities` longtext NOT NULL,
        PRIMARY KEY (`role_id`),
        UNIQUE KEY `role_name` (`role_name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 文章表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}posts` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `post_author` bigint(20) unsigned NOT NULL DEFAULT 0,
        `post_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        `post_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        `post_content` longtext NOT NULL,
        `post_title` text NOT NULL,
        `post_excerpt` text NOT NULL,
        `post_status` varchar(20) NOT NULL DEFAULT 'publish',
        `comment_status` varchar(20) NOT NULL DEFAULT 'open',
        `ping_status` varchar(20) NOT NULL DEFAULT 'open',
        `post_password` varchar(20) NOT NULL DEFAULT '',
        `post_name` varchar(200) NOT NULL DEFAULT '',
        `to_ping` text NOT NULL,
        `pinged` text NOT NULL,
        `post_modified` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        `post_modified_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        `post_content_filtered` longtext NOT NULL,
        `post_parent` bigint(20) unsigned NOT NULL DEFAULT 0,
        `guid` varchar(255) NOT NULL DEFAULT '',
        `menu_order` int(11) NOT NULL DEFAULT 0,
        `post_type` varchar(20) NOT NULL DEFAULT 'post',
        `post_mime_type` varchar(100) NOT NULL DEFAULT '',
        `comment_count` bigint(20) NOT NULL DEFAULT 0,
        PRIMARY KEY (`id`),
        KEY `post_name` (`post_name`),
        KEY `type_status_date` (`post_type`,`post_status`,`post_date`,`id`),
        KEY `post_parent` (`post_parent`),
        KEY `post_author` (`post_author`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 文章元数据表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}postmeta` (
        `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `post_id` bigint(20) unsigned NOT NULL DEFAULT 0,
        `meta_key` varchar(255) DEFAULT NULL,
        `meta_value` longtext,
        PRIMARY KEY (`meta_id`),
        KEY `post_id` (`post_id`),
        KEY `meta_key` (`meta_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 分类表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}terms` (
        `term_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `name` varchar(200) NOT NULL DEFAULT '',
        `slug` varchar(200) NOT NULL DEFAULT '',
        `term_group` bigint(10) NOT NULL DEFAULT 0,
        PRIMARY KEY (`term_id`),
        KEY `slug` (`slug`),
        KEY `name` (`name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 分类法表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}term_taxonomy` (
        `term_taxonomy_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `term_id` bigint(20) unsigned NOT NULL DEFAULT 0,
        `taxonomy` varchar(32) NOT NULL DEFAULT '',
        `description` longtext NOT NULL,
        `parent` bigint(20) unsigned NOT NULL DEFAULT 0,
        `count` bigint(20) NOT NULL DEFAULT 0,
        PRIMARY KEY (`term_taxonomy_id`),
        UNIQUE KEY `term_id_taxonomy` (`term_id`,`taxonomy`),
        KEY `taxonomy` (`taxonomy`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 分类关系表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}term_relationships` (
        `object_id` bigint(20) unsigned NOT NULL DEFAULT 0,
        `term_taxonomy_id` bigint(20) unsigned NOT NULL DEFAULT 0,
        `term_order` int(11) NOT NULL DEFAULT 0,
        PRIMARY KEY (`object_id`,`term_taxonomy_id`),
        KEY `term_taxonomy_id` (`term_taxonomy_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 评论表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}comments` (
        `comment_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `comment_post_id` bigint(20) unsigned NOT NULL DEFAULT 0,
        `comment_author` tinytext NOT NULL,
        `comment_author_email` varchar(100) NOT NULL DEFAULT '',
        `comment_author_url` varchar(200) NOT NULL DEFAULT '',
        `comment_author_ip` varchar(100) NOT NULL DEFAULT '',
        `comment_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        `comment_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        `comment_content` text NOT NULL,
        `comment_karma` int(11) NOT NULL DEFAULT 0,
        `comment_approved` varchar(20) NOT NULL DEFAULT '1',
        `comment_agent` varchar(255) NOT NULL DEFAULT '',
        `comment_type` varchar(20) NOT NULL DEFAULT 'comment',
        `comment_parent` bigint(20) unsigned NOT NULL DEFAULT 0,
        `user_id` bigint(20) unsigned NOT NULL DEFAULT 0,
        PRIMARY KEY (`comment_id`),
        KEY `comment_post_id` (`comment_post_id`),
        KEY `comment_approved_date_gmt` (`comment_approved`,`comment_date_gmt`),
        KEY `comment_date_gmt` (`comment_date_gmt`),
        KEY `comment_parent` (`comment_parent`),
        KEY `comment_author_email` (`comment_author_email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 评论元数据表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}commentmeta` (
        `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `comment_id` bigint(20) unsigned NOT NULL DEFAULT 0,
        `meta_key` varchar(255) DEFAULT NULL,
        `meta_value` longtext,
        PRIMARY KEY (`meta_id`),
        KEY `comment_id` (`comment_id`),
        KEY `meta_key` (`meta_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 链接表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}links` (
        `link_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `link_url` varchar(255) NOT NULL DEFAULT '',
        `link_name` varchar(255) NOT NULL DEFAULT '',
        `link_image` varchar(255) NOT NULL DEFAULT '',
        `link_target` varchar(25) NOT NULL DEFAULT '',
        `link_description` varchar(255) NOT NULL DEFAULT '',
        `link_visible` varchar(20) NOT NULL DEFAULT 'Y',
        `link_owner` bigint(20) unsigned NOT NULL DEFAULT 1,
        `link_rating` int(11) NOT NULL DEFAULT 0,
        `link_updated` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        `link_rel` varchar(255) NOT NULL DEFAULT '',
        `link_notes` mediumtext NOT NULL,
        `link_rss` varchar(255) NOT NULL DEFAULT '',
        PRIMARY KEY (`link_id`),
        KEY `link_visible` (`link_visible`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 主题表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}themes` (
        `theme_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `theme_name` varchar(255) NOT NULL,
        `theme_slug` varchar(255) NOT NULL,
        `theme_version` varchar(50) NOT NULL,
        `theme_author` varchar(255) NOT NULL,
        `theme_status` varchar(20) NOT NULL DEFAULT 'inactive',
        `theme_data` longtext NOT NULL,
        PRIMARY KEY (`theme_id`),
        UNIQUE KEY `theme_slug` (`theme_slug`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 插件表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}plugins` (
        `plugin_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `plugin_name` varchar(255) NOT NULL,
        `plugin_slug` varchar(255) NOT NULL,
        `plugin_version` varchar(50) NOT NULL,
        `plugin_author` varchar(255) NOT NULL,
        `plugin_status` varchar(20) NOT NULL DEFAULT 'inactive',
        `plugin_data` longtext NOT NULL,
        PRIMARY KEY (`plugin_id`),
        UNIQUE KEY `plugin_slug` (`plugin_slug`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 导航菜单表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}nav_menus` (
        `menu_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `menu_name` varchar(255) NOT NULL,
        `menu_slug` varchar(255) NOT NULL,
        `menu_items` longtext NOT NULL,
        `menu_location` varchar(255) NOT NULL DEFAULT '',
        PRIMARY KEY (`menu_id`),
        UNIQUE KEY `menu_slug` (`menu_slug`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // 小工具表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}widgets` (
        `widget_id` int(11) NOT NULL AUTO_INCREMENT,
        `widget_slug` varchar(100) NOT NULL,
        `widget_name` varchar(255) NOT NULL,
        `widget_description` text,
        `widget_icon` varchar(50) DEFAULT 'fa-cube',
        `widget_category` varchar(50) DEFAULT 'general',
        `default_title` varchar(255) DEFAULT '',
        `supports_positions` varchar(255) DEFAULT 'sidebar,footer,header',
        `options_schema` text,
        `widget_version` varchar(20) DEFAULT '1.0.0',
        `is_active` tinyint(1) DEFAULT 1,
        `is_system` tinyint(1) DEFAULT 1,
        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
        `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`widget_id`),
        UNIQUE KEY `widget_slug` (`widget_slug`),
        KEY `idx_widget_category` (`widget_category`),
        KEY `idx_widget_active` (`is_active`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='小工具定义表'";
    
    // 媒体库表
    $sqls[] = "CREATE TABLE IF NOT EXISTS `{$prefix}media` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `filename` varchar(255) NOT NULL COMMENT '文件名',
        `original_name` varchar(255) NOT NULL COMMENT '原始文件名',
        `file_path` varchar(500) NOT NULL COMMENT '文件路径',
        `file_url` varchar(500) NOT NULL COMMENT '文件URL',
        `file_size` int(11) DEFAULT 0 COMMENT '文件大小(字节)',
        `mime_type` varchar(100) DEFAULT '' COMMENT 'MIME类型',
        `file_type` varchar(50) DEFAULT '' COMMENT '文件类型(image/document/video/audio/other)',
        `file_ext` varchar(20) DEFAULT '' COMMENT '文件扩展名',
        `upload_date` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '上传日期',
        `uploaded_by` int(11) DEFAULT 0 COMMENT '上传者id',
        `alt_text` varchar(255) DEFAULT '' COMMENT '替代文本',
        `description` text COMMENT '描述',
        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
        `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `idx_file_type` (`file_type`),
        KEY `idx_upload_date` (`upload_date`),
        KEY `idx_filename` (`filename`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='媒体文件表'";
    
    // 执行SQL
    foreach ($sqls as $sql) {
        if (!$mysqli->query($sql)) {
            throw new Exception('创建数据表失败：' . $mysqli->error);
        }
    }
}

/**
 * 插入默认数据
 */
function insertDefaultData($mysqli, $prefix, $title, $username, $email, $password) {
    $now = gmdate('Y-m-d H:i:s');
    $now_local = date('Y-m-d H:i:s');
    
    // 插入管理员用户
    $user_pass = wp_hash_password($password);
    $user_nicename = sanitize_user($username, true);
    $display_name = $username;
    
    $stmt = $mysqli->prepare("INSERT INTO `{$prefix}users` (`user_login`, `user_pass`, `user_nicename`, `user_email`, `user_url`, `user_registered`, `user_activation_key`, `user_status`, `display_name`) VALUES (?, ?, ?, ?, ?, ?, '', 0, ?)");
    $empty_url = '';
    $stmt->bind_param('ssssss', $username, $user_pass, $user_nicename, $email, $empty_url, $now_local, $display_name);
    $stmt->execute();
    $user_id = $mysqli->insert_id;
    $stmt->close();
    
    // 插入用户元数据
    $user_meta = [
        'nickname' => $username,
        'first_name' => '',
        'last_name' => '',
        'description' => '',
        'rich_editing' => 'true',
        'comment_shortcuts' => 'false',
        'admin_color' => 'fresh',
        'use_ssl' => '0',
        'show_admin_bar_front' => 'true',
        'locale' => '',
        'wp_capabilities' => serialize(['administrator' => true]),
        'wp_user_level' => '10'
    ];
    
    foreach ($user_meta as $meta_key => $meta_value) {
        $stmt = $mysqli->prepare("INSERT INTO `{$prefix}usermeta` (`user_id`, `meta_key`, `meta_value`) VALUES (?, ?, ?)");
        $stmt->bind_param('iss', $user_id, $meta_key, $meta_value);
        $stmt->execute();
        $stmt->close();
    }
    
    // 插入默认文章
    $post_title = '欢迎使用 WebmanPress';
    $post_content = "欢迎使用 WebmanPress。这是您的第一篇文章。编辑或删除它，然后开始写作吧！\n\n";
    $post_excerpt = '';
    $post_name = 'hello-world';
    $guid = get_home_url() . '/?p=1';
    
    $stmt = $mysqli->prepare("INSERT INTO `{$prefix}posts` (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`) VALUES (?, ?, ?, ?, ?, ?, 'publish', 'open', 'open', '', ?, '', '', ?, ?, '', 0, ?, 0, 'post', '', 0)");
    $empty = '';
    $stmt->bind_param('isssssssssss', $user_id, $now_local, $now, $post_content, $post_title, $post_excerpt, $post_name, $now_local, $now, $guid);
    $stmt->execute();
    $post_id = $mysqli->insert_id;
    $stmt->close();
    
    // 插入默认页面
    $page_title = '示例页面';
    $page_content = '这是一个示例页面。';
    $page_name = 'sample-page';
    $page_guid = get_home_url() . '/?page_id=2';
    
    $stmt = $mysqli->prepare("INSERT INTO `{$prefix}posts` (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`) VALUES (?, ?, ?, ?, ?, ?, 'publish', 'closed', 'closed', '', ?, '', '', ?, ?, '', 0, ?, 0, 'page', '', 0)");
    $stmt->bind_param('isssssssssss', $user_id, $now_local, $now, $page_content, $page_title, $empty, $page_name, $now_local, $now, $page_guid);
    $stmt->execute();
    $stmt->close();
    
    // 插入默认分类
    $cat_name = '未分类';
    $cat_slug = 'uncategorized';
    $cat_description = '';
    
    $stmt = $mysqli->prepare("INSERT INTO `{$prefix}terms` (`name`, `slug`, `term_group`) VALUES (?, ?, 0)");
    $stmt->bind_param('ss', $cat_name, $cat_slug);
    $stmt->execute();
    $term_id = $mysqli->insert_id;
    $stmt->close();
    
    $stmt = $mysqli->prepare("INSERT INTO `{$prefix}term_taxonomy` (`term_id`, `taxonomy`, `description`, `parent`, `count`) VALUES (?, 'category', ?, 0, 1)");
    $stmt->bind_param('is', $term_id, $cat_description);
    $stmt->execute();
    $term_taxonomy_id = $mysqli->insert_id;
    $stmt->close();
    
    // 关联文章和分类
    $stmt = $mysqli->prepare("INSERT INTO `{$prefix}term_relationships` (`object_id`, `term_taxonomy_id`, `term_order`) VALUES (?, ?, 0)");
    $stmt->bind_param('ii', $post_id, $term_taxonomy_id);
    $stmt->execute();
    $stmt->close();
    
    // 插入系统选项
    $home_url = get_home_url();
    $site_url = get_home_url();
    
    $options = [
        'siteurl' => $site_url,
        'home' => $home_url,
        'blogname' => $title,
        'blogdescription' => '使用 Webman 构建的轻量级内容管理系统',
        'users_can_register' => '0',
        'admin_email' => $email,
        'start_of_week' => '1',
        'use_balanceTags' => '0',
        'use_smilies' => '1',
        'require_name_email' => '1',
        'comments_notify' => '1',
        'posts_per_rss' => '10',
        'rss_use_excerpt' => '0',
        'mailserver_url' => 'mail.example.com',
        'mailserver_login' => 'login@example.com',
        'mailserver_pass' => 'password',
        'mailserver_port' => '110',
        'default_category' => $term_id,
        'default_comment_status' => 'open',
        'default_ping_status' => 'open',
        'default_pingback_flag' => '1',
        'posts_per_page' => '10',
        'date_format' => 'Y年n月j日',
        'time_format' => 'G:i',
        'links_updated_date_format' => 'Y年n月j日 G:i',
        'links_recently_updated_prepend' => '<em>',
        'links_recently_updated_append' => '</em>',
        'links_recently_updated_time' => '120',
        'comment_moderation' => '0',
        'moderation_notify' => '1',
        'permalink_structure' => '',
        'rewrite_rules' => '',
        'hack_file' => '0',
        'blog_charset' => 'UTF-8',
        'moderation_keys' => '',
        'active_plugins' => serialize([]),
        'category_base' => '',
        'tag_base' => '',
        'default_role' => 'subscriber',
        'template' => 'default',
        'stylesheet' => 'default',
        'upload_max_filesize' => 2,
        'uploads_use_yearmonth_folders' => '1',
        'allowed_formats' => json_encode(['jpg', 'png', 'gif', 'webp', 'pdf', 'doc', 'xls', 'txt', 'zip']),
        'timezone_string' => 'Asia/Shanghai',
        'comment_order' => 'asc',
        'comments_per_page' => '50',
        'thread_comments' => '1',
        'thread_comments_depth' => '5',
        'close_comments_for_old_posts' => '0',
        'close_comments_days_old' => '14',
        'page_comments' => '0',
        'default_comments_page' => 'newest',
        'comment_registration' => '0',
        'comment_whitelist' => '1',
        'comment_max_links' => '2'
    ];
    
    foreach ($options as $option_name => $option_value) {
        $stmt = $mysqli->prepare("INSERT INTO `{$prefix}options` (`option_name`, `option_value`, `autoload`) VALUES (?, ?, 'yes')");
        $stmt->bind_param('ss', $option_name, $option_value);
        $stmt->execute();
        $stmt->close();
    }
    
    // 插入用户角色
    $roles = [
        'administrator' => [
            'manage_options' => true,
            'edit_posts' => true,
            'edit_others_posts' => true,
            'publish_posts' => true,
            'delete_posts' => true,
            'delete_others_posts' => true,
            'read' => true,
            'upload_files' => true,
            'edit_pages' => true,
            'edit_others_pages' => true,
            'publish_pages' => true,
            'delete_pages' => true,
            'delete_others_pages' => true,
            'manage_categories' => true,
            'moderate_comments' => true,
            'manage_links' => true,
            'switch_themes' => true,
            'edit_theme_options' => true,
            'activate_plugins' => true,
            'edit_plugins' => true,
            'edit_users' => true,
            'create_users' => true,
            'delete_users' => true,
            'list_users' => true
        ],
        'editor' => [
            'edit_posts' => true,
            'edit_others_posts' => true,
            'publish_posts' => true,
            'delete_posts' => true,
            'delete_others_posts' => true,
            'read' => true,
            'upload_files' => true,
            'edit_pages' => true,
            'edit_others_pages' => true,
            'publish_pages' => true,
            'delete_pages' => true,
            'delete_others_pages' => true,
            'manage_categories' => true,
            'moderate_comments' => true,
            'manage_links' => true
        ],
        'author' => [
            'edit_posts' => true,
            'publish_posts' => true,
            'delete_posts' => true,
            'read' => true,
            'upload_files' => true
        ],
        'contributor' => [
            'edit_posts' => true,
            'delete_posts' => true,
            'read' => true
        ],
        'subscriber' => [
            'read' => true
        ]
    ];
    
    foreach ($roles as $role_name => $role_capabilities) {
        $role_capabilities_str = serialize($role_capabilities);
        $stmt = $mysqli->prepare("INSERT INTO `{$prefix}roles` (`role_name`, `role_capabilities`) VALUES (?, ?)");
        $stmt->bind_param('ss', $role_name, $role_capabilities_str);
        $stmt->execute();
        $stmt->close();
    }
    
    // 插入系统默认小工具
    $widgets = [
        [
            'widget_slug' => 'text',
            'widget_name' => '文本',
            'widget_description' => '显示任意文本或HTML内容',
            'widget_icon' => 'fa-file-text-o',
            'widget_category' => 'content',
            'default_title' => '自定义文本',
            'options_schema' => json_encode([
                'content' => ['type' => 'textarea', 'label' => '内容', 'required' => true]
            ])
        ],
        [
            'widget_slug' => 'recent_posts',
            'widget_name' => '最新文章',
            'widget_description' => '显示最近发布的文章列表',
            'widget_icon' => 'fa-newspaper-o',
            'widget_category' => 'content',
            'default_title' => '最新文章',
            'options_schema' => json_encode([
                'count' => ['type' => 'number', 'label' => '显示数量', 'default' => 10, 'min' => 1, 'max' => 100]
            ])
        ],
        [
            'widget_slug' => 'categories',
            'widget_name' => '分类目录',
            'widget_description' => '显示所有文章分类',
            'widget_icon' => 'fa-folder-o',
            'widget_category' => 'content',
            'default_title' => '分类目录',
            'options_schema' => json_encode([])
        ],
        [
            'widget_slug' => 'tags',
            'widget_name' => '标签云',
            'widget_description' => '以云形式展示标签，大小按使用频率',
            'widget_icon' => 'fa-tags',
            'widget_category' => 'content',
            'default_title' => '标签云',
            'options_schema' => json_encode([])
        ],
        [
            'widget_slug' => 'search',
            'widget_name' => '搜索框',
            'widget_description' => '提供站点搜索功能',
            'widget_icon' => 'fa-search',
            'widget_category' => 'interaction',
            'default_title' => '搜索',
            'options_schema' => json_encode([
                'placeholder' => ['type' => 'text', 'label' => '占位文本', 'default' => '搜索...']
            ])
        ],
        [
            'widget_slug' => 'calendar',
            'widget_name' => '日历',
            'widget_description' => '显示日历，标记有文章的日期',
            'widget_icon' => 'fa-calendar',
            'widget_category' => 'content',
            'default_title' => '日历',
            'options_schema' => json_encode([])
        ],
        [
            'widget_slug' => 'pages',
            'widget_name' => '页面链接',
            'widget_description' => '显示所有页面链接',
            'widget_icon' => 'fa-file-o',
            'widget_category' => 'content',
            'default_title' => '页面',
            'options_schema' => json_encode([])
        ],
        [
            'widget_slug' => 'recent_comments',
            'widget_name' => '最新评论',
            'widget_description' => '显示最近的评论',
            'widget_icon' => 'fa-comments-o',
            'widget_category' => 'interaction',
            'default_title' => '最新评论',
            'options_schema' => json_encode([
                'count' => ['type' => 'number', 'label' => '显示数量', 'default' => 5, 'min' => 1, 'max' => 50]
            ])
        ],
        [
            'widget_slug' => 'archives',
            'widget_name' => '文章归档',
            'widget_description' => '按月或按年归档文章',
            'widget_icon' => 'fa-archive',
            'widget_category' => 'content',
            'default_title' => '文章归档',
            'options_schema' => json_encode([
                'type' => ['type' => 'select', 'label' => '归档方式', 'options' => ['monthly' => '按月', 'yearly' => '按年'], 'default' => 'monthly']
            ])
        ],
        [
            'widget_slug' => 'custom_menu',
            'widget_name' => '自定义菜单',
            'widget_description' => '显示指定的导航菜单',
            'widget_icon' => 'fa-bars',
            'widget_category' => 'advanced',
            'default_title' => '菜单',
            'options_schema' => json_encode([
                'menu_name' => ['type' => 'text', 'label' => '菜单名称', 'required' => true]
            ])
        ],
        [
            'widget_slug' => 'rss',
            'widget_name' => 'RSS订阅',
            'widget_description' => '显示RSS订阅链接',
            'widget_icon' => 'fa-rss',
            'widget_category' => 'advanced',
            'default_title' => 'RSS订阅',
            'options_schema' => json_encode([])
        ],
        [
            'widget_slug' => 'meta',
            'widget_name' => '功能链接',
            'widget_description' => '管理后台、写文章等快捷链接',
            'widget_icon' => 'fa-cogs',
            'widget_category' => 'advanced',
            'default_title' => '功能',
            'options_schema' => json_encode([])
        ]
    ];
    
    foreach ($widgets as $widget) {
        $stmt = $mysqli->prepare("INSERT INTO `{$prefix}widgets` (`widget_slug`, `widget_name`, `widget_description`, `widget_icon`, `widget_category`, `default_title`, `options_schema`, `is_active`, `is_system`) VALUES (?, ?, ?, ?, ?, ?, ?, 1, 1)");
        $stmt->bind_param('sssssss', $widget['widget_slug'], $widget['widget_name'], $widget['widget_description'], $widget['widget_icon'], $widget['widget_category'], $widget['default_title'], $widget['options_schema']);
        $stmt->execute();
        $stmt->close();
    }
    
    // 插入默认主题
    $default_theme_data = json_encode([
        'description' => 'WebmanPress 默认主题',
        'theme_uri' => '',
        'author_uri' => '',
        'license' => 'MIT',
        'text_domain' => 'default',
        'domain_path' => ''
    ]);
    
    $theme_name = '默认主题';
    $theme_slug = 'default';
    $theme_version = '1.0.0';
    $theme_author = 'WebmanPress Team';
    $theme_status = 'active';
    
    $stmt = $mysqli->prepare("INSERT INTO `{$prefix}themes` (`theme_name`, `theme_slug`, `theme_version`, `theme_author`, `theme_status`, `theme_data`) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssssss', $theme_name, $theme_slug, $theme_version, $theme_author, $theme_status, $default_theme_data);
    $stmt->execute();
    $stmt->close();
    
    // 插入默认插件
    $default_plugins = [
        [
            'name' => 'Hello Dolly',
            'slug' => 'hello-dolly',
            'version' => '1.0.0',
            'author' => 'WebmanPress Team',
            'status' => 'inactive',
            'data' => json_encode([
                'description' => '这是一个简单的示例插件',
                'plugin_uri' => '',
                'author_uri' => '',
                'license' => 'GPLv2',
                'text_domain' => 'hello-dolly',
                'domain_path' => ''
            ])
        ],
        [
            'name' => 'Akismet Anti-Spam',
            'slug' => 'akismet',
            'version' => '1.0.0',
            'author' => 'WebmanPress Team',
            'status' => 'inactive',
            'data' => json_encode([
                'description' => '防垃圾评论插件',
                'plugin_uri' => '',
                'author_uri' => '',
                'license' => 'GPLv2',
                'text_domain' => 'akismet',
                'domain_path' => ''
            ])
        ]
    ];
    
    foreach ($default_plugins as $plugin) {
        $stmt = $mysqli->prepare("INSERT INTO `{$prefix}plugins` (`plugin_name`, `plugin_slug`, `plugin_version`, `plugin_author`, `plugin_status`, `plugin_data`) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssss', $plugin['name'], $plugin['slug'], $plugin['version'], $plugin['author'], $plugin['status'], $plugin['data']);
        $stmt->execute();
        $stmt->close();
    }
}

/**
 * 更新 .env 文件
 */
function updateEnvFile($config) {
    $env_path = __DIR__ . '/../.env';
    $app_key = base64_encode(random_bytes(32));
    
    $env_content = "DB_HOST={$config['dbhost']}\n";
    $env_content .= "DB_PORT=3306\n";
    $env_content .= "DB_DATABASE={$config['dbname']}\n";
    $env_content .= "DB_USERNAME={$config['dbuser']}\n";
    $env_content .= "DB_PASSWORD={$config['dbpass']}\n";
    $env_content .= "DB_PREFIX={$config['dbprefix']}\n";
    $env_content .= "\n";
    $env_content .= "REDIS_HOST=127.0.0.1\n";
    $env_content .= "REDIS_PORT=6379\n";
    $env_content .= "REDIS_PASSWORD=\n";
    $env_content .= "REDIS_DB=0\n";
    $env_content .= "\n";
    $env_content .= "APP_DEBUG=true\n";
    $env_content .= "APP_KEY=base64:{$app_key}\n";
    
    file_put_contents($env_path, $env_content);
}

/**
 * 初始化主题
 */
function initThemes($mysqli, $prefix) {
    $themes_dir = __DIR__ . '/../themes';
    if (!is_dir($themes_dir)) {
        return;
    }
    
    $dirs = scandir($themes_dir);
    foreach ($dirs as $dir) {
        if ($dir == '.' || $dir == '..') {
            continue;
        }
        
        $theme_path = $themes_dir . '/' . $dir;
        if (!is_dir($theme_path)) {
            continue;
        }
        
        $theme_info = [
            'name' => $dir,
            'version' => '1.0.0',
            'author' => 'Unknown',
            'description' => '',
            'screenshot' => ''
        ];
        
        $style_css = $theme_path . '/style.css';
        if (file_exists($style_css)) {
            $content = file_get_contents($style_css);
            if (preg_match('/Theme Name:\s*(.+)/i', $content, $matches)) {
                $theme_info['name'] = trim($matches[1]);
            }
            if (preg_match('/Version:\s*(.+)/i', $content, $matches)) {
                $theme_info['version'] = trim($matches[1]);
            }
            if (preg_match('/Author:\s*(.+)/i', $content, $matches)) {
                $theme_info['author'] = trim($matches[1]);
            }
            if (preg_match('/Description:\s*(.+)/i', $content, $matches)) {
                $theme_info['description'] = trim($matches[1]);
            }
        }
        
        $theme_screenshot = $theme_path . '/screenshot.png';
        if (file_exists($theme_screenshot)) {
            $theme_info['screenshot'] = '/themes/' . $dir . '/screenshot.png';
        }
        
        $theme_data = json_encode($theme_info);
        $theme_status = ($dir == 'default') ? 'active' : 'inactive';
        
        $stmt = $mysqli->prepare("INSERT INTO `{$prefix}themes` (`theme_name`, `theme_slug`, `theme_version`, `theme_author`, `theme_status`, `theme_data`) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE `theme_name` = VALUES(`theme_name`), `theme_version` = VALUES(`theme_version`), `theme_author` = VALUES(`theme_author`), `theme_data` = VALUES(`theme_data`)");
        $stmt->bind_param('ssssss', $theme_info['name'], $dir, $theme_info['version'], $theme_info['author'], $theme_status, $theme_data);
        $stmt->execute();
        $stmt->close();
    }
}

/**
 * 初始化插件
 */
function initPlugins($mysqli, $prefix) {
    $plugins_dir = __DIR__ . '/../plugins';
    if (!is_dir($plugins_dir)) {
        return;
    }
    
    $dirs = scandir($plugins_dir);
    foreach ($dirs as $dir) {
        if ($dir == '.' || $dir == '..') {
            continue;
        }
        
        $plugin_path = $plugins_dir . '/' . $dir;
        if (!is_dir($plugin_path)) {
            continue;
        }
        
        $plugin_file = $plugin_path . '/' . $dir . '.php';
        if (!file_exists($plugin_file)) {
            continue;
        }
        
        $plugin_info = [
            'name' => $dir,
            'version' => '1.0.0',
            'author' => 'Unknown',
            'description' => '',
            'plugin_uri' => ''
        ];
        
        $content = file_get_contents($plugin_file);
        if (preg_match('/Plugin Name:\s*(.+)/i', $content, $matches)) {
            $plugin_info['name'] = trim($matches[1]);
        }
        if (preg_match('/Version:\s*(.+)/i', $content, $matches)) {
            $plugin_info['version'] = trim($matches[1]);
        }
        if (preg_match('/Author:\s*(.+)/i', $content, $matches)) {
            $plugin_info['author'] = trim($matches[1]);
        }
        if (preg_match('/Description:\s*(.+)/i', $content, $matches)) {
            $plugin_info['description'] = trim($matches[1]);
        }
        
        $plugin_data = json_encode($plugin_info);
        
        $stmt = $mysqli->prepare("INSERT INTO `{$prefix}plugins` (`plugin_name`, `plugin_slug`, `plugin_version`, `plugin_author`, `plugin_status`, `plugin_data`) VALUES (?, ?, ?, ?, 'inactive', ?) ON DUPLICATE KEY UPDATE `plugin_name` = VALUES(`plugin_name`), `plugin_version` = VALUES(`plugin_version`), `plugin_author` = VALUES(`plugin_author`), `plugin_data` = VALUES(`plugin_data`)");
        $stmt->bind_param('sssss', $plugin_info['name'], $dir, $plugin_info['version'], $plugin_info['author'], $plugin_data);
        $stmt->execute();
        $stmt->close();
    }
}

/**
 * 获取首页URL
 */
function get_home_url() {
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost:8789';
    $script_name = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/index.php';
    $path = dirname($script_name);
    return $protocol . '://' . $host . $path;
}

/**
 * 生成密码
 */
function wp_generate_password($length = 12, $special_chars = true) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    if ($special_chars) {
        $chars .= '!@#$%^&*()';
    }
    
    $password = '';
    $chars_length = strlen($chars);
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[rand(0, $chars_length - 1)];
    }
    
    return $password;
}

/**
 * 加密密码
 */
function wp_hash_password($password) {
    if (function_exists('password_hash')) {
        return password_hash($password, PASSWORD_BCRYPT);
    }
    
    global $wp_hasher;
    if (empty($wp_hasher)) {
        require_once __DIR__ . '/../app/common/lib/class-phpass.php';
        $wp_hasher = new PasswordHash(8, true);
    }
    return $wp_hasher->HashPassword(trim($password));
}

/**
 * 清理用户名
 */
function sanitize_user($username, $strict = false) {
    $username = strip_tags($username);
    $username = str_replace('%', '', $username);
    
    if ($strict) {
        $username = preg_replace('/[^a-zA-Z0-9 _.\-@]/', '', $username);
    }
    
    return $username;
}
