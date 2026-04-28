<?php
$currentPage = 'options-discussion';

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
    <title>讨论设置 - WebmanPress 后台管理</title>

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

        /* 字段集样式 */
        fieldset {
            border: 0;
            padding: 0;
            margin-bottom: 20px;
        }

        legend {
            font-size: 14px;
            font-weight: 600;
            padding-bottom: 10px;
            color: #1d2327;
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
        <h1 class="page-title">讨论设置</h1>

        <div class="wp-card">
            <div class="wp-card-body">
                <form method="post" action="/admin/options/discussion">
                    <fieldset>
                        <legend>默认文章设置</legend>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    尝试通知文章中链接的博客
                                </th>
                                <td>
                                    <label for="default_pingback_flag">
                                        <input name="default_pingback_flag" type="checkbox" id="default_pingback_flag" value="1" <?php checked(1, (int) ($options['default_pingback_flag'] ?? 1), true); ?>>
                                        尝试通知文章中链接的博客
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    允许新文章的 pingback
                                </th>
                                <td>
                                    <label for="default_ping_status">
                                        <input name="default_ping_status" type="checkbox" id="default_ping_status" value="open" <?php checked('open', ($options['default_ping_status'] ?? 'open'), true); ?>>
                                        允许其他博客 ping 您的文章
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    允许新文章的评论
                                </th>
                                <td>
                                    <label for="default_comment_status">
                                        <input name="default_comment_status" type="checkbox" id="default_comment_status" value="open" <?php checked('open', ($options['default_comment_status'] ?? 'open'), true); ?>>
                                        允许对新文章发表评论
                                    </label>
                                </td>
                            </tr>
                        </table>
                    </fieldset>

                    <fieldset>
                        <legend>其他评论设置</legend>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    评论者必须填写姓名和电子邮箱
                                </th>
                                <td>
                                    <label for="require_name_email">
                                        <input name="require_name_email" type="checkbox" id="require_name_email" value="1" <?php checked(1, (int) ($options['require_name_email'] ?? 1), true); ?>>
                                        评论作者必须填写姓名和邮箱
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    用户必须注册并登录才能发表评论
                                </th>
                                <td>
                                    <label for="comment_registration">
                                        <input name="comment_registration" type="checkbox" id="comment_registration" value="1" <?php checked(1, (int) ($options['comment_registration'] ?? 0), true); ?>>
                                        用户必须注册并登录才能发表评论
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    自动关闭评论
                                </th>
                                <td>
                                    <label for="close_comments_for_old_posts">
                                        <input name="close_comments_for_old_posts" type="checkbox" id="close_comments_for_old_posts" value="1" <?php checked(1, (int) ($options['close_comments_for_old_posts'] ?? 0), true); ?>>
                                        超过
                                    </label>
                                    <label for="close_comments_days_old">
                                        <input name="close_comments_days_old" type="number" step="1" min="1" id="close_comments_days_old" value="<?php echo (int) ($options['close_comments_days_old'] ?? 14); ?>" class="small-text">
                                        天的文章，自动关闭评论
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    启用评论线程（嵌套）
                                </th>
                                <td>
                                    <label for="thread_comments">
                                        <input name="thread_comments" type="checkbox" id="thread_comments" value="1" <?php checked(1, (int) ($options['thread_comments'] ?? 1), true); ?>>
                                        启用评论线程（嵌套），深度
                                    </label>
                                    <select name="thread_comments_depth" id="thread_comments_depth">
                                        <option value="2" <?php selected(2, (int) ($options['thread_comments_depth'] ?? 5), true); ?>>2层</option>
                                        <option value="3" <?php selected(3, (int) ($options['thread_comments_depth'] ?? 5), true); ?>>3层</option>
                                        <option value="4" <?php selected(4, (int) ($options['thread_comments_depth'] ?? 5), true); ?>>4层</option>
                                        <option value="5" <?php selected(5, (int) ($options['thread_comments_depth'] ?? 5), true); ?>>5层</option>
                                        <option value="6" <?php selected(6, (int) ($options['thread_comments_depth'] ?? 5), true); ?>>6层</option>
                                        <option value="7" <?php selected(7, (int) ($options['thread_comments_depth'] ?? 5), true); ?>>7层</option>
                                        <option value="8" <?php selected(8, (int) ($options['thread_comments_depth'] ?? 5), true); ?>>8层</option>
                                        <option value="9" <?php selected(9, (int) ($options['thread_comments_depth'] ?? 5), true); ?>>9层</option>
                                        <option value="10" <?php selected(10, (int) ($options['thread_comments_depth'] ?? 5), true); ?>>10层</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    分页显示评论
                                </th>
                                <td>
                                    <label for="page_comments">
                                        <input name="page_comments" type="checkbox" id="page_comments" value="1" <?php checked(1, (int) ($options['page_comments'] ?? 0), true); ?>>
                                        分页显示评论，每页显示
                                    </label>
                                    <input name="comments_per_page" type="number" step="1" min="1" id="comments_per_page" value="<?php echo (int) ($options['comments_per_page'] ?? 50); ?>" class="small-text">
                                    <label for="default_comments_page">
                                        条评论，默认显示
                                    </label>
                                    <select name="default_comments_page" id="default_comments_page">
                                        <option value="newest" <?php selected('newest', ($options['default_comments_page'] ?? 'newest'), true); ?>>最新</option>
                                        <option value="oldest" <?php selected('oldest', ($options['default_comments_page'] ?? 'newest'), true); ?>>最早</option>
                                    </select>
                                    <label for="default_comments_page">
                                        的评论
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    评论排序
                                </th>
                                <td>
                                    <label for="comment_order">
                                        评论应按
                                    </label>
                                    <select name="comment_order" id="comment_order">
                                        <option value="asc" <?php selected('asc', ($options['comment_order'] ?? 'asc'), true); ?>>较早</option>
                                        <option value="desc" <?php selected('desc', ($options['comment_order'] ?? 'asc'), true); ?>>较新</option>
                                    </select>
                                    <label for="comment_order">
                                        显示在顶部
                                    </label>
                                </td>
                            </tr>
                        </table>
                    </fieldset>

                    <fieldset>
                        <legend>当有评论时通过电子邮件通知我</legend>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    有新评论时
                                </th>
                                <td>
                                    <label for="comments_notify">
                                        <input name="comments_notify" type="checkbox" id="comments_notify" value="1" <?php checked(1, (int) ($options['comments_notify'] ?? 1), true); ?>>
                                        有新评论时通过电子邮件通知我
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    有评论被标记为待审核时
                                </th>
                                <td>
                                    <label for="moderation_notify">
                                        <input name="moderation_notify" type="checkbox" id="moderation_notify" value="1" <?php checked(1, (int) ($options['moderation_notify'] ?? 1), true); ?>>
                                        有评论被标记为待审核时通过电子邮件通知我
                                    </label>
                                </td>
                            </tr>
                        </table>
                    </fieldset>

                    <fieldset>
                        <legend>评论审核</legend>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    评论必须经手动批准
                                </th>
                                <td>
                                    <label for="comment_moderation">
                                        <input name="comment_moderation" type="checkbox" id="comment_moderation" value="1" <?php checked(1, (int) ($options['comment_moderation'] ?? 0), true); ?>>
                                        评论必须经手动批准
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    评论作者必须有一个已审核通过的评论
                                </th>
                                <td>
                                    <label for="comment_whitelist">
                                        <input name="comment_whitelist" type="checkbox" id="comment_whitelist" value="1" <?php checked(1, (int) ($options['comment_whitelist'] ?? 1), true); ?>>
                                        评论作者之前的评论必须经审核通过，才能发表新评论
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    评论中包含链接数量
                                </th>
                                <td>
                                    <label for="comment_max_links">
                                        当一条评论包含
                                    </label>
                                    <input name="comment_max_links" type="number" step="1" min="0" id="comment_max_links" value="<?php echo (int) ($options['comment_max_links'] ?? 2); ?>" class="small-text">
                                    <label for="comment_max_links">
                                        个或更多链接时，该评论将被标记为待审核
                                    </label>
                                </td>
                            </tr>
                        </table>
                    </fieldset>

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
