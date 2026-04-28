<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>标签 - WebmanPress 后台管理</title>

    <!-- Bootstrap 3.3.7 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 公共样式 -->
    <?php include __DIR__ . '/components/styles.php'; ?>

    <style>
        /* 简洁美观的样式 */
        .toolbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .panel {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border-radius: 12px;
            border: none;
        }

        .panel-heading {
            background: #fff;
            border-bottom: 1px solid #eee;
            padding: 20px;
        }

        .panel-title {
            font-size: 18px;
            font-weight: 600;
            color: #2c3338;
        }

        .tag-count {
            color: #888;
            font-size: 14px;
        }

        .tags-container {
            padding: 20px;
        }

        .tag-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #f5f5f5;
            border-radius: 30px;
            margin: 8px;
            transition: all 0.2s ease;
        }

        .tag-item:hover {
            background: #e9e9e9;
            transform: translateY(-1px);
        }

        .tag-name {
            font-weight: 500;
            color: #2c3338;
        }

        .tag-post-count {
            background: #ddd;
            color: #666;
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .tag-actions {
            display: flex;
            gap: 4px;
        }

        .tag-actions .btn {
            padding: 2px 8px;
            font-size: 12px;
            border-radius: 20px;
        }

        .tag-actions .btn-primary {
            background: #2271b1;
            border: none;
        }

        .tag-actions .btn-danger {
            background: #d63638;
            border: none;
        }

        /* 自定义弹窗样式 */
        .custom-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .custom-modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .custom-modal {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 500px;
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }

        .custom-modal-overlay.show .custom-modal {
            transform: scale(1);
        }

        .custom-modal-header {
            border-bottom: 1px solid #eee;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .custom-modal-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
        }

        .custom-modal-close {
            background: none;
            border: none;
            font-size: 24px;
            color: #95a5a6;
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }

        .custom-modal-close:hover {
            color: #666;
        }

        .custom-modal-body {
            padding: 20px;
        }

        .custom-modal-footer {
            border-top: 1px solid #eee;
            padding: 15px 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* 表单样式 */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3338;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2271b1;
            box-shadow: 0 0 0 3px rgba(34, 113, 177, 0.1);
        }

        /* 移动端优化 */
        @media screen and (max-width: 960px) {
            .toolbar-container {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .toolbar-container .btn {
                width: 100%;
                text-align: center;
            }

            .tag-item {
                width: calc(50% - 16px);
                margin: 8px;
            }
        }

        @media screen and (max-width: 600px) {
            .tag-item {
                width: calc(100% - 16px);
            }
        }

        /* 确认弹窗 */
        .confirm-modal {
            text-align: center;
        }

        .confirm-modal .custom-modal-body {
            padding: 30px 20px;
        }

        .confirm-modal .confirm-message {
            font-size: 16px;
            color: #2c3338;
            margin-bottom: 10px;
        }

        .confirm-modal .confirm-icon {
            font-size: 48px;
            color: #f39c12;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <?php
    $currentPage = 'tags';
    include __DIR__ . '/components/header.php';
    include __DIR__ . '/components/sidebar.php';
    ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <div style="padding: 15px;">
            <div class="toolbar-container">
                <h3 style="margin: 0; font-size: 24px; font-weight: 600; color: #2c3338;">标签</h3>
                <a href="/admin/tag/new" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> 添加标签
                </a>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading" style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 class="panel-title">标签列表</h3>
                    <span class="tag-count" id="totalTagsCount">共 0 个标签</span>
                </div>
                <div class="panel-body">
                    <div class="tags-container" id="tagsContainer">
                        <!-- 标签将通过 JS 动态加载 -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 编辑标签弹窗 -->
    <div class="custom-modal-overlay" id="editTagModal">
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h4 class="custom-modal-title">编辑标签</h4>
                <button class="custom-modal-close" onclick="closeEditModal()">&times;</button>
            </div>
            <div class="custom-modal-body">
                <form id="editTagForm">
                    <input type="hidden" id="editTagId">
                    <div class="form-group">
                        <label for="editTagName">名称</label>
                        <input type="text" class="form-control" id="editTagName" placeholder="请输入标签名称">
                    </div>
                    <div class="form-group">
                        <label for="editTagSlug">别名</label>
                        <input type="text" class="form-control" id="editTagSlug" placeholder="请输入标签别名">
                    </div>
                    <div class="form-group">
                        <label for="editTagDescription">描述</label>
                        <textarea class="form-control" id="editTagDescription" rows="3" placeholder="请输入标签描述"></textarea>
                    </div>
                </form>
            </div>
            <div class="custom-modal-footer">
                <button type="button" class="btn btn-default" onclick="closeEditModal()">取消</button>
                <button type="button" class="btn btn-primary" onclick="saveTag()">保存</button>
            </div>
        </div>
    </div>

    <!-- 确认删除弹窗 -->
    <div class="custom-modal-overlay" id="confirmModal">
        <div class="custom-modal confirm-modal">
            <div class="custom-modal-header">
                <h4 class="custom-modal-title">确认删除</h4>
                <button class="custom-modal-close" onclick="closeConfirmModal()">&times;</button>
            </div>
            <div class="custom-modal-body">
                <div class="confirm-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <p class="confirm-message" id="confirmMessage">确定要删除这个标签吗？</p>
            </div>
            <div class="custom-modal-footer">
                <button type="button" class="btn btn-default" onclick="closeConfirmModal()">取消</button>
                <button type="button" class="btn btn-danger" id="confirmBtn">确定删除</button>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer.php'; ?>

    <!-- jQuery 3.1.1 -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.1.1/dist/jquery.min.js"></script>

    <!-- Bootstrap 3.3.7 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js"></script>
    <?php include __DIR__ . '/components/scripts.php'; ?>
    <script>
        let pendingDeleteId = null;

        // 加载标签数据
        function loadTags() {
            $.ajax({
                url: '/admin/api/tags',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    let tags = response.rows || [];
                    let total = response.total || 0;

                    $('#totalTagsCount').text('共 ' + total + ' 个标签');

                    let container = $('#tagsContainer');
                    container.empty();

                    if (tags.length === 0) {
                        container.html('<p style="text-align: center; color: #888; padding: 40px;">暂无标签</p>');
                        return;
                    }

                    tags.forEach(function(tag) {
                        let tagHtml = '<div class="tag-item" data-tag-id="' + tag.term_id + '">' +
                            '<span class="tag-name">' + escapeHtml(tag.name) + '</span>' +
                            '<span class="tag-post-count">(' + (tag.count || 0) + ')</span>' +
                            '<div class="tag-actions">' +
                            '<button class="btn btn-primary btn-xs" onclick="editTag(' + tag.term_id + ')">' +
                            '<i class="bi bi-pencil"></i>' +
                            '</button>' +
                            '<button class="btn btn-danger btn-xs" onclick="confirmDelete(' + tag.term_id + ')">' +
                            '<i class="bi bi-trash"></i>' +
                            '</button>' +
                            '</div>' +
                            '</div>';
                        container.append(tagHtml);
                    });
                },
                error: function(xhr, status, error) {
                    console.error('加载标签失败:', error);
                    $('#tagsContainer').html('<p style="text-align: center; color: #d63638; padding: 40px;">加载标签失败，请刷新页面重试</p>');
                }
            });
        }

        // 编辑标签
        function editTag(id) {
            $.ajax({
                url: '/admin/api/tags/get',
                type: 'GET',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        let tag = response.data;
                        $('#editTagId').val(tag.term_id);
                        $('#editTagName').val(tag.name);
                        $('#editTagSlug').val(tag.slug);
                        $('#editTagDescription').val(tag.description);
                        openEditModal();
                    } else {
                        showMessage('获取标签信息失败: ' + (response.message || '未知错误'), 'error');
                    }
                },
                error: function() {
                    showMessage('获取标签信息失败，请刷新页面重试', 'error');
                }
            });
        }

        // 打开编辑弹窗
        function openEditModal() {
            $('#editTagModal').addClass('show');
            $('body').css('overflow', 'hidden');
        }

        // 关闭编辑弹窗
        function closeEditModal() {
            $('#editTagModal').removeClass('show');
            $('body').css('overflow', '');
        }

        // 保存标签
        function saveTag() {
            let id = $('#editTagId').val();
            let name = $('#editTagName').val();
            let slug = $('#editTagSlug').val();
            let description = $('#editTagDescription').val();

            if (!name) {
                showMessage('请输入标签名称', 'warning');
                return;
            }

            $.ajax({
                url: '/admin/api/tags/update',
                type: 'POST',
                data: {
                    id: id,
                    name: name,
                    slug: slug,
                    description: description
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        closeEditModal();
                        loadTags();
                        showMessage('保存成功！', 'success');
                    } else {
                        showMessage('保存失败: ' + (response.message || '未知错误'), 'error');
                    }
                },
                error: function() {
                    showMessage('保存请求失败，请检查网络连接', 'error');
                }
            });
        }

        // 确认删除
        function confirmDelete(id) {
            pendingDeleteId = id;
            $('#confirmMessage').text('确定要删除这个标签吗？');
            $('#confirmBtn').off('click').on('click', function() {
                deleteTag(id);
            });
            openConfirmModal();
        }

        // 打开确认弹窗
        function openConfirmModal() {
            $('#confirmModal').addClass('show');
            $('body').css('overflow', 'hidden');
        }

        // 关闭确认弹窗
        function closeConfirmModal() {
            $('#confirmModal').removeClass('show');
            $('body').css('overflow', '');
            pendingDeleteId = null;
        }

        // 删除标签
        function deleteTag(id) {
            $.ajax({
                url: '/admin/api/tags/delete',
                type: 'POST',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        closeConfirmModal();
                        loadTags();
                        showMessage('删除成功！', 'success');
                    } else {
                        showMessage('删除失败: ' + (response.message || '未知错误'), 'error');
                    }
                },
                error: function() {
                    showMessage('删除请求失败，请检查网络连接', 'error');
                }
            });
        }

        // 显示消息提示
        function showMessage(message, type = 'info') {
            let msgDiv = $('<div style="position: fixed; top: 20px; right: 20px; padding: 15px 25px; border-radius: 8px; z-index: 10000; box-shadow: 0 4px 12px rgba(0,0,0,0.15);"></div>');

            let bgColor = '#3498db'; // 默认蓝色
            if (type === 'success') bgColor = '#27ae60';
            if (type === 'error') bgColor = '#e74c3c';
            if (type === 'warning') bgColor = '#f39c12';

            msgDiv.css('background-color', bgColor);
            msgDiv.css('color', 'white');
            msgDiv.text(message);

            $('body').append(msgDiv);

            setTimeout(function() {
                msgDiv.fadeOut(300, function() {
                    $(this).remove();
                });
            }, 3000);
        }

        // HTML 转义
        function escapeHtml(text) {
            if (!text) return '';
            let div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // 页面加载完成后加载标签
        $(document).ready(function() {
            loadTags();

            // 点击弹窗外部关闭
            $('.custom-modal-overlay').on('click', function(e) {
                if (e.target === this) {
                    $(this).removeClass('show');
                    $('body').css('overflow', '');
                }
            });

            // ESC键关闭弹窗
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    $('.custom-modal-overlay.show').removeClass('show');
                    $('body').css('overflow', '');
                }
            });
        });
    </script>
</body>

</html>
