<?php
$currentPage = 'options-general';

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
    <title>常规设置 - WebmanPress 后台管理</title>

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
        <h1 class="page-title">常规设置</h1>

        <div class="wp-card">
            <div class="wp-card-body">
                <form method="post" action="/admin/options/general">
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="blogname">站点标题</label>
                            </th>
                            <td>
                                <input name="blogname" type="text" id="blogname" 
                                       value="<?php echo htmlspecialchars($options['blogname'] ?? ''); ?>" 
                                       class="regular-text">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="blogdescription">副标题</label>
                            </th>
                            <td>
                                <input name="blogdescription" type="text" id="blogdescription" 
                                       value="<?php echo htmlspecialchars($options['blogdescription'] ?? ''); ?>" 
                                       class="regular-text">
                                <p class="description">在大多数主题中，这将显示在网站标题下方。</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="siteurl">WordPress 地址（URL）</label>
                            </th>
                            <td>
                                <input name="siteurl" type="text" id="siteurl" 
                                       value="<?php echo htmlspecialchars($options['siteurl'] ?? ''); ?>" 
                                       class="regular-text">
                                <p class="description">输入您的 WordPress 核心文件所在的完整 URL。</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="home">站点地址（URL）</label>
                            </th>
                            <td>
                                <input name="home" type="text" id="home" 
                                       value="<?php echo htmlspecialchars($options['home'] ?? ''); ?>" 
                                       class="regular-text">
                                <p class="description">输入您希望人们通过浏览器访问您的 WordPress 网站的地址。</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="admin_email">管理员电子邮件地址</label>
                            </th>
                            <td>
                                <input name="admin_email" type="email" id="admin_email" 
                                       value="<?php echo htmlspecialchars($options['admin_email'] ?? ''); ?>" 
                                       class="regular-text">
                                <p class="description">此地址用于管理相关通知。</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">成员资格</th>
                            <td>
                                <label for="users_can_register">
                                    <input name="users_can_register" type="checkbox" id="users_can_register" value="1" 
                                           <?php checked(1, (int) ($options['users_can_register'] ?? 0), true); ?>>
                                    任何人都可以注册
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="default_role">新用户默认角色</label>
                            </th>
                            <td>
                                <select name="default_role" id="default_role" class="form-control">
                                    <option value="subscriber" <?php selected($options['default_role'] ?? 'subscriber', 'subscriber'); ?>>订阅者</option>
                                    <option value="contributor" <?php selected($options['default_role'] ?? 'subscriber', 'contributor'); ?>>投稿者</option>
                                    <option value="author" <?php selected($options['default_role'] ?? 'subscriber', 'author'); ?>>作者</option>
                                    <option value="editor" <?php selected($options['default_role'] ?? 'subscriber', 'editor'); ?>>编辑</option>
                                    <option value="administrator" <?php selected($options['default_role'] ?? 'subscriber', 'administrator'); ?>>管理员</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="timezone_string">时区</label>
                            </th>
                            <td>
                                <select name="timezone_string" id="timezone_string" class="form-control">
                                    <?php
                                    $timezones = [
                                        'UTC' => 'UTC',
                                        'Asia/Shanghai' => '亚洲/上海',
                                        'Asia/Chongqing' => '亚洲/重庆',
                                        'Asia/Harbin' => '亚洲/哈尔滨',
                                        'Asia/Kashgar' => '亚洲/喀什',
                                        'Asia/Urumqi' => '亚洲/乌鲁木齐',
                                        'Asia/Hong_Kong' => '亚洲/香港',
                                        'Asia/Macao' => '亚洲/澳门',
                                        'Asia/Taipei' => '亚洲/台北',
                                        'Asia/Singapore' => '亚洲/新加坡',
                                        'Asia/Tokyo' => '亚洲/东京',
                                        'Asia/Seoul' => '亚洲/首尔',
                                        'Asia/Bangkok' => '亚洲/曼谷',
                                        'Asia/Jakarta' => '亚洲/雅加达',
                                        'America/New_York' => '美洲/纽约',
                                        'America/Los_Angeles' => '美洲/洛杉矶',
                                        'America/Chicago' => '美洲/芝加哥',
                                        'Europe/London' => '欧洲/伦敦',
                                        'Europe/Paris' => '欧洲/巴黎',
                                        'Europe/Berlin' => '欧洲/柏林',
                                    ];
                                    foreach ($timezones as $tz => $label) {
                                        $selected = ($options['timezone_string'] ?? 'Asia/Shanghai') == $tz ? ' selected' : '';
                                        echo "<option value=\"{$tz}\"{$selected}>{$label}</option>";
                                    }
                                    ?>
                                </select>
                                <p class="description">选择一个城市以获得相同的时区，或从下方的 UTC 时区中选择。</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">日期格式</th>
                            <td>
                                <?php
                                $date_formats = [
                                    'Y-m-d' => '2026-04-23',
                                    'Y/m/d' => '2026/04/23',
                                    'm/d/Y' => '04/23/2026',
                                    'd/m/Y' => '23/04/2026',
                                    'F j, Y' => '2026年4月23日',
                                ];
                                $current_date_format = $options['date_format'] ?? 'Y-m-d';
                                ?>
                                <?php foreach ($date_formats as $format => $example) {
                                    $checked = $current_date_format === $format ? 'checked' : '';
                                    ?>
                                    <label style="display: block; margin-bottom: 8px;">
                                        <input type="radio" name="date_format" value="<?php echo $format; ?>" <?php echo $checked; ?>>
                                        <span style="margin-left: 6px;"><?php echo $example; ?></span>
                                    </label>
                                <?php } ?>
                                <p class="description" style="margin-top: 10px;">选择您希望日期在网站上如何显示。</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">时间格式</th>
                            <td>
                                <?php
                                $time_formats = [
                                    'H:i:s' => '14:30:00',
                                    'H:i' => '14:30',
                                    'g:i a' => '2:30 pm',
                                    'g:i A' => '2:30 PM',
                                ];
                                $current_time_format = $options['time_format'] ?? 'H:i:s';
                                ?>
                                <?php foreach ($time_formats as $format => $example) {
                                    $checked = $current_time_format === $format ? 'checked' : '';
                                    ?>
                                    <label style="display: block; margin-bottom: 8px;">
                                        <input type="radio" name="time_format" value="<?php echo $format; ?>" <?php echo $checked; ?>>
                                        <span style="margin-left: 6px;"><?php echo $example; ?></span>
                                    </label>
                                <?php } ?>
                                <p class="description" style="margin-top: 10px;">选择您希望时间在网站上如何显示。</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="start_of_week">一周开始于</label>
                            </th>
                            <td>
                                <select name="start_of_week" id="start_of_week" class="form-control">
                                    <option value="0" <?php selected( $options['start_of_week'] ?? '1', '0' ); ?>>星期日</option>
                                    <option value="1" <?php selected( $options['start_of_week'] ?? '1', '1' ); ?>>星期一</option>
                                    <option value="2" <?php selected( $options['start_of_week'] ?? '1', '2' ); ?>>星期二</option>
                                    <option value="3" <?php selected( $options['start_of_week'] ?? '1', '3' ); ?>>星期三</option>
                                    <option value="4" <?php selected( $options['start_of_week'] ?? '1', '4' ); ?>>星期四</option>
                                    <option value="5" <?php selected( $options['start_of_week'] ?? '1', '5' ); ?>>星期五</option>
                                    <option value="6" <?php selected( $options['start_of_week'] ?? '1', '6' ); ?>>星期六</option>
                                </select>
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
    <?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
