<?php
$currentPage = 'options-permalinks';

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
    <title>固定链接设置 - WebmanPress 后台管理</title>

    <!-- Bootstrap 3.3.7 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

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
            box-shadow: 0 1px 1px rgba(0,0,0,0.04);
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
            width: 400px;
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

        /* 固定链接选择器 */
        .permalink-structure {
            list-style: none;
            margin: 10px 0 0 0;
            padding: 0;
        }

        .permalink-structure li {
            margin-bottom: 10px;
            padding: 5px 0;
        }

        .permalink-structure label {
            cursor: pointer;
            display: block;
            padding: 5px 0;
        }

        .permalink-structure input[type="radio"] {
            margin-right: 10px;
        }

        .permalink-structure code {
            color: #1d2327;
            background: #f0f0f1;
            padding: 1px 3px;
            border-radius: 2px;
            font-family: monospace;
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
        <h1 class="page-title">固定链接设置</h1>

        <div class="wp-card">
            <div class="wp-card-body">
                <form method="post" action="/admin/options/permalinks">
                    <table class="form-table">
                        <tr>
                            <th scope="row">常见设置</th>
                            <td>
                                <fieldset>
                                    <legend class="screen-reader-text">常见设置</legend>
                                    <ul class="permalink-structure">
                                        <li>
                                            <label>
                                                <input type="radio" name="permalink_structure" value="" <?php checked('', ($options['permalink_structure'] ?? ''), true); ?>>
                                                朴素
                                            </label>
                                            <code><?php echo htmlspecialchars(site_url('/')); ?>?p=123</code>
                                        </li>
                                        <li>
                                            <label>
                                                <input type="radio" name="permalink_structure" value="/%year%/%monthnum%/%day%/%postname%/" <?php checked('/%year%/%monthnum%/%day%/%postname%/', ($options['permalink_structure'] ?? ''), true); ?>>
                                                日期和名称
                                            </label>
                                            <code><?php echo htmlspecialchars(site_url('/')); ?>2026/04/23/sample-post/</code>
                                        </li>
                                        <li>
                                            <label>
                                                <input type="radio" name="permalink_structure" value="/%year%/%postname%/" <?php checked('/%year%/%postname%/', ($options['permalink_structure'] ?? ''), true); ?>>
                                                月份和名称
                                            </label>
                                            <code><?php echo htmlspecialchars(site_url('/')); ?>2026/sample-post/</code>
                                        </li>
                                        <li>
                                            <label>
                                                <input type="radio" name="permalink_structure" value="/archives/%post_id%" <?php checked('/archives/%post_id%', ($options['permalink_structure'] ?? ''), true); ?>>
                                                数字型
                                            </label>
                                            <code><?php echo htmlspecialchars(site_url('/')); ?>archives/123</code>
                                        </li>
                                        <li>
                                            <label>
                                                <input type="radio" name="permalink_structure" value="/%postname%/" <?php checked('/%postname%/', ($options['permalink_structure'] ?? ''), true); ?>>
                                                文章名
                                            </label>
                                            <code><?php echo htmlspecialchars(site_url('/')); ?>sample-post/</code>
                                        </li>
                                        <li>
                                            <label>
                                                <input type="radio" name="permalink_structure" value="custom" <?php 
                                                    $custom = !in_array(($options['permalink_structure'] ?? ''), [
                                                        '',
                                                        '/%year%/%monthnum%/%day%/%postname%/',
                                                        '/%year%/%postname%/',
                                                        '/archives/%post_id%',
                                                        '/%postname%/'
                                                    ]);
                                                    checked(true, $custom, true); 
                                                ?>>
                                                自定义结构
                                            </label>
                                            <code><?php echo htmlspecialchars(site_url('/')); ?></code>
                                            <input type="text" name="permalink_structure_custom" id="permalink_structure_custom" 
                                                value="<?php echo htmlspecialchars($custom ? ($options['permalink_structure'] ?? '') : ''); ?>" 
                                                class="regular-text">
                                        </li>
                                    </ul>
                                </fieldset>
                                <p class="description">
                                    固定链接是指向您的文章、页面、分类、标签和其他分类法归档的永久 URL。
                                    上面的选择器让您可以为链接选择一个 URL 结构。
                                </p>
                            </td>
                        </tr>
                    </table>

                    <p class="submit">
                        <input type="submit" name="submit" id="submit" class="btn-primary" value="保存更改">
                    </p>
                </form>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/components/scripts.php'; ?>
    
    <script>
        // 自定义固定链接结构处理
        (function() {
            var customRadio = document.querySelector('input[name="permalink_structure"][value="custom"]');
            var customInput = document.getElementById('permalink_structure_custom');
            var radios = document.querySelectorAll('input[name="permalink_structure"]');
            
            if (customRadio && customInput) {
                // 当选择自定义时，启用输入框
                customRadio.addEventListener('change', function() {
                    if (this.checked) {
                        customInput.disabled = false;
                        customInput.focus();
                    }
                });
                
                // 当选择其他选项时，禁用输入框
                radios.forEach(function(radio) {
                    if (radio !== customRadio) {
                        radio.addEventListener('change', function() {
                            if (this.checked) {
                                customInput.disabled = true;
                            }
                        });
                    }
                });
            }
        })();
    </script>
    <?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
