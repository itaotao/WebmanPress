<?php
$currentPage = 'media';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>上传媒体 - WebmanPress</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/layui@2.8.18/dist/css/layui.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="layui-layout-body">
<div class="layui-layout layui-layout-admin">
    <!-- header start -->
    <?php include __DIR__ . '/components/header.php'; ?>
    <!-- header end -->
    
    <div class="layui-body">
        <div class="content-container">
            <div class="content-header">
                <h2>上传媒体</h2>
            </div>
            
            <div class="panel">
                <form class="layui-form" action="/admin/media/upload" method="post" enctype="multipart/form-data">
                    <div class="layui-form-item">
                        <label class="layui-form-label">选择文件</label>
                        <div class="layui-input-block">
                            <input type="file" name="file" required>
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <div class="layui-input-block">
                            <button type="submit" class="layui-btn layui-btn-normal">上传</button>
                            <a href="/admin/media" class="layui-btn layui-btn-primary">取消</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/components/footer.php'; ?>
</div>
</body>
</html>
