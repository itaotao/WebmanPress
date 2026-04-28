<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>主题管理 - WebmanPress 后台管理</title>

    <!-- Bootstrap 3.3.7 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Layui CSS -->
    <link href="https://cdn.jsdelivr.net/npm/layui@2.8.18/dist/css/layui.css" rel="stylesheet">

    <!-- 公共样式 -->
    <?php include __DIR__ . '/components/styles.php'; ?>

    <style>
        /* 工具栏容器 */
        .toolbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* 主题网格布局 */
        .themes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 10px;
        }

        /* 主题卡片 */
        .theme-card {
            background: #fff;
            border: 1px solid #ddd;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.04);
            transition: all 0.2s ease;
            overflow: hidden;
            border-radius: 3px;
        }

        .theme-card:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .theme-card.active {
            border-color: #0073aa;
            box-shadow: 0 0 0 1px #0073aa, 0 1px 5px rgba(0, 0, 0, 0.1);
        }

        /* 主题截图 */
        .theme-screenshot {
            width: 100%;
            height: 200px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .theme-screenshot img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .no-screenshot {
            color: #999;
            font-size: 48px;
        }

        .theme-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #0073aa;
            color: #fff;
            padding: 4px 12px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
        }

        /* 主题信息 */
        .theme-info {
            padding: 15px;
        }

        .theme-info h3 {
            margin: 0 0 8px 0;
            font-size: 16px;
            color: #23282d;
            font-weight: 600;
        }

        .theme-info p {
            margin: 0 0 12px 0;
            color: #555d66;
            font-size: 13px;
            line-height: 1.5;
        }

        .theme-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* 移动端优化 */
        @media screen and (max-width: 768px) {
            .themes-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 15px;
            }
        }

        @media screen and (max-width: 480px) {
            .themes-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php
    $currentPage = 'themes';
    include __DIR__ . '/components/header.php';
    include __DIR__ . '/components/sidebar.php';
    ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <div style="padding: 15px;">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="toolbar-container">
                        <h3 class="panel-title"><i class="bi bi-palette"></i> 主题管理</h3>
                        <button id="uploadThemeBtn" class="btn btn-primary btn-sm">
                            <i class="bi bi-upload"></i> 上传主题
                        </button>
                    </div>
                </div>
                <div class="panel-body">
                    <!-- 主题网格 -->
                    <div class="themes-grid">
                        <?php
                        foreach ($themes as $theme) {
                            $themeName = htmlspecialchars($theme['name']);
                            $themeTitle = htmlspecialchars($theme['title'] ?? $theme['name']);
                            $themeDescription = htmlspecialchars($theme['description'] ?? '暂无描述');
                            $isActive = $theme['name'] === $activeTheme;
                            $screenshotPath = __DIR__ . '/../../../themes/' . $theme['name'] . '/screenshot.png';
                            $screenshotUrl = '';
                            if (file_exists($screenshotPath)) {
                                $screenshotUrl = '/themes/' . $themeName . '/screenshot.png';
                            }
                        ?>
                            <div class="theme-card <?php echo $isActive ? 'active' : ''; ?>">
                                <div class="theme-screenshot">
                                    <?php if ($screenshotUrl): ?>
                                        <img src="<?php echo $screenshotUrl; ?>" alt="<?php echo $themeTitle; ?>">
                                    <?php else: ?>
                                        <div class="no-screenshot">
                                            <i class="bi bi-palette"></i>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($isActive): ?>
                                        <div class="theme-badge">当前主题</div>
                                    <?php endif; ?>
                                </div>
                                <div class="theme-info">
                                <h3><?php echo $themeTitle; ?></h3>
                                <p><?php echo $themeDescription; ?></p>
                                <div class="theme-actions">
                                    <?php if (!$isActive): ?>
                                        <a href="/admin/theme/activate/<?php echo $themeName; ?>" class="btn btn-success btn-sm">
                                            <i class="bi bi-check-circle"></i> 激活
                                        </a>
                                    <?php endif; ?>
                                    <a href="/admin/theme/settings/<?php echo $themeName; ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-gear"></i> 设置
                                    </a>
                                    <a href="/" class="btn btn-info btn-sm" target="_blank">
                                        <i class="bi bi-eye"></i> 预览
                                    </a>
                                    <?php if (!$isActive): ?>
                                        <a href="/admin/theme/delete/<?php echo $themeName; ?>" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> 删除
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/components/footer.php'; ?>

    <!-- jQuery 3.1.1 -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.1.1/dist/jquery.min.js"></script>

    <!-- Bootstrap 3.3.7 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js"></script>

    <!-- Layui JS -->
    <script src="https://cdn.jsdelivr.net/npm/layui@2.8.18/dist/layui.js"></script>

    <?php include __DIR__ . '/components/scripts.php'; ?>

    <script>
        layui.use(['layer'], function() {
            var layer = layui.layer;
            
            // 上传主题按钮
            document.getElementById('uploadThemeBtn').addEventListener('click', function() {
                // 创建文件输入
                var input = document.createElement('input');
                input.type = 'file';
                input.accept = '.zip';
                
                input.onchange = function(e) {
                    if (e.target.files.length > 0) {
                        var file = e.target.files[0];
                        var formData = new FormData();
                        formData.append('theme', file);
                        
                        // 上传文件
                        var xhr = new XMLHttpRequest();
                        xhr.open('POST', '/admin/theme/upload', true);
                        
                        xhr.onload = function() {
                            if (xhr.status === 200) {
                                var response = JSON.parse(xhr.responseText);
                                if (response.success) {
                                    layer.msg(response.message, {icon: 1});
                                    setTimeout(function() {
                                        location.reload();
                                    }, 1500);
                                } else {
                                    layer.msg(response.message, {icon: 2});
                                }
                            } else {
                                layer.msg('上传失败', {icon: 2});
                            }
                        };
                        
                        xhr.send(formData);
                    }
                };
                
                input.click();
            });
            
            // 替换确认框
            document.addEventListener('click', function(e) {
                if (e.target.closest('a[href*="/admin/theme/activate/"]')) {
                    e.preventDefault();
                    var link = e.target.closest('a');
                    layer.confirm('确定要激活这个主题吗？', {
                        icon: 3,
                        title: '提示'
                    }, function(index) {
                        window.location.href = link.href;
                        layer.close(index);
                    });
                }
                
                if (e.target.closest('a[href*="/admin/theme/delete/"]')) {
                    e.preventDefault();
                    var link = e.target.closest('a');
                    layer.confirm('确定要删除这个主题吗？', {
                        icon: 3,
                        title: '提示'
                    }, function(index) {
                        window.location.href = link.href;
                        layer.close(index);
                    });
                }
            });
        });
    </script>
</body>

</html>
