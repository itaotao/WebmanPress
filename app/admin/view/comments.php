<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>评论管理 - WebmanPress 后台管理</title>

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

        .status-buttons {
            display: flex;
            gap: 5px;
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

            /* 表格列宽度优化 */
            #commentsTable th[data-field="comment_ID"],
            #commentsTable td[data-field="comment_ID"] {
                width: 40px !important;
                min-width: 40px;
            }

            #commentsTable th[data-field="comment_date"],
            #commentsTable td[data-field="comment_date"] {
                width: 85px !important;
                min-width: 85px;
                font-size: 11px;
            }

            #commentsTable th[data-field="comment_approved"],
            #commentsTable td[data-field="comment_approved"] {
                width: 65px !important;
                min-width: 65px;
            }

            #commentsTable th[data-field="actions"],
            #commentsTable td[data-field="actions"] {
                width: 150px !important;
                min-width: 150px;
            }

            /* 内容列缩略显示 */
            #commentsTable td[data-field="comment_content"] {
                max-width: 150px;
                min-width: 150px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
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
            #commentsTable {
                min-width: 500px;
                width: auto !important;
            }
        }

        @media screen and (max-width: 600px) {
            /* 更小屏幕进一步优化 */
            #commentsTable th[data-field="comment_author"],
            #commentsTable td[data-field="comment_author"] {
                display: none;
            }

            /* 调整表格最小宽度 */
            #commentsTable {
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
    $currentPage = 'comments';
    include __DIR__ . '/components/header.php';
    include __DIR__ . '/components/sidebar.php';
    ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <div style="padding: 15px;">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="toolbar-container">
                        <h3 class="panel-title">评论列表</h3>
                        <div class="status-buttons">
                            <a href="/admin/comments?status=all" class="btn btn-xs <?php echo ($status ?? 'all') === 'all' ? 'btn-primary' : 'btn-default'; ?>">全部</a>
                            <a href="/admin/comments?status=pending" class="btn btn-xs <?php echo ($status ?? '') === 'pending' ? 'btn-warning' : 'btn-default'; ?>">待审核</a>
                            <a href="/admin/comments?status=approved" class="btn btn-xs <?php echo ($status ?? '') === 'approved' ? 'btn-success' : 'btn-default'; ?>">已批准</a>
                            <a href="/admin/comments?status=spam" class="btn btn-xs <?php echo ($status ?? '') === 'spam' ? 'btn-danger' : 'btn-default'; ?>">垃圾</a>
                        </div>
                    </div>
                </div>
                <div class="panel-body">

                    <!-- 表格 -->
                    <table id="commentsTable" 
                           data-toggle="table" 
                           data-url="/admin/api/comments?status=<?php echo $status ?? 'all'; ?>" 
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
                           data-search-placeholder="搜索评论...">
                        <thead>
                            <tr>
                                <th data-field="comment_ID" data-sortable="true">ID</th>
                                <th data-field="comment_author" data-sortable="true">作者</th>
                                <th data-field="post_title" data-sortable="true">评论于</th>
                                <th data-field="comment_content" data-sortable="true">内容</th>
                                <th data-field="comment_approved" data-formatter="statusFormatter">状态</th>
                                <th data-field="comment_date" data-sortable="true">日期</th>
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
            var urlParams = new URLSearchParams(window.location.search);
            var status = urlParams.get('status') || 'all';
            return {
                page: params.pageNumber,
                limit: params.pageSize,
                search: params.searchText,
                sort: params.sortName,
                order: params.sortOrder,
                status: status
            };
        }

        // 状态格式化
        function statusFormatter(value, row) {
            var statusClasses = {
                '1': 'label-success',
                '0': 'label-warning',
                'spam': 'label-danger'
            };
            var statusTexts = {
                '1': '已批准',
                '0': '待审核',
                'spam': '垃圾'
            };
            var cls = statusClasses[value] || 'label-default';
            var text = statusTexts[value] || value;
            return '<span class="label ' + cls + '">' + text + '</span>';
        }

        // 操作按钮
        function actionsFormatter(value, row) {
            var buttons = [];
            
            if (row.comment_approved == '0') {
                buttons.push('<button class="btn btn-xs btn-success" onclick="approveComment(' + row.comment_ID + ')">批准</button>');
            }
            
            if (row.comment_approved != 'spam') {
                buttons.push('<button class="btn btn-xs btn-warning" onclick="spamComment(' + row.comment_ID + ')">垃圾</button>');
            }
            
            buttons.push('<button class="btn btn-xs btn-danger" onclick="trashComment(' + row.comment_ID + ')">删除</button>');
            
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

        // 批准评论
        function approveComment(id) {
            $.post('/admin/comment/approve/' + id, function(response) {
                if (response.success) {
                    $('#commentsTable').bootstrapTable('refresh');
                    showNotification('评论已批准！', 'success');
                } else {
                    showNotification('操作失败：' + (response.message || '未知错误'), 'danger');
                }
            }).fail(function() {
                showNotification('请求失败，请检查网络连接', 'danger');
            });
        }

        // 标记为垃圾
        function spamComment(id) {
            $.post('/admin/comment/spam/' + id, function(response) {
                if (response.success) {
                    $('#commentsTable').bootstrapTable('refresh');
                    showNotification('评论已标记为垃圾！', 'success');
                } else {
                    showNotification('操作失败：' + (response.message || '未知错误'), 'danger');
                }
            }).fail(function() {
                showNotification('请求失败，请检查网络连接', 'danger');
            });
        }

        // 删除评论
        function trashComment(id) {
            if (confirm('确定要删除这个评论吗？')) {
                $.post('/admin/comment/trash/' + id, function(response) {
                    if (response.success) {
                        $('#commentsTable').bootstrapTable('refresh');
                        showNotification('评论已删除！', 'success');
                    } else {
                        showNotification('删除失败：' + (response.message || '未知错误'), 'danger');
                    }
                }).fail(function() {
                    showNotification('删除请求失败，请检查网络连接', 'danger');
                });
            }
        }
    </script>
</body>

</html>
