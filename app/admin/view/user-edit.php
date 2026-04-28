<?php
$currentPage = 'users';
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>编辑用户 - WebmanPress 后台管理</title>

    <!-- Bootstrap 3.3.7 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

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

        /* 表单样式 */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1d2327;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 14px;
            transition: border-color 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #2271b1;
            box-shadow: none;
        }

        .form-control[disabled] {
            background: #f5f5f5;
            cursor: not-allowed;
        }

        /* 按钮样式 */
        .btn-primary {
            background: linear-gradient(135deg, #2271b1 0%, #135e96 100%);
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #135e96 0%, #0d4e7a 100%);
        }

        /* 下拉菜单样式修复 */
        select.form-control {
            color: #1d2327 !important;
            background-color: #fff !important;
            font-size: 14px;
            padding: 10px 16px;
            height: auto;
        }

        select.form-control option {
            color: #1d2327 !important;
            background-color: #fff !important;
            padding: 5px 10px;
        }

        /* 移动端响应式 */
        @media screen and (max-width: 960px) {
            .editor-container {
                flex-direction: column;
                padding: 0 15px;
            }

            .editor-sidebar {
                width: 100%;
            }

            .page-title {
                font-size: 22px;
                margin: 15px 15px 20px 15px;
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
        <h1 class="page-title">编辑用户</h1>

        <div class="editor-container">
            <!-- 主编辑区 -->
            <div class="editor-main">
                <div class="wp-card">
                    <div class="wp-card-body">
                        <form method="post" action="/admin/user/edit/<?php echo $user['id']; ?>">
                            <div class="form-group">
                                <label for="username">用户名</label>
                                <input type="text" id="username" name="username" class="form-control" value="<?php echo $user['user_login']; ?>" disabled>
                            </div>

                            <div class="form-group">
                                <label for="email">邮箱</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?php echo $user['user_email']; ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="password">密码（留空表示不修改）</label>
                                <input type="password" id="password" name="password" class="form-control">
                            </div>

                            <div class="form-group">
                                <label for="display_name">显示名称</label>
                                <input type="text" id="display_name" name="display_name" class="form-control" value="<?php echo $user['display_name']; ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- 侧边栏 -->
            <div class="editor-sidebar">
                <!-- 用户角色 -->
                <div class="wp-card">
                    <div class="wp-card-header">
                        <h3>用户角色</h3>
                    </div>
                    <div class="wp-card-body">
                        <div class="form-group">
                            <label for="role">选择角色</label>
                            <select id="role" name="role" class="form-control">
                                <option value="administrator" <?php echo $role === 'administrator' ? 'selected' : ''; ?>>管理员</option>
                                <option value="editor" <?php echo $role === 'editor' ? 'selected' : ''; ?>>编辑</option>
                                <option value="author" <?php echo $role === 'author' ? 'selected' : ''; ?>>作者</option>
                                <option value="contributor" <?php echo $role === 'contributor' ? 'selected' : ''; ?>>贡献者</option>
                                <option value="subscriber" <?php echo $role === 'subscriber' ? 'selected' : ''; ?>>订阅者</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 更新按钮 -->
                <div class="wp-card">
                    <div class="wp-card-body">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="glyphicon glyphicon-ok"></i> 更新用户
                        </button>
                    </div>
                </div>
            </div>
        </form>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer.php'; ?>

    <!-- jQuery 3.1.1 -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.1.1/dist/jquery.min.js"></script>

    <!-- Bootstrap 3.3.7 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js"></script>

    <?php include __DIR__ . '/components/scripts.php'; ?>
</body>

</html>
