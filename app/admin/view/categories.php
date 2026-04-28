<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>分类目录 - WebmanPress 后台管理</title>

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
            #categoriesTable th[data-field="term_id"],
            #categoriesTable td[data-field="term_id"] {
                width: 40px !important;
                min-width: 40px;
            }

            #categoriesTable th[data-field="count"],
            #categoriesTable td[data-field="count"] {
                width: 65px !important;
                min-width: 65px;
            }

            #categoriesTable th[data-field="actions"],
            #categoriesTable td[data-field="actions"] {
                width: 100px !important;
                min-width: 100px;
            }

            /* 名称列缩略显示 */
            #categoriesTable td[data-field="name"] {
                max-width: 110px;
                min-width: 110px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            /* 别名列简化 */
            #categoriesTable th[data-field="slug"],
            #categoriesTable td[data-field="slug"] {
                width: 70px !important;
                min-width: 70px;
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
            #categoriesTable {
                min-width: 500px;
                width: auto !important;
            }
        }

        @media screen and (max-width: 600px) {
            /* 更小屏幕进一步优化 */
            #categoriesTable th[data-field="slug"],
            #categoriesTable td[data-field="slug"] {
                display: none;
            }

            /* 调整表格最小宽度 */
            #categoriesTable {
                min-width: 420px;
            }
        }
    </style>
</head>

<body>
    <?php
    $currentPage = 'categories';
    include __DIR__ . '/components/header.php';
    include __DIR__ . '/components/sidebar.php';
    ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <div style="padding: 15px;">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="toolbar-container">
                        <h3 class="panel-title">分类列表</h3>
                        <a href="/admin/category/new" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> 添加分类
                        </a>
                    </div>
                </div>
                <div class="panel-body">

                    <!-- 表格 -->
                    <table id="categoriesTable" 
                           data-toggle="table" 
                           data-url="/admin/api/categories" 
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
                           data-search-placeholder="搜索分类...">
                        <thead>
                            <tr>
                                <th data-field="term_id" data-sortable="true">ID</th>
                                <th data-field="name" data-sortable="true">名称</th>
                                <th data-field="slug" data-sortable="true">别名</th>
                                <th data-field="description">描述</th>
                                <th data-field="count" data-sortable="true">文章数</th>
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
                search: params.searchText || '',
                sort: params.sortName || 'term_id',
                order: params.sortOrder || 'asc'
            };
        }

        // 操作按钮
        function actionsFormatter(value, row) {
            return [
                '<a href="/admin/category/edit/' + row.term_id + '" class="btn btn-xs btn-primary">编辑</a>',
                '<button class="btn btn-xs btn-danger" onclick="deleteCategory(' + row.term_id + ')">删除</button>'
            ].join(' ');
        }

        // 删除分类
        function deleteCategory(id) {
            if (confirm('确定要删除这个分类吗？')) {
                $.post('/admin/api/categories/delete', {
                    id: id
                }, function(response) {
                    if (response.success) {
                        $('#categoriesTable').bootstrapTable('refresh');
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
