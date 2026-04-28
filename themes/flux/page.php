<?php
$pageId = isset($_GET['id']) ? intval($_GET['id']) : 0;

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

$page = null;
try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if (!$mysqli->connect_error) {
        $sql = "SELECT * FROM wp_posts WHERE ID = ? AND post_status = 'publish' AND post_type = 'page'";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $page = $result->fetch_assoc();
        }
        $stmt->close();
        $mysqli->close();
    }
} catch (Exception $e) {
    $page = null;
}

if (!$page) {
    header('Location: /');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page['post_title']); ?> - Flux</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <style>
        :root {
            --color-bg: #fafafa;
            --color-text: #1a1a1a;
            --color-text-light: #666666;
            --color-accent: #ff4d4d;
            --color-border: #e0e0e0;
            --color-card: #ffffff;
            --font-display: 'Playfair Display', Georgia, serif;
            --font-body: 'Inter', -apple-system, sans-serif;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --transition-fast: 0.2s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        ::selection { background: var(--color-accent); color: white; }

        body {
            font-family: var(--font-body);
            background: var(--color-bg);
            color: var(--color-text);
            line-height: 1.7;
        }

        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-sm);
        }

        .nav-logo {
            font-family: var(--font-display);
            font-size: 28px;
            font-weight: 600;
            color: var(--color-text);
            text-decoration: none;
        }

        .nav-logo span { color: var(--color-accent); }

        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-links a {
            color: var(--color-text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: color 0.15s ease;
        }

        .nav-links a:hover { color: var(--color-accent); }
        
        /* 移动端菜单按钮 */
        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 6px;
            cursor: pointer;
            padding: 10px;
        }

        .menu-toggle span {
            width: 25px;
            height: 2px;
            background: var(--color-text);
            transition: all var(--transition-fast);
        }
        
        /* 移动端响应式导航 */
        @media (max-width: 768px) {
            .nav {
                padding: 15px 20px;
                position: relative;
            }
            
            .menu-toggle {
                display: flex;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                flex-direction: column;
                padding: 20px;
                gap: 20px;
                box-shadow: var(--shadow-md);
            }

            .nav-links.active {
                display: flex;
            }
            
            .page {
                padding: 120px 20px 60px;
            }
        }
    </style>
</head>
<body>
    <nav class="nav" id="mainNav">
        <a href="/" class="nav-logo">Flux<span>.</span></a>
        <ul class="nav-links" id="navLinks">
            <li><a href="/">首页</a></li>
            <li><a href="/archive">文章</a></li>
            <li><a href="/about">关于</a></li>
        </ul>
        <div class="menu-toggle" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>

    <div class="page">
        <header class="page-header">
            <h1 class="page-title"><?php echo htmlspecialchars($page['post_title']); ?></h1>
        </header>
        <div class="page-content">
            <?php echo nl2br(htmlspecialchars($page['post_content'])); ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Flux. 保留所有权利。</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#menuToggle').click(function() {
                $('#navLinks').toggleClass('active');
            });
        });
    </script>
</body>
</html>
