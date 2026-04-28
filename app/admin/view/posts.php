<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>文章管理 - WebmanPress 后台管理</title>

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
            #postsTable th[data-field="ID"],
            #postsTable td[data-field="ID"] {
                width: 40px !important;
                min-width: 40px;
            }

            #postsTable th[data-field="post_date"],
            #postsTable td[data-field="post_date"] {
                width: 85px !important;
                min-width: 85px;
                font-size: 11px;
            }

            #postsTable th[data-field="post_status"],
            #postsTable td[data-field="post_status"] {
                width: 65px !important;
                min-width: 65px;
            }

            #postsTable th[data-field="actions"],
            #postsTable td[data-field="actions"] {
                width: 100px !important;
                min-width: 100px;
            }

            /* 标题列缩略显示 */
            #postsTable td[data-field="post_title"] {
                max-width: 110px;
                min-width: 110px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            /* 作者列简化 */
            #postsTable th[data-field="post_author"],
            #postsTable td[data-field="post_author"] {
                width: 55px !important;
                min-width: 55px;
                font-size: 11px;
            }

            /* 工具栏移动端适配 */
            .toolbar-container {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }

            .toolbar-container .panel-title {
                font-size: 16px;
            }

            .toolbar-container .btn {
                width: 100%;
                text-align: center;
            }

            /* 确保表格有最小宽度可以滚动 */
            #postsTable {
                min-width: 500px;
                width: auto !important;
            }
        }

        @media screen and (max-width: 600px) {
            /* 更小屏幕进一步优化 */
            #postsTable th[data-field="post_author"],
            #postsTable td[data-field="post_author"] {
                display: none;
            }

            /* 调整表格最小宽度 */
            #postsTable {
                min-width: 420px;
            }
        }
    </style>
</head>

<body>
    <?php
    $currentPage = 'posts';
    include __DIR__ . '/components/header.php';
    include __DIR__ . '/components/sidebar.php';
    ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <div style="padding: 15px;">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="toolbar-container">
                        <h3 class="panel-title">文章列表</h3>
                        <a href="/admin/post-new" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> 添加文章
                        </a>
                    </div>
                </div>
                <div class="panel-body">

                    <!-- 表格 -->
                    <table id="postsTable" 
                           data-toggle="table" 
                           data-url="/admin/api/posts" 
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
                           data-search-placeholder="搜索文章...">
                        <thead>
                            <tr>
                                <th data-field="ID" data-sortable="true">ID</th>
                                <th data-field="post_title" data-sortable="true">标题</th>
                                <th data-field="post_author" data-sortable="true">作者</th>
                                <th data-field="post_date" data-sortable="true">发布日期</th>
                                <th data-field="post_status" data-formatter="statusFormatter">状态</th>
                                <th data-field="actions" data-formatter="actionsFormatter" data-align="center">操作</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>
    </div>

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

        // 状态格式化
        function statusFormatter(value, row) {
            var statusClasses = {
                'publish': 'label-success',
                'draft': 'label-warning',
                'pending': 'label-danger'
            };
            var statusTexts = {
                'publish': '已发布',
                'draft': '草稿',
                'pending': '待审核'
            };
            var cls = statusClasses[value] || 'label-default';
            var text = statusTexts[value] || value;
            return '<span class="label ' + cls + '">' + text + '</span>';
        }

        // 操作按钮
        function actionsFormatter(value, row) {
            return [
                '<a href="/admin/post-edit/' + row.ID + '" class="btn btn-xs btn-primary">编辑</a>',
                '<button class="btn btn-xs btn-danger" onclick="deletePost(' + row.ID + ')">删除</button>'
            ].join(' ');
        }

        // 删除文章
        function deletePost(id) {
            if (confirm('确定要删除这篇文章吗？')) {
                $.post('/admin/api/posts/delete', {
                    id: id
                }, function(response) {
                    if (response.success) {
                        $('#postsTable').bootstrapTable('refresh');
                        alert('删除成功！');
                    } else {
                        alert('删除失败：' + (response.message || '未知错误'));
                    }
                }).fail(function() {
                    alert('删除请求失败，请检查网络连接');
                });
            }
        }
    </script>
</body>

</html>
