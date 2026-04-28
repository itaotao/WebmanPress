<?php $currentPage = 'widgets'; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>小工具 - WebmanPress</title>
    
    <?php include __DIR__ . '/components/styles.php'; ?>
    <style>
        /* 美化样式 */
        .widget-container {
            margin: 20px;
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .widget-header {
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

        .widget-header p {
            color: #475569;
            margin: 0;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .widget-header .button-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            font-weight: 600;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
        }

        .widget-header .button-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }
        
        .widget-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 25px;
        }
        
        .widget-position, .widget-available {
            background: var(--wp-card-bg);
            border: 1px solid var(--wp-border);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .widget-position:hover, .widget-available:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }
        
        .widget-position-header, .widget-available-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--wp-border);
            font-size: 15px;
            font-weight: 700;
            background: linear-gradient(135deg, #f8f9ff 0%, #f5f6ff 100%);
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .widget-position-header i, .widget-available-header i {
            font-size: 18px;
            color: #3b82f6;
        }
        
        .widget-position-body, .widget-available-body {
            padding: 16px;
            min-height: 220px;
            background: linear-gradient(180deg, #ffffff 0%, #fafbff 100%);
        }
        
        .widget-item {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 12px;
            cursor: move;
            transition: all 0.3s ease;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .widget-item:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.15);
            transform: translateY(-2px);
        }
        
        .widget-item:last-child {
            margin-bottom: 0;
        }
        
        .widget-item-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #1e293b;
        }
        
        .widget-item-type {
            font-size: 12px;
            color: #64748b;
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 4px;
        }
        
        .widget-empty {
            text-align: center;
            padding: 50px 20px;
            color: #94a3b8;
        }

        .widget-empty i {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
            opacity: 0.5;
        }
        
        .widget-actions {
            display: flex;
            gap: 8px;
        }
        
        .widget-btn {
            padding: 6px 12px;
            font-size: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #3b82f6;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .widget-btn:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            transform: translateY(-1px);
        }
        
        .widget-btn-danger {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            color: #dc2626;
        }

        .widget-btn-danger:hover {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }
        
        .widget-available-item {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 12px;
            cursor: grab;
            transition: all 0.3s ease;
        }

        .widget-available-item:active {
            cursor: grabbing;
        }

        /* 拖拽样式 */
        .dragging {
            opacity: 0.5;
            transform: scale(0.95);
        }

        .drop-zone-active {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.2) !important;
        }

        .drop-zone-active .widget-position-body {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%) !important;
        }

        .widget-item.dragging {
            opacity: 0.5;
        }

        .drop-indicator {
            height: 2px;
            background: linear-gradient(90deg, transparent, #3b82f6, transparent);
            margin: 4px 0;
            border-radius: 1px;
        }

        .widget-available-item:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.15);
            transform: translateY(-2px);
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        }
        
        .widget-available-item:last-child {
            margin-bottom: 0;
        }

        /* 模态框美化 */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.2s ease;
        }

        .modal {
            background: white;
            border-radius: 16px;
            width: 520px;
            max-width: 90%;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #f8f9ff 0%, #f5f6ff 100%);
        }

        .modal-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-header h3 i {
            color: #3b82f6;
        }

        .modal-close {
            background: #f1f5f9;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #64748b;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: #e5e7eb;
            color: #1e293b;
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 24px;
        }

        /* 表单美化 */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #fafbff;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: white;
        }

        .form-group .button-primary, .form-group .button-secondary {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
        }

        .form-group .button-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            border: none;
            color: white;
        }

        .form-group .button-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }

        .form-group .button-secondary {
            background: #f1f5f9;
            border: none;
            color: #374151;
        }

        .form-group .button-secondary:hover {
            background: #e5e7eb;
        }

        /* 通知美化 */
        .notice {
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* 小工具图标 */
        .widget-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b82f6;
            font-size: 24px;
        }
        
        @media (max-width: 782px) {
            .widget-content {
                grid-template-columns: 1fr;
            }

            .widget-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/components/header.php'; ?>
    <?php include __DIR__ . '/components/sidebar.php'; ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <h1 class="wp-heading-inline"><i class="bi bi-gear"></i> 小工具</h1>
        <hr class="wp-header-end">

        <div class="widget-container">
            <div class="widget-header">
                <p><i class="bi bi-info-circle"></i> 将小工具拖放到侧边栏或其他区域</p>
                <button class="button-primary" id="addWidgetBtn">
                    <i class="bi bi-plus-lg"></i> 添加小工具
                </button>
            </div>

            <div class="widget-content">
                <!-- 可用小工具 -->
                <div class="widget-available">
                    <div class="widget-available-header">
                        <i class="bi bi-box-seam"></i> 可用小工具
                    </div>
                    <div class="widget-available-body" id="availableWidgets">
                        <!-- 动态加载 -->
                    </div>
                </div>

                <!-- 小工具位置 -->
                <div class="widget-positions">
                    <div class="widget-position" data-position="header" style="margin-bottom: 25px;">
                        <div class="widget-position-header">
                            <i class="bi bi-menu-button-wide"></i> 页眉导航栏
                        </div>
                        <div class="widget-position-body widget-container" id="headerWidgets">
                            <!-- 动态加载 -->
                        </div>
                    </div>
                    
                    <div class="widget-position" data-position="sidebar" style="margin-bottom: 25px;">
                        <div class="widget-position-header">
                            <i class="bi bi-sidebar"></i> 侧边栏
                        </div>
                        <div class="widget-position-body widget-container" id="sidebarWidgets">
                            <!-- 动态加载 -->
                        </div>
                    </div>

                    <div class="widget-position" data-position="footer">
                        <div class="widget-position-header">
                            <i class="bi bi-sticky"></i> 页脚
                        </div>
                        <div class="widget-position-body widget-container" id="footerWidgets">
                            <!-- 动态加载 -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>

    <?php include __DIR__ . '/components/scripts.php'; ?>

    <script>
        var availableMenus = {}; // 全局菜单变量
        
        $(document).ready(function() {
            loadWidgetDefinitions();
            loadWidgets();
            loadMenus();
            setupEventListeners();
        });

        function setupEventListeners() {
            $('#addWidgetBtn').on('click', function() {
                showAddWidgetModal();
            });
        }

        function loadMenus() {
            $.get('/admin/menu/getMenus', function(response) {
                if (response.success) {
                    availableMenus = response.data;
                }
            });
        }

        function loadWidgetDefinitions() {
            $.get('/admin/widget/getDefinitions', function(response) {
                if (response.success) {
                    renderAvailableWidgets(response.data);
                    // 在加载可用小工具后也初始化拖拽
                    setTimeout(function() {
                        initDragAndDrop();
                    }, 50);
                }
            });
        }

        function renderAvailableWidgets(widgets) {
            var container = $('#availableWidgets');
            container.empty();

            if (widgets.length === 0) {
                container.html('<div class="widget-empty"><i class="bi bi-inbox"></i>暂无可用小工具</div>');
                return;
            }

            widgets.forEach(function(widget, index) {
                var item = $('<div class="widget-available-item"></div>');
                item.data('widget-slug', widget.widget_slug);
                item.data('widget-name', widget.widget_name);
                item.data('widget', widget);
                item.css('animation-delay', (index * 0.05) + 's');
                
                item.html(
                    '<div class="widget-item-title">' +
                    '<span style="display:flex;align-items:center;gap:10px;">' +
                    '<div class="widget-icon"><i class="bi ' + (widget.widget_icon || 'bi-box') + '"></i></div>' +
                    escapeHtml(widget.widget_name) + 
                    '</span>' +
                    '</div>' +
                    '<div class="widget-item-type">' + escapeHtml(widget.widget_description || '') + '</div>'
                );

                item.on('click', function() {
                    showAddWidgetModal(widget);
                });

                container.append(item);
            });
        }

        function loadWidgets() {
            $.get('/admin/widget/getWidgets', function(response) {
                if (response.success) {
                    renderWidgets(response.data);
                }
            });
        }

        function renderWidgets(widgets) {
            // 先获取小工具定义，确保图标映射正确
            $.get('/admin/widget/getDefinitions', function(response) {
                var widgetDefs = response.success ? response.data : [];
                window.widgetDefinitions = widgetDefs; // 保存到全局
                var iconMap = {};
                widgetDefs.forEach(function(def) {
                    iconMap[def.widget_slug] = def.widget_icon;
                });
                
                renderWidgetPosition('headerWidgets', widgets['header'] || [], 'header', iconMap);
                renderWidgetPosition('sidebarWidgets', widgets['sidebar'] || [], 'sidebar', iconMap);
                renderWidgetPosition('footerWidgets', widgets['footer'] || [], 'footer', iconMap);
                
                // 渲染完成后初始化拖拽
                setTimeout(function() {
                    initDragAndDrop();
                }, 100);
            });
        }

        function renderWidgetPosition(containerId, widgets, position, iconMap) {
            var container = $('#' + containerId);
            container.empty();

            if (widgets.length === 0) {
                container.html('<div class="widget-empty"><i class="bi bi-inbox"></i>拖放小工具到这里</div>');
                return;
            }

            widgets.forEach(function(widget, index) {
                var item = $('<div class="widget-item"></div>');
                item.data('position', position);
                item.data('index', index);
                item.data('widget', widget);
                item.css('animation-delay', (index * 0.05) + 's');
                
                var widgetIcon = iconMap[widget.type] || 'bi-box';
                
                item.html(
                    '<div class="widget-item-title">' +
                    '<span style="display:flex;align-items:center;gap:10px;">' +
                    '<div class="widget-icon"><i class="bi ' + widgetIcon + '"></i></div>' +
                    escapeHtml(widget.title || '未命名') + 
                    '</span>' +
                    '<div class="widget-actions">' +
                    '<button class="widget-btn" onclick="editWidget(\'' + position + '\', ' + index + ')"><i class="bi bi-pencil"></i> 编辑</button>' +
                    '<button class="widget-btn widget-btn-danger" onclick="deleteWidget(\'' + position + '\', ' + index + ')"><i class="bi bi-trash"></i> 删除</button>' +
                    '</div>' +
                    '</div>' +
                    '<div class="widget-item-type">' + escapeHtml(widget.type || 'text') + '</div>'
                );

                container.append(item);
            });
        }

        function showAddWidgetModal(selectedWidget = null) {
            $.get('/admin/widget/getDefinitions', function(response) {
                if (!response.success) {
                    showNotice('加载小工具定义失败', 'error');
                    return;
                }

                var widgetDefinitions = response.data;
                var html = '<div>';
                html += '<form id="addWidgetForm">';
                
                html += '<div class="form-group">';
                html += '<label><i class="bi bi-blockquote-right"></i> 小工具类型</label>';
                html += '<select id="widgetTypeSelect" class="form-control">';
                
                widgetDefinitions.forEach(function(widget) {
                    var selected = selectedWidget && selectedWidget.widget_slug === widget.widget_slug ? 'selected' : '';
                    html += '<option value="' + widget.widget_slug + '" ' + selected + '>' + widget.widget_name + '</option>';
                });
                
                html += '</select>';
                html += '</div>';
                
                html += '<div class="form-group">';
                html += '<label><i class="bi bi-fonts"></i> 标题</label>';
                html += '<input type="text" id="widgetTitle" class="form-control" placeholder="输入小工具标题" value="' + (selectedWidget ? (selectedWidget.default_title || '') : '') + '">';
                html += '</div>';
                
                html += '<div class="form-group">';
                html += '<label><i class="bi bi-geo-alt"></i> 位置</label>';
                html += '<select id="widgetPositionSelect" class="form-control">';
                // 显示3个位置选项
                html += '<option value="sidebar">侧边栏</option>';
                html += '<option value="footer">页脚</option>';
                html += '<option value="header">页眉导航栏</option>';
                html += '</select>';
                html += '</div>';
                
                html += '<div id="widgetOptionsContainer"></div>';
                
                html += '<div class="form-group" style="margin-top:25px;display:flex;gap:12px;">';
                html += '<button type="submit" class="button-primary" style="flex:1;"><i class="bi bi-check-lg"></i> 保存</button>';
                html += '<button type="button" class="button-secondary" style="flex:1;" onclick="$.modal.close();"><i class="bi bi-x-lg"></i> 取消</button>';
                html += '</div>';
                
                html += '</form>';
                html += '</div>';

                showModal('添加小工具', html, function() {
                    var widgetType = $('#widgetTypeSelect').val();
                    var widgetTitle = $('#widgetTitle').val().trim();
                    var widgetPosition = $('#widgetPositionSelect').val();

                    if (!widgetTitle) {
                        showNotice('请输入小工具标题', 'error');
                        return false;
                    }
                    
                    // 收集选项
                    var widgetOptions = {};
                    $('#widgetOptionsContainer .option-field').each(function() {
                        var name = $(this).data('name');
                        var type = $(this).data('type');
                        var input = $(this).find('input, select, textarea');
                        
                        if (type === 'number') {
                            widgetOptions[name] = parseInt(input.val());
                        } else if (type === 'checkbox') {
                            widgetOptions[name] = input.is(':checked');
                        } else {
                            widgetOptions[name] = input.val();
                        }
                    });

                    $.post('/admin/widget/save', {
                        widget_type: widgetType,
                        widget_title: widgetTitle,
                        widget_position: widgetPosition,
                        widget_options: JSON.stringify(widgetOptions)
                    }, function(response) {
                        if (response.success) {
                            $.modal.close();
                            loadWidgets();
                            showNotice('小工具保存成功', 'success');
                        } else {
                            showNotice(response.message || '保存失败', 'error');
                        }
                    }, 'json').fail(function() {
                        showNotice('保存失败', 'error');
                    });

                    return false;
                });

                $('#addWidgetForm').on('submit', function(e) {
                    e.preventDefault();
                    $('#addWidgetForm').closest('.modal').find('.button-primary').click();
                });
                
                // 监听小工具类型变化，更新选项
                $('#widgetTypeSelect').on('change', function() {
                    var selectedType = $(this).val();
                    var widgetDef = widgetDefinitions.find(function(w) { 
                        return w.widget_slug === selectedType; 
                    });
                    
                    if (widgetDef && widgetDef.options_schema) {
                        var schema = JSON.parse(widgetDef.options_schema || '{}');
                        renderWidgetOptions(schema, {});
                    } else {
                        $('#widgetOptionsContainer').empty();
                    }
                });
                
                // 初始渲染选项
                if (selectedWidget && selectedWidget.options_schema) {
                    var schema = JSON.parse(selectedWidget.options_schema || '{}');
                    renderWidgetOptions(schema, {});
                }
            });
        }

        function editWidget(position, index) {
            // 先加载所有小工具，获取要编辑的小工具
            $.get('/admin/widget/getWidgets', function(response) {
                if (!response.success) {
                    showNotice('加载小工具失败', 'error');
                    return;
                }
                
                var widgets = response.data;
                if (!widgets[position] || !widgets[position][index]) {
                    showNotice('找不到该小工具', 'error');
                    return;
                }
                
                var widget = widgets[position][index];
                
                // 加载小工具定义
                $.get('/admin/widget/getDefinitions', function(response) {
                    if (!response.success) {
                        showNotice('加载小工具定义失败', 'error');
                        return;
                    }
                    
                    var widgetDefinitions = response.data;
                    var widgetDef = widgetDefinitions.find(function(w) { 
                        return w.widget_slug === widget.type; 
                    });
                    
                    var html = '<div>';
                    html += '<form id="editWidgetForm">';
                    
                    // 显示小工具类型（不可编辑）
                    html += '<div class="form-group">';
                    html += '<label><i class="bi bi-blockquote-right"></i> 小工具类型</label>';
                    html += '<div class="form-control" style="background:#f0f2f5;">' + (widgetDef ? widgetDef.widget_name : widget.type) + '</div>';
                    html += '<input type="hidden" id="widgetType" value="' + widget.type + '">';
                    html += '<input type="hidden" id="widgetPosition" value="' + position + '">';
                    html += '<input type="hidden" id="widgetIndex" value="' + index + '">';
                    html += '</div>';
                    
                    // 标题
                    html += '<div class="form-group">';
                    html += '<label><i class="bi bi-fonts"></i> 标题</label>';
                    html += '<input type="text" id="widgetTitle" class="form-control" placeholder="输入小工具标题" value="' + (widget.title || '') + '">';
                    html += '</div>';
                    
                    // 小工具选项
                    html += '<div id="widgetOptionsContainer"></div>';
                    
                    html += '<div class="form-group" style="margin-top:25px;display:flex;gap:12px;">';
                    html += '<button type="submit" class="button-primary" style="flex:1;"><i class="bi bi-check-lg"></i> 保存</button>';
                    html += '<button type="button" class="button-secondary" style="flex:1;" onclick="$.modal.close();"><i class="bi bi-x-lg"></i> 取消</button>';
                    html += '</div>';
                    
                    html += '</form>';
                    html += '</div>';
                    
                    showModal('编辑小工具', html, function() {
                        var widgetTitle = $('#widgetTitle').val().trim();
                        var widgetPosition = $('#widgetPosition').val();
                        var widgetIndex = parseInt($('#widgetIndex').val());
                        
                        if (!widgetTitle) {
                            showNotice('请输入小工具标题', 'error');
                            return false;
                        }
                        
                        // 收集选项
                        var widgetOptions = {};
                        $('#widgetOptionsContainer .option-field').each(function() {
                            var name = $(this).data('name');
                            var type = $(this).data('type');
                            var input = $(this).find('input, select, textarea');
                            
                            if (type === 'number') {
                                widgetOptions[name] = parseInt(input.val());
                            } else if (type === 'checkbox') {
                                widgetOptions[name] = input.is(':checked');
                            } else {
                                widgetOptions[name] = input.val();
                            }
                        });
                        
                        $.post('/admin/widget/edit', {
                            position: widgetPosition,
                            index: widgetIndex,
                            widget_title: widgetTitle,
                            widget_options: JSON.stringify(widgetOptions)
                        }, function(response) {
                            if (response.success) {
                                $.modal.close();
                                loadWidgets();
                                showNotice('小工具更新成功', 'success');
                            } else {
                                showNotice(response.message || '更新失败', 'error');
                            }
                        }, 'json').fail(function() {
                            showNotice('更新失败', 'error');
                        });
                        
                        return false;
                    });
                    
                    $('#editWidgetForm').on('submit', function(e) {
                        e.preventDefault();
                        $('#editWidgetForm').closest('.modal').find('.button-primary').click();
                    });
                    
                    // 渲染选项
                    if (widgetDef && widgetDef.options_schema) {
                        var schema = JSON.parse(widgetDef.options_schema || '{}');
                        renderWidgetOptions(schema, widget.options || {});
                    }
                });
            });
        }
        
        function renderWidgetOptions(schema, currentOptions) {
            var container = $('#widgetOptionsContainer');
            container.empty();
            
            for (var name in schema) {
                if (schema.hasOwnProperty(name)) {
                    var field = schema[name];
                    var fieldHtml = '<div class="form-group option-field" data-name="' + name + '" data-type="' + field.type + '">';
                    fieldHtml += '<label><i class="bi bi-sliders"></i> ' + field.label + '</label>';
                    
                    var currentValue = currentOptions[name] !== undefined ? currentOptions[name] : field.default;
                    
                    if (field.type === 'number') {
                        fieldHtml += '<input type="number" class="form-control" name="' + name + '" value="' + (currentValue || field.default || '') + '"' + 
                            (field.min !== undefined ? ' min="' + field.min + '"' : '') + 
                            (field.max !== undefined ? ' max="' + field.max + '"' : '') + '>';
                    } else if (field.type === 'textarea') {
                        fieldHtml += '<textarea class="form-control" name="' + name + '" rows="5">' + (currentValue || field.default || '') + '</textarea>';
                    } else if (field.type === 'select') {
                        fieldHtml += '<select class="form-control" name="' + name + '">';
                        
                        // 特殊处理：如果是menu_name字段，使用动态菜单列表
                        if (name === 'menu_name') {
                            if (Object.keys(availableMenus).length === 0) {
                                fieldHtml += '<option value="">暂无菜单，请先添加菜单</option>';
                            } else {
                                fieldHtml += '<option value="">请选择菜单</option>';
                                for (var menuKey in availableMenus) {
                                    if (availableMenus.hasOwnProperty(menuKey)) {
                                        fieldHtml += '<option value="' + menuKey + '" ' + (currentValue == menuKey ? 'selected' : '') + '>' + availableMenus[menuKey].name + '</option>';
                                    }
                                }
                            }
                        } else if (field.options) {
                            for (var val in field.options) {
                                if (field.options.hasOwnProperty(val)) {
                                    fieldHtml += '<option value="' + val + '" ' + (currentValue == val ? 'selected' : '') + '>' + field.options[val] + '</option>';
                                }
                            }
                        }
                        fieldHtml += '</select>';
                    } else if (field.type === 'checkbox') {
                        fieldHtml += '<div style="margin-top:8px;"><input type="checkbox" id="option_' + name + '" name="' + name + '" ' + (currentValue ? 'checked' : '') + '>';
                        fieldHtml += '<label for="option_' + name + '" style="margin-left:8px;">' + field.label + '</label></div>';
                    } else {
                        fieldHtml += '<input type="text" class="form-control" name="' + name + '" value="' + (currentValue || field.default || '') + '">';
                    }
                    
                    fieldHtml += '</div>';
                    container.append(fieldHtml);
                }
            }
        }

        function deleteWidget(position, index) {
            showConfirm('确定要删除这个小工具吗？', function() {
                $.post('/admin/widget/delete', {
                    position: position,
                    index: index
                }, function(response) {
                    if (response.success) {
                        loadWidgets();
                        showNotice('小工具删除成功', 'success');
                    } else {
                        showNotice(response.message || '删除失败', 'error');
                    }
                }, 'json').fail(function() {
                    showNotice('删除失败', 'error');
                });
            });
        }

        function showModal(title, content, onSave) {
            var modalHtml = `
                <div class="modal-overlay" id="modalOverlay">
                    <div class="modal">
                        <div class="modal-header">
                            <h3><i class="bi bi-gear"></i> ${title}</h3>
                            <button class="modal-close" id="modalCloseBtn">&times;</button>
                        </div>
                        <div class="modal-body">${content}</div>
                    </div>
                </div>
            `;

            $('body').append(modalHtml);

            var $modal = $('#modalOverlay');
            
            $modal.find('#modalCloseBtn').on('click', function() {
                $modal.fadeOut(200, function() {
                    $(this).remove();
                });
            });

            $modal.find('.button-primary').on('click', function(e) {
                if (onSave) {
                    var result = onSave();
                    if (result === false) {
                        e.preventDefault();
                        return;
                    }
                }
            });

            $modal.on('click', function(e) {
                if (e.target === this) {
                    $(this).fadeOut(200, function() {
                        $(this).remove();
                    });
                }
            });

            $.modal = {
                close: function() {
                    $modal.fadeOut(200, function() {
                        $(this).remove();
                    });
                }
            };
        }

        function showConfirm(message, onConfirm, onCancel) {
            var html = `
                <div style="text-align: center;">
                    <i class="bi bi-exclamation-triangle" style="font-size: 48px; color: #f59e0b; margin-bottom: 20px;"></i>
                    <p style="font-size: 16px; color: #374151; margin-bottom: 24px;">${message}</p>
                    <div style="display: flex; gap: 12px;">
                        <button class="button-primary" id="confirmBtn" style="flex: 1;"><i class="bi bi-check-lg"></i> 确定</button>
                        <button class="button-secondary" id="cancelBtn" style="flex: 1;"><i class="bi bi-x-lg"></i> 取消</button>
                    </div>
                </div>
            `;
            
            showModal('确认操作', html, function() {});
            
            $('#confirmBtn').on('click', function() {
                $.modal.close();
                if (onConfirm) onConfirm();
            });
            
            $('#cancelBtn').on('click', function() {
                $.modal.close();
                if (onCancel) onCancel();
            });
        }

        function showNotice(message, type = 'success') {
            var noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
            var icon = type === 'success' ? 'bi-check-circle' : 'bi-x-circle';
            var bgColor = type === 'success' ? '#3b82f6' : '#d63638';
            
            var noticeHtml = `
                <div class="notice ${noticeClass}" style="margin:20px;padding:16px 20px;border-radius:10px;border-left:4px solid ${bgColor};background:linear-gradient(135deg, #ffffff 0%, #f0f4ff 100%);box-shadow:0 4px 15px rgba(0,0,0,0.08);">
                    <p style="margin:0;font-weight:600;display:flex;align-items:center;gap:10px;"><i class="bi ${icon}" style="font-size:18px;color:${bgColor};"></i> ${message}</p>
                </div>
            `;
            
            $('#wpcontent').prepend(noticeHtml);
            
            setTimeout(function() {
                $('.notice').fadeOut(400, function() {
                    $(this).remove();
                });
            }, 3000);
        }

        function escapeHtml(text) {
            if (!text) return '';
            var map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return String(text).replace(/[&<>"']/g, function(m) {
                return map[m];
            });
        }

        // 拖拽功能
        let currentDraggingWidget = null;
        let currentDragPosition = null;

        function initDragAndDrop() {
            // 解绑旧事件防止重复绑定
            $('.widget-available-item').off('dragstart dragend');
            $('.widget-item').off('dragstart dragend');
            $('.widget-position').off('dragover dragleave drop');

            // 绑定可用小工具的拖拽事件
            $('.widget-available-item').each(function(index) {
                this.setAttribute('draggable', 'true');
                this.setAttribute('data-widget-slug', $(this).data('widget-slug'));
                this.setAttribute('data-widget-name', $(this).data('widget-name'));
                
                $(this).on('dragstart', function(e) {
                    if (currentDraggingWidget) return; // 防止重复拖拽
                    currentDraggingWidget = {
                        type: 'available',
                        slug: $(this).data('widget-slug'),
                        name: $(this).data('widget-name')
                    };
                    $(this).addClass('dragging');
                    e.originalEvent.dataTransfer.effectAllowed = 'copy';
                    e.originalEvent.dataTransfer.setData('text/plain', JSON.stringify(currentDraggingWidget));
                });
                
                $(this).on('dragend', function(e) {
                    $(this).removeClass('dragging');
                    currentDraggingWidget = null;
                    $('.drop-zone-active').removeClass('drop-zone-active');
                });
            });

            // 绑定已添加小工具的拖拽事件
            $('.widget-item').each(function() {
                this.setAttribute('draggable', 'true');
                
                $(this).on('dragstart', function(e) {
                    if (currentDraggingWidget) return; // 防止重复拖拽
                    var widgetPosition = $(this).closest('.widget-position').data('position');
                    var widgetIndex = $(this).index();
                    
                    currentDraggingWidget = {
                        type: 'existing',
                        position: widgetPosition,
                        index: widgetIndex
                    };
                    $(this).addClass('dragging');
                    e.originalEvent.dataTransfer.effectAllowed = 'move';
                    e.originalEvent.dataTransfer.setData('text/plain', JSON.stringify(currentDraggingWidget));
                });
                
                $(this).on('dragend', function(e) {
                    $(this).removeClass('dragging');
                    currentDraggingWidget = null;
                    $('.drop-zone-active').removeClass('drop-zone-active');
                    $('.drop-indicator').remove();
                });
            });

            // 绑定放置区域的事件
            $('.widget-position').each(function() {
                var position = $(this).data('position');
                var $container = $(this).find('.widget-container');
                
                $(this).on('dragover', function(e) {
                    e.preventDefault();
                    $(this).addClass('drop-zone-active');
                });
                
                $(this).on('dragleave', function(e) {
                    if (!e.relatedTarget || !$(this).is(e.relatedTarget)) {
                        $(this).removeClass('drop-zone-active');
                    }
                });
                
                $(this).on('drop', function(e) {
                    e.preventDefault();
                    e.stopPropagation(); // 阻止事件冒泡
                    $(this).removeClass('drop-zone-active');
                    handleDrop(position, $container);
                });
            });
        }

        var isProcessingDrop = false; // 防止重复处理标志

        function handleDrop(position, $container) {
            if (!currentDraggingWidget || isProcessingDrop) return;
            
            isProcessingDrop = true; // 设置处理中标志
            
            if (currentDraggingWidget.type === 'available') {
                // 直接添加新小工具
                $.post('/admin/widget/save', {
                    widget_type: currentDraggingWidget.slug,
                    widget_title: currentDraggingWidget.name,
                    widget_position: position
                }, function(response) {
                    if (response.success) {
                        loadWidgets();
                        showNotice('小工具添加成功', 'success');
                    } else {
                        showNotice(response.message || '添加失败', 'error');
                    }
                    isProcessingDrop = false; // 处理完成，重置标志
                }, 'json').fail(function() {
                    showNotice('添加失败', 'error');
                    isProcessingDrop = false; // 处理完成，重置标志
                });
            } else if (currentDraggingWidget.type === 'existing') {
                // 这里可以添加移动小工具的逻辑
                showNotice('移动小工具功能开发中', 'error');
                isProcessingDrop = false; // 处理完成，重置标志
            }
            
            currentDraggingWidget = null; // 清空拖拽状态
        }

        // 页面初始化
        $(document).ready(function() {
            loadWidgetDefinitions();
            loadWidgets();
        });
    </script>

    <?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
