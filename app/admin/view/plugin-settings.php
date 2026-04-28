<?php
$currentPage = 'plugins';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>插件设置 - WebmanPress</title>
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
                <h2><?php echo htmlspecialchars($plugin['name'] ?? '插件'); ?> 设置</h2>
            </div>
            
            <div class="panel">
                <p>该插件的设置页面尚未实现。</p>
                <a href="/admin/plugins" class="layui-btn layui-btn-primary">返回插件列表</a>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/components/footer.php'; ?>
</div>
</body>
</html>
