<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>媒体库 - WebmanPress 后台管理</title>

    <!-- Bootstrap 3.3.7 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 公共样式 -->
    <?php include __DIR__ . '/components/styles.php'; ?>

    <style>
        /* 媒体库专用样式 */
        .media-header {
            background: #fff;
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .media-header h1 {
            font-size: 22px;
            font-weight: 600;
            color: #1a1a1a;
            margin: 0;
        }

        .upload-btn {
            background: #10b981;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .upload-btn:hover {
            background: #059669;
            transform: translateY(-1px);
        }

        .upload-area {
            margin: 20px;
            background: #f9fafb;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .upload-area:hover,
        .upload-area.drag-over {
            border-color: #10b981;
            background: #ecfdf5;
        }

        .upload-icon {
            font-size: 48px;
            color: #10b981;
            margin-bottom: 16px;
        }

        .upload-text {
            font-size: 16px;
            color: #374151;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .upload-hint {
            font-size: 13px;
            color: #6b7280;
        }

        .toolbar {
            background: #fff;
            margin: 0 20px 20px;
            padding: 15px 20px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .toolbar-left {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .toolbar-select {
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background: #fff;
            font-size: 14px;
            color: #374151;
            cursor: pointer;
            min-width: 120px;
        }

        .toolbar-search {
            position: relative;
            display: flex;
            align-items: center;
        }

        .toolbar-search input {
            padding: 8px 12px 8px 36px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 14px;
            width: 240px;
        }

        .toolbar-search .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 14px;
        }

        .media-grid {
            padding: 0 20px 20px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
        }

        .media-item {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.2s;
        }

        .media-item:hover {
            border-color: #10b981;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
            transform: translateY(-2px);
        }

        .media-thumbnail {
            aspect-ratio: 1;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .media-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .media-thumbnail .media-icon {
            font-size: 48px;
            color: #9ca3af;
        }

        /* 图片预览遮罩 */
        .media-thumbnail .preview-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
            cursor: pointer;
        }

        .media-thumbnail:hover .preview-overlay {
            opacity: 1;
        }

        .preview-overlay .preview-icon {
            color: #fff;
            font-size: 24px;
        }

        /* 图片预览模态框 */
        .image-preview-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            animation: fadeIn 0.3s;
        }

        .image-preview-modal.show {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .image-preview-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 90%;
            max-height: 90%;
            text-align: center;
        }

        .image-preview-content img {
            max-width: 100%;
            max-height: 85vh;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }

        .image-preview-close {
            position: absolute;
            top: 20px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
            z-index: 10000;
            line-height: 1;
        }

        .image-preview-close:hover,
        .image-preview-close:focus {
            color: #10b981;
            text-decoration: none;
        }

        .image-preview-info {
            color: #fff;
            margin-top: 15px;
            font-size: 14px;
        }

        .image-preview-info span {
            margin: 0 10px;
        }

        .media-details {
            padding: 12px;
        }

        .media-name {
            font-size: 13px;
            color: #111827;
            margin-bottom: 6px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-weight: 500;
        }

        .media-meta {
            font-size: 11px;
            color: #6b7280;
            line-height: 1.6;
        }

        .media-meta div {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* 响应式 */
        @media (max-width: 768px) {
            .media-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
                gap: 12px;
                padding: 0 15px 15px;
            }

            .media-header {
                padding: 15px;
            }

            .upload-area {
                margin: 15px;
            }

            .toolbar {
                margin: 0 15px 15px;
            }

            .image-preview-close {
                font-size: 30px;
                right: 20px;
                top: 15px;
            }

            .image-preview-info {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>
    <?php
    $currentPage = 'media';
    include __DIR__ . '/components/header.php';
    include __DIR__ . '/components/sidebar.php';
    ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <div style="padding: 0;">
            <div class="media-header">
                <h1>媒体库</h1>
                <button class="upload-btn" id="uploadBtn">
                    <span class="glyphicon glyphicon-upload"></span>
                    上传文件
                </button>
            </div>

            <input type="file" id="fileInput" style="display: none;" multiple>

            <div class="upload-area" id="uploadArea">
                <div class="upload-icon">
                    <span class="glyphicon glyphicon-cloud-upload"></span>
                </div>
                <div class="upload-text">拖拽文件到这里，或点击上传</div>
                <div class="upload-hint">支持格式：图片（JPG、PNG、GIF、BMP、WebP、SVG）、文档（PDF、Word、Excel、TXT）、压缩包（ZIP、RAR）、视频（MP4、AVI）、音频（MP3、WAV）</div>
            </div>

            <div class="toolbar">
                <div class="toolbar-left">
                    <select class="toolbar-select" id="typeFilter">
                        <option value="all">所有类型</option>
                        <option value="image">图片</option>
                        <option value="video">视频</option>
                        <option value="audio">音频</option>
                        <option value="document">文档</option>
                    </select>
                    <select class="toolbar-select" id="dateFilter">
                        <option value="all">所有时间</option>
                        <option value="today">今天</option>
                        <option value="week">本周</option>
                        <option value="month">本月</option>
                    </select>
                </div>
                <div class="toolbar-search">
                    <span class="search-icon glyphicon glyphicon-search"></span>
                    <input type="text" id="searchInput" placeholder="搜索文件名...">
                </div>
            </div>

            <div class="media-grid" id="mediaGrid">
                <?php foreach ($media as $item): ?>
                <div class="media-item" data-id="<?php echo $item['id']; ?>" data-type="<?php echo $item['file_type']; ?>">
                    <div class="media-thumbnail">
                        <?php if ($item['file_type'] === 'image'): ?>
                        <?php 
                            // 生成新格式的缩略图URL: /uploads/2024/01/195x195/test.jpg
                            $filePath = isset($item['file_path']) ? ltrim($item['file_path'], '/') : '';
                            if (!empty($filePath) && preg_match('#^uploads/(\d{4})/(\d{2})/(.+)$#', $filePath, $matches)) {
                                $thumbUrl = "/uploads/{$matches[1]}/{$matches[2]}/195x195/{$matches[3]}";
                            } elseif (!empty($filePath)) {
                                $thumbUrl = '/image/195x195/' . $filePath;
                            } else {
                                $thumbUrl = $item['file_url'];
                            }
                        ?>
                        <img src="<?php echo $thumbUrl; ?>" alt="<?php echo htmlspecialchars($item['original_name']); ?>" loading="lazy">
                        <div class="preview-overlay" onclick="event.stopPropagation(); openImagePreview('<?php echo $item['file_url']; ?>', '<?php echo htmlspecialchars($item['original_name']); ?>', '<?php echo isset($item['formatted_size']) ? $item['formatted_size'] : '--'; ?>')">
                            <span class="preview-icon glyphicon glyphicon-zoom-in"></span>
                        </div>
                        <?php else: ?>
                        <div class="media-icon">
                            <span class="glyphicon glyphicon-file"></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="media-details" onclick="window.location.href='/admin/media/edit/<?php echo $item['id']; ?>'">
                        <div class="media-name"><?php echo htmlspecialchars($item['original_name']); ?></div>
                        <div class="media-meta">
                            <div><?php echo isset($item['formatted_size']) ? $item['formatted_size'] : '--'; ?></div>
                            <div><?php echo isset($item['upload_date']) ? $item['upload_date'] : '--'; ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 图片预览模态框 -->
    <div id="imagePreviewModal" class="image-preview-modal">
        <span class="image-preview-close" onclick="closeImagePreview()">&times;</span>
        <div class="image-preview-content">
            <img id="previewImage" src="" alt="">
            <div class="image-preview-info">
                <span id="previewFileName"></span>
                <span id="previewFileSize"></span>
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
        // 显示提示信息
        function showMessage(message, type) {
            var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            var icon = type === 'success' ? 'glyphicon-ok-sign' : 'glyphicon-exclamation-sign';
            var alert = $('<div class="alert ' + alertClass + ' alert-dismissible fade in" style="margin: 20px;">' +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span></button>' +
                '<span class="glyphicon ' + icon + '" aria-hidden="true"></span> ' +
                '<span class="sr-only">' + (type === 'success' ? '成功' : '错误') + ':</span> ' +
                message +
            '</div>');
            $('#wpcontent > div').prepend(alert);
            
            // 3秒后自动消失
            setTimeout(function() {
                alert.alert('close');
            }, 3000);
        }

        // 打开图片预览
        function openImagePreview(url, name, size) {
            var modal = document.getElementById('imagePreviewModal');
            var img = document.getElementById('previewImage');
            var fileName = document.getElementById('previewFileName');
            var fileSize = document.getElementById('previewFileSize');
            
            img.src = url;
            fileName.textContent = name;
            fileSize.textContent = size;
            
            modal.classList.add('show');
            
            // 阻止事件冒泡
            img.onclick = function(e) {
                e.stopPropagation();
            };
        }

        // 关闭图片预览
        function closeImagePreview() {
            var modal = document.getElementById('imagePreviewModal');
            modal.classList.remove('show');
        }

        // 点击模态框背景关闭
        document.getElementById('imagePreviewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImagePreview();
            }
        });

        // ESC键关闭预览
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImagePreview();
            }
        });

        // 处理文件上传
        function handleFiles(files) {
            if (files.length === 0) return;

            var formData = new FormData();
            for (var i = 0; i < files.length; i++) {
                formData.append('file', files[i]);
            }

            var loading = $('<div class="alert alert-info" style="margin: 20px;">正在上传...</div>');
            $('#wpcontent > div').prepend(loading);

            $.ajax({
                url: '/admin/media/upload',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    loading.remove();
                    if (res.success) {
                        showMessage('上传成功！', 'success');
                        setTimeout(function() { location.reload(); }, 1000);
                    } else {
                        showMessage('上传失败：' + (res.message || '未知错误'), 'error');
                    }
                },
                error: function() {
                    loading.remove();
                    showMessage('上传请求失败，请检查网络连接', 'error');
                }
            });
        }

        $(function() {
            // 点击上传按钮
            $('#uploadBtn, #uploadArea').on('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
                $('#fileInput').click();
            });

            // 文件选择
            $('#fileInput').on('change', function(e) {
                e.stopPropagation();
                handleFiles(this.files);
                this.value = ''; // 清空输入框
            });

            // 拖拽上传
            var uploadArea = document.getElementById('uploadArea');
            if (uploadArea) {
                uploadArea.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.classList.add('drag-over');
                });

                uploadArea.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.classList.remove('drag-over');
                });

                uploadArea.addEventListener('drop', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.classList.remove('drag-over');
                    handleFiles(e.dataTransfer.files);
                });
            }

            // 类型筛选
            $('#typeFilter, #dateFilter').on('change', function() {
                filterMedia();
            });

            var searchTimeout;
            $('#searchInput').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    filterMedia();
                }, 500);
            });

            function filterMedia() {
                var type = $('#typeFilter').val();
                var date = $('#dateFilter').val();
                var keyword = $('#searchInput').val();

                var url = '/admin/media?type=' + type;
                if (keyword) {
                    url += '&keyword=' + encodeURIComponent(keyword);
                }
                if (date !== 'all') {
                    url += '&date=' + date;
                }
                window.location.href = url;
            }
        });
    </script>
</body>

</html>