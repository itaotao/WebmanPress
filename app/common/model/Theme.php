<?php

namespace app\common\model;

use support\Model;
use app\common\model\Option;

class Theme extends Model
{
    protected $table = 'themes';
    protected $primaryKey = 'theme_id';
    public $timestamps = false;

    protected $fillable = [
        'theme_id',
        'theme_name',
        'theme_slug',
        'theme_version',
        'theme_author',
        'theme_status',
        'theme_data'
    ];

    public static function getThemes()
    {
        $themes = [];
        $themeDir = base_path() . '/themes/';

        if (is_dir($themeDir)) {
            $directories = glob($themeDir . '*', GLOB_ONLYDIR);
            foreach ($directories as $dir) {
                $themeName = basename($dir);
                
                // 从数据库获取主题信息
                $dbTheme = self::where('theme_slug', $themeName)->first();
                
                $themeFile = $dir . '/theme.json';

                if (file_exists($themeFile)) {
                    $themeInfo = json_decode(file_get_contents($themeFile), true);
                    $themes[] = [
                        'name' => $dbTheme->theme_name ?? $themeInfo['title'] ?? $themeName,
                        'title' => $dbTheme->theme_name ?? $themeInfo['title'] ?? $themeName,
                        'version' => $dbTheme->theme_version ?? $themeInfo['version'] ?? '1.0.0',
                        'author' => $dbTheme->theme_author ?? $themeInfo['author'] ?? 'Unknown',
                        'description' => $themeInfo['description'] ?? '',
                        'screenshot' => file_exists($dir . '/screenshot.png') ? '/themes/' . $themeName . '/screenshot.png' : null,
                        'active' => $dbTheme ? $dbTheme->theme_status === 'active' : false
                    ];
                } else {
                    $themes[] = [
                        'name' => $dbTheme->theme_name ?? $themeName,
                        'title' => $dbTheme->theme_name ?? $themeName,
                        'version' => $dbTheme->theme_version ?? '1.0.0',
                        'author' => $dbTheme->theme_author ?? 'Unknown',
                        'description' => '',
                        'screenshot' => null,
                        'active' => $dbTheme ? $dbTheme->theme_status === 'active' : false
                    ];
                }
            }
        }

        return $themes;
    }

    public static function getActiveTheme()
    {
        return Option::get('template', 'default');
    }

    public static function getTheme($themeName)
    {
        $themeDir = base_path() . '/themes/' . $themeName;

        if (!is_dir($themeDir)) {
            return null;
        }

        $themeFile = $themeDir . '/theme.json';

        if (file_exists($themeFile)) {
            $themeInfo = json_decode(file_get_contents($themeFile), true);
        } else {
            $themeInfo = [
                'title' => $themeName,
                'version' => '1.0.0',
                'author' => 'Unknown',
                'description' => ''
            ];
        }

        return [
            'name' => $themeName,
            'title' => $themeInfo['title'] ?? $themeName,
            'version' => $themeInfo['version'] ?? '1.0.0',
            'author' => $themeInfo['author'] ?? 'Unknown',
            'description' => $themeInfo['description'] ?? '',
            'screenshot' => file_exists($themeDir . '/screenshot.png') ? '/themes/' . $themeName . '/screenshot.png' : null
        ];
    }

    public static function activateTheme($themeName)
    {
        if (empty($themeName)) {
            return ['success' => false, 'message' => '主题名称不能为空'];
        }

        $themeDir = base_path() . '/themes/' . $themeName;

        if (!is_dir($themeDir)) {
            return ['success' => false, 'message' => '主题不存在'];
        }

        // 更新 Option 表中的 active 主题
        Option::set('template', $themeName);
        Option::set('stylesheet', $themeName);
        
        // 更新数据库中的主题状态
        // 先将所有主题设为 inactive
        self::where('theme_status', 'active')->update(['theme_status' => 'inactive']);
        // 再将指定主题设为 active
        $theme = self::where('theme_slug', $themeName)->first();
        if ($theme) {
            $theme->theme_status = 'active';
            $theme->save();
        }

        return ['success' => true, 'message' => '主题激活成功'];
    }

    public static function uploadTheme($file)
    {
        if (!$file || !$file->isValid()) {
            return ['success' => false, 'message' => '文件无效'];
        }

        $extension = $file->getClientOriginalExtension();

        if ($extension !== 'zip') {
            return ['success' => false, 'message' => '只支持 ZIP 格式'];
        }

        $themeName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $uploadPath = base_path() . '/themes/' . $themeName;

        if (is_dir($uploadPath)) {
            return ['success' => false, 'message' => '主题已存在'];
        }

        mkdir($uploadPath, 0755, true);

        $file->move($uploadPath, 'theme.zip');

        $zip = new \ZipArchive();
        if ($zip->open($uploadPath . '/theme.zip') === true) {
            $zip->extractTo($uploadPath);
            $zip->close();
            unlink($uploadPath . '/theme.zip');
        }

        return ['success' => true, 'message' => '主题上传成功'];
    }

    public static function deleteTheme($themeName)
    {
        $activeTheme = self::getActiveTheme();

        if ($themeName === $activeTheme) {
            return ['success' => false, 'message' => '不能删除当前启用的主题'];
        }

        $themeDir = base_path() . '/themes/' . $themeName;

        if (!is_dir($themeDir)) {
            return ['success' => false, 'message' => '主题不存在'];
        }

        self::deleteDirectory($themeDir);

        return ['success' => true, 'message' => '主题删除成功'];
    }

    public static function deleteDirectory($dir)
    {
        if (!is_dir($dir)) {
            return;
        }

        $files = array_diff(scandir($dir), ['.', '..']);

        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? self::deleteDirectory($path) : unlink($path);
        }

        rmdir($dir);
    }

    public static function getThemeOptions($themeName)
    {
        // 从独立的设置项读取
        $defaults = [
            'site_title' => '',
            'site_description' => '',
            'home_layout' => 'default',
            'post_layout' => 'list',
            'sidebar_position' => 'right',
            'footer_text' => '',
            'copyright' => '',
            'show_author' => 1,
            'show_related' => 1,
            'related_count' => 6
        ];
        
        $options = [];
        foreach ($defaults as $key => $default) {
            // 先尝试从新格式读取
            $optionName = 'theme_' . $themeName . '_' . $key;
            $value = Option::get($optionName, null);
            
            // 如果没找到，尝试其他兼容的字段名
            if ($value === null && $key === 'post_layout') {
                $value = Option::get('theme_' . $themeName . '_post_list_layout', $default);
            }
            
            if ($value === null) {
                $value = $default;
            }
            
            // 对于布尔值，确保是整数
            if ($key === 'show_author' || $key === 'show_related') {
                $options[$key] = (int)$value;
            } elseif ($key === 'related_count') {
                $options[$key] = (int)$value;
            } else {
                $options[$key] = $value;
            }
        }
        
        return $options;
    }

    public static function saveThemeOptions($themeName, $options)
    {
        // 保存为独立的设置项
        foreach ($options as $key => $value) {
            $optionKey = 'theme_' . $themeName . '_' . $key;
            Option::set($optionKey, $value);
            
            // 同时保存兼容的字段名
            if ($key === 'post_layout') {
                Option::set('theme_' . $themeName . '_post_list_layout', $value);
            }
        }
        
        return ['success' => true, 'message' => '主题设置已保存'];
    }
}