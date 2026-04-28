<?php

namespace app\common\model;

use support\Model;

class Option extends Model
{
    protected $table = 'options';
    protected $primaryKey = 'option_id';
    public $timestamps = false;

    protected $fillable = [
        'option_id',
        'option_name',
        'option_value',
        'autoload'
    ];

    public static function get($key, $default = null)
    {
        $option = self::where('option_name', $key)->value('option_value');
        return $option !== null ? $option : $default;
    }

    public static function set($key, $value, $autoload = 'yes')
    {
        try {
            // 使用 updateOrInsert，它内部会处理并发问题
            return self::updateOrInsert(
                ['option_name' => $key],
                ['option_value' => $value, 'autoload' => $autoload]
            );
        } catch (\Exception $e) {
            // 如果 updateOrInsert 失败，尝试先查询再更新
            $option = self::where('option_name', $key)->first();
            if ($option) {
                return $option->update([
                    'option_value' => $value,
                    'autoload' => $autoload
                ]);
            } else {
                return self::insert([
                    'option_name' => $key,
                    'option_value' => $value,
                    'autoload' => $autoload
                ]);
            }
        }
    }

    public static function deleteOption($key)
    {
        return self::where('option_name', $key)->delete();
    }

    /**
     * 获取所有选项
     */
    public static function getOptions()
    {
        $options = self::all();
        $result = [];
        foreach ($options as $option) {
            $result[$option->option_name] = $option->option_value;
        }
        return $result;
    }

    /**
     * 更新选项
     */
    public static function updateOptions($data, $tab)
    {
        foreach ($data as $key => $value) {
            self::set($key, $value);
        }
    }

    /**
     * 获取常规设置选项
     */
    public static function getGeneralOptions()
    {
        $defaults = [
            'blogname' => 'WebmanPress',
            'blogdescription' => '使用 Webman 构建的轻量级内容管理系统',
            'siteurl' => '',
            'home' => '',
            'admin_email' => '',
            'users_can_register' => '0',
            'default_role' => 'subscriber',
            'timezone_string' => 'Asia/Shanghai',
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i:s',
            'start_of_week' => '1'
        ];

        $result = [];
        foreach ($defaults as $key => $default) {
            $result[$key] = self::get($key, $default);
        }
        return $result;
    }

    /**
     * 更新常规设置选项
     */
    public static function updateGeneralOptions($data)
    {
        foreach ($data as $key => $value) {
            self::set($key, $value);
        }
    }

    /**
     * 获取讨论设置选项
     */
    public static function getDiscussionOptions()
    {
        $defaults = [
            'default_pingback_flag' => '1',
            'default_ping_status' => 'open',
            'default_comment_status' => 'open',
            'require_name_email' => '1',
            'comment_registration' => '0',
            'close_comments_for_old_posts' => '0',
            'close_comments_days_old' => '14',
            'thread_comments' => '1',
            'thread_comments_depth' => '5',
            'page_comments' => '0',
            'comments_per_page' => '50',
            'default_comments_page' => 'newest',
            'comment_order' => 'asc',
            'comments_notify' => '1',
            'moderation_notify' => '1',
            'comment_moderation' => '0',
            'comment_whitelist' => '1',
            'comment_max_links' => '2'
        ];

        $result = [];
        foreach ($defaults as $key => $default) {
            $result[$key] = self::get($key, $default);
        }
        return $result;
    }

    /**
     * 更新讨论设置选项
     */
    public static function updateDiscussionOptions($data)
    {
        foreach ($data as $key => $value) {
            self::set($key, $value);
        }
    }

    /**
     * 获取媒体设置选项
     */
    public static function getMediaOptions()
    {
        $defaults = [
            'upload_max_filesize' => 2,
            'uploads_use_yearmonth_folders' => '1'
        ];

        $result = [];
        foreach ($defaults as $key => $default) {
            $result[$key] = self::get($key, $default);
        }
        return $result;
    }

