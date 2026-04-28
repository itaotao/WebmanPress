<?php
// 引入Hook系统
require_once __DIR__ . '/../../app/common/hook.php';

$postId = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;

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

$post = null;
$relatedPosts = [];
try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_error) {
        throw new Exception('数据库连接失败: ' . $mysqli->connect_error);
    }
    
    // 获取文章详情
    $sql = "SELECT * FROM wp_posts WHERE ID = ? AND post_status = 'publish' AND post_type = 'post'";
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('SQL语句准备失败: ' . $mysqli->error);
    }
    
    if (!$stmt->bind_param('i', $postId)) {
        throw new Exception('参数绑定失败: ' . $stmt->error);
    }
    
    if (!$stmt->execute()) {
        throw new Exception('SQL执行失败: ' . $stmt->error);
    }
    
    $result = $stmt->get_result();
    if (!$result) {
        throw new Exception('获取结果集失败: ' . $stmt->error);
    }
    
    if ($result->num_rows > 0) {
        $post = $result->fetch_assoc();
    }
    $stmt->close();

    // 获取相关文章
    if ($post) {
        $sql = "SELECT ID, post_title, post_date FROM wp_posts WHERE post_status = 'publish' AND post_type = 'post' AND ID != ? ORDER BY post_date DESC LIMIT 3";
        $stmt = $mysqli->prepare($sql);
        if ($stmt) {
            if ($stmt->bind_param('i', $postId) && $stmt->execute()) {
                $result = $stmt->get_result();
                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        $relatedPosts[] = $row;
                    }
                }
            }
            $stmt->close();
        }
    }
    $mysqli->close();
} catch (Exception $e) {
    $post = null;
    // 记录错误但不抛出，避免服务器崩溃
    error_log('Flux single post error: ' . $e->getMessage());
}

