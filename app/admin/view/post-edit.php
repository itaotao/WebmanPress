<?php
$currentPage = 'post-edit';
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>编辑文章 - WebmanPress 后台管理</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SimpleMDE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplemde@1.11.2/dist/simplemde.min.css">

    <!-- 公共样式 -->
    <?php include __DIR__ . '/components/styles.php'; ?>

    <style>
        /* 页面头部样式 */
        .page-title {
            font-size: 28px;
            font-weight: 600;
            color: #1d2327;
            margin: 20px 20px 25px 20px;
        }

        /* 主容器布局 */
        .editor-container {
            display: flex;
            gap: 25px;
            padding: 0 20px;
        }

        .editor-main {
            flex: 1;
            min-width: 0;
        }

        .editor-sidebar {
            width: 320px;
            flex-shrink: 0;
        }

        /* 卡片样式 */
        .wp-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            overflow: hidden;
        }

        .wp-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f0f0f1;
            background: #fafafa;
        }

        .wp-card-header h3 {
            font-size: 16px;
            font-weight: 600;
            margin: 0;
            color: #1d2327;
        }

        .wp-card-body {
            padding: 20px;
        }

        /* 标题输入框 */
        #post_title {
            font-size: 18px;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            width: 100%;
            margin-bottom: 20px;
            transition: border-color 0.2s ease;
        }

        #post_title:focus {
            outline: none;
            border-color: #2271b1;
        }

        /* SimpleMDE 编辑器样式 */
        .CodeMirror {
            min-height: 400px;
        }

        /* 侧边栏样式 */
        .meta-box {
            margin-bottom: 15px;
        }

        .meta-box label {
            display: block;
            font-weight: 600;
            color: #1d2327;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #2271b1;
        }

        .meta-box select,
        .meta-box input[type="text"] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #dcdcde;
            border-radius: 8px;
            font-size: 14px;
        }

        .meta-box select:focus,
        .meta-box input[type="text"]:focus {
            outline: none;
            border-color: #2271b1;
        }

        /* 分类和标签选择 */
        .category-checklist,
        .tag-checklist {
            list-style: none;
            margin: 0;
            padding: 0;
            max-height: 200px;
            overflow-y: auto;
        }

        .category-checklist li,
        .tag-checklist li {
            padding: 8px 12px;
            margin-bottom: 6px;
            background: #f8f9fa;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .category-checklist li:hover,
        .tag-checklist li:hover {
            background: #e9ecef;
        }

        .category-checklist input[type="checkbox"],
        .tag-checklist input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        /* 发布按钮 */
        .publish-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2271b1 0%, #135e96 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
        }

        .publish-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 113, 177, 0.4);
        }

        /* 摘要编辑器 */
        #post_excerpt {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dcdcde;
            border-radius: 8px;
            font-size: 14px;
            resize: vertical;
            min-height: 100px;
        }

        #post_excerpt:focus {
            outline: none;
            border-color: #2271b1;
        }

        /* 移动端适配 */
        @media screen and (max-width: 960px) {
            .editor-container {
                flex-direction: column;
            }

            .editor-sidebar {
                width: 100%;
            }

            .page-title {
                font-size: 22px;
                margin: 15px 15px 20px 15px;
            }

            .editor-container {
                padding: 0 15px;
            }
        }
    </style>
</head>

<body>
    <?php
    include __DIR__ . '/components/header.php';
    include __DIR__ . '/components/sidebar.php';
    ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <h1 class="page-title">编辑文章</h1>

        <form method="post" action="/admin/post/edit/<?php echo $post['id']; ?>">
            <div class="editor-container">
                <!-- 主编辑区 -->
                <div class="editor-main">
                    <div class="wp-card">
                        <div class="wp-card-body">
                            <!-- 标题 -->
                            <input type="text" id="post_title" name="post_title" required placeholder="输入文章标题" value="<?php echo htmlspecialchars($post['post_title']); ?>">

                            <!-- 内容 -->
                            <textarea id="post_content" name="post_content" placeholder="在此处写内容..."><?php echo htmlspecialchars($post['post_content']); ?></textarea>

                            <!-- 摘要 -->
                            <div class="mt-4">
                                <label class="form-label fw-bold mb-2">摘要</label>
                                <textarea id="post_excerpt" name="post_excerpt" placeholder="输入文章摘要（可选）"><?php echo htmlspecialchars($post['post_excerpt'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 侧边栏 -->
                <div class="editor-sidebar">
                    <!-- 发布面板 -->
                    <div class="wp-card">
                        <div class="wp-card-header">
                            <h3>发布</h3>
                        </div>
                        <div class="wp-card-body">
                            <div class="meta-box">
                                <label>状态</label>
                                <select name="post_status">
                                    <option value="publish" <?php echo ($post['post_status'] ?? 'publish') == 'publish' ? 'selected' : ''; ?>>已发布</option>
                                    <option value="draft" <?php echo ($post['post_status'] ?? 'publish') == 'draft' ? 'selected' : ''; ?>>草稿</option>
                                    <option value="pending" <?php echo ($post['post_status'] ?? 'publish') == 'pending' ? 'selected' : ''; ?>>待审核</option>
                                </select>
                            </div>
                            <button type="submit" class="publish-btn">
                                <i class="bi bi-save"></i> 更新文章
                            </button>
                            <a href="/admin/posts" class="btn btn-secondary w-100 mt-2">
                                <i class="bi bi-arrow-left"></i> 返回列表
                            </a>
                        </div>
                    </div>

                    <!-- 分类面板 -->
                    <div class="wp-card">
                        <div class="wp-card-header">
                            <h3>分类</h3>
                        </div>
                        <div class="wp-card-body">
                            <ul class="category-checklist">
                                <li>
                                    <input type="checkbox" id="cat-1" name="category[]" value="1">
                                    <label for="cat-1">未分类</label>
                                </li>
                                <li>
                                    <input type="checkbox" id="cat-2" name="category[]" value="2">
                                    <label for="cat-2">PHP</label>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- 标签面板 -->
                    <div class="wp-card">
                        <div class="wp-card-header">
                            <h3>标签</h3>
                        </div>
                        <div class="wp-card-body">
                            <ul class="tag-checklist">
                                <li>
                                    <input type="checkbox" id="tag-1" name="tag[]" value="1">
                                    <label for="tag-1">PHP</label>
                                </li>
                            </ul>
                            <div class="mt-3">
                                <input type="text" placeholder="添加新标签..." class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <?php include __DIR__ . '/components/scripts.php'; ?>

    <!-- SimpleMDE JS -->
    <script src="https://cdn.jsdelivr.net/npm/simplemde@1.11.2/dist/simplemde.min.js"></script>
    <script>
        // 初始化 SimpleMDE 编辑器
        var simplemde = new SimpleMDE({
            element: document.getElementById("post_content"),
            spellChecker: false,
            status: ["lines", "words", "cursor"],
            toolbar: [
                "bold", "italic", "heading", "|",
                "quote", "unordered-list", "ordered-list", "|",
                "link", "image", "code", "table", "|",
                "preview", "side-by-side", "fullscreen", "|",
                "guide"
            ]
        });

        // 表单提交验证
        document.querySelector('form').addEventListener('submit', function(e) {
            var content = simplemde.value();
            if (!content.trim()) {
                e.preventDefault();
                alert('请输入文章内容！');
                simplemde.codemirror.focus();
            }
        });
    </script>
</body>

</html>
