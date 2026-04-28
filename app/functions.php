<?php
/**
 * WebmanPress 公共函数库
 * 整合所有公共辅助函数，确保与 WordPress 兼容
 */

// ============================================================================
// 插件系统初始化
// ============================================================================

if (!function_exists('load_active_plugins')) {
    /**
     * 加载所有激活的插件
     */
    function load_active_plugins() {
        try {
            // 获取激活的插件列表
            $activePlugins = \app\common\model\Option::get('active_plugins', '[]');
            $activePlugins = json_decode($activePlugins, true) ?: [];
            
            // 逐个加载插件（但只加载一次文件）
            $pluginDir = base_path() . '/plugins/';
            static $loadedPlugins = [];
            
            foreach ($activePlugins as $pluginName) {
                if (!in_array($pluginName, $loadedPlugins)) {
                    $pluginFile = $pluginDir . $pluginName . '/' . $pluginName . '.php';
                    if (file_exists($pluginFile)) {
                        try {
                            require_once $pluginFile;
                            $loadedPlugins[] = $pluginName;
                        } catch (\Exception $e) {
                            error_log('加载插件失败: ' . $pluginName . ' - ' . $e->getMessage());
                        }
                    }
                }
            }
            
            // 使用 Hook 类重新加载所有插件钩子
            \app\common\Hook::reloadPluginHooks();
            
        } catch (\Exception $e) {
            error_log('插件加载系统错误: ' . $e->getMessage());
        }
    }
}

// 在函数加载完毕后立即加载插件
load_active_plugins();

// ============================================================================
// 主题和模板函数
// ============================================================================

if (!function_exists('getActiveThemePath')) {
    /**
     * 获取当前激活的主题模板路径
     */
    function getActiveThemePath($template = 'index') {
        try {
            $optionModel = new \app\common\model\Option();
            $themeName = $optionModel->get('template', 'default');
            $themePath = dirname(__DIR__) . '/themes/' . $themeName;
            return $themePath . '/' . $template . '.php';
        } catch (Exception $e) {
            return dirname(__DIR__) . '/themes/default/' . $template . '.php';
        }
    }
}

if (!function_exists('getPostIdBySlug')) {
    /**
     * 通过slug获取文章ID
     */
    function getPostIdBySlug($slug) {
        // URL解码（处理中文等特殊字符）
        $slug = urldecode($slug);
        
        try {
            $postModel = new \app\common\model\Post();
            $post = $postModel->where('post_name', $slug)
                ->where('post_status', 'publish')
                ->where('post_type', 'post')
                ->first();
            return $post ? $post->ID : null;
        } catch (Exception $e) {
            return null;
        }
    }
}

if (!function_exists('getPostUrl')) {
    /**
     * 获取文章URL（根据固定链接设置生成）
     */
    function getPostUrl($postId) {
        try {
            $optionModel = new \app\common\model\Option();
            $postModel = new \app\common\model\Post();
            
            // 获取固定链接结构
            $permalinkStructure = $optionModel->get('permalink_structure', '');
            
            // 如果没有设置，使用默认格式（朴素格式）
            if (empty($permalinkStructure)) {
                return '/?p=' . $postId;
            }
            
            // 获取文章信息
            $post = $postModel->find($postId);
            if (!$post || $post->post_status !== 'publish' || $post->post_type !== 'post') {
                return '/post/' . $postId;
            }
            
            // 获取文章ID(使用小写id,与模型定义一致)
            $articleId = $post->id ?? $postId;
            
            // 解析固定链接结构
            $url = $permalinkStructure ?? '';
            $url = str_replace('%post_id%', $articleId, $url);
            
            // 处理post_name：保留中文等内容
            $postName = $post->post_name ?: 'post-' . $articleId;
            $url = str_replace('%postname%', $postName, $url);
            
            // 处理日期标签
            $postDate = strtotime($post->post_date ?? date('Y-m-d H:i:s'));
            $url = str_replace('%year%', date('Y', $postDate), $url);
            $url = str_replace('%monthnum%', date('m', $postDate), $url);
            $url = str_replace('%day%', date('d', $postDate), $url);
            
            // 处理分类标签（简化版，使用第一个分类）
            if (strpos($url, '%category%') !== false) {
                $termRelationshipModel = new \app\common\model\TermRelationship();
                $termTaxonomyModel = new \app\common\model\TermTaxonomy();
                $termModel = new \app\common\model\Term();
                
                $termRelationship = $termRelationshipModel->where('object_id', $postId)->first();
                if ($termRelationship) {
                    $termTaxonomy = $termTaxonomyModel->where('term_taxonomy_id', $termRelationship->term_taxonomy_id)
                        ->where('taxonomy', 'category')
                        ->first();
                    if ($termTaxonomy) {
                        $term = $termModel->find($termTaxonomy->term_id);
                        if ($term) {
                            $url = str_replace('%category%', $term->slug ?? 'uncategorized', $url);
                        } else {
                            $url = str_replace('%category%', 'uncategorized', $url);
                        }
                    } else {
                        $url = str_replace('%category%', 'uncategorized', $url);
                    }
                } else {
                    $url = str_replace('%category%', 'uncategorized', $url);
                }
            }
            
            return $url;
        } catch (Exception $e) {
            return '/post/' . $postId;
        }
    }
}

