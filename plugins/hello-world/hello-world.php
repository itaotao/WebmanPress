<?php
/**
 * Plugin Name: Hello World 示例插件
 * Plugin URI: https://example.com/hello-world
 * Description: 这是一个示例插件，演示如何开发 WebmanPress 插件。它在文章末尾添加一条问候语。
 * Version: 1.0.0
 * Author: WebmanPress Team
 * Author URI: https://example.com
 * License: GPL v2 or later
 * Text Domain: hello-world
 */

// 防止直接访问（允许通过include引入）
if (php_sapi_name() === 'cli' && isset($_SERVER['argv'])) {
    $scriptName = basename($_SERVER['argv'][0]);
    if ($scriptName === basename(__FILE__)) {
        exit('Direct access not allowed');
    }
}

use app\common\Hook;

// 定义插件初始化函数（只定义一次）
if (!function_exists('hello_world_init_hooks')) {
    function hello_world_init_hooks() {
        /**
         * 插件激活时执行
         */
        Hook::add_action('plugin_activated_hello-world', function() {
            error_log('[Hello World] 插件已激活');
        });

        /**
         * 插件停用时执行
         */
        Hook::add_action('plugin_deactivated_hello-world', function() {
            error_log('[Hello World] 插件已停用');
        });

        /**
         * 在文章内容后添加问候语
         */
        Hook::add_filter('the_content', function($content) {
            $greeting = '<div style="padding: 15px; background: #f0f9ff; border-left: 4px solid #1E9FFF; margin-top: 20px;">';
            $greeting .= '<p style="margin: 0; color: #333;"><strong>👋 Hello from Plugin!</strong></p>';
            $greeting .= '<p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">这是一条由 Hello World 插件添加的问候语。</p>';
            $greeting .= '</div>';
            
            $content .= $greeting;
            return $content;
        }, 10);

        /**
         * 在页面头部添加自定义 meta 标签
         */
        Hook::add_action('wp_head', function() {
            echo '<meta name="generator" content="WebmanPress with Hello World Plugin">' . "\n";
        });
    }
}

// 调用初始化函数来注册钩子（每次都执行）
hello_world_init_hooks();

/**
 * 后台管理页面回调函数
 */
if (!function_exists('hello_world_admin_page')) {
    function hello_world_admin_page() {
        ?>
        <div class="wrap">
            <h1>Hello World 插件设置</h1>
            <form method="post" action="options.php">
                <table class="form-table">
                    <tr>
                        <th scope="row">问候语</th>
                        <td>
                            <input type="text" name="hello_world_greeting" value="Hello, World!" class="regular-text">
                            <p class="description">设置在文章中显示的问候语。</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}

/**
 * 辅助函数：转义HTML
 */
if (!function_exists('esc_html')) {
    function esc_html($text) {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * 辅助函数：获取选项值
 */
if (!function_exists('get_option')) {
    function get_option($option, $default = false) {
        try {
            // 确保 Db 类已加载
            if (!class_exists('Db')) {
                require_once __DIR__ . '/../../app/common/lib/Db.php';
            }
            
            $db = db();
            $escapedOption = $db->escape($option);
            $result = $db->fetchOne("SELECT `option_value` FROM `wp_options` WHERE `option_name` = '$escapedOption'");
            
            return $result ? maybe_unserialize($result['option_value']) : $default;
        } catch (\Exception $e) {
            return $default;
        }
    }
}

/**
 * 辅助函数：更新选项值
 */
if (!function_exists('update_option')) {
    function update_option($option, $value) {
        try {
            // 确保 Db 类已加载
            if (!class_exists('Db')) {
                require_once __DIR__ . '/../../app/common/lib/Db.php';
            }
            
            $db = db();
            $escapedOption = $db->escape($option);
            $serializedValue = maybe_serialize($value);
            
            // 检查是否存在
            $exists = $db->fetchOne("SELECT `option_id` FROM `wp_options` WHERE `option_name` = '$escapedOption'");
            
            if ($exists) {
                return $db->update('wp_options', [
                    'option_value' => $serializedValue
                ], "`option_name` = '$escapedOption'");
            } else {
                $db->insert('wp_options', [
                    'option_name' => $option,
                    'option_value' => $serializedValue,
                    'autoload' => 'yes'
                ]);
                return true;
            }
        } catch (\Exception $e) {
            error_log('更新选项失败: ' . $e->getMessage());
            return false;
        }
    }
}

/**
 * 辅助函数：反序列化数据
 */
if (!function_exists('maybe_unserialize')) {
    function maybe_unserialize($data) {
        if (is_serialized($data)) {
            return @unserialize($data);
        }
        return $data;
    }
}

/**
 * 辅助函数：序列化数据
 */
if (!function_exists('maybe_serialize')) {
    function maybe_serialize($data) {
        if (is_array($data) || is_object($data)) {
            return serialize($data);
        }
        return $data;
    }
}

/**
 * 辅助函数：检查数据是否已序列化
 */
if (!function_exists('is_serialized')) {
    function is_serialized($data) {
        if (!is_string($data)) {
            return false;
        }
        
        $data = trim($data);
        if ('N;' === $data) {
            return true;
        }
        
        if (strlen($data) < 4) {
            return false;
        }
        
        if (':' !== $data[1]) {
            return false;
        }
        
        $lastc = substr($data, -1);
        if (';' !== $lastc && '}' !== $lastc) {
            return false;
        }
        
        $token = $data[0];
        switch ($token) {
            case 's':
                if ('"' !== substr($data, -2, 1)) {
                    return false;
                }
            case 'a':
            case 'O':
                return (bool) preg_match("/^{$token}:[0-9]+:/s", $data);
            case 'b':
            case 'i':
            case 'd':
                return (bool) preg_match("/^{$token}:[0-9.E+-]+;/s", $data);
        }
        
        return false;
    }
}