    /**
     * 获取允许的文件格式
     */
    public static function getAllowedFormats()
    {
        $defaultFormats = ['jpg', 'png', 'gif', 'webp', 'pdf', 'doc', 'xls', 'txt', 'zip'];
        $stored = self::get('allowed_formats');
        if ($stored) {
            $decoded = json_decode($stored, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        return $defaultFormats;
    }

    /**
     * 获取完整的允许的文件扩展名列表（包括格式组）
     */
    public static function getAllowedExtensions()
    {
        $allowedFormats = self::getAllowedFormats();
        $extensionMap = [
            'jpg' => ['jpg', 'jpeg', 'jpe'],
            'png' => ['png'],
            'gif' => ['gif'],
            'webp' => ['webp'],
            'pdf' => ['pdf'],
            'doc' => ['doc', 'docx'],
            'xls' => ['xls', 'xlsx'],
            'txt' => ['txt'],
            'mp4' => ['mp4'],
            'avi' => ['avi'],
            'mp3' => ['mp3'],
            'wav' => ['wav'],
            'zip' => ['zip'],
            'rar' => ['rar']
        ];
        
        $extensions = [];
        foreach ($allowedFormats as $format) {
            if (isset($extensionMap[$format])) {
                $extensions = array_merge($extensions, $extensionMap[$format]);
            }
        }
        return $extensions;
    }

    /**
     * 获取最大上传文件大小（字节）
     */
    public static function getUploadMaxFilesize()
    {
        $sizeMB = self::get('upload_max_filesize', 2);
        return (int)$sizeMB * 1024 * 1024;
    }

    /**
     * 更新媒体设置选项
     */
    public static function updateMediaOptions($data)
    {
        foreach ($data as $key => $value) {
            self::set($key, $value);
        }
    }

    /**
     * 获取固定链接设置选项
     */
    public static function getPermalinkOptions()
    {
        $defaults = [
            'permalink_structure' => ''
        ];

        $result = [];
        foreach ($defaults as $key => $default) {
            $result[$key] = self::get($key, $default);
        }
        return $result;
    }

    /**
     * 更新固定链接设置选项
     */
    public static function updatePermalinkOptions($data)
    {
        // 处理自定义固定链接结构
        if (isset($data['permalink_structure'])) {
            if ($data['permalink_structure'] === 'custom' && isset($data['permalink_structure_custom'])) {
                // 保存自定义结构
                self::set('permalink_structure', $data['permalink_structure_custom']);
            } else {
                // 保存预设结构
                self::set('permalink_structure', $data['permalink_structure']);
            }
        }
    }

    /**
     * 初始化所有设置选项（确保数据库中存在）
     */
    public static function initializeOptions()
    {
        // 常规设置默认值
        $generalDefaults = [
            'blogname' => 'WebmanPress',
            'blogdescription' => '使用 Webman 构建的轻量级内容管理系统',
            'siteurl' => '',
            'home' => '',
            'admin_email' => '',
            'users_can_register' => '0',
            'default_role' => 'subscriber',
            'timezone_string' => 'Asia/Shanghai',
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i:s',
            'start_of_week' => '1'
        ];

        // 讨论设置默认值
        $discussionDefaults = [
            'default_pingback_flag' => '1',
            'default_ping_status' => 'open',
            'default_comment_status' => 'open',
            'require_name_email' => '1',
            'comment_registration' => '0',
            'close_comments_for_old_posts' => '0',
            'close_comments_days_old' => '14',
            'thread_comments' => '1',
            'thread_comments_depth' => '5',
            'page_comments' => '0',
            'comments_per_page' => '50',
            'default_comments_page' => 'newest',
            'comment_order' => 'asc',
            'comments_notify' => '1',
            'moderation_notify' => '1',
            'comment_moderation' => '0',
            'comment_whitelist' => '1',
            'comment_max_links' => '2'
        ];

        // 媒体设置默认值
        $mediaDefaults = [
            'upload_max_filesize' => 2,
            'allowed_formats' => json_encode(['jpg', 'png', 'gif', 'webp', 'pdf', 'doc', 'xls', 'txt', 'zip']),
            'uploads_use_yearmonth_folders' => '1'
        ];

        // 固定链接设置默认值
        $permalinkDefaults = [
            'permalink_structure' => ''
        ];

        // 合并所有默认值
        $allDefaults = array_merge($generalDefaults, $discussionDefaults, $mediaDefaults, $permalinkDefaults);

        // 确保所有选项都在数据库中存在
        foreach ($allDefaults as $key => $value) {
            // 仅在选项不存在时插入默认值
            $exists = self::where('option_name', $key)->exists();
            if (!$exists) {
                self::set($key, $value);
            }
        }

        return true;
    }

    /**
     * 添加选项（如果不存在）
     */
    public static function add($key, $value, $autoload = 'yes')
    {
        // 检查是否已存在
        $exists = self::where('option_name', $key)->exists();
        if (!$exists) {
            return self::insert([
                'option_name' => $key,
                'option_value' => $value,
                'autoload' => $autoload
            ]);
        }
        return false;
    }
}