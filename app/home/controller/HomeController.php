<?php

namespace app\home\controller;

use support\Request;
use support\Response;
use app\common\model\Post;
use app\common\model\Page;
use app\common\model\Option;
use app\common\Hook;

class HomeController
{
    /**
     * 初始化 - 显示首页
     */
    public function index(Request $request)
    {
        // 检查是否是朴素格式： ?p=ID
        $p = $request->get('p');
        if ($p && is_numeric($p)) {
            return $this->singleMethod($p);
        }
        
        // 清理之前可能残留的标签/分类/日期/搜索变量
        unset($GLOBALS['tag_slug']);
        unset($GLOBALS['tag_name']);
        unset($GLOBALS['category_slug']);
        unset($GLOBALS['category_name']);
        unset($GLOBALS['filter_date']);
        unset($GLOBALS['search_keyword']);
        
        // 清理GET请求中的搜索参数
        unset($_GET['q']);
        unset($_GET['s']);
        
        // 加载公共库和函数
        $this->loadCommonLibraries();
        
        // 加载激活的插件
        $this->loadPlugins();
        
        // 获取当前激活的主题
        $activeTheme = $this->getActiveTheme();
        $themePath = $this->getThemePath($activeTheme);
        
        // 直接使用主题文件
        ob_start();
        $template = $themePath . '/index.php';
        if (file_exists($template)) {
            include $template;
        } else {
            include app_path() . '/home/view/index.php';
        }
        $content = ob_get_clean();
        
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $content);
    }
    
    /**
     * 文章详情页
     */
    public function single(Request $request, $id)
    {
        return $this->singleMethod($id);
    }
    
    /**
     * 页面详情页
     */
    public function page(Request $request, $id)
    {
        // 加载公共库和函数
        $this->loadCommonLibraries();
        
        // 加载激活的插件
        $this->loadPlugins();
        
        // 获取当前激活的主题
        $activeTheme = $this->getActiveTheme();
        $themePath = $this->getThemePath($activeTheme);
        
        // 设置全局变量用于主题
        $_GET['page_id'] = $id;
        
        ob_start();
        $template = $themePath . '/page.php';
        if (file_exists($template)) {
            include $template;
        } else {
            include app_path() . '/home/view/page.php';
        }
        $content = ob_get_clean();
        
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $content);
    }
    
    /**
     * 通用路由 - 处理归档、slug等所有情况
     */
    public function universal(Request $request, $slug = null)
    {
        // 检查是否是朴素格式： ?p=ID
        $p = $request->get('p');
        if ($p && is_numeric($p)) {
            return $this->singleMethod($p);
        }
        
        // URL解码
        $slug = $slug ? rawurldecode($slug) : null;
        
        // 没有slug，返回首页
        if (!$slug) {
            return $this->index($request);
        }
        
        // 处理 archives 路由
        if (strpos($slug, 'archives/') === 0) {
            $parts = explode('/', $slug);
            if (count($parts) >= 2 && is_numeric($parts[1])) {
                // 格式: archives/{id} - 显示文章
                return $this->singleMethod($parts[1]);
            }
            // 格式: archives - 显示归档页面
            return $this->archive($request);
        }
        if ($slug === 'archives') {
            return $this->archive($request);
        }
        
        // 如果是 /posts，显示文章列表
        if ($slug === 'posts') {
            return $this->posts($request);
        }
        
        // 分割路径并过滤空段
        $parts = array_filter(explode('/', $slug));
        
        // 处理 /tag/xxx 格式
        if (count($parts) >= 2 && $parts[0] === 'tag') {
            return $this->tag($request, $parts[1]);
        }
        
        // 处理 /category/xxx 格式
        if (count($parts) >= 2 && $parts[0] === 'category') {
            return $this->category($request, $parts[1]);
        }
        
        // 支持各种日期格式组合
        if (count($parts) >= 1 && preg_match('/^\d{4}$/', $parts[0])) {
            $year = $parts[0];
            
            // 1. 检查是否有 post_name 在路径中（可以是任意位置）
            $postName = null;
            // 从后往前找第一个非数字段作为可能的 post_name
            for ($i = count($parts) - 1; $i >= 0; $i--) {
                if (!preg_match('/^\d+$/', $parts[$i])) {
                    $postName = $parts[$i];
                    break;
                }
            }
            
            if ($postName) {
                // 尝试通过 post_name 查找文章
                $post = \app\common\model\Post::where('post_name', $postName)
                    ->where('post_status', 'publish')
                    ->where('post_type', 'post')
                    ->first();
                
                if ($post) {
                    return $this->singleMethod($post->id);
                }
            }
            
            // 2. 如果有月份和日期，尝试通过日期范围查询
            $month = count($parts) >= 2 ? $parts[1] : null;
            $day = count($parts) >= 3 ? $parts[2] : null;
            
            if ($month && preg_match('/^\d{2}$/', $month)) {
                if ($day && preg_match('/^\d{2}$/', $day)) {
                    // /year/month/day/ 格式
                    $startDate = $year . '-' . $month . '-' . $day . ' 00:00:00';
                    $endDate = $year . '-' . $month . '-' . $day . ' 23:59:59';
                    
                    $post = \app\common\model\Post::where('post_date', '>=', $startDate)
                        ->where('post_date', '<=', $endDate)
                        ->where('post_status', 'publish')
                        ->where('post_type', 'post')
                        ->first();
                    
                    if ($post) {
                        return $this->singleMethod($post->id);
                    }
                }
                
                // 3. 如果只有年份和月份，显示归档
                $_GET['calendar_year'] = $year;
                $_GET['calendar_month'] = $month;
                return $this->archive($request, $year, $month);
            }
            
            // 4. 如果只有年份，显示年份归档
            return $this->archive($request, $year);
        }
        
        // 如果是4位数字，可能是年份归档
        if (preg_match('/^\d{4}$/', $slug) && $slug >= 1900 && $slug <= 2100) {
            return $this->archive($request, $slug);
        }
        
        // 否则尝试作为slug查找文章或页面
        return $this->slug($slug);
    }
    
    /**
     * 文章列表页面
     */
    public function posts(Request $request)
    {
        // 和首页显示内容一样，或者可以用不同的模板
        return $this->index($request);
    }
    
    /**
     * 通过slug访问文章或页面
     */
    protected function slug($slug)
    {
        // URL解码
        $decodedSlug = rawurldecode($slug);
        
        // 先查找文章
        $post = Post::where('post_name', $decodedSlug)
            ->where('post_status', 'publish')
            ->where('post_type', 'post')
            ->first();
        
        if ($post) {
            return $this->singleMethod($post->id);
        }
        
        // 查找页面
        $page = Page::where('post_name', $decodedSlug)
            ->where('post_status', 'publish')
            ->where('post_type', 'page')
            ->first();
        
        if ($page) {
            $_GET['page_id'] = $page->id;
            $this->loadCommonLibraries();
            $this->loadPlugins();
            
            $activeTheme = $this->getActiveTheme();
            $themePath = $this->getThemePath($activeTheme);
            
            ob_start();
            $template = $themePath . '/page.php';
            if (file_exists($template)) {
                include $template;
            } else {
                include app_path() . '/home/view/page.php';
            }
            $content = ob_get_clean();
            
            return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $content);
        }
        
        return $this->notFound();
    }
    
    /**
     * 文章详情页（内部方法，供slug使用）
     */
    protected function singleMethod($id)
    {
        $this->loadCommonLibraries();
        $this->loadPlugins();
        
        $activeTheme = $this->getActiveTheme();
        $themePath = $this->getThemePath($activeTheme);
        
        $_GET['post_id'] = $id;
        
        ob_start();
        $template = $themePath . '/single.php';
        if (file_exists($template)) {
            include $template;
        } else {
            include app_path() . '/home/view/single.php';
        }
        $content = ob_get_clean();
        
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $content);
    }
    
    /**
     * 归档页面
     */
    public function archive(Request $request, $year = null, $month = null, $day = null)
    {
        // 加载公共库和函数
        $this->loadCommonLibraries();
        
        // 加载激活的插件
        $this->loadPlugins();
        
        // 获取当前激活的主题
        $activeTheme = $this->getActiveTheme();
        $themePath = $this->getThemePath($activeTheme);
        
        // 设置日期参数
        if ($year) {
            $_GET['calendar_year'] = $year;
            $_GET['calendar_month'] = $month;
            $_GET['calendar_day'] = $day;
        }
        
        ob_start();
        $template = $themePath . '/archive.php';
        if (file_exists($template)) {
            include $template;
        } else {
            include app_path() . '/home/view/archive.php';
        }
        $content = ob_get_clean();
        
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $content);
    }
    
    /**
     * 加载公共库和函数
     */
    protected function loadCommonLibraries()
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        
        // 加载公共函数
        $functionsPath = app_path() . '/functions.php';
        if (file_exists($functionsPath)) {
            require_once $functionsPath;
        }
        
        // 加载公共库文件
        $libPath = app_path() . '/common/lib/';
        $libFiles = [
            'Db.php',
            'Theme.php',
            'functions.php',
            'widgets.php',
            'hook.php'
        ];
        
        foreach ($libFiles as $file) {
            $filePath = $libPath . $file;
            if (file_exists($filePath)) {
                require_once $filePath;
            }
        }
        
        $loaded = true;
    }
    
    /**
     * 获取当前激活的主题
     */
    protected function getActiveTheme()
    {
        try {
            return Option::get('template', 'default');
        } catch (\Exception $e) {
            return 'default';
        }
    }
    
    /**
     * 获取主题路径
     */
    protected function getThemePath($themeName)
    {
        $themePath = base_path() . '/themes/' . $themeName;
        if (!is_dir($themePath)) {
            $themePath = base_path() . '/themes/default';
        }
        return $themePath;
    }
    
    /**
     * 加载激活的插件
     */
    protected function loadPlugins()
    {
        try {
            // 清除所有已注册的钩子
            \app\common\Hook::clearAll();
            
            $activePluginsJson = Option::get('active_plugins', '[]');
            $activePlugins = json_decode($activePluginsJson, true) ?: [];
            
            // 清理和去重
            $activePlugins = is_array($activePlugins) ? $activePlugins : [];
            $activePlugins = array_unique(array_filter($activePlugins));
            
            foreach ($activePlugins as $pluginName) {
                // 先尝试插件目录下的主文件
                $pluginFile = base_path() . '/plugins/' . $pluginName . '/' . $pluginName . '.php';
                if (file_exists($pluginFile)) {
                    require $pluginFile; // 使用 require 确保钩子能重新注册
                    continue;
                }
                
                // 尝试查找插件目录下的其他 PHP 文件
                $pluginDir = base_path() . '/plugins/' . $pluginName;
                if (is_dir($pluginDir)) {
                    $files = glob($pluginDir . '/*.php');
                    if (!empty($files)) {
                        foreach ($files as $file) {
                            require $file; // 使用 require
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // 插件加载失败时，静默处理，不影响页面显示
            error_log('插件加载失败: ' . $e->getMessage());
        }
    }
    
    /**
     * 404页面
     */
    protected function notFound()
    {
        $this->loadCommonLibraries();
        
        $activeTheme = $this->getActiveTheme();
        $themePath = $this->getThemePath($activeTheme);
        
        ob_start();
        include app_path() . '/home/view/404.php';
        $content = ob_get_clean();
        
        return new Response(404, ['Content-Type' => 'text/html; charset=utf-8'], $content);
    }
    
    /**
     * 获取日历HTML API
     */
    public function apiCalendar(Request $request)
    {
        $this->loadCommonLibraries();
        
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));
        
        // 确保是整数
        $year = (int)$year;
        $month = (int)$month;
        
        // 渲染日历
        $calendarHtml = render_calendar($year, $month);
        
        return new Response(200, ['Content-Type' => 'application/json'], json_encode([
            'success' => true,
            'html' => $calendarHtml
        ]));
    }
    
    /**
     * 按日期获取文章 API
     */
    public function apiPostsByDate(Request $request)
    {
        $date = $request->get('date', '');
        
        if (empty($date)) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '日期不能为空'
            ]));
        }
        
        // 验证日期格式
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '日期格式无效'
            ]));
        }
        
        $this->loadCommonLibraries();
        
        // 查询该日期的文章
        $startDate = $date . ' 00:00:00';
        $endDate = $date . ' 23:59:59';
        
        $posts = Post::where('post_date', '>=', $startDate)
            ->where('post_date', '<=', $endDate)
            ->where('post_status', 'publish')
            ->where('post_type', 'post')
            ->orderBy('post_date', 'desc')
            ->get();
        
        // 格式化文章数据
        $formattedPosts = [];
        foreach ($posts as $post) {
            $excerpt = strip_tags($post->post_content);
            if (mb_strlen($excerpt) > 200) {
                $excerpt = mb_substr($excerpt, 0, 200) . '...';
            }
            
            $formattedPosts[] = [
                'id' => $post->id,
                'title' => $post->post_title,
                'content' => $post->post_content,
                'excerpt' => $excerpt,
                'date' => $post->post_date,
                'date_formatted' => date('Y-m-d', strtotime($post->post_date)),
                'url' => getPostUrl($post->id)
            ];
        }
        
        return new Response(200, ['Content-Type' => 'application/json'], json_encode([
            'success' => true,
            'posts' => $formattedPosts
        ]));
    }
    
    /**
     * 标签页面
     */
    public function tag(Request $request, $slug = null)
    {
        $this->loadCommonLibraries();
        
        $tag = \app\common\lib\Theme::getTagBySlug($slug);
        if (!$tag) {
            return $this->notFound();
        }
        
        $activeTheme = $this->getActiveTheme();
        $themePath = $this->getThemePath($activeTheme);
        
        // 设置全局变量供主题使用
        $GLOBALS['tag_slug'] = $slug;
        $GLOBALS['tag_name'] = $tag['name'];
        
        ob_start();
        include $themePath . '/index.php';
        $content = ob_get_clean();
        
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $content);
    }
    
    /**
     * 分类页面
     */
    public function category(Request $request, $slug = null)
    {
        $this->loadCommonLibraries();
        
        $category = \app\common\lib\Theme::getCategoryBySlug($slug);
        if (!$category) {
            return $this->notFound();
        }
        
        $activeTheme = $this->getActiveTheme();
        $themePath = $this->getThemePath($activeTheme);
        
        // 设置全局变量供主题使用
        $GLOBALS['category_slug'] = $slug;
        $GLOBALS['category_name'] = $category['name'];
        
        ob_start();
        include $themePath . '/index.php';
        $content = ob_get_clean();
        
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $content);
    }
    
    /**
     * 搜索功能
     */
    public function search(Request $request)
    {
        // 清理之前可能残留的标签/分类/日期变量
        unset($GLOBALS['tag_slug']);
        unset($GLOBALS['tag_name']);
        unset($GLOBALS['category_slug']);
        unset($GLOBALS['category_name']);
        unset($GLOBALS['filter_date']);
        
        $this->loadCommonLibraries();
        $this->loadPlugins();
        
        $activeTheme = $this->getActiveTheme();
        $themePath = $this->getThemePath($activeTheme);
        
        // 获取搜索关键词
        $keyword = $request->get('q', '');
        $GLOBALS['search_keyword'] = $keyword;
        
        // 将关键词设置到$_GET中，以便主题中的搜索功能可以使用
        $_GET['s'] = $keyword;
        
        ob_start();
        $template = $themePath . '/index.php';
        if (file_exists($template)) {
            include $template;
        } else {
            include app_path() . '/home/view/index.php';
        }
        $content = ob_get_clean();
        
        return new Response(200, ['Content-Type' => 'text/html; charset=utf-8'], $content);
    }
    
    /**
     * 生成文章 RSS Feed
     */
    public function feed(Request $request)
    {
        $this->loadCommonLibraries();
        
        // 获取网站信息
        $siteName = Option::get('blogname', 'WebmanPress');
        $siteDescription = Option::get('blogdescription', '');
        // 手动构建协议和主机名
        $isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $scheme = $isSecure ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $siteUrl = $scheme . '://' . $host;
        
        // 获取最近发布的文章
        $posts = Post::where('post_status', 'publish')
            ->where('post_type', 'post')
            ->orderBy('post_date', 'desc')
            ->limit(10)
            ->get();
        
        // 构建 RSS XML
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
        $xml .= '  <channel>' . "\n";
        $xml .= '    <title>' . htmlspecialchars($siteName) . '</title>' . "\n";
        $xml .= '    <description>' . htmlspecialchars($siteDescription) . '</description>' . "\n";
        $xml .= '    <link>' . htmlspecialchars($siteUrl) . '</link>' . "\n";
        $xml .= '    <atom:link href="' . htmlspecialchars($siteUrl . '/feed') . '" rel="self" type="application/rss+xml"/>' . "\n";
        
        if ($posts->isNotEmpty()) {
            $lastPost = $posts->first();
            $xml .= '    <lastBuildDate>' . date('r', strtotime($lastPost->post_date)) . '</lastBuildDate>' . "\n";
        }
        
        $xml .= '    <language>zh-CN</language>' . "\n";
        
        foreach ($posts as $post) {
            $postUrl = function_exists('getPostUrl') ? getPostUrl($post->id) : $siteUrl . '/post/' . $post->id;
            
            $xml .= '    <item>' . "\n";
            $xml .= '      <title>' . htmlspecialchars($post->post_title) . '</title>' . "\n";
            $xml .= '      <link>' . htmlspecialchars($postUrl) . '</link>' . "\n";
            $xml .= '      <guid>' . htmlspecialchars($postUrl) . '</guid>' . "\n";
            $xml .= '      <pubDate>' . date('r', strtotime($post->post_date)) . '</pubDate>' . "\n";
            
            // 生成摘要
            $content = strip_tags($post->post_content);
            $excerpt = mb_strlen($content) > 300 ? mb_substr($content, 0, 300) . '...' : $content;
            $xml .= '      <description>' . htmlspecialchars($excerpt) . '</description>' . "\n";
            
            $xml .= '    </item>' . "\n";
        }
        
        $xml .= '  </channel>' . "\n";
        $xml .= '</rss>';
        
        return new Response(200, ['Content-Type' => 'application/rss+xml; charset=utf-8'], $xml);
    }
    
    /**
     * 生成评论 RSS Feed
     */
    public function commentsFeed(Request $request)
    {
        $this->loadCommonLibraries();
        
        // 获取网站信息
        $siteName = Option::get('blogname', 'WebmanPress');
        // 手动构建协议和主机名
        $isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $scheme = $isSecure ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $siteUrl = $scheme . '://' . $host;
        
        // 获取最近的评论
        $comments = \app\common\model\Comment::where('comment_approved', '1')
            ->orderBy('comment_date', 'desc')
            ->limit(10)
            ->get();
        
        // 构建 RSS XML
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
        $xml .= '  <channel>' . "\n";
        $xml .= '    <title>' . htmlspecialchars($siteName . ' - 评论') . '</title>' . "\n";
        $xml .= '    <description>最新评论</description>' . "\n";
        $xml .= '    <link>' . htmlspecialchars($siteUrl) . '</link>' . "\n";
        $xml .= '    <atom:link href="' . htmlspecialchars($siteUrl . '/feed/comments') . '" rel="self" type="application/rss+xml"/>' . "\n";
        
        if ($comments->isNotEmpty()) {
            $lastComment = $comments->first();
            $xml .= '    <lastBuildDate>' . date('r', strtotime($lastComment->comment_date)) . '</lastBuildDate>' . "\n";
        }
        
        $xml .= '    <language>zh-CN</language>' . "\n";
        
        foreach ($comments as $comment) {
            $post = Post::find($comment->comment_post_id);
            $postUrl = $post ? (function_exists('getPostUrl') ? getPostUrl($post->id) : $siteUrl . '/post/' . $post->id) : $siteUrl;
            $commentUrl = $postUrl . '#comment-' . $comment->comment_id;
            
            $xml .= '    <item>' . "\n";
            $xml .= '      <title>' . htmlspecialchars($comment->comment_author . ' 评论了 ' . ($post ? $post->post_title : '文章')) . '</title>' . "\n";
            $xml .= '      <link>' . htmlspecialchars($commentUrl) . '</link>' . "\n";
            $xml .= '      <guid>' . htmlspecialchars($commentUrl) . '</guid>' . "\n";
            $xml .= '      <pubDate>' . date('r', strtotime($comment->comment_date)) . '</pubDate>' . "\n";
            
            $content = strip_tags($comment->comment_content);
            $excerpt = mb_strlen($content) > 300 ? mb_substr($content, 0, 300) . '...' : $content;
            $xml .= '      <description>' . htmlspecialchars($excerpt) . '</description>' . "\n";
            
            $xml .= '    </item>' . "\n";
        }
        
        $xml .= '  </channel>' . "\n";
        $xml .= '</rss>';
        
        return new Response(200, ['Content-Type' => 'application/rss+xml; charset=utf-8'], $xml);
    }
}
