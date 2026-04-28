<?php

namespace app\common\model;

use support\Model;
use app\common\model\Option;

class Plugin extends Model
{
    protected $table = 'plugins';
    protected $primaryKey = 'plugin_id';
    public $timestamps = false;

    // 系统插件列表，不可禁用和删除
    protected static $systemPlugins = [
        'seo-optimizer' => true
    ];

    protected $fillable = [
        'plugin_id',
        'plugin_name',
        'plugin_slug',
        'plugin_version',
        'plugin_author',
        'plugin_status',
        'plugin_data'
    ];

    // 检查是否是系统插件
    public static function isSystemPlugin($pluginName)
    {
        return isset(self::$systemPlugins[$pluginName]);
    }

    public static function getPlugins()
    {
        $plugins = [];
        $pluginDir = base_path() . '/plugins/';

        if (is_dir($pluginDir)) {
            $directories = glob($pluginDir . '*', GLOB_ONLYDIR);
            foreach ($directories as $dir) {
                $pluginName = basename($dir);
                $pluginFile = $dir . '/' . $pluginName . '.php';

                if (file_exists($pluginFile)) {
                    $pluginInfo = self::getPluginInfo($pluginFile);
                    $isActive = self::isPluginActive($pluginName);

                    // 从数据库获取插件信息
                    $dbPlugin = self::where('plugin_slug', $pluginName)->first();

                    $plugins[] = [
                        'name' => $dbPlugin->plugin_name ?? $pluginInfo['title'] ?? $pluginName,
                        'slug' => $pluginName,
                        'version' => $dbPlugin->plugin_version ?? $pluginInfo['version'] ?? '1.0.0',
                        'author' => $dbPlugin->plugin_author ?? $pluginInfo['author'] ?? 'Unknown',
                        'description' => $pluginInfo['description'] ?? '',
                        'plugin_file' => '/plugins/' . $pluginName . '/' . $pluginName . '.php',
                        'active' => $isActive,
                        'has_settings' => false,
                        'is_system' => self::isSystemPlugin($pluginName)
                    ];
                }
            }
        }

        return $plugins;
    }

    public static function getPlugin($pluginName)
    {
        $pluginDir = base_path() . '/plugins/' . $pluginName;
        $pluginFile = $pluginDir . '/' . $pluginName . '.php';

        if (!file_exists($pluginFile)) {
            return null;
        }

        $pluginInfo = self::getPluginInfo($pluginFile);
        $isActive = self::isPluginActive($pluginName);

        return [
            'name' => $pluginInfo['title'] ?? $pluginName,
            'slug' => $pluginName,
            'version' => $pluginInfo['version'] ?? '1.0.0',
            'author' => $pluginInfo['author'] ?? 'Unknown',
            'description' => $pluginInfo['description'] ?? '',
            'plugin_file' => '/plugins/' . $pluginName . '/' . $pluginName . '.php',
            'active' => $isActive,
            'has_settings' => false,
            'is_system' => self::isSystemPlugin($pluginName)
        ];
    }

    public static function isPluginActive($pluginName)
    {
        $activePlugins = Option::get('active_plugins', '[]');
        $activePlugins = json_decode($activePlugins, true) ?: [];
        
        // 使用严格的检查
        foreach ($activePlugins as $plugin) {
            if ($plugin === $pluginName) {
                return true;
            }
        }
        return false;
    }

    public static function activatePlugin($pluginName)
    {
        $pluginDir = base_path() . '/plugins/' . $pluginName;

        if (!is_dir($pluginDir)) {
            return ['success' => false, 'message' => '插件不存在'];
        }

        $pluginFile = $pluginDir . '/' . $pluginName . '.php';
        if (!file_exists($pluginFile)) {
            return ['success' => false, 'message' => '插件文件不存在'];
        }

        $activePlugins = Option::get('active_plugins', '[]');
        $activePlugins = json_decode($activePlugins, true) ?: [];

        // 使用严格的检查
        $found = false;
        foreach ($activePlugins as $plugin) {
            if ($plugin === $pluginName) {
                $found = true;
                break;
            }
        }

        if (!$found) {
            $activePlugins[] = $pluginName;
            Option::set('active_plugins', json_encode($activePlugins));
            
            // 更新数据库中的插件状态
            $plugin = self::where('plugin_slug', $pluginName)->first();
            if ($plugin) {
                $plugin->plugin_status = 'active';
                $plugin->save();
            }
            
            // 触发激活钩子
            try {
                require_once $pluginFile;
                if (function_exists('app\\common\\Hook::do_action')) {
                    \app\common\Hook::do_action('plugin_activated_' . $pluginName);
                }
            } catch (\Exception $e) {
                // 忽略钩子错误
            }
        }

        return ['success' => true, 'message' => '插件激活成功'];
    }

