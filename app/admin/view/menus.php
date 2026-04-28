<?php $currentPage = 'menus'; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>菜单 - WebmanPress</title>
    
    <?php include __DIR__ . '/components/styles.php'; ?>
    <style>
        /* 菜单管理页面样式 */
        .menu-container {
            margin: 20px;
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px 24px;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f4ff 100%);
            border-radius: 12px;
            border: 1px solid #e0e7ff;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.1);
        }

        .menu-header p {
            color: #475569;
            margin: 0;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .menu-header h2 {
            color: #1e293b;
            font-size: 20px;
            font-weight: 600;
            margin: 0;
        }

        .button-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            font-weight: 600;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 14px;
        }

        .button-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }
        
        .menu-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .menu-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }
        
        .menu-item {
            background: var(--wp-card-bg);
            border: 1px solid var(--wp-border);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .menu-item:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }
        
        .menu-item-header {
            padding: 16px 20px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .menu-item-title {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .menu-item-title i {
            color: #3b82f6;
            font-size: 18px;
        }
        
        .menu-item-actions {
            display: flex;
            gap: 8px;
        }
        
        .menu-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s ease;
        }

        .menu-btn i {
            font-size: 14px;
        }
        
        .menu-btn-edit {
            background: #eff6ff;
            color: #3b82f6;
        }

        .menu-btn-edit:hover {
            background: #3b82f6;
            color: white;
        }
        
        .menu-btn-delete {
            background: #fef2f2;
            color: #ef4444;
        }

        .menu-btn-delete:hover {
            background: #ef4444;
            color: white;
        }
        
        .menu-items-list {
            padding: 16px 20px;
            max-height: 300px;
            overflow-y: auto;
        }
        
        .menu-link-item {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .menu-link-item:last-child {
            border-bottom: none;
        }
        
        .link-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .link-title {
            font-size: 14px;
            font-weight: 500;
            color: #1e293b;
        }
        
        .link-url {
            font-size: 12px;
            color: #64748b;
            text-decoration: none;
        }
        
        .menu-empty {
            padding: 20px;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
        }

        /* 模态框样式 */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            animation: fadeIn 0.2s ease;
        }

        .modal {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
            color: #1f2937;
            font-size: 18px;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            color: #9ca3af;
            cursor: pointer;
            transition: color 0.2s;
            padding: 4px 8px;
        }

        .modal-close:hover {
            color: #374151;
        }

        .modal-body {
            padding: 24px;
            max-height: 60vh;
            overflow-y: auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 500;
            font-size: 14px;
        }

        .form-group label i {
            color: #3b82f6;
            margin-right: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-control[readonly] {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .menu-items-container {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            min-height: 150px;
            max-height: 250px;
            overflow-y: auto;
        }

        .menu-item-editor {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
            padding: 12px;
            background: #f9fafb;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .menu-item-editor .item-fields {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-item-editor .item-fields input {
            width: 100%;
        }

        .menu-item-editor .item-fields input:first-child {
            margin-bottom: 0;
        }

        .menu-item-editor .remove-btn {
            background: #fef2f2;
            border: none;
            color: #ef4444;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
            height: fit-content;
            margin-top: 8px;
            transition: all 0.2s;
        }

        .menu-item-editor .remove-btn:hover {
            background: #ef4444;
            color: white;
        }

        .button-secondary {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            color: #374151;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
        }

        .button-secondary:hover {
            background: #e5e7eb;
        }

        .button-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: all 0.2s;
        }

        .button-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .notice {
            position: fixed;
            top: 80px;
            right: 20px;
            padding: 14px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            animation: slideInRight 0.3s ease;
            max-width: 400px;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(100px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .notice-success {
            background: #ecfdf5;
            border-left: 4px solid #10b981;
            color: #065f46;
        }

        .notice-error {
            background: #fef2f2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
        }

        .notice i {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/components/header.php'; ?>
    <?php include __DIR__ . '/components/sidebar.php'; ?>

    <div id="wpcontent">
        <h1 class="wp-heading-inline"><i class="bi bi-list"></i> 菜单管理</h1>
        <hr class="wp-header-end">

        <div class="menu-container">
            <div class="menu-header">
                <div>
                    <h2><i class="bi bi-info-circle"></i> 管理网站导航菜单</h2>
                    <p>创建和编辑自定义菜单</p>
                </div>
                <button class="button-primary" id="addMenuBtn">
                    <i class="bi bi-plus"></i> 创建菜单
                </button>
            </div>
            
            <div class="menu-content">
                <div id="menuList" class="menu-list">
                    <!-- 菜单列表将通过JS动态生成 -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>
    
    <?php include __DIR__ . '/components/scripts.php'; ?>

    <script>
        $(document).ready(function() {
            loadMenus();
            
            $('#addMenuBtn').click(function() {
                showCreateMenuModal();
            });
        });

        function showNotice(message, type = 'success') {
            var icon = type === 'success' ? 'check-circle' : 'exclamation-triangle';
            var notice = $('<div class="notice notice-' + type + '"><i class="bi bi-' + icon + '"></i> ' + message + '</div>');
            $('body').append(notice);
            
            setTimeout(function() {
                notice.fadeOut(300, function() {
                    $(this).remove();
                });
            }, 3000);
        }

        function showConfirm(message, onConfirm) {
            var html = '<div class="modal-overlay" id="confirmModal">';
            html += '<div class="modal">';
            html += '<div class="modal-header">';
            html += '<h3><i class="bi bi-exclamation-triangle"></i> 确认操作</h3>';
            html += '<button class="modal-close close-modal-btn">&times;</button>';
            html += '</div>';
            html += '<div class="modal-body">';
            html += '<p style="margin: 0; color: #374151; font-size: 15px;">' + message + '</p>';
            html += '</div>';
            html += '<div class="modal-footer">';
            html += '<button class="button-secondary cancel-modal-btn">取消</button>';
            html += '<button class="button-primary" id="confirmBtn">确定</button>';
            html += '</div>';
            html += '</div>';
            html += '</div>';
            
            $('body').append(html);
            
            $('#confirmBtn').click(function() {
                closeModal('confirmModal');
                onConfirm();
            });
            
            $('#confirmModal').on('click', '.close-modal-btn, .cancel-modal-btn', function() {
                closeModal('confirmModal');
            });
        }

        function closeModal(id) {
            $('#' + id).remove();
        }

        function loadMenus() {
            $.get('/admin/menu/getMenus', function(response) {
                if (response.success) {
                    renderMenus(response.data);
                } else {
                    showNotice('加载菜单失败', 'error');
                }
            }).fail(function() {
                showNotice('加载菜单失败', 'error');
            });
        }

        function renderMenus(menus) {
            var menuListHtml = '';
            
            if (Object.keys(menus).length === 0) {
                menuListHtml = '<div style="grid-column: 1/-1; text-align: center; color: #94a3b8; padding: 60px 20px;">';
                menuListHtml += '<i class="bi bi-inbox" style="font-size: 64px; margin-bottom: 16px; display: block;"></i>';
                menuListHtml += '<p style="font-size: 16px; margin: 0;">暂无菜单，请点击"创建菜单"按钮创建</p>';
                menuListHtml += '</div>';
            } else {
                for (var menuName in menus) {
                    if (menus.hasOwnProperty(menuName)) {
                        var menuData = menus[menuName];
                        var menuItems = menuData.items || [];
                        
                        menuListHtml += '<div class="menu-item" data-menu-name="' + escapeHtml(menuName) + '">';
                        menuListHtml += '<div class="menu-item-header">';
                        menuListHtml += '<div class="menu-item-title"><i class="bi bi-menu-button"></i> ' + escapeHtml(menuName) + '</div>';
                        menuListHtml += '<div class="menu-item-actions">';
                        menuListHtml += '<button class="menu-btn menu-btn-edit edit-menu-btn"><i class="bi bi-pencil"></i> 编辑</button>';
                        menuListHtml += '<button class="menu-btn menu-btn-delete delete-menu-btn"><i class="bi bi-trash"></i> 删除</button>';
                        menuListHtml += '</div>';
                        menuListHtml += '</div>';
                        
                        if (menuItems.length > 0) {
                            menuListHtml += '<div class="menu-items-list">';
                            menuItems.forEach(function(item) {
                                menuListHtml += '<div class="menu-link-item">';
                                menuListHtml += '<div class="link-info">';
                                menuListHtml += '<div class="link-title">' + escapeHtml(item.title) + '</div>';
                                menuListHtml += '<a href="' + escapeHtml(item.url) + '" class="link-url" target="_blank">' + escapeHtml(item.url) + '</a>';
                                menuListHtml += '</div>';
                                menuListHtml += '</div>';
                            });
                            menuListHtml += '</div>';
                        } else {
                            menuListHtml += '<div class="menu-empty"><i class="bi bi-inbox"></i> 暂无菜单项</div>';
                        }
                        
                        menuListHtml += '</div>';
                    }
                }
            }
            
            $('#menuList').html(menuListHtml);
            
            $('#menuList').on('click', '.edit-menu-btn', function() {
                var menuName = $(this).closest('.menu-item').data('menu-name');
                editMenu(menuName);
            });
            
            $('#menuList').on('click', '.delete-menu-btn', function() {
                var menuName = $(this).closest('.menu-item').data('menu-name');
                deleteMenu(menuName);
            });
        }

        function showCreateMenuModal() {
            var html = '<div class="modal-overlay" id="createMenuModal">';
            html += '<div class="modal">';
            html += '<div class="modal-header">';
            html += '<h3><i class="bi bi-plus-circle"></i> 创建新菜单</h3>';
            html += '<button class="modal-close close-modal-btn">&times;</button>';
            html += '</div>';
            html += '<div class="modal-body">';
            html += '<form id="createMenuForm">';
            html += '<div class="form-group">';
            html += '<label><i class="bi bi-tag"></i> 菜单名称</label>';
            html += '<input type="text" class="form-control" id="newMenuName" placeholder="请输入菜单名称">';
            html += '</div>';
            html += '</form>';
            html += '</div>';
            html += '<div class="modal-footer">';
            html += '<button class="button-secondary cancel-modal-btn">取消</button>';
            html += '<button class="button-primary" id="createMenuSubmit">创建</button>';
            html += '</div>';
            html += '</div>';
            html += '</div>';
            
            $('body').append(html);
            
            $('#createMenuSubmit').click(function() {
                var menuName = $('#newMenuName').val().trim();
                if (!menuName) {
                    showNotice('请输入菜单名称', 'error');
                    return;
                }
                
                closeModal('createMenuModal');
                editMenu(menuName);
            });
            
            $('#createMenuModal').on('click', '.close-modal-btn, .cancel-modal-btn', function() {
                closeModal('createMenuModal');
            });
        }

        function editMenu(menuName) {
            var html = '<div class="modal-overlay" id="editMenuModal" data-modal-name="editMenuModal">';
            html += '<div class="modal" style="max-width: 600px;">';
            html += '<div class="modal-header">';
            html += '<h3><i class="bi bi-pencil"></i> 编辑菜单 - ' + escapeHtml(menuName) + '</h3>';
            html += '<button class="modal-close close-modal-btn">&times;</button>';
            html += '</div>';
            html += '<div class="modal-body">';
            html += '<form id="editMenuForm">';
            html += '<div class="form-group">';
            html += '<label><i class="bi bi-tag"></i> 菜单名称</label>';
            html += '<input type="text" class="form-control" name="menu_name" value="' + escapeHtml(menuName) + '" readonly>';
            html += '</div>';
            html += '<div class="form-group">';
            html += '<label><i class="bi bi-list-ul"></i> 菜单项</label>';
            html += '<div id="menuItemsContainer" class="menu-items-container"></div>';
            html += '</div>';
            html += '<div class="form-group">';
            html += '<button type="button" class="button-secondary" id="addMenuItemBtn"><i class="bi bi-plus"></i> 添加菜单项</button>';
            html += '</div>';
            html += '</form>';
            html += '</div>';
            html += '<div class="modal-footer">';
            html += '<button class="button-secondary cancel-modal-btn">取消</button>';
            html += '<button class="button-success" id="saveMenuBtn">保存菜单</button>';
            html += '</div>';
            html += '</div>';
            html += '</div>';
            
            $('body').append(html);
            
            loadMenuItems(menuName);
            
            $('#addMenuItemBtn').click(function() {
                addMenuItemEditor();
            });
            
            $('#saveMenuBtn').click(function() {
                saveMenu();
            });
            
            $('#editMenuModal').on('click', '.close-modal-btn, .cancel-modal-btn', function() {
                closeModal('editMenuModal');
            });
        }

        function loadMenuItems(menuName) {
            $.get('/admin/menu/getMenus', function(response) {
                if (response.success) {
                    var menuData = response.data[menuName];
                    var menuItems = menuData ? menuData.items : [];
                    
                    $('#menuItemsContainer').empty();
                    
                    if (menuItems.length > 0) {
                        menuItems.forEach(function(item) {
                            addMenuItemEditor(item.title, item.url);
                        });
                    } else {
                        addMenuItemEditor();
                    }
                }
            });
        }

        function addMenuItemEditor(title = '', url = '') {
            var itemHtml = '<div class="menu-item-editor">';
            itemHtml += '<div class="item-fields">';
            itemHtml += '<input type="text" class="form-control item-title" value="' + escapeHtml(title) + '" placeholder="链接标题">';
            itemHtml += '<input type="text" class="form-control item-url" value="' + escapeHtml(url) + '" placeholder="链接地址">';
            itemHtml += '</div>';
            itemHtml += '<button type="button" class="remove-btn remove-menu-item-btn"><i class="bi bi-x"></i></button>';
            itemHtml += '</div>';
            
            $('#menuItemsContainer').append(itemHtml);
        }

        function removeMenuItemEditor(btn) {
            $(btn).closest('.menu-item-editor').remove();
        }

        $(document).on('click', '.remove-menu-item-btn', function() {
            removeMenuItemEditor(this);
        });

        function saveMenu() {
            var menuName = $('input[name="menu_name"]').val();
            var menuItems = [];
            
            $('#menuItemsContainer .menu-item-editor').each(function() {
                var title = $(this).find('.item-title').val().trim();
                var url = $(this).find('.item-url').val().trim();
                
                if (title && url) {
                    menuItems.push({
                        title: title,
                        url: url
                    });
                }
            });
            
            $.post('/admin/menu/saveMenu', {
                menu_name: menuName,
                menu_items: menuItems
            }, function(response) {
                if (response.success) {
                    closeModal('editMenuModal');
                    loadMenus();
                    showNotice('菜单保存成功', 'success');
                } else {
                    showNotice(response.message || '保存失败', 'error');
                }
            }, 'json').fail(function() {
                showNotice('保存失败', 'error');
            });
        }

        function deleteMenu(menuName) {
            showConfirm('确定要删除菜单 "' + escapeHtml(menuName) + '" 吗？', function() {
                $.post('/admin/menu/deleteMenu', {
                    menu_name: menuName
                }, function(response) {
                    if (response.success) {
                        loadMenus();
                        showNotice('菜单删除成功', 'success');
                    } else {
                        showNotice(response.message || '删除失败', 'error');
                    }
                }, 'json').fail(function() {
                    showNotice('删除失败', 'error');
                });
            });
        }

        function escapeHtml(text) {
            var div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>