// ============================================================================
// 用户认证与权限系统
// ============================================================================

if (!function_exists('wp_get_current_user')) {
    /**
     * 获取当前登录用户信息
     * 
     * @return object|null 用户对象或null
     */
    function wp_get_current_user() {
        // 使用Webman的全局session()助手函数
        $userId = session('user_id');
        
        if (!$userId) {
            return null;
        }
        
        try {
            $userModel = new \app\common\model\User();
            $user = $userModel->find($userId);
            
            if (!$user) {
                return null;
            }
            
            // 优先从 session 中获取角色，这样更可靠
            $role = session('user_role', 'subscriber');
            
            // 如果 session 中没有，再从数据库读取
            if ($role === 'subscriber') {
                $userMetaModel = new \app\common\model\UserMeta();
                $roleMeta = $userMetaModel->where('user_id', $user->ID)
                    ->where('meta_key', 'wp_capabilities')
                    ->first();
                if ($roleMeta && $roleMeta->meta_value) {
                    $caps = @unserialize($roleMeta->meta_value);
                    if (is_array($caps) && !empty($caps)) {
                        $role = array_key_first($caps);
                    }
                }
            }
            
            $userObj = new stdClass();
            $userObj->ID = $user->ID;
            $userObj->user_login = $user->user_login;
            $userObj->user_email = $user->user_email;
            $userObj->display_name = $user->display_name ?: $user->user_login;
            $userObj->role = $role;
            $userObj->roles = [$role];
            
            return $userObj;
        } catch (Exception $e) {
            return null;
        }
    }
}

if (!function_exists('is_user_logged_in')) {
    /**
     * 检查用户是否已登录
     * 
     * @return bool
     */
    function is_user_logged_in() {
        // 兼容Webman的session()助手函数和传统的$_SESSION全局变量
        if (function_exists('session')) {
            return session('user_id') ? true : false;
        } else {
            return isset($_SESSION['user_id']) ? true : false;
        }
    }
}

if (!function_exists('get_current_user_id')) {
    /**
     * 获取当前用户ID
     * 
     * @return int
     */
    function get_current_user_id() {
        // 使用Webman的全局session()助手函数
        return intval(session('user_id') ?? 0);
    }
}

