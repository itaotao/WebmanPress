<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>编辑分类 - WebmanPress 后台管理</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 公共样式 -->
    <?php include __DIR__ . '/components/styles.php'; ?>

    <style>
        /* 页面头部美化 */
        .page-header-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 25px 20px;
            margin: -20px -20px 25px -20px;
            border-bottom: 1px solid #dee2e6;
        }

        .page-header-section h1 {
            font-size: 28px;
            font-weight: 600;
            margin: 0;
            color: #1d2327;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-header-section h1 i {
            font-size: 32px;
            color: #2271b1;
        }

        /* 工具栏美化 */
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding: 0 5px;
        }

        .content-header h2 {
            font-size: 20px;
            font-weight: 500;
            margin: 0;
            padding: 0;
            color: #2c3338;
        }

        /* 按钮美化 */
        .btn-primary {
            background: linear-gradient(135deg, #2271b1 0%, #135e96 100%) !important;
            border: none !important;
            box-shadow: 0 2px 8px rgba(34, 113, 177, 0.3) !important;
            transition: all 0.3s ease !important;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 113, 177, 0.4) !important;
        }

        .btn-secondary {
            background: #f0f0f1 !important;
            border: 1px solid #dcdcde !important;
            color: #3c434a !important;
        }

        .btn-secondary:hover {
            background: #dcdcde !important;
        }

        .btn-lg {
            padding: 10px 24px !important;
            font-size: 16px !important;
            border-radius: 8px !important;
        }

        /* 卡片面板美化 */
        .panel {
            background: #fff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .panel-body {
            padding: 25px;
        }

        /* 表单美化 */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #1d2327;
            margin-bottom: 8px;
            display: block;
        }

        .form-control, .form-select {
            border: 1px solid #dcdcde !important;
            border-radius: 8px !important;
            padding: 10px 14px !important;
            font-size: 15px !important;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2271b1 !important;
            box-shadow: 0 0 0 3px rgba(34, 113, 177, 0.15) !important;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        /* 移动端响应式适配 */
        @media screen and (max-width: 960px) {
            .page-header-section {
                padding: 18px 15px;
                margin: 0 0 18px 0;
            }

            .page-header-section h1 {
                font-size: 22px;
            }

            #wpcontent .container-fluid {
                padding: 0 10px !important;
            }

            .content-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .btn-lg {
                width: 100%;
                justify-content: center;
            }

            .panel-body {
                padding: 15px;
            }
        }

        @media screen and (max-width: 600px) {
            .page-header-section h1 {
                font-size: 20px;
            }

            .page-header-section {
                padding: 15px 12px;
            }

            .content-header h2 {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
    <?php
    $currentPage = 'category-edit';
    include __DIR__ . '/components/header.php';
    include __DIR__ . '/components/sidebar.php';
    ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <!-- 页面头部区域 -->
        <div class="page-header-section">
            <h1><i class="bi bi-folder-check"></i> 编辑分类</h1>
        </div>

        <div class="container-fluid mt-2 px-4">
            <div class="panel">
                <div class="panel-body">
                    <form action="/admin/category/edit/<?php echo $category['term_id']; ?>" method="post">
                        <div class="form-group">
                            <label class="form-label">分类名称</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required class="form-control" placeholder="请输入分类名称">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">别名</label>
                            <input type="text" name="slug" value="<?php echo htmlspecialchars($category['slug']); ?>" class="form-control" placeholder="请输入别名（可选）">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">父级分类</label>
                            <select name="parent" class="form-select">
                                <option value="0">无</option>
                                <?php foreach ($categories as $cat) : ?>
                                <?php if ($cat['term_id'] != $category['term_id']) : ?>
                                <option value="<?php echo $cat['term_id']; ?>" <?php echo $cat['term_id'] == $category['parent'] ? 'selected' : ''; ?>>
                                    <?php echo $cat['name']; ?>
                                </option>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">描述</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="请输入分类描述"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-lg"></i> 更新分类
                            </button>
                            <a href="/admin/categories" class="btn btn-secondary btn-lg ms-2">
                                <i class="bi bi-arrow-left"></i> 取消
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer.php'; ?>
    <?php include __DIR__ . '/components/scripts.php'; ?>
</body>
</html>