    public static function deactivatePlugin($pluginName)
    {
        // 系统插件不可禁用
        if (self::isSystemPlugin($pluginName)) {
            return ['success' => false, 'message' => '系统插件不可禁用'];
        }

        $activePlugins = Option::get('active_plugins', '[]');
        $activePlugins = json_decode($activePlugins, true) ?: [];

        // 使用严格的过滤
        $newActivePlugins = [];
        foreach ($activePlugins as $plugin) {
            if ($plugin !== $pluginName) {
                $newActivePlugins[] = $plugin;
            }
        }

        Option::set('active_plugins', json_encode($newActivePlugins));
        
        // 更新数据库中的插件状态
        $plugin = self::where('plugin_slug', $pluginName)->first();
        if ($plugin) {
            $plugin->plugin_status = 'inactive';
            $plugin->save();
        }
        
        // 触发停用钩子
        try {
            $pluginDir = base_path() . '/plugins/' . $pluginName;
            $pluginFile = $pluginDir . '/' . $pluginName . '.php';
            if (file_exists($pluginFile)) {
                require_once $pluginFile;
                if (function_exists('app\\common\\Hook::do_action')) {
                    \app\common\Hook::do_action('plugin_deactivated_' . $pluginName);
                }
            }
        } catch (\Exception $e) {
            // 忽略钩子错误
        }

        return ['success' => true, 'message' => '插件停用成功'];
    }

    public static function uploadPlugin($file)
    {
        if (!$file) {
            return ['success' => false, 'message' => '文件无效'];
        }

        $extension = strtolower($file->getUploadExtension());

        if ($extension !== 'zip') {
            return ['success' => false, 'message' => '只支持 ZIP 格式'];
        }

        $tempDir = base_path() . '/runtime/temp/plugin_' . uniqid();
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        $zipPath = $tempDir . '/plugin.zip';
        $file->move($zipPath);

        $zip = new \ZipArchive();
        if ($zip->open($zipPath) !== true) {
            self::deleteDirectory($tempDir);
            return ['success' => false, 'message' => 'ZIP 文件解压失败'];
        }

        $zip->extractTo($tempDir);
        $zip->close();
        unlink($zipPath);

        // 查找插件主文件
        $pluginDir = null;
        $pluginName = null;
        $files = scandir($tempDir);
        
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            $path = $tempDir . '/' . $file;
            if (is_dir($path)) {
                // 检查子目录中是否有插件文件
                $subFiles = scandir($path);
                foreach ($subFiles as $subFile) {
                    if (pathinfo($subFile, PATHINFO_EXTENSION) === 'php') {
                        $content = file_get_contents($path . '/' . $subFile);
                        if (preg_match('/Plugin Name:/i', $content)) {
                            $pluginDir = $path;
                            $pluginName = pathinfo($subFile, PATHINFO_FILENAME);
                            break 2;
                        }
                    }
                }
            } elseif (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
                // 检查根目录中的文件
                $content = file_get_contents($path);
                if (preg_match('/Plugin Name:/i', $content)) {
                    $pluginName = pathinfo($file, PATHINFO_FILENAME);
                    $pluginDir = $tempDir;
                    break;
                }
            }
        }

        if (!$pluginName || !$pluginDir) {
            self::deleteDirectory($tempDir);
            return ['success' => false, 'message' => '无法识别的插件格式'];
        }

        $targetDir = base_path() . '/plugins/' . $pluginName;
        if (is_dir($targetDir)) {
            self::deleteDirectory($tempDir);
            return ['success' => false, 'message' => '插件已存在'];
        }

        // 移动插件到正确位置
        rename($pluginDir, $targetDir);
        self::deleteDirectory($tempDir);

        return ['success' => true, 'message' => '插件上传成功'];
    }

    public static function deletePlugin($pluginName)
    {
        // 系统插件不可删除
        if (self::isSystemPlugin($pluginName)) {
            return ['success' => false, 'message' => '系统插件不可删除'];
        }

        $isActive = self::isPluginActive($pluginName);

        if ($isActive) {
            return ['success' => false, 'message' => '请先停用插件'];
        }

        $pluginDir = base_path() . '/plugins/' . $pluginName;

        if (!is_dir($pluginDir)) {
            return ['success' => false, 'message' => '插件不存在'];
        }

        // 触发卸载钩子
        try {
            $pluginFile = $pluginDir . '/' . $pluginName . '.php';
            if (file_exists($pluginFile)) {
                require_once $pluginFile;
                if (function_exists('app\\common\\Hook::do_action')) {
                    \app\common\Hook::do_action('plugin_uninstalled_' . $pluginName);
                }
            }
        } catch (\Exception $e) {
            // 忽略钩子错误
        }

        self::deleteDirectory($pluginDir);

        return ['success' => true, 'message' => '插件删除成功'];
    }

    private static function getPluginInfo($pluginFile)
    {
        $content = file_get_contents($pluginFile);
        $info = [];

        if (preg_match('/Plugin Name:\s*(.+)/i', $content, $matches)) {
            $info['title'] = trim($matches[1]);
        }
        if (preg_match('/Version:\s*(.+)/i', $content, $matches)) {
            $info['version'] = trim($matches[1]);
        }
        if (preg_match('/Author:\s*(.+)/i', $content, $matches)) {
            $info['author'] = trim($matches[1]);
        }
        if (preg_match('/Description:\s*(.+)/i', $content, $matches)) {
            $info['description'] = trim($matches[1]);
        }

        return $info;
    }

    private static function deleteDirectory($dir)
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
}