if (!function_exists('current_user_can')) {
    /**
     * 检查当前用户是否具有指定能力或角色
     * 
     * @param string $capability 能力名称或角色名称
     * @return bool
     */
    function current_user_can($capability) {
        if (!is_user_logged_in()) {
            return false;
        }
        
        // 直接从 session 获取用户角色，这样更可靠
        $user_role = session('user_role', 'subscriber');
        
        // 如果是管理员，直接返回 true（拥有所有权限）
        if ($user_role === 'administrator') {
            return true;
        }
        
        // WordPress 角色层级（从高到低）
        $role_hierarchy = [
            'administrator' => 5,
            'editor' => 4,
            'author' => 3,
            'contributor' => 2,
            'subscriber' => 1
        ];
        
        $user_role_level = isset($role_hierarchy[$user_role]) ? $role_hierarchy[$user_role] : 0;
        
        // 如果传入的是角色名称
        if (isset($role_hierarchy[$capability])) {
            $required_role_level = $role_hierarchy[$capability];
            return $user_role_level >= $required_role_level;
        }
        
        // 如果传入的是具体能力
        $capabilities_map = [
            // 管理员能力
            'manage_options' => 'administrator',
            'activate_plugins' => 'administrator',
            'edit_plugins' => 'administrator',
            'delete_plugins' => 'administrator',
            'switch_themes' => 'administrator',
            'edit_theme_options' => 'administrator',
            'manage_links' => 'administrator',
            'manage_users' => 'administrator',
            'edit_users' => 'administrator',
            'create_users' => 'administrator',
            'delete_users' => 'administrator',
            'promote_users' => 'administrator',
            'edit_dashboard' => 'administrator',
            'list_users' => 'administrator',
            
            // 编辑能力
            'edit_others_posts' => 'editor',
            'edit_others_pages' => 'editor',
            'publish_posts' => 'editor',
            'publish_pages' => 'editor',
            'delete_others_posts' => 'editor',
            'delete_others_pages' => 'editor',
            'read_private_posts' => 'editor',
            'read_private_pages' => 'editor',
            'edit_pages' => 'editor',
            'delete_pages' => 'editor',
            'manage_categories' => 'editor',
            'moderate_comments' => 'editor',
            
            // 作者能力
            'upload_files' => 'author',
            'edit_published_posts' => 'author',
            'edit_published_pages' => 'author',
            'delete_published_posts' => 'author',
            'delete_published_pages' => 'author',
            
            // 贡献者能力
            'edit_posts' => 'contributor',
            'delete_posts' => 'contributor',
            
            // 订阅者能力
            'read' => 'subscriber'
        ];
        
        // 检查能力对应的角色
        if (isset($capabilities_map[$capability])) {
            $required_role = $capabilities_map[$capability];
            $required_role_level = isset($role_hierarchy[$required_role]) ? $role_hierarchy[$required_role] : 0;
            return $user_role_level >= $required_role_level;
        }
        
        // 未知能力，默认允许读取权限
        return $capability === 'read' || in_array($capability, ['subscriber', 'contributor', 'author', 'editor', 'administrator']);
    }
}

if (!function_exists('user_can')) {
    /**
     * 检查指定用户是否具有指定能力
     * 
     * @param int $user_id 用户ID
     * @param string $capability 能力名称
     * @return bool
     */
    function user_can($user_id, $capability) {
        try {
            $userModel = new \app\common\model\User();
            $user = $userModel->find($user_id);
            
            if (!$user) {
                return false;
            }
            
            // 临时保存当前Session
            $original_session = $_SESSION ?? [];
            
            // 设置为目标用户
            $_SESSION['user_id'] = $user->ID;
            
            // 检查能力
            $result = current_user_can($capability);
            
            // 恢复原Session
            $_SESSION = $original_session;
            
            return $result;
        } catch (Exception $e) {
            return false;
        }
    }
}

if (!function_exists('auth_redirect')) {
    /**
     * 要求用户登录，否则重定向到登录页
     * 注意：在Webman中不能直接使用此函数，应该在路由层处理
     */
    function auth_redirect() {
        if (!is_user_logged_in()) {
            // 返回false表示需要重定向，由调用者处理
            return false;
        }
        return true;
    }
}

if (!function_exists('require_capability')) {
    /**
     * 检查用户是否具有特定能力
     * 
     * @param string $capability 所需能力
     * @return bool 是否有权限
     */
    function require_capability($capability) {
        return current_user_can($capability);
    }
}

if (!function_exists('check_admin_permission')) {
    /**
     * Webman路由权限检查辅助函数
     * 在路由闭包中使用，返回Response对象或null
     * 
     * @param string $capability 所需能力
     * @return Response|null 如果权限不足返回Response，否则返回null继续执行
     */
    function check_admin_permission($capability = 'read') {
        // 检查登录状态
        if (!is_user_logged_in()) {
            return new \support\Response(302, ['Location' => '/admin/login.php'], '');
        }
        
        // 检查权限
        if (!current_user_can($capability)) {
            return get_403_response();
        }
        
        // 权限通过，返回null表示继续执行
        return null;
    }
}

