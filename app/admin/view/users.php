<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户管理 - WebmanPress 后台管理</title>

    <!-- Bootstrap 3.3.7 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Table 1.18.3 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.18.3/dist/bootstrap-table.min.css">

    <!-- 公共样式 -->
    <?php include __DIR__ . '/components/styles.php'; ?>

    <style>
        /* 简洁美观的样式 */
        .toolbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* 表格容器样式 - 只有这个区域可以横向滚动 */
        .panel-body {
            padding: 10px;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        .bootstrap-table {
            overflow: visible !important;
            width: 100%;
        }

        .fixed-table-container {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            width: 100%;
        }

        /* 移动端优化 */
        @media screen and (max-width: 960px) {
            /* 容器宽度适配 */
            #wpcontent > div {
                padding: 10px;
                box-sizing: border-box;
            }

            /* 面板完全适应宽度 */
            .panel {
                width: 100%;
                max-width: 100%;
            }

            .panel-body {
                padding: 8px;
                overflow-x: auto !important;
            }

            /* 工具栏移动端适配 */
            .toolbar-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .toolbar-container .panel-title {
                font-size: 16px;
            }

            /* 确保表格有最小宽度可以滚动 */
            #usersTable {
                min-width: 500px;
                width: auto !important;
            }
        }

        @media screen and (max-width: 600px) {
            /* 调整表格最小宽度 */
            #usersTable {
                min-width: 420px;
            }
        }

        /* 通知样式 */
        .notification-alert {
            position: fixed;
            top: 60px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <?php
    $currentPage = 'users';
    include __DIR__ . '/components/header.php';
    include __DIR__ . '/components/sidebar.php';
    ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <div style="padding: 15px;">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="toolbar-container">
                        <h3 class="panel-title">用户列表</h3>
                        <a href="/admin/user/new" class="btn btn-primary btn-sm">
                            <i class="glyphicon glyphicon-plus"></i> 添加用户
                        </a>
                    </div>
                </div>
                <div class="panel-body">

                    <!-- 表格 -->
                    <table id="usersTable" 
                           data-toggle="table" 
                           data-url="/admin/api/users" 
                           data-pagination="true" 
                           data-search="true" 
                           data-show-columns="true" 
                           data-show-refresh="true" 
                           data-show-toggle="true" 
                           data-page-size="10" 
                           data-page-list="[10, 25, 50, 100]" 
                           data-side-pagination="server" 
                           data-locale="zh-CN"
                           data-query-params="queryParams"
                           data-search-placeholder="搜索用户...">
                        <thead>
                            <tr>
                                <th data-field="id" data-sortable="true">id</th>
                                <th data-field="user_login" data-sortable="true">用户名</th>
                                <th data-field="user_email" data-sortable="true">邮箱</th>
                                <th data-field="display_name" data-sortable="true">显示名称</th>
                                <th data-field="user_registered" data-sortable="true">注册日期</th>
                                <th data-field="actions" data-formatter="actionsFormatter" data-align="center">操作</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>
    </div>

    <!-- 通知容器 -->
    <div id="notificationContainer"></div>

    <?php include __DIR__ . '/components/footer.php'; ?>

    <!-- jQuery 3.1.1 -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.1.1/dist/jquery.min.js"></script>

    <!-- Bootstrap 3.3.7 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js"></script>

    <!-- Bootstrap Table 1.18.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.18.3/dist/bootstrap-table.min.js"></script>

    <!-- Bootstrap Table 1.18.3 zh-CN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.18.3/dist/locale/bootstrap-table-zh-CN.min.js"></script>
    <?php include __DIR__ . '/components/scripts.php'; ?>
    <script>

        // 查询参数
        function queryParams(params) {
            return {
                page: params.pageNumber,
                limit: params.pageSize,
                search: params.searchText,
                sort: params.sortName,
                order: params.sortOrder
            };
        }

        // 操作按钮
        function actionsFormatter(value, row) {
            var buttons = [];
            buttons.push('<a href="/admin/user/edit/' + row.id + '" class="btn btn-xs btn-primary"><i class="glyphicon glyphicon-edit"></i> 编辑</a>');
            buttons.push('<button class="btn btn-xs btn-danger" onclick="deleteUser(' + row.id + ')"><i class="glyphicon glyphicon-trash"></i> 删除</button>');
            return buttons.join(' ');
        }

        // 显示通知
        function showNotification(message, type = 'success') {
            var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            var icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
            
            var alertHtml = `
                <div class="notification-alert alert ${alertClass} alert-dismissible fade in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <span class="glyphicon glyphicon-${icon}" aria-hidden="true"></span>
                    <span class="sr-only">${type === 'success' ? '成功' : '错误'}:</span>
                    ${message}
                </div>
            `;
            
            $('#notificationContainer').html(alertHtml);
            
            // 3秒后自动消失
            setTimeout(function() {
                $('.notification-alert').alert('close');
            }, 3000);
        }

        // 删除用户
        function deleteUser(id) {
            if (confirm('确定要删除这个用户吗？')) {
                window.location.href = '/admin/user/delete/' + id;
            }
        }
    </script>
</body>

</html>
