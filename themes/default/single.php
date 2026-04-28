<?php
// 文章详情页面模板

// 引入Hook系统
require_once __DIR__ . '/../../app/common/hook.php';

// 加载Theme类
require_once dirname(dirname(__DIR__)) . '/app/common/lib/Theme.php';
use app\common\lib\Theme;

// 加载小工具渲染函数
require_once dirname(dirname(__DIR__)) . '/app/common/lib/widgets.php';

// 加载公共函数（包含getPostUrl等辅助函数）
require_once dirname(dirname(__DIR__)) . '/app/common/lib/functions.php';

// 获取文章ID（从URL参数）
$postId = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;

// 加载数据库配置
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
$siteTitle = getCustomize('site_title', 'WebmanPress');
$postLayout = getCustomize('post_layout', 'list');
$sidebarPosition = getCustomize('sidebar_position', 'right');
$footerText = getCustomize('footer_text', '&copy; ' . date('Y') . ' WebmanPress. 保留所有权利。');

// 查询文章详情
$post = null;
try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_error) {
        throw new Exception('数据库连接失败');
    }
    
    $stmt = $mysqli->prepare("SELECT ID, post_title, post_content, post_date FROM wp_posts WHERE ID = ? AND post_status = 'publish' AND post_type = 'post'");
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
    
    $postData = $result->fetch_assoc();
    
    // 不再设置全局$post变量（会导致Webman多进程环境下的跨请求污染）
    // SEO插件通过URL参数判断页面类型，不依赖全局变量
    
    $stmt->close();
    $mysqli->close();
} catch (Exception $e) {
    $postData = null;
    // 记录错误但不抛出，避免服务器崩溃
    error_log('Single post error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <?php
    // 触发 wp_head 钩子，允许插件在头部添加内容（包括title标签）
    // 注意：由于移除了全局 $post，插件若依赖全局 $post 获取当前文章信息需自行通过 $_GET['post_id'] 获取
    \app\common\Hook::do_action('wp_head');
    ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }
        
        .header {
            background: #333;
            color: #fff;
            padding: 1rem 0;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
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
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 2rem;
        }
        
        .nav-links a {
            color: #fff;
            text-decoration: none;
        }
        
        .nav-links a:hover {
            text-decoration: underline;
        }
        
        /* 汉堡菜单按钮 */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: #fff;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
        }
        
        /* 移动端响应式导航 */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .nav {
                flex-wrap: wrap;
                position: relative;
            }
            
            .nav-links {
                display: none;
                flex-direction: column;
                width: 100%;
                margin-top: 1rem;
                background: #444;
                border-radius: 4px;
                overflow: hidden;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .nav-links li {
                margin-left: 0;
                border-bottom: 1px solid #555;
            }
            
            .nav-links li:last-child {
                border-bottom: none;
            }
            
            .nav-links a {
                display: block;
                padding: 1rem;
                transition: background 0.3s;
            }
            
            .nav-links a:hover {
                background: #555;
                text-decoration: none;
            }
        }
        
        .post-detail {
            padding: 3rem 0;
        }
        
        .post-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #333;
        }
        
        .post-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            line-height: 1.3;
        }
        
        .post-meta {
            color: #666;
            font-size: 0.9rem;
        }
        
        .post-content {
            font-size: 1.1rem;
            line-height: 1.8;
        }
        
        .post-content p {
            margin-bottom: 1rem;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 2rem;
            padding: 0.8rem 1.5rem;
            background: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
        
        .back-link:hover {
            background: #555;
        }
        
        .not-found {
            text-align: center;
            padding: 4rem 0;
        }
        
        .not-found h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        /* 评论区样式 */
        .comments-section {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid #eee;
        }
        
        .comments-title {
            font-size: 1.8rem;
            margin-bottom: 2rem;
            color: #333;
        }
        
        .comment-list {
            list-style: none;
            margin-bottom: 2rem;
        }
        
        .comment-item {
            background: #f9f9f9;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            border-left: 4px solid #333;
        }
        
        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }
        
        .comment-author-name {
            font-weight: bold;
            color: #333;
            font-size: 1rem;
        }
        
        .comment-date {
            color: #999;
            font-size: 0.85rem;
        }
        
        .comment-body {
            color: #555;
            line-height: 1.6;
            font-size: 0.95rem;
        }
        
        .no-comments {
            text-align: center;
            color: #999;
            padding: 2rem;
            font-style: italic;
        }
        
        /* 评论表单样式 */
        .comment-form {
            background: #fff;
            padding: 2rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-top: 2rem;
        }
        
        .comment-form-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 1.2rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #333;
        }
        
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-submit {
            margin-top: 1.5rem;
        }
        
        .btn-submit {
            background: #333;
            color: #fff;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-submit:hover {
            background: #555;
        }
        
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
            display: none;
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
            background: #ffffff;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        
        .comment-item:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }
        
        .comment-header {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
        }
        
        .comment-author-name {
            font-weight: 600;
            color: #333;
            font-size: 1.05rem;
        }
        
        .comment-date {
            color: #999;
            font-size: 0.85rem;
            margin-left: auto;
        }
        
        .comment-body {
            color: #555;
            line-height: 1.7;
            font-size: 0.98rem;
        }
        
        /* 评论嵌套样式 */
        .comment-children {
            margin-left: 3rem;
            margin-top: 1rem;
            padding-left: 1.5rem;
            border-left: 3px solid #e0e7ff;
            list-style: none;
        }
        
        .comment-children .comment-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            box-shadow: none;
        }
        
        .comment-children .comment-item:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        
        .comment-actions {
            margin-top: 1rem;
            padding-top: 0.8rem;
            border-top: 1px dashed #e8e8e8;
        }
        
        .reply-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: #4f46e5;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
            cursor: pointer;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .reply-link:hover {
            background: #eef2ff;
            color: #4338ca;
            text-decoration: none;
        }
        
        /* 回复提示 */
        .reply-to {
            background: linear-gradient(135deg, #eef2ff 0%, #f0f9ff 100%);
            padding: 0.75rem 1.25rem;
            border-radius: 10px;
            margin-bottom: 1.25rem;
            font-size: 0.92rem;
            color: #4f46e5;
            border: 1px solid #c7d2fe;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .reply-to .cancel-reply {
            color: #888;
            cursor: pointer;
            padding: 0.3rem 0.8rem;
            border-radius: 4px;
            transition: all 0.2s ease;
        }
        
        .cancel-reply:hover {
            color: #dc2626;
            background: rgba(220, 38, 38, 0.1);
            text-decoration: none;
        }
        
        .footer {
            background: #333;
            color: #fff;
            text-align: center;
            padding: 2rem 0;
            margin-top: 4rem;
        }
    </style>
</head>
<body>
    <?php 
    $currentPage = 'post';
    include __DIR__ . '/components/nav.php'; 
    ?>
    
    <?php if ($postData): ?>
    <section class="post-detail">
        <div class="container">
            <article>
                <header class="post-header">
                    <h1 class="post-title"><?php echo htmlspecialchars($postData['post_title']); ?></h1>
                    <div class="post-meta">
                        发布于 <?php echo date('Y-m-d H:i', strtotime($postData['post_date'])); ?>
                    </div>
                </header>
                <div class="post-content">
                    <?php 
                    // 应用 the_content 过滤器，允许插件修改内容
                    $content = nl2br(htmlspecialchars($postData['post_content']));
                    $content = \app\common\Hook::apply_filters('the_content', $content);
                    echo $content;
                    ?>
                </div>
            </article>
            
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
                            <span class="comment-date"><?php echo date('Y-m-d H:i', strtotime($comment['comment_date'])); ?></span>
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
                                    <span class="comment-date"><?php echo date('Y-m-d H:i', strtotime($comment['comment_date'])); ?></span>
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
                            <label for="author">姓名 <span style="color: red;">*</span></label>
                            <input type="text" id="author" name="author" required placeholder="请输入您的姓名">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">邮箱 <span style="color: red;">*</span></label>
                            <input type="email" id="email" name="email" required placeholder="请输入您的邮箱（不会公开）">
                        </div>
                        
                        <div class="form-group">
                            <label for="url">网站</label>
                            <input type="url" id="url" name="url" placeholder="https://example.com（可选）">
                        </div>
                        
                        <div class="form-group">
                            <label for="content">评论 <span style="color: red;">*</span></label>
                            <textarea id="content" name="content" required placeholder="请输入您的评论..."></textarea>
                        </div>
                        
                        <div class="form-submit">
                            <button type="submit" class="btn-submit">提交评论</button>
                        </div>
                    </form>
                </div>
            </section>
            
            <?php endif; // end if commentsOpen ?>
            
            <a href="/" class="back-link"><i class="fa fa-arrow-left"></i> 返回首页</a>
        </div>
    </section>
    <?php else: ?>
    <div style="text-align: center; padding: 100px 20px;">
        <h1 style="font-size: 4rem; color: #333; margin-bottom: 1rem;">404</h1>
        <p style="font-size: 1.2rem; color: #666;">文章不存在或已被删除</p>
    </div>
    <?php endif; // end if post ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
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
                                  .text(response.message).fadeIn();
                            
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
</body>
</html>