if (!function_exists('get_403_response')) {
    /**
     * 获取403权限不足响应
     * 
     * @return \support\Response
     */
    function get_403_response() {
        $html = '<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - 权限不足</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-container {
            text-align: center;
            color: white;
            padding: 40px;
        }
        .error-code {
            font-size: 120px;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .error-icon {
            font-size: 80px;
            margin-bottom: 30px;
        }
        .error-title {
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .error-message {
            font-size: 18px;
            margin-bottom: 40px;
            opacity: 0.9;
            line-height: 1.6;
        }
        .error-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 16px;
            transition: all 0.3s ease;
            border: 2px solid white;
            display: inline-block;
        }
        .btn-primary {
            background: white;
            color: #667eea;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .btn-secondary {
            background: transparent;
            color: white;
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">🔒</div>
        <div class="error-code">403</div>
        <h1 class="error-title">权限不足</h1>
        <p class="error-message">抱歉，您没有权限访问此页面。<br>如需帮助，请联系系统管理员。</p>
        <div class="error-actions">
            <a href="/admin/" class="btn btn-primary">返回首页</a>
            <a href="javascript:history.back()" class="btn btn-secondary">返回上一页</a>
        </div>
    </div>
</body>
</html>';
        return new \support\Response(403, ['Content-Type' => 'text/html; charset=utf-8'], $html);
    }
}

if (!function_exists('get_403_json_response')) {
    /**
     * 获取403权限不足JSON响应（用于API）
     * 
     * @return \support\Response
     */
    function get_403_json_response() {
        return new \support\Response(403, ['Content-Type' => 'application/json'], json_encode([
            'success' => false,
            'message' => '权限不足'
        ]));
    }
}

// ============================================================================
// Shortcode API（短代码系统）
// ============================================================================

/**
 * 短代码注册表
 */
global $shortcode_tags;
$shortcode_tags = [];

if (!function_exists('add_shortcode')) {
    /**
     * 注册短代码
     * 
     * @param string   $tag  短代码标签名
     * @param callable $func 回调函数
     * @return void
     */
    function add_shortcode($tag, $func) {
        global $shortcode_tags;
        if (!isset($shortcode_tags)) {
            $shortcode_tags = [];
        }
        $shortcode_tags[$tag] = $func;
    }
}

if (!function_exists('do_shortcode')) {
    /**
     * 执行短代码替换
     * 
     * @param string $content 包含短代码的内容
     * @return string 处理后的内容
     */
    function do_shortcode($content) {
        global $shortcode_tags;
        
        if (!isset($shortcode_tags) || empty($shortcode_tags)) {
            return $content;
        }
        
        foreach ($shortcode_tags as $tag => $func) {
            $pattern = '/\[' . preg_quote($tag, '/') . '(.*?)\]/s';
            $content = preg_replace_callback($pattern, function($matches) use ($func) {
                $atts = parse_shortcode_atts($matches[1]);
                return call_user_func($func, $atts);
            }, $content);
        }
        
        return $content;
    }
}

if (!function_exists('parse_shortcode_atts')) {
    /**
     * 解析短代码属性字符串
     * 
     * @param string $text 属性字符串（如：name="John" age="30"）
     * @return array 属性数组
     */
    function parse_shortcode_atts($text) {
        $atts = [];
        $pattern = '/(\w+)\s*=\s*"([^"]*)"/';
        if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $atts[$match[1]] = $match[2];
            }
        }
        return $atts;
    }
}

if (!function_exists('shortcode_atts')) {
    /**
     * 合并短代码默认属性和用户提供的属性
     * 
     * @param array $pairs 默认属性数组
     * @param array $atts  用户提供的属性数组
     * @return array 合并后的属性数组
     */
    function shortcode_atts($pairs, $atts) {
        $out = [];
        foreach ($pairs as $key => $value) {
            $out[$key] = isset($atts[$key]) ? $atts[$key] : $value;
        }
        return $out;
    }
}

// ============================================================================
// Options API（选项系统）
// ============================================================================