// 如果文章不存在，设置标志
$notFound = !$post;
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post ? htmlspecialchars($post['post_title']) . ' - Flux' : '文章不存在 - Flux'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <?php 
    // 触发 wp_head 钩子，允许插件在头部添加内容
    \app\common\Hook::do_action('wp_head');
    ?>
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
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg: 0 12px 40px rgba(0,0,0,0.12);
            --transition-fast: 0.15s ease;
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
            transition: color 0.15s ease;
        }

        .nav-links a:hover {
            color: var(--color-accent);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--color-text-light);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.15s ease;
        }

        .back-link:hover {
            color: var(--color-accent);
        }

        .article {
            max-width: 800px;
            margin: 0 auto;
            padding: 140px 40px 80px;
        }

        .article-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .article-category {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--color-accent);
            margin-bottom: 20px;
        }

        .article-title {
            font-family: var(--font-display);
            font-size: clamp(36px, 6vw, 56px);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -1px;
            margin-bottom: 24px;
        }

        .article-meta {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 24px;
            color: var(--color-text-light);
            font-size: 14px;
        }

        .article-meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .article-cover {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            margin-bottom: 60px;
            position: relative;
            overflow: hidden;
        }

        .article-cover::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 50%, rgba(0,0,0,0.2));
        }

        .article-content {
            font-size: 18px;
            line-height: 1.9;
        }

        .article-content p {
            margin-bottom: 24px;
        }

        .article-content h2 {
            font-family: var(--font-display);
            font-size: 32px;
            font-weight: 600;
            margin: 48px 0 24px;
        }

        .article-content blockquote {
            border-left: 4px solid var(--color-accent);
            padding-left: 24px;
            margin: 32px 0;
            font-style: italic;
            color: var(--color-text-light);
        }

        .article-tags {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 60px;
            padding-top: 40px;
            border-top: 1px solid var(--color-border);
        }

        .article-tag {
            display: inline-block;
            padding: 8px 16px;
            background: var(--color-bg);
            border-radius: 20px;
            font-size: 13px;
            color: var(--color-text-light);
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .article-tag:hover {
            background: var(--color-accent);
            color: white;
        }

        .related-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 40px;
            border-top: 1px solid var(--color-border);
        }

        .related-title {
            font-family: var(--font-display);
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 40px;
            text-align: center;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .related-card {
            background: var(--color-card);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .related-card-image {
            height: 160px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .related-card-content {
            padding: 20px;
        }

        .related-card-title {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--color-text);
        }

        .related-card-title a {
            color: inherit;
            text-decoration: none;
        }

        .related-card-date {
            font-size: 13px;
            color: var(--color-text-light);
        }

        .footer {
            background: var(--color-text);
            color: white;
            text-align: center;
            padding: 40px;
        }

        .footer p {
            font-size: 14px;
            color: rgba(255,255,255,0.6);
        }

        .not-found {
            max-width: 800px;
            margin: 0 auto;
            padding: 140px 40px 80px;
            text-align: center;
        }

        .not-found h1 {
            font-family: var(--font-display);
            font-size: clamp(48px, 10vw, 80px);
            font-weight: 700;
            color: var(--color-accent);
            margin-bottom: 24px;
        }

        .not-found p {
            font-size: 18px;
            color: var(--color-text-light);
            margin-bottom: 40px;
        }

        /* 评论区样式 */
        .comments-section {
            max-width: 800px;
            margin: 60px auto 0;
            padding: 40px;
            background: var(--color-card);
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
        }

        .comments-title {
            font-family: var(--font-display);
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 30px;
            text-align: center;
        }

        .comment-list {
            list-style: none;
            margin-bottom: 40px;
        }

        .comment-item {
            padding: 24px;
            margin-bottom: 20px;
            background: var(--color-bg);
            border-radius: 12px;
            border-left: 4px solid var(--color-accent);
            transition: all var(--transition-fast);
        }

        .comment-item:hover {
            box-shadow: var(--shadow-md);
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .comment-author-name {
            font-weight: 600;
            font-size: 15px;
            color: var(--color-text);
        }

        .comment-date {
            color: var(--color-text-light);
            font-size: 13px;
        }

        .comment-body {
            color: var(--color-text);
            line-height: 1.7;
            font-size: 15px;
        }

        .no-comments {
            text-align: center;
            color: var(--color-text-light);
            padding: 40px 20px;
            font-style: italic;
        }

        .comment-form {
            margin-top: 40px;
            padding-top: 40px;
            border-top: 1px solid var(--color-border);
        }

        .comment-form-title {
            font-family: var(--font-display);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 24px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--color-text);
            font-weight: 500;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            font-size: 15px;
            font-family: var(--font-body);
            background: var(--color-bg);
            color: var(--color-text);
            transition: all var(--transition-fast);
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--color-accent);
            background: white;
        }

        .form-group textarea {
            min-height: 140px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--color-accent);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .btn-submit:hover {
            background: var(--color-accent-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .alert {
            padding: 16px;
            margin-bottom: 24px;
            border-radius: 8px;
            display: none;
            font-size: 14px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* 评论列表样式 */
        .comment-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .comment-item {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }
        
        .comment-item:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            transform: translateY(-3px);
            border-color: rgba(255, 77, 77, 0.2);
        }
        
        .comment-header {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
        }
        
        .comment-author-name {
            font-weight: 700;
            color: var(--color-text);
            font-size: 1.05rem;
        }
        
        .comment-date {
            color: var(--color-text-light);
            font-size: 0.85rem;
            margin-left: auto;
        }
        
        .comment-body {
            color: var(--color-text);
            line-height: 1.8;
            font-size: 0.98rem;
        }
        
        /* 评论嵌套样式 */
        .comment-children {
            margin-left: 3rem;
            margin-top: 1rem;
            padding-left: 1.5rem;
            border-left: 3px solid rgba(255, 77, 77, 0.2);
            list-style: none;
        }
        
        .comment-children .comment-item {
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: none;
        }
        
        .comment-children .comment-item:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            border-color: rgba(255, 77, 77, 0.15);
        }
        
        .comment-actions {
            margin-top: 1rem;
            padding-top: 0.8rem;
            border-top: 1px dashed rgba(0, 0, 0, 0.08);
        }
        
        .reply-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--color-accent);
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: rgba(255, 77, 77, 0.08);
            transition: all 0.2s ease;
        }
        
        .reply-link:hover {
            background: var(--color-accent);
            color: white;
            text-decoration: none;
            transform: translateY(-1px);
        }
        
        /* 回复提示 */
        .reply-to {
            background: linear-gradient(135deg, rgba(255, 77, 77, 0.12) 0%, rgba(255, 123, 123, 0.08) 100%);
            padding: 0.85rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.25rem;
            font-size: 0.92rem;
            color: var(--color-accent);
            border: 1px solid rgba(255, 77, 77, 0.2);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .reply-to .cancel-reply {
            color: #888;
            cursor: pointer;
            padding: 0.4rem 0.9rem;
            border-radius: 6px;
            transition: all 0.2s ease;
            font-weight: 500;
        }
        
        .cancel-reply:hover {
            color: #dc2626;
            background: rgba(220, 38, 38, 0.1);
            text-decoration: none;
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
        
        /* 移动端响应式导航 */
        @media (max-width: 768px) {
            .nav {
                padding: 15px 20px;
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

            .article,
            .not-found {
                padding: 120px 20px 60px;
            }

            .article-cover {
                height: 250px;
                border-radius: 12px;
            }

            .article-meta {
                flex-wrap: wrap;
                gap: 12px;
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

    <?php if ($post): ?>
    <article class="article">
        <header class="article-header">
            <span class="article-category">生活方式</span>
            <h1 class="article-title"><?php echo htmlspecialchars($post['post_title']); ?></h1>
            <div class="article-meta">
                <span class="article-meta-item">
                    <i class="fa fa-calendar"></i>
                    <?php echo date('Y年m月d日', strtotime($post['post_date'])); ?>
                </span>
                <span class="article-meta-item">
                    <i class="fa fa-user"></i>
                    管理员
                </span>
            </div>
        </header>

        <div class="article-cover"></div>

        <div class="article-content">
            <?php 
            // 应用 the_content 过滤器，允许插件修改内容
            $content = nl2br(htmlspecialchars($post['post_content']));
            $content = \app\common\Hook::apply_filters('the_content', $content);
            echo $content;
            ?>
        </div>

        <div class="article-tags">
            <a href="#" class="article-tag">WebmanPress</a>
            <a href="#" class="article-tag">博客</a>
            <a href="#" class="article-tag">主题</a>
        </div>

        <?php
        // 检查是否允许评论
        $commentsOpen = true;
        try {
            $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
            if (!$mysqli->connect_error) {
                $statusResult = $mysqli->query("SELECT option_value FROM wp_options WHERE option_name = 'default_comment_status'");
                if ($statusResult && $statusResult->num_rows > 0) {
                    $statusRow = $statusResult->fetch_assoc();
                    $commentsOpen = ($statusRow['option_value'] === 'open');
                }
                $mysqli->close();
            }
        } catch (Exception $e) {
            error_log('Check comment status error: ' . $e->getMessage());
        }
        ?>
        
        <?php if ($commentsOpen): ?>
        <!-- 评论区 -->
        <section class="comments-section" id="comments">
            <h2 class="comments-title">评论</h2>
            
            <!-- 显示提示信息 -->
            <div id="commentAlert" class="alert"></div>
            
            <?php
            // 获取该文章的评论
            $comments = [];
            $threadCommentsEnabled = true; // 默认真
            $commentsDepth = 5; // 默认深度
            try {
                $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
                if (!$mysqli->connect_error) {
                    // 读取评论相关设置
                    $threadCommentsResult = $mysqli->query("SELECT option_value FROM wp_options WHERE option_name = 'thread_comments'");
                    if ($threadCommentsResult && $threadCommentsResult->num_rows > 0) {
                        $row = $threadCommentsResult->fetch_assoc();
                        $threadCommentsEnabled = ($row['option_value'] === '1');
                    }
                    
                    $depthResult = $mysqli->query("SELECT option_value FROM wp_options WHERE option_name = 'thread_comments_depth'");
                    if ($depthResult && $depthResult->num_rows > 0) {
                        $row = $depthResult->fetch_assoc();
                        $commentsDepth = intval($row['option_value']);
                    }
                    
                    // 从数据库读取评论排序设置
                    $commentOrder = 'ASC'; // 默认较旧→较新
                    $orderResult = $mysqli->query("SELECT option_value FROM wp_options WHERE option_name = 'comment_order'");
                    if ($orderResult && $orderResult->num_rows > 0) {
                        $orderRow = $orderResult->fetch_assoc();
                        $commentOrder = strtoupper($orderRow['option_value']);
                    }
                    
                    $stmt = $mysqli->prepare("SELECT comment_ID, comment_author, comment_author_email, comment_content, comment_date, comment_parent FROM wp_comments WHERE comment_post_ID = ? AND comment_approved = '1' ORDER BY comment_date {$commentOrder}");
                    if ($stmt) {
                        $stmt->bind_param('i', $postId);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        while ($row = $result->fetch_assoc()) {
                            $comments[] = $row;
                        }
                        $stmt->close();
                    }
                    $mysqli->close();
                }
            } catch (Exception $e) {
                error_log('Get comments error: ' . $e->getMessage());
            }
            
            // 构建评论树 - 避免函数重复声明
            $buildCommentTree = function($comments, $parentId = 0) use (&$buildCommentTree) {
                $tree = [];
                foreach ($comments as $comment) {
                    if (intval($comment['comment_parent']) === $parentId) {
                        $children = $buildCommentTree($comments, $comment['comment_ID']);
                        if (!empty($children)) {
                            $comment['children'] = $children;
                        }
                        $tree[] = $comment;
                    }
                }
                return $tree;
            };
            
            // 递归渲染评论
            $renderCommentTree = function($comments, $depth, $maxDepth, $threadEnabled) use (&$renderCommentTree) {
                foreach ($comments as $comment):
                    $hasChildren = isset($comment['children']) && !empty($comment['children']);
                    $canReply = $threadEnabled && $depth < $maxDepth;
                ?>
                    <li class="comment-item" id="comment-<?php echo $comment['comment_ID']; ?>">
                        <div class="comment-header">
                            <span class="comment-author-name"><?php echo htmlspecialchars($comment['comment_author']); ?></span>
                            <span class="comment-date"><?php echo date('Y年m月d日 H:i', strtotime($comment['comment_date'])); ?></span>
                        </div>
                        <div class="comment-body">
                            <?php echo nl2br(htmlspecialchars($comment['comment_content'])); ?>
                        </div>
                        <?php if ($canReply): ?>
                            <div class="comment-actions">
                                <a href="javascript:void(0)" class="reply-link" data-comment-id="<?php echo $comment['comment_ID']; ?>" data-author="<?php echo htmlspecialchars($comment['comment_author']); ?>">回复</a>
                            </div>
                        <?php endif; ?>
                        <?php if ($hasChildren): ?>
                            <ul class="comment-children">
                                <?php $renderCommentTree($comment['children'], $depth + 1, $maxDepth, $threadEnabled); ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php
                endforeach;
            };
            
            $commentTree = $threadCommentsEnabled ? $buildCommentTree($comments) : $comments;
            ?>
            
            <?php if (!empty($commentTree)): ?>
                <ul class="comment-list">
                    <?php if ($threadCommentsEnabled): ?>
                        <?php $renderCommentTree($commentTree, 1, $commentsDepth, $threadCommentsEnabled); ?>
                    <?php else: ?>
                        <?php foreach ($commentTree as $comment): ?>
                        <li class="comment-item" id="comment-<?php echo $comment['comment_ID']; ?>">
                            <div class="comment-header">
                                <span class="comment-author-name"><?php echo htmlspecialchars($comment['comment_author']); ?></span>
                                <span class="comment-date"><?php echo date('Y年m月d日 H:i', strtotime($comment['comment_date'])); ?></span>
                            </div>
                            <div class="comment-body">
                                <?php echo nl2br(htmlspecialchars($comment['comment_content'])); ?>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            <?php else: ?>
                <p class="no-comments">暂无评论，快来发表第一条评论吧！</p>
            <?php endif; ?>
            
            <!-- 评论表单 -->
            <div class="comment-form">
                <h3 class="comment-form-title" id="commentFormTitle">发表评论</h3>
                <div id="replyToNotice" class="reply-to" style="display: none;">
                    正在回复 <span id="replyToAuthor"></span>
                    <span class="cancel-reply" id="cancelReply">取消</span>
                </div>
                <form id="commentForm">
                    <input type="hidden" name="post_id" value="<?php echo $postId; ?>">
                    <input type="hidden" name="parent" id="parentCommentId" value="0">
                    
                    <div class="form-group">
                        <label for="author">姓名 <span style="color: var(--color-accent);">*</span></label>
                        <input type="text" id="author" name="author" required placeholder="请输入您的姓名">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">邮箱 <span style="color: var(--color-accent);">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="请输入您的邮箱（不会公开）">
                    </div>
                    
                    <div class="form-group">
                        <label for="url">网站</label>
                        <input type="url" id="url" name="url" placeholder="https://example.com（可选）">
                    </div>
                    
                    <div class="form-group">
                        <label for="content">评论 <span style="color: var(--color-accent);">*</span></label>
                        <textarea id="content" name="content" required placeholder="请输入您的评论..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">提交评论</button>
                </form>
            </div>
        </section>
    </article>

    <?php if (!empty($relatedPosts)): ?>
    <section class="related-section">
        <h2 class="related-title">相关推荐</h2>
        <div class="related-grid">
            <?php foreach ($relatedPosts as $related): ?>
            <div class="related-card" onclick="location.href='/post/<?php echo $related['ID']; ?>'">
                <div class="related-card-image"></div>
                <div class="related-card-content">
                    <h3 class="related-card-title">
                        <a href="/post/<?php echo $related['ID']; ?>"><?php echo htmlspecialchars($related['post_title']); ?></a>
                    </h3>
                    <span class="related-card-date"><?php echo date('Y年m月d日', strtotime($related['post_date'])); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
    
    <?php else: ?>
    <div class="not-found">
        <h1>404</h1>
        <p>文章不存在或已被删除</p>
        <a href="/" class="back-link"><i class="fa fa-arrow-left"></i> 返回首页</a>
    </div>
    <?php endif; ?>

    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Flux. 保留所有权利。</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.related-card').hover(
                function() { $(this).css('transform', 'translateY(-5px)'); },
                function() { $(this).css('transform', 'translateY(0)'); }
            );

            $('#menuToggle').click(function() {
                $('#navLinks').toggleClass('active');
            });

            // 当前回复的评论ID
            var replyingToCommentId = 0;
            
            // 点击回复链接
            $(document).on('click', '.reply-link', function(e) {
                e.preventDefault();
                
                var commentId = $(this).data('comment-id');
                var authorName = $(this).data('author');
                
                replyingToCommentId = commentId;
                $('#parentCommentId').val(commentId);
                $('#replyToAuthor').text(authorName);
                $('#replyToNotice').show();
                $('#commentFormTitle').text('回复评论');
                
                // 滚动到评论表单
                $('html, body').animate({
                    scrollTop: $('#commentForm').offset().top - 100
                }, 300);
            });
            
            // 取消回复
            $('#cancelReply').on('click', function(e) {
                e.preventDefault();
                
                replyingToCommentId = 0;
                $('#parentCommentId').val(0);
                $('#replyToNotice').hide();
                $('#commentFormTitle').text('发表评论');
            });

            // 评论表单提交处理
            $('#commentForm').on('submit', function(e) {
                e.preventDefault();
                
                var $form = $(this);
                var $submitBtn = $form.find('.btn-submit');
                var $alert = $('#commentAlert');
                
                // 禁用提交按钮
                $submitBtn.prop('disabled', true).text('提交中...');
                
                // 获取表单数据
                var formData = {
                    post_id: $form.find('[name="post_id"]').val(),
                    author: $form.find('#author').val().trim(),
                    email: $form.find('#email').val().trim(),
                    url: $form.find('#url').val().trim(),
                    content: $form.find('#content').val().trim(),
                    parent: $form.find('[name="parent"]').val()
                };
                
                // 发送AJAX请求
                $.ajax({
                    url: '/api/comment/submit',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(formData),
                    success: function(response) {
                        if (response.success) {
                            // 显示成功消息
                            $alert.removeClass('alert-error').addClass('alert-success')
                                  .text('评论提交成功！等待审核后将会显示。').fadeIn();
                            
                            // 清空表单和回复状态
                            $form[0].reset();
                            $('#parentCommentId').val(0);
                            replyingToCommentId = 0;
                            $('#replyToNotice').hide();
                            $('#commentFormTitle').text('发表评论');
                            
                            // 3秒后隐藏提示
                            setTimeout(function() {
                                $alert.fadeOut();
                            }, 3000);
                        } else {
                            // 显示错误消息
                            $alert.removeClass('alert-success').addClass('alert-error')
                                  .text(response.message || '提交失败，请重试').fadeIn();
                            
                            setTimeout(function() {
                                $alert.fadeOut();
                            }, 5000);
                        }
                    },
                    error: function(xhr, status, error) {
                        // 显示错误消息
                        $alert.removeClass('alert-success').addClass('alert-error')
                              .text('网络错误，请稍后重试').fadeIn();
                        
                        setTimeout(function() {
                            $alert.fadeOut();
                        }, 5000);
                    },
                    complete: function() {
                        // 恢复提交按钮
                        $submitBtn.prop('disabled', false).text('提交评论');
                    }
                });
            });
        });
    </script>
    <?php else: ?>
    <div style="text-align: center; padding: 100px 20px; min-height: 60vh;">
        <h1 style="font-size: 4rem; color: #333; margin-bottom: 1rem;">404</h1>
        <p style="font-size: 1.2rem; color: #666;">文章不存在或已被删除</p>
    </div>
    <?php endif; // end if post ?>
</body>
</html>
