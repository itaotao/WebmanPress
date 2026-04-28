<?php
$currentPage = 'options-media';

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
    <title>媒体设置 - WebmanPress 后台管理</title>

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

        .form-table td .small-text {
            width: 120px;
        }

        .small-text {
            padding: 6px 8px;
            border: 1px solid #8c8f94;
            border-radius: 4px;
            font-size: 14px;
            background-color: #fff;
            color: #2c3338;
            line-height: 2;
        }

        .small-text:focus {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
            outline: 2px solid transparent;
        }

        /* 文件格式选项 */
        .file-format-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 10px;
        }

        .file-format-group {
            margin-bottom: 5px;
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

            .form-table td .small-text {
                width: 100%;
                max-width: 100px;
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
        <h1 class="page-title">媒体设置</h1>

        <div class="wp-card">
            <div class="wp-card-body">
                <form method="post" action="/admin/options/media">
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                上传文件最大容量
                            </th>
                            <td>
                                    <select name="upload_max_filesize" id="upload_max_filesize" class="small-text">
                                    <?php
                                    $currentSize = $options['upload_max_filesize'] ?? 2;
                                    $sizeOptions = [
                                        1 => '1 MB',
                                        2 => '2 MB',
                                        5 => '5 MB',
                                        10 => '10 MB',
                                        20 => '20 MB',
                                        50 => '50 MB',
                                        100 => '100 MB'
                                    ];
                                    foreach ($sizeOptions as $value => $label) {
                                        echo '<option value="' . $value . '" ' . selected($value, $currentSize, true) . '>' . $label . '</option>';
                                    }
                                    ?>
                                    </select>
                                    <p class="description">设置允许上传的单个文件最大容量</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                允许的文件格式
                            </th>
                            <td>
                                <div class="file-format-options">
                                    <div class="file-format-group">
                                        <h4 style="margin-bottom: 10px;">图片文件</h4>
                                        <label for="format_jpg" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_jpg" value="jpg" <?php echo in_array('jpg', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            JPG/JPEG
                                        </label>
                                        <label for="format_png" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_png" value="png" <?php echo in_array('png', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            PNG
                                        </label>
                                        <label for="format_gif" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_gif" value="gif" <?php echo in_array('gif', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            GIF
                                        </label>
                                        <label for="format_webp" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_webp" value="webp" <?php echo in_array('webp', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            WebP
                                        </label>
                                    </div>
                                    <div class="file-format-group">
                                        <h4 style="margin-bottom: 10px; margin-top: 15px;">文档文件</h4>
                                        <label for="format_pdf" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_pdf" value="pdf" <?php echo in_array('pdf', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            PDF
                                        </label>
                                        <label for="format_doc" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_doc" value="doc" <?php echo in_array('doc', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            DOC/DOCX
                                        </label>
                                        <label for="format_xls" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_xls" value="xls" <?php echo in_array('xls', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            XLS/XLSX
                                        </label>
                                        <label for="format_txt" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_txt" value="txt" <?php echo in_array('txt', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            TXT
                                        </label>
                                    </div>
                                    <div class="file-format-group">
                                        <h4 style="margin-bottom: 10px; margin-top: 15px;">视频文件</h4>
                                        <label for="format_mp4" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_mp4" value="mp4" <?php echo in_array('mp4', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            MP4
                                        </label>
                                        <label for="format_avi" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_avi" value="avi" <?php echo in_array('avi', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            AVI
                                        </label>
                                    </div>
                                    <div class="file-format-group">
                                        <h4 style="margin-bottom: 10px; margin-top: 15px;">音频文件</h4>
                                        <label for="format_mp3" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_mp3" value="mp3" <?php echo in_array('mp3', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            MP3
                                        </label>
                                        <label for="format_wav" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_wav" value="wav" <?php echo in_array('wav', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            WAV
                                        </label>
                                    </div>
                                    <div class="file-format-group">
                                        <h4 style="margin-bottom: 10px; margin-top: 15px;">压缩文件</h4>
                                        <label for="format_zip" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_zip" value="zip" <?php echo in_array('zip', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            ZIP
                                        </label>
                                        <label for="format_rar" style="display: inline-block; margin-right: 20px;">
                                            <input name="allowed_formats[]" type="checkbox" id="format_rar" value="rar" <?php echo in_array('rar', $allowedFormats ?? []) ? 'checked' : '' ?>>
                                            RAR
                                        </label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                上传的文件
                            </th>
                            <td>
                                <label for="uploads_use_yearmonth_folders">
                                    <input name="uploads_use_yearmonth_folders" type="checkbox" id="uploads_use_yearmonth_folders" value="1" <?php checked(1, (int) ($options['uploads_use_yearmonth_folders'] ?? 1), true); ?>>
                                    将上传的文件组织到基于年月的文件夹中
                                </label>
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
