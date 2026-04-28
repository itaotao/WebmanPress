<?php
$currentPage = 'media';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>编辑媒体 - WebmanPress</title>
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
                <h2>编辑媒体</h2>
            </div>
            
            <div class="panel">
                <form class="layui-form" action="/admin/media/update/<?php echo $media['id']; ?>" method="post">
                    <div class="layui-form-item">
                        <label class="layui-form-label">标题</label>
                        <div class="layui-input-block">
                            <input type="text" name="title" value="<?php echo htmlspecialchars($media['title'] ?? ''); ?>" class="layui-input">
                        </div>
                    </div>
                    
                    <div class="layui-form-item">
                        <label class="layui-form-label">描述</label>
                        <div class="layui-input-block">
                            <textarea name="description" class="layui-textarea"><?php echo htmlspecialchars($media['description'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="layui-form-item">
                        <label class="layui-form-label">替代文本</label>
                        <div class="layui-input-block">
                            <input type="text" name="alt_text" value="<?php echo htmlspecialchars($media['alt_text'] ?? ''); ?>" class="layui-input">
                        </div>
                    </div>
                    
                    <div class="layui-form-item">
                        <div class="layui-input-block">
                            <button type="submit" class="layui-btn layui-btn-normal">更新</button>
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
