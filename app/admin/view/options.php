<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>设置 - WebmanPress</title>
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
                <h2>设置</h2>
            </div>
            
            <div class="layui-tab layui-tab-brief" lay-filter="optionsTab">
                <ul class="layui-tab-title">
                    <li class="<?php echo $tab === 'general' ? 'layui-this' : ''; ?>"><a href="/admin/options?tab=general">常规</a></li>
                    <li class="<?php echo $tab === 'discussion' ? 'layui-this' : ''; ?>"><a href="/admin/options?tab=discussion">讨论</a></li>
                    <li class="<?php echo $tab === 'media' ? 'layui-this' : ''; ?>"><a href="/admin/options?tab=media">媒体</a></li>
                    <li class="<?php echo $tab === 'permalinks' ? 'layui-this' : ''; ?>"><a href="/admin/options?tab=permalinks">固定链接</a></li>
                </ul>
                
                <div class="layui-tab-content">
                    <?php if ($tab === 'general') : ?>
                    <div class="layui-tab-item layui-show">
                        <form class="layui-form" action="/admin/options/general" method="post">
                            <div class="layui-form-item">
                                <label class="layui-form-label">站点标题</label>
                                <div class="layui-input-block">
                                    <input type="text" name="blogname" value="<?php echo htmlspecialchars($options['blogname'] ?? 'WebmanPress'); ?>" class="layui-input">
                                </div>
                            </div>
                            
                            <div class="layui-form-item">
                                <label class="layui-form-label">副标题</label>
                                <div class="layui-input-block">
                                    <input type="text" name="blogdescription" value="<?php echo htmlspecialchars($options['blogdescription'] ?? ''); ?>" class="layui-input">
                                </div>
                            </div>
                            
                            <div class="layui-form-item">
                                <label class="layui-form-label">管理员邮箱</label>
                                <div class="layui-input-block">
                                    <input type="email" name="admin_email" value="<?php echo htmlspecialchars($options['admin_email'] ?? ''); ?>" class="layui-input">
                                </div>
                            </div>
                            
                            <div class="layui-form-item">
                                <div class="layui-input-block">
                                    <button type="submit" class="layui-btn layui-btn-normal">保存更改</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($tab === 'discussion') : ?>
                    <div class="layui-tab-item layui-show">
                        <form class="layui-form" action="/admin/options/discussion" method="post">
                            <div class="layui-form-item">
                                <label class="layui-form-label">允许评论</label>
                                <div class="layui-input-block">
                                    <input type="checkbox" name="default_comment_status" value="open" <?php echo ($options['default_comment_status'] ?? 'open') === 'open' ? 'checked' : ''; ?> lay-skin="switch" lay-text="开启|关闭">
                                </div>
                            </div>
                            
                            <div class="layui-form-item">
                                <label class="layui-form-label">评论审核</label>
                                <div class="layui-input-block">
                                    <input type="checkbox" name="comment_moderation" value="1" <?php echo ($options['comment_moderation'] ?? '0') === '1' ? 'checked' : ''; ?> lay-skin="switch" lay-text="需要|不需要">
                                </div>
                            </div>
                            
                            <div class="layui-form-item">
                                <div class="layui-input-block">
                                    <button type="submit" class="layui-btn layui-btn-normal">保存更改</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($tab === 'media') : ?>
                    <div class="layui-tab-item layui-show">
                        <form class="layui-form" action="/admin/options/media" method="post">
                            <div class="layui-form-item">
                                <label class="layui-form-label">缩略图宽度</label>
                                <div class="layui-input-block">
                                    <input type="number" name="thumbnail_size_w" value="<?php echo $options['thumbnail_size_w'] ?? 150; ?>" class="layui-input">
                                </div>
                            </div>
                            
                            <div class="layui-form-item">
                                <label class="layui-form-label">缩略图高度</label>
                                <div class="layui-input-block">
                                    <input type="number" name="thumbnail_size_h" value="<?php echo $options['thumbnail_size_h'] ?? 150; ?>" class="layui-input">
                                </div>
                            </div>
                            
                            <div class="layui-form-item">
                                <div class="layui-input-block">
                                    <button type="submit" class="layui-btn layui-btn-normal">保存更改</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($tab === 'permalinks') : ?>
                    <div class="layui-tab-item layui-show">
                        <form class="layui-form" action="/admin/options/permalinks" method="post">
                            <div class="layui-form-item">
                                <label class="layui-form-label">固定链接结构</label>
                                <div class="layui-input-block">
                                    <select name="permalink_structure">
                                        <option value="">朴素 (/?p=123)</option>
                                        <option value="/%postname%/" <?php echo ($options['permalink_structure'] ?? '') === '/%postname%/' ? 'selected' : ''; ?>>文章名 (/%postname%/)</option>
                                        <option value="/%year%/%monthnum%/%postname%/" <?php echo ($options['permalink_structure'] ?? '') === '/%year%/%monthnum%/%postname%/' ? 'selected' : ''; ?>>日期和文章名</option>
                                        <option value="/archives/%post_id%" <?php echo ($options['permalink_structure'] ?? '') === '/archives/%post_id%' ? 'selected' : ''; ?>>文章ID (/archives/123)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="layui-form-item">
                                <div class="layui-input-block">
                                    <button type="submit" class="layui-btn layui-btn-normal">保存更改</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/components/footer.php'; ?>
</div>
<script>
layui.use(['element', 'form'], function(){
    var element = layui.element;
    var form = layui.form;
});
</script>
</body>
</html>
