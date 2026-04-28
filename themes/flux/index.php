<?php
// 加载Theme类
require_once dirname(dirname(__DIR__)) . '/app/common/lib/Theme.php';
use app\common\lib\Theme;

// 加载公共函数（包含getPostUrl等辅助函数）
require_once dirname(dirname(__DIR__)) . '/app/common/lib/functions.php';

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

// 获取主题自定义设置
$siteTitle = getCustomize('site_title', 'Flux');
$siteDescription = getCustomize('site_description', '一个专注于内容与美学的现代化博客平台');
$footerText = getCustomize('footer_text', '&copy; ' . date('Y') . ' Flux. 保留所有权利。');

$posts = [];
try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if (!$mysqli->connect_error) {
        $sql = "SELECT ID, post_title, post_content, post_date, post_excerpt FROM wp_posts WHERE post_status = 'publish' AND post_type = 'post' ORDER BY post_date DESC LIMIT 10";
        $result = $mysqli->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $posts[] = $row;
            }
            $result->free();
        }
        $mysqli->close();
    }
} catch (Exception $e) {
    $posts = [];
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($siteTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($siteDescription); ?>">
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
            --color-accent-dark: #e63939;
            --color-border: #e0e0e0;
            --color-card: #ffffff;
            --font-display: 'Playfair Display', Georgia, serif;
            --font-body: 'Inter', -apple-system, sans-serif;
            --spacing-unit: 8px;
            --transition-fast: 0.15s ease;
            --transition-normal: 0.3s ease;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg: 0 12px 40px rgba(0,0,0,0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        ::selection {
            background: var(--color-accent);
            color: white;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-body);
            background: var(--color-bg);
            color: var(--color-text);
            line-height: 1.7;
            overflow-x: hidden;
        }

        /* 导航栏 */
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
            transition: all var(--transition-normal);
            background: transparent;
        }

        .nav.scrolled {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-sm);
            padding: 15px 40px;
        }

        .nav-logo {
            font-family: var(--font-display);
            font-size: 28px;
            font-weight: 600;
            color: var(--color-text);
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-logo span {
            color: var(--color-accent);
        }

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
            text-transform: uppercase;
            position: relative;
            transition: color var(--transition-fast);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-accent);
            transition: width var(--transition-normal);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: var(--color-accent);
        }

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

        /* 英雄区域 */
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 120px 40px 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 70%, rgba(255,77,77,0.03) 0%, transparent 50%),
                        radial-gradient(circle at 70% 30%, rgba(255,77,77,0.05) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(2%, 2%) rotate(1deg); }
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
        }

        .hero-subtitle {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--color-accent);
            margin-bottom: 24px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards 0.2s;
        }

        .hero-title {
            font-family: var(--font-display);
            font-size: clamp(48px, 10vw, 96px);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -2px;
            margin-bottom: 24px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards 0.4s;
        }

        .hero-title .highlight {
            color: var(--color-accent);
            position: relative;
        }

        .hero-desc {
            font-size: 18px;
            color: var(--color-text-light);
            max-width: 500px;
            margin: 0 auto 40px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards 0.6s;
        }

        .hero-cta {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards 0.8s;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 16px 32px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 50px;
            transition: all var(--transition-normal);
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: var(--color-accent);
            color: white;
            box-shadow: 0 4px 20px rgba(255,77,77,0.3);
        }

        .btn-primary:hover {
            background: var(--color-accent-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(255,77,77,0.4);
        }

        .btn-secondary {
            background: transparent;
            color: var(--color-text);
            border: 2px solid var(--color-border);
        }

        .btn-secondary:hover {
            border-color: var(--color-text);
            transform: translateY(-3px);
        }

        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: var(--color-text-light);
            font-size: 12px;
            letter-spacing: 2px;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(10px); }
        }

        /* 博客列表区域 */
        .blog-section {
            padding: 100px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 60px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--color-border);
        }

        .section-title {
            font-family: var(--font-display);
            font-size: 42px;
            font-weight: 600;
            letter-spacing: -1px;
        }

        .section-count {
            font-size: 14px;
            color: var(--color-text-light);
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 40px;
        }

        .post-card {
            background: var(--color-card);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all var(--transition-normal);
            cursor: pointer;
            opacity: 0;
            transform: translateY(30px);
        }

        .post-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .post-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .post-image {
            height: 220px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .post-image::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 50%, rgba(0,0,0,0.1));
        }

        .post-date-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: var(--color-text);
            box-shadow: var(--shadow-md);
        }

        .post-content {
            padding: 28px;
        }

        .post-category {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--color-accent);
            margin-bottom: 12px;
        }

        .post-title {
            font-family: var(--font-display);
            font-size: 24px;
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 12px;
            color: var(--color-text);
        }

        .post-title a {
            color: inherit;
            text-decoration: none;
            transition: color var(--transition-fast);
        }

        .post-title a:hover {
            color: var(--color-accent);
        }

        .post-excerpt {
            font-size: 15px;
            color: var(--color-text-light);
            line-height: 1.7;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .post-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 13px;
            color: var(--color-text-light);
        }

        .post-meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .post-meta-item i {
            font-size: 12px;
        }

        .read-more {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--color-accent);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: gap var(--transition-fast);
        }

        .read-more:hover {
            gap: 12px;
        }

        /* 无文章状态 */
        .no-posts {
            text-align: center;
            padding: 80px 40px;
            background: var(--color-card);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
        }

        .no-posts-icon {
            font-size: 64px;
            color: var(--color-border);
            margin-bottom: 24px;
        }

        .no-posts h3 {
            font-family: var(--font-display);
            font-size: 28px;
            margin-bottom: 12px;
        }

        .no-posts p {
            color: var(--color-text-light);
            margin-bottom: 24px;
        }

        /* 页脚 */
        .footer {
            background: var(--color-text);
            color: white;
            padding: 80px 40px 40px;
            margin-top: 100px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 60px;
        }

        .footer-brand h3 {
            font-family: var(--font-display);
            font-size: 32px;
            margin-bottom: 16px;
        }

        .footer-brand h3 span {
            color: var(--color-accent);
        }

        .footer-brand p {
            color: rgba(255,255,255,0.6);
            font-size: 15px;
            line-height: 1.7;
        }

        .footer-links h4 {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 24px;
            color: rgba(255,255,255,0.4);
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 14px;
            transition: color var(--transition-fast);
        }

        .footer-links a:hover {
            color: var(--color-accent);
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 60px auto 0;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            color: rgba(255,255,255,0.4);
        }

        .footer-social {
            display: flex;
            gap: 16px;
        }

        .footer-social a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all var(--transition-fast);
        }

        .footer-social a:hover {
            background: var(--color-accent);
            transform: translateY(-3px);
        }

        /* 响应式设计 */
        @media (max-width: 768px) {
            .nav {
                padding: 15px 20px;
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

            .menu-toggle {
                display: flex;
            }

            .hero {
                padding: 100px 20px 60px;
            }

            .hero-title {
                font-size: 40px;
                letter-spacing: -1px;
            }

            .blog-section {
                padding: 60px 20px;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .posts-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
        }

        /* 滚动动画 */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <nav class="nav" id="mainNav">
        <a href="/" class="nav-logo"><?php echo htmlspecialchars($siteTitle); ?><span>.</span></a>
        <ul class="nav-links" id="navLinks">
            <li><a href="/">首页</a></li>
            <li><a href="/archive">文章</a></li>
            <li><a href="/about">关于</a></li>
            <li><a href="/contact">联系</a></li>
        </ul>
        <div class="menu-toggle" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <p class="hero-subtitle">现代化博客体验</p>
            <h1 class="hero-title"><?php echo htmlspecialchars($siteTitle); ?><br>讲述你的<span class="highlight">故事</span></h1>
            <p class="hero-desc"><?php echo htmlspecialchars($siteDescription); ?></p>
            <div class="hero-cta">
                <a href="/admin/login.html" class="btn btn-primary">
                    <i class="fa fa-rocket"></i> 开始写作
                </a>
                <a href="#posts" class="btn btn-secondary">
                    <i class="fa fa-book"></i> 浏览文章
                </a>
            </div>
        </div>
        <div class="scroll-indicator">
            <span>向下滚动</span>
            <i class="fa fa-chevron-down"></i>
        </div>
    </section>

    <section class="blog-section" id="posts">
        <div class="section-header">
            <h2 class="section-title">最新文章</h2>
            <span class="section-count"><?php echo count($posts); ?> 篇文章</span>
        </div>

        <?php if (empty($posts)): ?>
        <div class="no-posts">
            <div class="no-posts-icon">
                <i class="fa fa-pencil-square-o"></i>
            </div>
            <h3>还没有文章</h3>
            <p>开始你的创作之旅，分享你的想法和故事。</p>
            <a href="/admin/post-new.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> 发布文章
            </a>
        </div>
        <?php else: ?>
        <div class="posts-grid">
            <?php foreach ($posts as $index => $post): ?>
            <article class="post-card animate-on-scroll" style="transition-delay: <?php echo $index * 0.1; ?>s;">
                <div class="post-image">
                    <span class="post-date-badge"><?php echo date('m.d', strtotime($post['post_date'])); ?></span>
                </div>
                <div class="post-content">
                    <div class="post-category">生活方式</div>
                    <h3 class="post-title">
                        <a href="<?php echo getPostUrl($post['ID']); ?>"><?php echo htmlspecialchars($post['post_title']); ?></a>
                    </h3>
                    <p class="post-excerpt">
                        <?php 
                        $excerpt = strip_tags($post['post_content']);
                        if (mb_strlen($excerpt) > 150) {
                            $excerpt = mb_substr($excerpt, 0, 150) . '...';
                        }
                        echo htmlspecialchars($excerpt);
                        ?>
                    </p>
                    <div class="post-meta">
                        <span class="post-meta-item">
                            <i class="fa fa-calendar"></i>
                            <?php echo date('Y年m月d日', strtotime($post['post_date'])); ?>
                        </span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <h3><?php echo htmlspecialchars($siteTitle); ?><span>.</span></h3>
                <p><?php echo htmlspecialchars($siteDescription); ?></p>
            </div>
            <div class="footer-links">
                <h4>导航</h4>
                <ul>
                    <li><a href="/">首页</a></li>
                    <li><a href="/archive">文章</a></li>
                    <li><a href="/about">关于</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>管理</h4>
                <ul>
                    <li><a href="/admin/login.html">登录</a></li>
                    <li><a href="/admin">后台</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span><?php echo $footerText; ?></span>
            <div class="footer-social">
                <a href="#"><i class="fa fa-github"></i></a>
                <a href="#"><i class="fa fa-twitter"></i></a>
                <a href="#"><i class="fa fa-envelope"></i></a>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // 导航栏滚动效果
            $(window).scroll(function() {
                if ($(this).scrollTop() > 50) {
                    $('#mainNav').addClass('scrolled');
                } else {
                    $('#mainNav').removeClass('scrolled');
                }
            });

            // 移动端菜单切换
            $('#menuToggle').click(function() {
                $('#navLinks').toggleClass('active');
            });

            // 滚动动画
            var observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        $(entry.target).addClass('visible');
                    }
                });
            }, observerOptions);

            $('.animate-on-scroll, .post-card').each(function() {
                observer.observe(this);
            });

            // 文章卡片点击跳转
            $('.post-card').click(function() {
                var link = $(this).find('.post-title a').attr('href');
                if (link) {
                    window.location.href = link;
                }
            });
        });
    </script>
</body>
</html>
