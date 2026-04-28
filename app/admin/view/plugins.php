<?php $currentPage = 'plugins'; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>插件 - WebmanPress</title>
    
    <?php include __DIR__ . '/components/styles.php'; ?>
    <style>
        /* 美化样式 */
        .plugin-container {
            margin: 20px;
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .plugin-header {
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

        .plugin-header h2 {
            color: #1e293b;
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .plugin-header h2 i {
            font-size: 28px;
            color: #3b82f6;
        }

        .plugin-header .button-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            font-weight: 600;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
        }

        .plugin-header .button-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }
        
        .plugin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 24px;
        }
        
        .plugin-card {
            background: var(--wp-card-bg);
            border: 2px solid var(--wp-border);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .plugin-card:hover {
            border-color: #3b82f6;
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(59, 130, 246, 0.15);
        }
        
        .plugin-card-header {
            padding: 20px;
            background: linear-gradient(135deg, #f8f9ff 0%, #f5f6ff 100%);
            border-bottom: 1px solid var(--wp-border);
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .plugin-icon {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b82f6;
            font-size: 36px;
            flex-shrink: 0;
        }
        
        .plugin-info {
            flex: 1;
        }
        
        .plugin-info h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .plugin-info .version {
            display: inline-block;
            margin-top: 6px;
            background: #dbeafe;
            color: #3b82f6;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .plugin-card-body {
            padding: 20px;
        }
        
        .plugin-card-body p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .plugin-card-footer {
            padding: 16px 20px;
            background: linear-gradient(135deg, #fafafa 0%, #f5f5f5 100%);
            border-top: 1px solid var(--wp-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .status-badge.active {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
        }
        
        .status-badge.inactive {
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            color: #6b7280;
        }
        
        .plugin-actions {
            display: flex;
            gap: 10px;
        }
        
        .plugin-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .plugin-btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
        }

        .plugin-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }
        
        .plugin-btn-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
        }
        
        .plugin-btn-warning:hover {
            background: linear-gradient(135deg, #fde68a 0%, #fbbf24 100%);
        }
        
        .plugin-btn-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
        }
        
        .plugin-btn-danger:hover {
            background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
        }
        
        .plugin-btn-secondary {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            color: #475569;
        }
        
        .plugin-btn-secondary:hover {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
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

        /* 文件上传美化 */
        .file-upload-area {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            transition: all 0.3s ease;
            background: #fafbff;
        }

        .file-upload-area:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }

        .file-upload-area i {
            font-size: 48px;
            color: #3b82f6;
            margin-bottom: 16px;
        }

        .file-upload-area p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .file-upload-area input[type="file"] {
            display: none;
        }

        @media (max-width: 768px) {
            .plugin-grid {
                grid-template-columns: 1fr;
            }

            .plugin-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .plugin-card-footer {
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/components/header.php'; ?>
    <?php include __DIR__ . '/components/sidebar.php'; ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <h1 class="wp-heading-inline"><i class="bi bi-plug"></i> 插件</h1>
        <hr class="wp-header-end">

        <div class="plugin-container">
            <div class="plugin-header">
                <h2><i class="bi bi-puzzle"></i> 插件管理</h2>
                <button class="button-primary" id="uploadPluginBtn">
                    <i class="bi bi-cloud-upload"></i> 上传插件
                </button>
            </div>

            <div class="plugin-grid" id="pluginGrid">
                <?php foreach ($plugins as $index => $plugin) : ?>
                <div class="plugin-card" style="animation-delay: <?php echo $index * 0.05; ?>s;">
                    <div class="plugin-card-header">
                        <div class="plugin-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div class="plugin-info">
                            <h3><?php echo htmlspecialchars($plugin['name']); ?></h3>
                            <span class="version">v<?php echo htmlspecialchars($plugin['version'] ?? '1.0'); ?></span>
                            <?php if (isset($plugin['is_system']) && $plugin['is_system']) : ?>
                                <span class="version" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #92400e; margin-left: 8px;">系统插件</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="plugin-card-body">
                        <p><?php echo htmlspecialchars($plugin['description'] ?? '暂无描述'); ?></p>
                    </div>
                    <div class="plugin-card-footer">
                        <span class="status-badge <?php echo $plugin['active'] ? 'active' : 'inactive'; ?>">
                            <i class="bi <?php echo $plugin['active'] ? 'bi-check-circle' : 'bi-x-circle'; ?>"></i>
                            <?php echo $plugin['active'] ? '已激活' : '未激活'; ?>
                        </span>
                        <div class="plugin-actions">
                            <?php if (isset($plugin['is_system']) && $plugin['is_system']) : ?>
                                <span class="plugin-btn plugin-btn-warning" style="opacity: 0.6; cursor: not-allowed;" title="系统插件不可停用">
                                    <i class="bi bi-lock"></i> 系统插件
                                </span>
                            <?php else : ?>
                                <?php if ($plugin['active']) : ?>
                                <a href="/admin/plugin/deactivate/<?php echo $plugin['slug']; ?>" class="plugin-btn plugin-btn-warning">
                                    <i class="bi bi-power"></i> 停用
                                </a>
                                <?php else : ?>
                                <a href="/admin/plugin/activate/<?php echo $plugin['slug']; ?>" class="plugin-btn plugin-btn-primary">
                                    <i class="bi bi-play"></i> 激活
                                </a>
                                <?php endif; ?>
                                
                                <?php if (isset($plugin['has_settings']) && $plugin['has_settings']) : ?>
                                <a href="/admin/plugin/settings/<?php echo $plugin['slug']; ?>" class="plugin-btn plugin-btn-secondary">
                                    <i class="bi bi-gear"></i> 设置
                                </a>
                                <?php endif; ?>
                                
                                <button type="button" class="plugin-btn plugin-btn-danger" onclick="deletePlugin('<?php echo $plugin['slug']; ?>');">
                                    <i class="bi bi-trash"></i> 删除
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if (empty($plugins)) : ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; color: #94a3b8;">
                    <i class="bi bi-inbox" style="font-size: 64px; margin-bottom: 20px; display: block; opacity: 0.5;"></i>
                    <p style="font-size: 16px; margin: 0;">暂无插件，点击上方按钮上传</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>

    <?php include __DIR__ . '/components/scripts.php'; ?>

    <script>
        $(document).ready(function() {
            setupEventListeners();
        });

        function setupEventListeners() {
            // 使用 .off() 确保不会重复绑定事件
            $('#uploadPluginBtn').off('click').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                showUploadModal();
            });
        }

        function showUploadModal() {
            var html = `
                <div>
                    <form id="uploadPluginForm" enctype="multipart/form-data">
                        <div class="form-group">
                            <label><i class="bi bi-file-zip"></i> 选择插件包</label>
                            <div class="file-upload-area" id="fileDropArea">
                                <i class="bi bi-cloud-upload"></i>
                                <p>点击或拖拽上传 .zip 文件</p>
                                <input type="file" name="plugin" id="pluginFile" accept=".zip" required>
                            </div>
                            <div id="selectedFileName" style="margin-top: 10px; padding: 10px; background: #f1f5f9; border-radius: 8px; display: none; align-items: center; gap: 8px;">
                                <i class="bi bi-file-zip" style="color: #3b82f6;"></i>
                                <span></span>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top: 25px; display: flex; gap: 12px;">
                            <button type="button" class="button-primary" id="doUploadBtn" style="flex: 1;"><i class="bi bi-upload"></i> 上传</button>
                            <button type="button" class="button-secondary" style="flex: 1;" onclick="$.modal.close();"><i class="bi bi-x-lg"></i> 取消</button>
                        </div>
                    </form>
                </div>
            `;

            showModal('上传插件', html);
            
            // 文件选择处理
            var $fileDropArea = $('#fileDropArea');
            var $pluginFile = $('#pluginFile');
            var $selectedFileName = $('#selectedFileName');
            var selectedFile = null; // 使用变量保存选中的文件

            // 先解绑所有可能的旧事件，再绑定新事件
            $fileDropArea.off('click dragover dragleave drop');
            $pluginFile.off('click change');
            $('#doUploadBtn').off('click');

            $fileDropArea.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                // 使用 setTimeout 避免可能的事件冲突
                setTimeout(function() {
                    $pluginFile[0].click();
                }, 0);
            });

            $pluginFile.on('click', function(e) {
                e.stopPropagation();
            });

            $pluginFile.on('change', function(e) {
                e.stopPropagation();
                var file = e.target.files[0];
                if (file) {
                    selectedFile = file; // 保存文件引用
                    $selectedFileName.show();
                    $selectedFileName.find('span').text(file.name);
                }
            });

            // 拖拽支持
            $fileDropArea.on('dragover', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).css('border-color', '#3b82f6').css('background', '#eff6ff');
            });

            $fileDropArea.on('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).css('border-color', '#cbd5e1').css('background', '#fafbff');
            });

            $fileDropArea.on('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).css('border-color', '#cbd5e1').css('background', '#fafbff');
                var files = e.originalEvent.dataTransfer.files;
                if (files.length > 0 && files[0].name.endsWith('.zip')) {
                    selectedFile = files[0]; // 使用变量保存文件引用
                    $selectedFileName.show();
                    $selectedFileName.find('span').text(files[0].name);
                }
            });

            // 直接绑定上传按钮的点击事件
            $('#doUploadBtn').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var file = selectedFile || $('#pluginFile')[0].files[0];
                if (!file) {
                    showNotice('请选择插件文件', 'error');
                    return;
                }

                var formData = new FormData();
                formData.append('plugin', file);
                
                $.ajax({
                    url: '/admin/plugin/upload',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        var isSuccess = false;
                        if (typeof res === 'object') {
                            isSuccess = res.success === true;
                        } else if (typeof res === 'string') {
                            isSuccess = res.indexOf('成功') !== -1;
                        }
                        
                        if (isSuccess) {
                            $.modal.close();
                            showNotice('上传成功', 'success');
                            setTimeout(function() { location.reload(); }, 1000);
                        } else {
                            showNotice('上传失败', 'error');
                        }
                    },
                    error: function() {
                        showNotice('上传失败', 'error');
                    }
                });
            });

            // 移除这个会导致无限循环的 submit 监听器
            // 改为直接在按钮点击时处理，不通过表单提交触发
        }

        function showModal(title, content) {
            // 先移除可能存在的旧模态框
            $('#modalOverlay').remove();
            
            var modalHtml = `
                <div class="modal-overlay" id="modalOverlay">
                    <div class="modal">
                        <div class="modal-header">
                            <h3><i class="bi bi-upload"></i> ${title}</h3>
                            <button class="modal-close" id="modalCloseBtn">&times;</button>
                        </div>
                        <div class="modal-body">${content}</div>
                    </div>
                </div>
            `;

            $('body').append(modalHtml);

            var $modal = $('#modalOverlay');
            
            $modal.find('#modalCloseBtn').off('click').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $modal.fadeOut(200, function() {
                    $(this).remove();
                });
            });

            $modal.off('click').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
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
            
            showModal('确认操作', html);
            
            $('#confirmBtn').on('click', function() {
                $.modal.close();
                if (onConfirm) onConfirm();
            });
            
            $('#cancelBtn').on('click', function() {
                $.modal.close();
                if (onCancel) onCancel();
            });
        }

        function deletePlugin(slug) {
            showConfirm('确定要删除这个插件吗？', function() {
                window.location.href = '/admin/plugin/delete/' + slug;
            });
        }

        function showNotice(message, type = 'success') {
            var noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
            var icon = type === 'success' ? 'bi-check-circle' : 'bi-x-circle';
            var bgColor = type === 'success' ? '#3b82f6' : '#d63638';
            
            var noticeHtml = `
                <div class="notice ${noticeClass}" style="margin: 20px; padding: 16px 20px; border-radius: 10px; border-left: 4px solid ${bgColor}; background: linear-gradient(135deg, #ffffff 0%, #f0f4ff 100%); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);">
                    <p style="margin: 0; font-weight: 600; display: flex; align-items: center; gap: 10px;"><i class="bi ${icon}" style="font-size: 18px; color: ${bgColor};"></i> ${message}</p>
                </div>
            `;
            
            $('#wpcontent').prepend(noticeHtml);
            
            setTimeout(function() {
                $('.notice').fadeOut(400, function() {
                    $(this).remove();
                });
            }, 3000);
        }
    </script>

    <?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