if (!function_exists('add_option')) {
    /**
     * 添加选项
     * 
     * @param string $option   选项名称
     * @param mixed  $value    选项值
     * @param string $deprecated 已废弃参数
     * @param string $autoload 是否自动加载（'yes' 或 'no'）
     * @return bool 是否成功
     */
    function add_option($option, $value = '', $deprecated = '', $autoload = 'yes') {
        try {
            return \app\admin\model\Option::add($option, $value, $autoload);
        } catch (\Exception $e) {
            error_log('添加选项失败: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('get_option')) {
    /**
     * 获取选项
     * 
     * @param string $option  选项名称
     * @param mixed  $default 默认值（当选项不存在时返回）
     * @return mixed 选项值或默认值
     */
    function get_option($option, $default = false) {
        try {
            return \app\admin\model\Option::get($option, $default);
        } catch (\Exception $e) {
            error_log('获取选项失败: ' . $e->getMessage());
            return $default;
        }
    }
}

if (!function_exists('update_option')) {
    /**
     * 更新选项
     * 
     * @param string      $option   选项名称
     * @param mixed       $value    新值
     * @param string|null $autoload 自动加载设置（仅在创建新选项时有效）
     * @return bool 是否成功
     */
    function update_option($option, $value, $autoload = null) {
        try {
            return \app\admin\model\Option::updateOption($option, $value);
        } catch (\Exception $e) {
            error_log('更新选项失败: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('delete_option')) {
    /**
     * 删除选项
     * 
     * @param string $option 选项名称
     * @return bool 是否成功
     */
    function delete_option($option) {
        try {
            return \app\admin\model\Option::delete($option);
        } catch (\Exception $e) {
            error_log('删除选项失败: ' . $e->getMessage());
            return false;
        }
    }
}

// ============================================================================
// 序列化辅助函数
// ============================================================================

if (!function_exists('maybe_unserialize')) {
    /**
     * 安全地反序列化数据
     * 
     * @param mixed $data 要反序列化的数据
     * @return mixed 反序列化后的数据
     */
    function maybe_unserialize($data) {
        if (is_serialized($data)) {
            return @unserialize($data);
        }
        return $data;
    }
}

if (!function_exists('maybe_serialize')) {
    /**
     * 安全地序列化数据
     * 
     * @param mixed $data 要序列化的数据
     * @return mixed 序列化后的字符串或原数据
     */
    function maybe_serialize($data) {
        if (is_array($data) || is_object($data)) {
            return serialize($data);
        }
        return $data;
    }
}

if (!function_exists('is_serialized')) {
    /**
     * 检查数据是否已序列化
     * 
     * @param mixed $data 要检查的数据
     * @return bool 是否已序列化
     */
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

// ============================================================================
// HTML 转义辅助函数
// ============================================================================

if (!function_exists('esc_html')) {
    /**
     * 转义 HTML 特殊字符
     * 
     * @param string $text 要转义的文本
     * @return string 转义后的文本
     */
    function esc_html($text) {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_attr')) {
    /**
     * 转义 HTML 属性
     * 
     * @param string $text 要转义的文本
     * @return string 转义后的文本
     */
    function esc_attr($text) {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_html_e')) {
    /**
     * 输出转义后的 HTML
     * 
     * @param string $text 要输出的文本
     * @return void
     */
    function esc_html_e($text) {
        echo esc_html($text);
    }
}

if (!function_exists('esc_url')) {
    /**
     * 转义 URL
     * 
     * @param string $url 要转义的 URL
     * @return string 转义后的 URL
     */
    function esc_url($url) {
        if (empty($url)) {
            return '';
        }
        return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    }
}

// ============================================================================
// 表单辅助函数
// ============================================================================

if (!function_exists('checked')) {
    /**
     * 输出 checked 属性（用于复选框/单选按钮）
     * 
     * @param mixed $checked 比较值
     * @param mixed $current 当前值（默认 true）
     * @param bool $echo 是否直接输出（默认 true）
     * @return string HTML 属性或空字符串
     */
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
    /**
     * 输出 selected 属性（用于下拉菜单）
     * 
     * @param mixed $selected 比较值
     * @param mixed $current 当前值（默认 true）
     * @param bool $echo 是否直接输出（默认 true）
     * @return string HTML 属性或空字符串
     */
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

// ============================================================================
// URL 相关函数
// ============================================================================

if (!function_exists('site_url')) {
    /**
     * 获取网站URL
     * 
     * @param string $path 可选路径
     * @return string 网站URL
     */
    function site_url($path = '') {
        // 获取当前协议
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        
        // 获取主机名
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        
        // 构建基础URL
        $url = $protocol . '://' . $host;
        
        // 添加路径
        if (!empty($path)) {
            $url .= $path;
        }
        
        return $url;
    }
}

if (!function_exists('home_url')) {
    /**
     * 获取首页URL
     * 
     * @param string $path 可选路径
     * @return string 首页URL
     */
    function home_url($path = '') {
        return site_url($path);
    }
}