<?php
$currentPage = 'themes';

// 临时实现辅助函数，确保它们可用
if (!function_exists('checked')) {
    function checked($checked, $current = true, $echo = true) {
        $result = '';
        if ($checked === $current) {
            $result = "checked='checked'";
        }
        if ($echo) {
            echo $result;
        }
        return $result;
    }
}

if (!function_exists('selected')) {
    function selected($selected, $current = true, $echo = true) {
        $result = '';
        if ($selected === $current) {
            $result = "selected='selected'";
        }
        if ($echo) {
            echo $result;
        }
        return $result;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>主题设置 - WebmanPress 后台管理</title>

    <!-- Bootstrap 3.3.7 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Layui CSS -->
    <link href="https://cdn.jsdelivr.net/npm/layui@2.8.18/dist/css/layui.css" rel="stylesheet">

    <!-- 公共样式 -->
    <?php include __DIR__ . '/components/styles.php'; ?>

    <style>
        /* 页面标题样式 */
        .page-title {
            font-size: 23px;
            font-weight: 400;
            color: #1d2327;
            margin: 20px 20px 25px 20px;
        }

        /* 卡片容器样式 */
        .wp-card {
            background: #fff;
            border: 1px solid #c3c4c7;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.04);
            margin: 0 20px 20px 20px;
        }

        .wp-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #c3c4c7;
            background: #f6f7f7;
        }

        .wp-card-header h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: #1d2327;
        }

        .wp-card-body {
            padding: 20px;
        }

        /* 表单样式 */
        .form-table {
            width: 100%;
            border-collapse: collapse;
        }

        .form-table th {
            vertical-align: top;
            text-align: left;
            padding: 20px 10px 20px 0;
            width: 200px;
            line-height: 1.3;
            font-weight: 600;
            color: #1d2327;
        }

        .form-table td {
            margin-bottom: 9px;
            padding: 15px 10px;
            line-height: 1.3;
            vertical-align: middle;
        }

        .form-table td p.description {
            margin: 4px 0 0;
            color: #646970;
            font-size: 13px;
        }

        .form-table td .regular-text {
            width: 25em;
        }

        .regular-text {
            padding: 6px 8px;
            border: 1px solid #8c8f94;
            border-radius: 4px;
            font-size: 14px;
            background-color: #fff;
            color: #2c3338;
            line-height: 2;
        }

        .regular-text:focus {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
            outline: 2px solid transparent;
        }

        /* 选择框样式 */
        select.form-control {
            color: #1d2327 !important;
            background-color: #fff !important;
            font-size: 14px;
            padding: 10px 16px;
            height: auto;
        }

        select.form-control option {
            color: #1d2327 !important;
            background-color: #fff !important;
            padding: 5px 10px;
        }

        /* 按钮样式 */
        .btn-primary {
            background: linear-gradient(135deg, #2271b1 0%, #135e96 100%);
            border: none;
            border-radius: 3px;
            padding: 6px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #135e96 0%, #0d4e7a 100%);
        }

        .btn-default {
            background: #f6f7f7;
            border: 1px solid #c3c4c7;
            border-radius: 3px;
            padding: 6px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #2c3338;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            margin-right: 10px;
        }

        .btn-default:hover {
            background: #f0f0f1;
        }

        /* 文本域样式 */
        textarea.regular-text {
            min-height: 100px;
            resize: vertical;
        }

        /* 移动端响应式 */
        @media screen and (max-width: 782px) {
            .form-table th {
                width: 100%;
                padding-bottom: 0;
            }

            .form-table td {
                padding-top: 6px;
            }

            .form-table th, .form-table td {
                display: block;
                width: 100%;
            }

            .form-table td .regular-text {
                width: 100%;
            }

            .page-title {
                font-size: 20px;
                margin: 15px 15px 20px 15px;
            }

            .wp-card {
                margin: 0 15px 15px 15px;
            }
        }
    </style>
</head>

<body>
    <?php
    include __DIR__ . '/components/header.php';
    include __DIR__ . '/components/sidebar.php';
    ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <h1 class="page-title">主题设置 - <?php echo htmlspecialchars($themeTitle); ?></h1>

        <div class="wp-card">
            <div class="wp-card-body">
                <form method="post" action="/admin/theme/settings/<?php echo $themeName; ?>">
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="theme_site_title">站点标题</label>
                            </th>
                            <td>
                                <input name="theme_site_title" type="text" id="theme_site_title" 
                                       value="<?php echo htmlspecialchars($themeOptions['site_title'] ?? ''); ?>" 
                                       class="regular-text">
                                <p class="description">输入站点标题</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="theme_site_description">站点描述</label>
                            </th>
                            <td>
                                <textarea name="theme_site_description" id="theme_site_description" 
                                          class="regular-text"><?php echo htmlspecialchars($themeOptions['site_description'] ?? ''); ?></textarea>
                                <p class="description">输入站点描述</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="theme_home_layout">首页布局</label>
                            </th>
                            <td>
                                <select name="theme_home_layout" id="theme_home_layout" class="form-control">
                                    <option value="default" <?php selected($themeOptions['home_layout'] ?? 'default', 'default'); ?>>宽屏布局（无侧边栏，充分利用空间）</option>
                                    <option value="full-width" <?php selected($themeOptions['home_layout'] ?? 'default', 'full-width'); ?>>阅读布局（无侧边栏，居中显示，适合阅读）</option>
                                    <option value="with-sidebar" <?php selected($themeOptions['home_layout'] ?? 'default', 'with-sidebar'); selected($themeOptions['home_layout'] ?? 'default', 'sidebar'); ?>>带侧边栏布局</option>
                                </select>
                                <p class="description">带侧边栏布局将显示小工具区域，文章展示方式由下方"文章列表布局"控制</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="theme_post_layout">文章列表布局</label>
                            </th>
                            <td>
                                <select name="theme_post_layout" id="theme_post_layout" class="form-control">
                                    <option value="list" <?php selected($themeOptions['post_layout'] ?? 'list', 'list'); ?>>列表布局</option>
                                    <option value="grid" <?php selected($themeOptions['post_layout'] ?? 'list', 'grid'); ?>>网格布局</option>
                                    <option value="masonry" <?php selected($themeOptions['post_layout'] ?? 'list', 'masonry'); ?>>瀑布流布局</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="theme_sidebar_position">侧边栏位置</label>
                            </th>
                            <td>
                                <select name="theme_sidebar_position" id="theme_sidebar_position" class="form-control">
                                    <option value="right" <?php selected($themeOptions['sidebar_position'] ?? 'right', 'right'); ?>>右侧（默认）</option>
                                    <option value="left" <?php selected($themeOptions['sidebar_position'] ?? 'right', 'left'); ?>>左侧</option>
                                </select>
                                <p class="description">仅在"带侧边栏布局"时生效</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="theme_footer_text">页脚信息</label>
                            </th>
                            <td>
                                <textarea name="theme_footer_text" id="theme_footer_text" 
                                          class="regular-text"><?php echo htmlspecialchars($themeOptions['footer_text'] ?? ''); ?></textarea>
                                <p class="description">输入页脚信息</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="theme_copyright">版权信息</label>
                            </th>
                            <td>
                                <input name="theme_copyright" type="text" id="theme_copyright" 
                                       value="<?php echo htmlspecialchars($themeOptions['copyright'] ?? ''); ?>" 
                                       class="regular-text">
                                <p class="description">输入版权信息</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">显示作者信息</th>
                            <td>
                                <label for="theme_show_author">
                                    <input name="theme_show_author" type="checkbox" id="theme_show_author" value="1" 
                                           <?php checked(1, (int) ($themeOptions['show_author'] ?? 1), true); ?>>
                                    在文章页显示作者信息
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">显示相关文章</th>
                            <td>
                                <label for="theme_show_related">
                                    <input name="theme_show_related" type="checkbox" id="theme_show_related" value="1" 
                                           <?php checked(1, (int) ($themeOptions['show_related'] ?? 1), true); ?>>
                                    在文章页显示相关文章
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="theme_related_count">相关文章数量</label>
                            </th>
                            <td>
                                <select name="theme_related_count" id="theme_related_count" class="form-control" style="width: 100px;">
                                    <?php for ($i = 3; $i <= 12; $i += 3): ?>
                                        <option value="<?php echo $i; ?>" <?php selected($themeOptions['related_count'] ?? 6, $i); ?>><?php echo $i; ?> 篇</option>
                                    <?php endfor; ?>
                                </select>
                            </td>
                        </tr>
                    </table>

                    <p class="submit">
                        <a href="/admin/themes" class="btn-default">返回</a>
                        <input type="submit" name="submit" id="submit" class="btn-primary" value="保存更改">
                    </p>
                </form>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/components/scripts.php'; ?>

    <!-- Layui JS -->
    <script src="https://cdn.jsdelivr.net/npm/layui@2.8.18/dist/layui.js"></script>

    <script>
        layui.use(['layer'], function() {
            var layer = layui.layer;
            
            // 表单提交提示
            var formSubmitted = <?php echo isset($saved) ? 'true' : 'false'; ?>;
            if (formSubmitted) {
                layer.msg('设置已保存', {icon: 1});
            }
        });
    </script>

    <?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
