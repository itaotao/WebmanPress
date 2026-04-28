<?php

namespace app\admin\controller;

use support\Request;
use support\Response;

class InstallController
{
    private $commonStyles = <<<'CSS'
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
            font-size: 40px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 20px;
        }
        h1 {
            color: #1d2327;
            font-size: 28px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 400;
        }
        .steps {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .step-indicator {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #dcdcde;
            color: #a3a3a3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            margin: 0 5px;
        }
        .step-indicator.active {
            background: #2271b1;
            color: #fff;
        }
        .step-indicator.completed {
            background: #00a32a;
            color: #fff;
        }
        .step-line {
            width: 40px;
            height: 3px;
            background: #dcdcde;
            align-self: center;
            margin: 0 5px;
        }
        .step-line.completed {
            background: #00a32a;
        }
        .form-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .form-table th {
            text-align: left;
            width: 30%;
            padding: 15px 10px 15px 0;
            vertical-align: top;
            font-weight: 400;
            color: #1d2327;
        }
        .form-table td {
            padding: 10px;
        }
        .form-table input[type="text"],
        .form-table input[type="password"],
        .form-table input[type="email"] {
            width: 100%;
            padding: 8px 12px;
            font-size: 16px;
            border: 1px solid #c3c4c7;
            border-radius: 4px;
            box-shadow: 0 0 0 transparent;
        }
        .form-table input[type="text"]:focus,
        .form-table input[type="password"]:focus,
        .form-table input[type="email"]:focus {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
            outline: none;
        }
        .description {
            font-size: 13px;
            color: #646970;
            margin-top: 5px;
        }
        .button {
            display: inline-block;
            background: #2271b1;
            color: #fff;
            padding: 10px 30px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 16px;
            border: none;
            cursor: pointer;
            line-height: 1.5;
        }
        .button:hover { background: #135e96; text-decoration: none; }
        .button-secondary {
            background: #f6f7f7;
            color: #2271b1;
            border: 1px solid #2271b1;
        }
        .button-secondary:hover {
            background: #f0f0f1;
            color: #135e96;
            border-color: #135e96;
        }
        .step {
            text-align: right;
            margin-top: 20px;
        }
        .success {
            background: #f0f6fc;
            border-left: 4px solid #2271b1;
            padding: 15px 20px;
            margin: 20px 0;
        }
        .error {
            background: #fcf0f0;
            border-left: 4px solid #d63638;
            padding: 15px 20px;
            margin: 20px 0;
            color: #d63638;
        }
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .checkbox-wrapper input[type="checkbox"] {
            width: 18px;
            height: 18px;
        }
        .welcome-text {
            text-align: center;
            margin-bottom: 30px;
            font-size: 16px;
        }
        .welcome-text p {
            margin-bottom: 15px;
        }
        .welcome-text ul {
            text-align: left;
            max-width: 400px;
            margin: 20px auto;
            padding-left: 20px;
        }
        .success-check {
            text-align: center;
            margin: 30px 0;
        }
        .check-icon {
            font-size: 60px;
            color: #00a32a;
        }
        .login-info {
            background: #f6f7f7;
            padding: 20px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .login-info p {
            margin: 10px 0;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 15px 10px;
            }
            .install-container {
                padding: 20px 15px;
            }
            h1 {
                font-size: 20px;
            }
            .logo-icon {
                width: 60px;
                height: 60px;
                font-size: 30px;
            }
            .form-table th {
                display: block;
                width: 100%;
                padding: 10px 0 5px 0;
            }
            .form-table td {
                display: block;
                width: 100%;
                padding: 0 0 15px 0;
            }
            .form-table input[type="text"],
            .form-table input[type="password"],
            .form-table input[type="email"] {
                font-size: 16px;
                padding: 12px;
            }
            .steps {
                gap: 3px;
                justify-content: center;
            }
            .step-indicator {
                width: 28px;
                height: 28px;
                font-size: 11px;
                margin: 0 2px;
            }
            .step-line {
                width: 20px;
                margin: 0 2px;
            }
            .button {
                padding: 12px 20px;
                font-size: 14px;
            }
            .welcome-text {
                font-size: 15px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px 8px;
            }
            .install-container {
                padding: 15px 12px;
            }
            h1 {
                font-size: 18px;
            }
            .logo-icon {
                width: 50px;
                height: 50px;
                font-size: 24px;
            }
            .steps {
                gap: 2px;
            }
            .step-indicator {
                width: 24px;
                height: 24px;
                font-size: 10px;
            }
            .step-line {
                width: 15px;
            }
            .button {
                display: block;
                width: 100%;
                margin-bottom: 10px;
                text-align: center;
            }
            .button-secondary {
                width: 100%;
            }
            .step {
                text-align: center;
            }
            .welcome-text {
                font-size: 14px;
            }
            .login-info {
                padding: 15px;
            }
        }
CSS;

    public function index(Request $request)
    {
        try {
            if (file_exists(base_path() . '/install.lock')) {
                return $this->showInstalled();
            }

            $step = $request->get('step', 1);
            $step = max(1, min(5, (int)$step));

            if ($request->method() === 'POST') {
                return $this->handlePost($step, $request);
            } else {
                return $this->showStep($step);
            }
        } catch (\Exception $e) {
            return $this->showError($e->getMessage() . "\n" . $e->getTraceAsString());
        }
    }

    private function handlePost($step, Request $request)
    {
        switch ($step) {
            case 2:
                return $this->handleStep2($request);
            case 4:
                return $this->handleStep4($request);
            default:
                return $this->showStep(1);
        }
    }

    private function showError($message)
    {
        $html = <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>错误</title>
    <style>{$this->commonStyles}</style>
</head>
<body>
    <div class="install-container">
        <h1>错误</h1>
        <pre style="white-space: pre-wrap; background: #f6f7f7; padding: 15px; border-radius: 4px; font-size: 12px;">{$message}</pre>
    </div>
</body>
</html>
HTML;
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $html);
    }

    protected function showInstalled()
    {
        $html = <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress - 已安装</title>
    <style>{$this->commonStyles}</style>
</head>
<body>
    <div class="install-container" style="text-align: center;">
        <h1>WebmanPress 已安装</h1>
        <p>系统已经成功安装，无法重复运行安装程序。</p>
        <p>
            <a href="index.php" class="button">访问网站</a>
            <a href="admin/index.php" class="button" style="margin-left: 10px; background: #135e96;">进入后台</a>
        </p>
    </div>
</body>
</html>
HTML;
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $html);
    }

    protected function showStep($step)
    {
        switch ($step) {
            case 1: return $this->showStep1();
            case 2: return $this->showStep2();
            case 3: return $this->showStep3();
            case 4: return $this->showStep4();
            case 5: return $this->showStep5('admin', 'admin@example.com');
            default: return $this->showStep1();
        }
    }

    protected function showStep1()
    {
        $html = <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress &rsaquo; 安装</title>
    <style>{$this->commonStyles}</style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <div class="logo-icon">W</div>
        </div>
        <h1>欢迎使用 WebmanPress</h1>
        
        <div class="steps">
            <div class="step-indicator active">1</div>
            <div class="step-line"></div>
            <div class="step-indicator">2</div>
            <div class="step-line"></div>
            <div class="step-indicator">3</div>
            <div class="step-line"></div>
            <div class="step-indicator">4</div>
            <div class="step-line"></div>
            <div class="step-indicator">5</div>
        </div>
        
        <div class="welcome-text">
            <p>WebmanPress 是一个基于 Webman 框架开发的内容管理系统，参考了 WordPress 的架构和功能。</p>
            <p>安装程序将为您设置好数据库连接和基本配置，整个过程只需要几分钟。</p>
            <p>请确保您已经准备好了以下信息：</p>
            <ul>
                <li>数据库名称</li>
                <li>数据库用户名</li>
                <li>数据库密码</li>
                <li>数据库主机</li>
                <li>表前缀（如果您想在同一个数据库中运行多个 WebmanPress）</li>
            </ul>
            <p>准备好了吗？让我们开始吧！</p>
        </div>
        
        <p class="step" style="text-align: center;">
            <a href="?step=2" class="button">现在就开始！</a>
        </p>
    </div>
</body>
</html>
HTML;
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $html);
    }

    protected function showStep2($error = '', $data = [])
    {
        $errorHtml = $error ? '<div class="error">' . htmlspecialchars($error) . '</div>' : '';
        
        $dbname = $data['dbname'] ?? 'webmanpress';
        $uname = $data['uname'] ?? 'root';
        $pwd = $data['pwd'] ?? '';
        $dbhost = $data['dbhost'] ?? 'localhost';
        $prefix = $data['prefix'] ?? 'wp_';

        $html = <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress &rsaquo; 安装</title>
    <style>{$this->commonStyles}</style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <div class="logo-icon">W</div>
        </div>
        <h1>数据库设置</h1>
        
        <div class="steps">
            <div class="step-indicator completed">1</div>
            <div class="step-line completed"></div>
            <div class="step-indicator active">2</div>
            <div class="step-line"></div>
            <div class="step-indicator">3</div>
            <div class="step-line"></div>
            <div class="step-indicator">4</div>
            <div class="step-line"></div>
            <div class="step-indicator">5</div>
        </div>
        
        {$errorHtml}
        
        <p>请填写您的数据库连接信息。如果您不确定这些信息，请联系您的主机服务提供商。</p>
        
        <form method="post" action="?step=2">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="dbname">数据库名称</label></th>
                    <td>
                        <input name="dbname" type="text" id="dbname" size="25" value="{$dbname}" required>
                        <p class="description">您的数据库名称。</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="uname">用户名</label></th>
                    <td>
                        <input name="uname" type="text" id="uname" size="25" value="{$uname}" required>
                        <p class="description">您的数据库用户名。</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="pwd">密码</label></th>
                    <td>
                        <input name="pwd" type="password" id="pwd" size="25" value="{$pwd}">
                        <p class="description">您的数据库密码。</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="dbhost">数据库主机</label></th>
                    <td>
                        <input name="dbhost" type="text" id="dbhost" size="25" value="{$dbhost}" required>
                        <p class="description">通常是 localhost，不需要修改。</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="prefix">表前缀</label></th>
                    <td>
                        <input name="prefix" type="text" id="prefix" size="25" value="{$prefix}">
                        <p class="description">如果您想在同一个数据库中运行多个 WebmanPress，请修改此项。</p>
                    </td>
                </tr>
            </table>
            
            <p class="step" style="text-align: center; margin-top: 30px;">
                <a href="?step=1" class="button button-secondary" style="margin-right: 10px;">上一步</a>
                <input type="submit" name="submit" id="submit" class="button" value="提交">
            </p>
        </form>
    </div>
</body>
</html>
HTML;
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $html);
    }

    protected function handleStep2(Request $request)
    {
        $dbname = trim($request->post('dbname', ''));
        $uname = trim($request->post('uname', ''));
        $pwd = $request->post('pwd', '');
        $dbhost = trim($request->post('dbhost', 'localhost'));
        $prefix = trim($request->post('prefix', 'wp_'));

        $data = [
            'dbname' => $dbname,
            'uname' => $uname,
            'pwd' => $pwd,
            'dbhost' => $dbhost,
            'prefix' => $prefix
        ];

        // 验证必填字段
        if (empty($dbname)) {
            return $this->showStep2('请输入数据库名称', $data);
        }
        if (empty($uname)) {
            return $this->showStep2('请输入数据库用户名', $data);
        }

        try {
            // 1. 尝试连接到数据库服务器
            $dsn = "mysql:host=" . $dbhost . ";charset=utf8mb4";
            $pdo = new \PDO($dsn, $uname, $pwd, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
            ]);

            // 2. 检查数据库是否存在，不存在则创建
            $dbCheck = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '{$dbname}'");
            if (!$dbCheck->fetch()) {
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            }

            // 3. 选择数据库
            $pdo->exec("USE `{$dbname}`");

            // 4. 检查数据表是否已存在
            $existingTables = [];
            $requiredTables = ['users', 'usermeta', 'options', 'plugins', 'themes', 'posts', 'postmeta', 'terms', 'term_taxonomy', 'term_relationships', 'comments', 'commentmeta', 'media', 'nav_menus', 'widgets', 'roles', 'post_seo'];
            foreach ($requiredTables as $table) {
                $fullTableName = $prefix . $table;
                $check = $pdo->query("SHOW TABLES LIKE '{$fullTableName}'");
                if ($check->fetch()) {
                    $existingTables[] = $fullTableName;
                }
            }

            if (!empty($existingTables)) {
                return $this->showStep2('警告：数据库中已存在数据表：' . implode(', ', $existingTables) . '。请选择其他数据库或删除这些表。', $data);
            }

            // 5. 保存配置
            $config = [
                'dbname' => $dbname,
                'uname' => $uname,
                'pwd' => $pwd,
                'dbhost' => $dbhost,
                'prefix' => $prefix
            ];
            file_put_contents(base_path() . '/runtime/db_config.json', json_encode($config));

            return $this->showStep3();
        } catch (\PDOException $e) {
            return $this->showStep2('数据库连接失败：' . $e->getMessage(), $data);
        }
    }

    protected function showStep3()
    {
        $html = <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress &rsaquo; 安装</title>
    <style>{$this->commonStyles}</style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <div class="logo-icon">W</div>
        </div>
        <h1>数据库连接成功</h1>
        
        <div class="steps">
            <div class="step-indicator completed">1</div>
            <div class="step-line completed"></div>
            <div class="step-indicator completed">2</div>
            <div class="step-line completed"></div>
            <div class="step-indicator active">3</div>
            <div class="step-line"></div>
            <div class="step-indicator">4</div>
            <div class="step-line"></div>
            <div class="step-indicator">5</div>
        </div>
        
        <div class="success">
            <p><strong>太棒了！</strong> 数据库连接成功！</p>
            <p>我们已经成功连接到您的数据库，并准备安装必要的数据表。</p>
        </div>
        
        <p>现在我们可以继续进行下一步，设置您的网站信息和管理员账号。</p>
        
        <p class="step" style="text-align: center; margin-top: 30px;">
            <a href="?step=4" class="button">继续安装</a>
        </p>
    </div>
</body>
</html>
HTML;
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $html);
    }

    protected function showStep4($error = '', $data = [])
    {
        $errorHtml = $error ? '<div class="error">' . htmlspecialchars($error) . '</div>' : '';
        
        $weblog_title = $data['weblog_title'] ?? 'WebmanPress';
        $user_login = $data['user_login'] ?? 'admin';
        $admin_email = $data['admin_email'] ?? 'admin@example.com';

        $html = <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress &rsaquo; 安装</title>
    <style>{$this->commonStyles}</style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <div class="logo-icon">W</div>
        </div>
        <h1>网站信息设置</h1>
        
        <div class="steps">
            <div class="step-indicator completed">1</div>
            <div class="step-line completed"></div>
            <div class="step-indicator completed">2</div>
            <div class="step-line completed"></div>
            <div class="step-indicator completed">3</div>
            <div class="step-line completed"></div>
            <div class="step-indicator active">4</div>
            <div class="step-line"></div>
            <div class="step-indicator">5</div>
        </div>
        
        {$errorHtml}
        
        <p>请填写您的网站信息和管理员账号。这些信息可以稍后在后台进行修改。</p>
        
        <form method="post" action="?step=4">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="weblog_title">站点标题</label></th>
                    <td>
                        <input name="weblog_title" type="text" id="weblog_title" size="25" value="{$weblog_title}" required>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="user_login">用户名</label></th>
                    <td>
                        <input name="user_login" type="text" id="user_login" size="25" value="{$user_login}" required>
                        <p class="description">登录后台使用的用户名。</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="admin_email">您的电子邮件</label></th>
                    <td>
                        <input name="admin_email" type="email" id="admin_email" size="25" value="{$admin_email}" required>
                        <p class="description">接收通知的邮件地址。</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="admin_password">密码</label></th>
                    <td>
                        <input name="admin_password" type="password" id="admin_password" size="25" required>
                        <p class="description">至少6个字符，建议使用强密码。</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="admin_password_confirm">确认密码</label></th>
                    <td>
                        <input name="admin_password_confirm" type="password" id="admin_password_confirm" size="25" required>
                    </td>
                </tr>
            </table>
            
            <p class="step" style="text-align: center; margin-top: 30px;">
                <a href="?step=3" class="button button-secondary" style="margin-right: 10px;">上一步</a>
                <input type="submit" name="submit" id="submit" class="button" value="安装 WebmanPress">
            </p>
        </form>
    </div>
</body>
</html>
HTML;
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $html);
    }

    protected function handleStep4(Request $request)
    {
        $weblog_title = trim($request->post('weblog_title', ''));
        $user_login = trim($request->post('user_login', ''));
        $admin_email = trim($request->post('admin_email', ''));
        $admin_password = $request->post('admin_password', '');
        $admin_password_confirm = $request->post('admin_password_confirm', '');

        $data = [
            'weblog_title' => $weblog_title,
            'user_login' => $user_login,
            'admin_email' => $admin_email
        ];

        if (empty($weblog_title)) {
            return $this->showStep4('请输入站点标题', $data);
        }
        if (empty($user_login)) {
            return $this->showStep4('请输入用户名', $data);
        }
        if (empty($admin_email) || !filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
            return $this->showStep4('请输入有效的电子邮件地址', $data);
        }
        if (strlen($admin_password) < 6) {
            return $this->showStep4('密码至少需要6个字符', $data);
        }
        if ($admin_password !== $admin_password_confirm) {
            return $this->showStep4('两次输入的密码不一致', $data);
        }

        try {
            $config_path = base_path() . '/runtime/db_config.json';
            if (!file_exists($config_path)) {
                throw new \Exception('数据库配置文件不存在，请重新运行安装程序');
            }
            $config = json_decode(file_get_contents($config_path), true);

            $dsn = "mysql:host=" . $config['dbhost'] . ";dbname=" . $config['dbname'] . ";charset=utf8mb4";
            $pdo = new \PDO($dsn, $config['uname'], $config['pwd'], [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
            ]);

            $this->createTables($pdo, $config['prefix']);
            $this->insertDefaultData($pdo, $config['prefix'], $weblog_title, $user_login, $admin_email, $admin_password);
            $this->generateConfigFile($config);
            file_put_contents(base_path() . '/install.lock', date('Y-m-d H:i:s'));

            if (file_exists($config_path)) {
                unlink($config_path);
            }

            return $this->showStep5($user_login, $admin_email);
        } catch (\Exception $e) {
            return $this->showStep4('安装失败：' . $e->getMessage(), $data);
        }
    }

    protected function createTables($pdo, $prefix)
    {
        // Users table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}users` (
            `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `user_login` varchar(60) NOT NULL DEFAULT '',
            `user_pass` varchar(255) NOT NULL DEFAULT '',
            `user_nicename` varchar(50) NOT NULL DEFAULT '',
            `user_email` varchar(100) NOT NULL DEFAULT '',
            `user_url` varchar(100) NOT NULL DEFAULT '',
            `user_registered` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
            `user_activation_key` varchar(255) NOT NULL DEFAULT '',
            `user_status` int(11) NOT NULL DEFAULT '0',
            `display_name` varchar(250) NOT NULL DEFAULT '',
            PRIMARY KEY (`id`),
            KEY `user_login_key` (`user_login`),
            KEY `user_email_key` (`user_email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Usermeta table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}usermeta` (
            `umeta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `user_id` bigint(20) unsigned NOT NULL DEFAULT '0',
            `meta_key` varchar(255) DEFAULT NULL,
            `meta_value` longtext,
            PRIMARY KEY (`umeta_id`),
            KEY `user_id` (`user_id`),
            KEY `meta_key` (`meta_key`(191))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Options table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}options` (
            `option_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `option_name` varchar(191) NOT NULL DEFAULT '',
            `option_value` longtext NOT NULL,
            `autoload` varchar(20) NOT NULL DEFAULT 'yes',
            PRIMARY KEY (`option_id`),
            UNIQUE KEY `option_name` (`option_name`),
            KEY `autoload` (`autoload`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Plugins table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}plugins` (
            `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
            `name` varchar(200) NOT NULL DEFAULT '',
            `description` text,
            `version` varchar(20) NOT NULL DEFAULT '',
            `author` varchar(200) NOT NULL DEFAULT '',
            `author_url` varchar(200) NOT NULL DEFAULT '',
            `plugin_url` varchar(200) NOT NULL DEFAULT '',
            `status` tinyint(1) NOT NULL DEFAULT '0',
            `path` varchar(200) NOT NULL DEFAULT '',
            `config` text,
            `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `name` (`name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Themes table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}themes` (
            `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
            `name` varchar(200) NOT NULL DEFAULT '',
            `description` text,
            `version` varchar(20) NOT NULL DEFAULT '',
            `author` varchar(200) NOT NULL DEFAULT '',
            `author_url` varchar(200) NOT NULL DEFAULT '',
            `theme_url` varchar(200) NOT NULL DEFAULT '',
            `status` tinyint(1) NOT NULL DEFAULT '0',
            `path` varchar(200) NOT NULL DEFAULT '',
            `config` text,
            `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `name` (`name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Posts table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}posts` (
            `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `post_author` bigint(20) unsigned NOT NULL DEFAULT '0',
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
            `post_parent` bigint(20) unsigned NOT NULL DEFAULT '0',
            `guid` varchar(255) NOT NULL DEFAULT '',
            `menu_order` int(11) NOT NULL DEFAULT '0',
            `post_type` varchar(20) NOT NULL DEFAULT 'post',
            `post_mime_type` varchar(100) NOT NULL DEFAULT '',
            `comment_count` bigint(20) NOT NULL DEFAULT '0',
            PRIMARY KEY (`id`),
            KEY `post_name` (`post_name`),
            KEY `post_parent` (`post_parent`),
            KEY `type_status_date` (`post_type`,`post_status`,`post_date`,`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Postmeta table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}postmeta` (
            `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `post_id` bigint(20) unsigned NOT NULL DEFAULT '0',
            `meta_key` varchar(255) DEFAULT NULL,
            `meta_value` longtext,
            PRIMARY KEY (`meta_id`),
            KEY `post_id` (`post_id`),
            KEY `meta_key` (`meta_key`(191))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Terms table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}terms` (
            `term_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `name` varchar(200) NOT NULL DEFAULT '',
            `slug` varchar(200) NOT NULL DEFAULT '',
            `term_group` bigint(10) NOT NULL DEFAULT '0',
            PRIMARY KEY (`term_id`),
            KEY `slug` (`slug`(191)),
            KEY `name` (`name`(191))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Term taxonomy table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}term_taxonomy` (
            `term_taxonomy_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `term_id` bigint(20) unsigned NOT NULL DEFAULT '0',
            `taxonomy` varchar(32) NOT NULL DEFAULT '',
            `description` longtext NOT NULL,
            `parent` bigint(20) unsigned NOT NULL DEFAULT '0',
            `count` bigint(20) NOT NULL DEFAULT '0',
            PRIMARY KEY (`term_taxonomy_id`),
            UNIQUE KEY `term_id_taxonomy` (`term_id`,`taxonomy`),
            KEY `taxonomy` (`taxonomy`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Term relationships table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}term_relationships` (
            `object_id` bigint(20) unsigned NOT NULL DEFAULT '0',
            `term_taxonomy_id` bigint(20) unsigned NOT NULL DEFAULT '0',
            `term_order` int(11) NOT NULL DEFAULT '0',
            PRIMARY KEY (`object_id`,`term_taxonomy_id`),
            KEY `term_taxonomy_id` (`term_taxonomy_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Comments table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}comments` (
            `comment_ID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `comment_post_ID` bigint(20) unsigned NOT NULL DEFAULT '0',
            `comment_author` tinytext NOT NULL,
            `comment_author_email` varchar(100) NOT NULL DEFAULT '',
            `comment_author_url` varchar(200) NOT NULL DEFAULT '',
            `comment_author_IP` varchar(100) NOT NULL DEFAULT '',
            `comment_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
            `comment_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
            `comment_content` text NOT NULL,
            `comment_karma` int(11) NOT NULL DEFAULT '0',
            `comment_approved` varchar(20) NOT NULL DEFAULT '1',
            `comment_agent` varchar(255) NOT NULL DEFAULT '',
            `comment_type` varchar(20) NOT NULL DEFAULT '',
            `comment_parent` bigint(20) unsigned NOT NULL DEFAULT '0',
            `user_id` bigint(20) unsigned NOT NULL DEFAULT '0',
            PRIMARY KEY (`comment_ID`),
            KEY `comment_post_ID` (`comment_post_ID`),
            KEY `comment_approved_date_gmt` (`comment_approved`,`comment_date_gmt`),
            KEY `comment_date_gmt` (`comment_date_gmt`),
            KEY `comment_parent` (`comment_parent`),
            KEY `comment_author_email` (`comment_author_email`(10))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Commentmeta table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}commentmeta` (
            `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `comment_id` bigint(20) unsigned NOT NULL DEFAULT '0',
            `meta_key` varchar(255) DEFAULT NULL,
            `meta_value` longtext,
            PRIMARY KEY (`meta_id`),
            KEY `comment_id` (`comment_id`),
            KEY `meta_key` (`meta_key`(191))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Media table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}media` (
            `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `file_name` varchar(255) NOT NULL DEFAULT '',
            `file_path` varchar(500) NOT NULL DEFAULT '',
            `file_type` varchar(100) NOT NULL DEFAULT '',
            `file_size` bigint(20) NOT NULL DEFAULT '0',
            `mime_type` varchar(100) NOT NULL DEFAULT '',
            `title` varchar(255) NOT NULL DEFAULT '',
            `description` text,
            `alt_text` text,
            `caption` text,
            `upload_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `author_id` bigint(20) unsigned NOT NULL DEFAULT '0',
            `parent_id` bigint(20) unsigned NOT NULL DEFAULT '0',
            `width` int(11) NOT NULL DEFAULT '0',
            `height` int(11) NOT NULL DEFAULT '0',
            PRIMARY KEY (`id`),
            KEY `file_name` (`file_name`(191)),
            KEY `author_id` (`author_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Nav menus table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}nav_menus` (
            `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
            `name` varchar(200) NOT NULL DEFAULT '',
            `description` text,
            `theme_location` varchar(200) NOT NULL DEFAULT '',
            `items` text NOT NULL,
            `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `theme_location` (`theme_location`(191))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Widgets table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}widgets` (
            `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
            `widget_id` varchar(255) NOT NULL DEFAULT '',
            `name` varchar(200) NOT NULL DEFAULT '',
            `sidebar` varchar(200) NOT NULL DEFAULT '',
            `settings` text,
            `order` int(11) NOT NULL DEFAULT '0',
            PRIMARY KEY (`id`),
            KEY `widget_id` (`widget_id`(191)),
            KEY `sidebar` (`sidebar`(191))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Roles table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}roles` (
            `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
            `name` varchar(100) NOT NULL DEFAULT '',
            `capabilities` text NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `name` (`name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);

        // Post SEO table
        $sql = "CREATE TABLE IF NOT EXISTS `{$prefix}post_seo` (
            `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `post_id` bigint(20) unsigned NOT NULL DEFAULT '0',
            `meta_title` varchar(255) DEFAULT NULL,
            `meta_description` text,
            `meta_keywords` varchar(500) DEFAULT NULL,
            `og_title` varchar(255) DEFAULT NULL,
            `og_description` text,
            `og_image` varchar(500) DEFAULT NULL,
            `canonical_url` varchar(500) DEFAULT NULL,
            `robots_meta` varchar(50) DEFAULT 'index,follow',
            `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
            `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `post_id` (`post_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci";
        $pdo->exec($sql);
    }

    protected function insertDefaultData($pdo, $prefix, $weblog_title, $user_login, $admin_email, $admin_password)
    {
        $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
        $now = date('Y-m-d H:i:s');

        // Insert admin user
        $stmt = $pdo->prepare("INSERT INTO `{$prefix}users` (user_login, user_pass, user_nicename, user_email, user_registered, display_name) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_login, $hashed_password, $user_login, $admin_email, $now, $user_login]);
        $user_id = $pdo->lastInsertId();

        // Insert user meta
        $capabilities = 'a:1:{s:13:"administrator";b:1;}';
        $user_level = '10';
        $first_name = '';
        $last_name = '';
        
        $stmt = $pdo->prepare("INSERT INTO `{$prefix}usermeta` (user_id, meta_key, meta_value) VALUES (?, 'wp_capabilities', ?)");
        $stmt->execute([$user_id, $capabilities]);
        
        $stmt = $pdo->prepare("INSERT INTO `{$prefix}usermeta` (user_id, meta_key, meta_value) VALUES (?, 'wp_user_level', ?)");
        $stmt->execute([$user_id, $user_level]);
        
        $stmt = $pdo->prepare("INSERT INTO `{$prefix}usermeta` (user_id, meta_key, meta_value) VALUES (?, 'nickname', ?)");
        $stmt->execute([$user_id, $user_login]);
        
        $stmt = $pdo->prepare("INSERT INTO `{$prefix}usermeta` (user_id, meta_key, meta_value) VALUES (?, 'first_name', ?)");
        $stmt->execute([$user_id, $first_name]);
        
        $stmt = $pdo->prepare("INSERT INTO `{$prefix}usermeta` (user_id, meta_key, meta_value) VALUES (?, 'last_name', ?)");
        $stmt->execute([$user_id, $last_name]);

        // Insert options
        $options = [
            ['siteurl', 'http://localhost:8789'],
            ['home', 'http://localhost:8789'],
            ['blogname', $weblog_title],
            ['blogdescription', '一个基于Webman的内容管理系统'],
            ['users_can_register', '0'],
            ['admin_email', $admin_email],
            ['start_of_week', '1'],
            ['use_balanceTags', '0'],
            ['use_smilies', '1'],
            ['require_name_email', '1'],
            ['comments_notify', '1'],
            ['posts_per_rss', '10'],
            ['rss_use_excerpt', '0'],
            ['mailserver_url', 'mail.example.com'],
            ['mailserver_login', 'login@example.com'],
            ['mailserver_pass', 'password'],
            ['mailserver_port', '110'],
            ['default_category', '1'],
            ['default_comment_status', 'open'],
            ['default_ping_status', 'open'],
            ['default_pingback_flag', '1'],
            ['posts_per_page', '10'],
            ['date_format', 'Y年n月j日'],
            ['time_format', 'G:i'],
            ['links_updated_date_format', 'Y年n月j日 G:i'],
            ['comments_per_page', '50'],
            ['default_comments_page', 'newest'],
            ['comment_order', 'desc'],
            ['permalink_structure', '/%postname%/'],
            ['rewrite_rules', ''],
            ['hack_file', '0'],
            ['blog_charset', 'UTF-8'],
            ['moderation_notify', '1'],
            ['permalink_structure', '/%year%/%monthnum%/%postname%/'],
            ['template', 'default'],
            ['stylesheet', 'default'],
            ['comment_registration', '0'],
            ['html_type', 'text/html'],
            ['use_trackback', '0'],
            ['default_role', 'subscriber'],
            ['db_version', '49752'],
            ['uploads_use_yearmonth_folders', '1'],
            ['blog_public', '1'],
            ['default_link_category', '2'],
            ['show_on_front', 'posts'],
            ['tag_base', 'tag'],
            ['category_base', ''],
            ['active_plugins', '["seo-optimizer"]'],
        ];
        foreach ($options as $option) {
            $stmt = $pdo->prepare("INSERT INTO `{$prefix}options` (option_name, option_value, autoload) VALUES (?, ?, 'yes') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value)");
            $stmt->execute([$option[0], $option[1]]);
        }

        // Insert plugins
        $plugins = [
            ['SEO Optimizer', '搜索引擎优化插件，帮助您优化网站SEO。', '1.0.0', 'WebmanPress Team', '', '', 1, 'seo-optimizer/seo-optimizer.php', 'a:0:{}'],
            ['Hello Webman', '一个简单的问候插件，显示随机问候语。', '1.0.0', 'WebmanPress Team', '', '', 1, 'hello-webman/hello-webman.php', 'a:0:{}'],
            ['Akismet', '自动检测垃圾评论插件。', '1.0.0', 'WebmanPress Team', '', '', 0, 'akismet/akismet.php', 'a:0:{}'],
        ];
        foreach ($plugins as $plugin) {
            $stmt = $pdo->prepare("INSERT INTO `{$prefix}plugins` (name, description, version, author, author_url, plugin_url, status, path, config) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute($plugin);
        }

        // Insert themes
        $themes = [
            ['Default', 'WebmanPress 默认主题，简洁美观。', '1.0.0', 'WebmanPress Team', '', '', 1, 'default', 'a:0:{}'],
            ['Classic', '经典风格主题，类似WordPress。', '1.0.0', 'WebmanPress Team', '', '', 0, 'classic', 'a:0:{}'],
        ];
        foreach ($themes as $theme) {
            $stmt = $pdo->prepare("INSERT INTO `{$prefix}themes` (name, description, version, author, author_url, theme_url, status, path, config) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute($theme);
        }

        // Insert default category
        $stmt = $pdo->prepare("INSERT INTO `{$prefix}terms` (name, slug, term_group) VALUES (?, ?, 0)");
        $stmt->execute(['未分类', 'uncategorized']);
        $category_id = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO `{$prefix}term_taxonomy` (term_id, taxonomy, description, parent, count) VALUES (?, 'category', '', 0, 1)");
        $stmt->execute([$category_id]);
        $term_taxonomy_id = $pdo->lastInsertId();

        // Insert default post
        $post_content = "欢迎使用 WebmanPress！这是您的第一篇文章。编辑或删除它，然后开始创作吧！";
        $post_title = "世界，你好！";
        $post_excerpt = "";
        $post_name = "hello-world";
        $guid = "http://localhost:8789/?p=1";

        $sql = "INSERT INTO `{$prefix}posts` (
            post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, 
            post_status, comment_status, ping_status, post_password, post_name, to_ping, 
            pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, 
            guid, menu_order, post_type, post_mime_type, comment_count
        ) VALUES (
            $user_id, '$now', '$now', '$post_content', '$post_title', '$post_excerpt',
            'publish', 'open', 'open', '', '$post_name', '',
            '', '$now', '$now', '', 0,
            '$guid', 0, 'post', '', 0
        )";
        $pdo->exec($sql);
        $post_id = $pdo->lastInsertId();

        // Insert term relationship
        $stmt = $pdo->prepare("INSERT INTO `{$prefix}term_relationships` (object_id, term_taxonomy_id, term_order) VALUES (?, ?, 0)");
        $stmt->execute([$post_id, $term_taxonomy_id]);

        // Update term count
        $stmt = $pdo->prepare("UPDATE `{$prefix}term_taxonomy` SET count = 1 WHERE term_taxonomy_id = ?");
        $stmt->execute([$term_taxonomy_id]);

        // Insert default roles
        $roles = [
            ['administrator', 'a:2:{s:13:"administrator";b:1;s:10:"subscriber";b:1;}'],
            ['editor', 'a:1:{s:6:"editor";b:1;}'],
            ['author', 'a:1:{s:6:"author";b:1;}'],
            ['contributor', 'a:1:{s:11:"contributor";b:1;}'],
            ['subscriber', 'a:1:{s:10:"subscriber";b:1;}'],
        ];
        foreach ($roles as $role) {
            $stmt = $pdo->prepare("INSERT INTO `{$prefix}roles` (name, capabilities) VALUES (?, ?)");
            $stmt->execute($role);
        }

        // Update wp_user_roles option
        $wp_user_roles = serialize([
            'administrator' => [
                'name' => '管理员',
                'capabilities' => ['switch_themes' => true, 'edit_themes' => true, 'activate_plugins' => true, 'edit_plugins' => true, 'edit_users' => true, 'edit_files' => true, 'manage_options' => true, 'moderate_comments' => true, 'manage_categories' => true, 'manage_links' => true, 'upload_files' => true, 'import' => true, 'unfiltered_html' => true, 'edit_posts' => true, 'edit_others_posts' => true, 'edit_published_posts' => true, 'publish_posts' => true, 'edit_pages' => true, 'read' => true, 'level_10' => true, 'level_9' => true, 'level_8' => true, 'level_7' => true, 'level_6' => true, 'level_5' => true, 'level_4' => true, 'level_3' => true, 'level_2' => true, 'level_1' => true, 'level_0' => true, 'edit_others_pages' => true, 'edit_published_pages' => true, 'publish_pages' => true, 'delete_pages' => true, 'delete_others_pages' => true, 'delete_published_pages' => true, 'delete_posts' => true, 'delete_others_posts' => true, 'delete_published_posts' => true, 'delete_private_posts' => true, 'edit_private_posts' => true, 'read_private_posts' => true, 'delete_private_pages' => true, 'edit_private_pages' => true, 'read_private_pages' => true]
            ],
            'editor' => ['name' => '编辑', 'capabilities' => ['moderate_comments' => true, 'manage_categories' => true, 'manage_links' => true, 'upload_files' => true, 'unfiltered_html' => true, 'edit_posts' => true, 'edit_others_posts' => true, 'edit_published_posts' => true, 'publish_posts' => true, 'edit_pages' => true, 'read' => true, 'level_7' => true, 'level_6' => true, 'level_5' => true, 'level_4' => true, 'level_3' => true, 'level_2' => true, 'level_1' => true, 'level_0' => true, 'edit_others_pages' => true, 'edit_published_pages' => true, 'publish_pages' => true, 'delete_pages' => true, 'delete_others_pages' => true, 'delete_published_pages' => true, 'delete_posts' => true, 'delete_others_posts' => true, 'delete_published_posts' => true, 'delete_private_posts' => true, 'edit_private_posts' => true, 'read_private_posts' => true, 'delete_private_pages' => true, 'edit_private_pages' => true, 'read_private_pages' => true]],
            'author' => ['name' => '作者', 'capabilities' => ['upload_files' => true, 'edit_posts' => true, 'edit_published_posts' => true, 'publish_posts' => true, 'read' => true, 'level_2' => true, 'level_1' => true, 'level_0' => true, 'delete_posts' => true, 'delete_published_posts' => true]],
            'contributor' => ['name' => '投稿者', 'capabilities' => ['edit_posts' => true, 'read' => true, 'level_1' => true, 'level_0' => true, 'delete_posts' => true]],
            'subscriber' => ['name' => '订阅者', 'capabilities' => ['read' => true, 'level_0' => true]]
        ]);
        $stmt = $pdo->prepare("INSERT INTO `{$prefix}options` (option_name, option_value, autoload) VALUES ('wp_user_roles', ?, 'yes') ON DUPLICATE KEY UPDATE option_value = VALUES(option_value)");
        $stmt->execute([$wp_user_roles]);
    }

    protected function generateConfigFile($config)
    {
        // 解析dbhost获取host和port
        $db_host = $config['dbhost'];
        $db_port = '3306';
        
        if (strpos($db_host, ':') !== false) {
            list($db_host, $db_port) = explode(':', $db_host, 2);
        }

        // 写入符合webman/database包格式的database.php配置文件
        $config_content = "<?php\nreturn  [\n    'default' => 'mysql',\n    'connections' => [\n        'mysql' => [\n            'driver'      => 'mysql',\n            'host'        => '" . $db_host . "',\n            'port'        => '" . $db_port . "',\n            'database'    => '" . $config['dbname'] . "',\n            'username'    => '" . $config['uname'] . "',\n            'password'    => '" . addslashes($config['pwd']) . "',\n            'charset'     => 'utf8mb4',\n            'collation'   => 'utf8mb4_general_ci',\n            'prefix'      => '" . $config['prefix'] . "',\n            'strict'      => true,\n            'engine'      => null,\n            'options'   => [\n                PDO::ATTR_EMULATE_PREPARES => false,\n            ],\n        ],\n    ],\n];";
        file_put_contents(base_path() . '/config/database.php', $config_content);

        // 读取.env文件
        $env_path = base_path() . '/.env';
        $env_content = file_exists($env_path) ? file_get_contents($env_path) : '';

        // 更新数据库配置
        $env_content = preg_replace('/DB_HOST=.*/', 'DB_HOST=' . $db_host, $env_content);
        $env_content = preg_replace('/DB_PORT=.*/', 'DB_PORT=' . $db_port, $env_content);
        $env_content = preg_replace('/DB_DATABASE=.*/', 'DB_DATABASE=' . $config['dbname'], $env_content);
        $env_content = preg_replace('/DB_USERNAME=.*/', 'DB_USERNAME=' . $config['uname'], $env_content);
        $env_content = preg_replace('/DB_PASSWORD=.*/', 'DB_PASSWORD=' . $config['pwd'], $env_content);

        // 如果.env文件中没有这些配置，添加它们
        if (strpos($env_content, 'DB_HOST=') === false) {
            $env_content = "# 数据库配置\nDB_HOST=" . $db_host . "\nDB_PORT=" . $db_port . "\nDB_DATABASE=" . $config['dbname'] . "\nDB_USERNAME=" . $config['uname'] . "\nDB_PASSWORD=" . $config['pwd'] . "\n\n" . $env_content;
        }

        file_put_contents($env_path, $env_content);
    }

    protected function showStep5($username, $email)
    {
        $html = <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebmanPress &rsaquo; 安装</title>
    <style>{$this->commonStyles}</style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <div class="logo-icon">W</div>
        </div>
        <h1>安装成功！</h1>
        
        <div class="steps">
            <div class="step-indicator completed">1</div>
            <div class="step-line completed"></div>
            <div class="step-indicator completed">2</div>
            <div class="step-line completed"></div>
            <div class="step-indicator completed">3</div>
            <div class="step-line completed"></div>
            <div class="step-indicator completed">4</div>
            <div class="step-line completed"></div>
            <div class="step-indicator active">5</div>
        </div>
        
        <div class="success">
            <p><strong>恭喜！</strong> WebmanPress 已成功安装！</p>
        </div>
        
        <div class="login-info">
            <p><strong>用户名：</strong> {$username}</p>
            <p><strong>邮箱：</strong> {$email}</p>
        </div>
        
        <p class="step" style="text-align: center; margin-top: 30px;">
            <a href="index.php" class="button" style="margin-right: 10px;">访问网站</a>
            <a href="admin/index.php" class="button" style="background: #135e96;">登录后台</a>
        </p>
    </div>
</body>
</html>
HTML;
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $html);
    }
}
