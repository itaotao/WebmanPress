<?php
/**
 * Plugin Name: SEO 优化插件
 * Plugin URI: https://example.com/seo-optimizer
 * Description: 提供 SEO 优化功能，包括自定义标题、描述、关键词和 Open Graph 标签。
 * Version: 2.0.0
 * Author: WebmanPress Team
 * Author URI: https://example.com
 * License: GPL v2 or later
 */

// 防止直接访问（允许通过include引入）
if (php_sapi_name() === 'cli' && isset($_SERVER['argv'])) {
    $scriptName = basename($_SERVER['argv'][0]);
    if ($scriptName === basename(__FILE__)) {
        exit('Direct access not allowed');
    }
}

use app\common\Hook;
use app\common\model\Option;
use app\common\model\PostSEO;

// 检查插件是否激活
if (!function_exists('seo_optimizer_is_active')) {
    function seo_optimizer_is_active() {
        $activePlugins = Option::get('active_plugins', '[]');
        $activePlugins = json_decode($activePlugins, true) ?: [];
        return in_array('seo-optimizer', $activePlugins);
    }
}

// 定义命名的回调函数
if (!function_exists('seo_optimizer_admin_menu')) {
    function seo_optimizer_admin_menu() {
        // 检查插件是否激活
        if (!seo_optimizer_is_active()) {
            return;
        }
        
        // 直接读取 $GLOBALS['currentPage']，因为这是在侧边栏包含前设置好的
        $currentPage = $GLOBALS['currentPage'] ?? '';
        ?>
        <li class="<?php echo $currentPage === 'seo-optimizer' ? 'current' : ''; ?>">
            <a href="/admin/seo-optimizer"><i class="bi bi-search-heart"></i> SEO优化</a>
        </li>
        <li class="<?php echo $currentPage === 'seo-optimizer-post' ? 'current' : ''; ?>">
            <a href="/admin/seo-optimizer/posts"><i class="bi bi-file-text"></i> 文章SEO</a>
        </li>
        <li class="<?php echo $currentPage === 'seo-optimizer-page' ? 'current' : ''; ?>">
            <a href="/admin/seo-optimizer/pages"><i class="bi bi-file-earmark"></i> 页面SEO</a>
        </li>
        <?php
    }
}

if (!function_exists('seo_optimizer_plugin_route')) {
    function seo_optimizer_plugin_route($path, $request) {
        // 检查插件是否激活
        if (!seo_optimizer_is_active()) {
            return;
        }
        seo_optimizer_handle_route($request, $path);
    }
}

if (!function_exists('seo_optimizer_wp_head')) {
    function seo_optimizer_wp_head() {
        // 检查插件是否激活
        if (!seo_optimizer_is_active()) {
            return;
        }
        seo_optimizer_output_seo_tags();
    }
}

if (!function_exists('seo_optimizer_plugin_activated')) {
    function seo_optimizer_plugin_activated() {
        error_log('[SEO Optimizer] 插件已激活');
    }
}

if (!function_exists('seo_optimizer_plugin_deactivated')) {
    function seo_optimizer_plugin_deactivated() {
        error_log('[SEO Optimizer] 插件已停用');
    }
}

// 注册插件初始化器（使用 Hook 类的系统）
if (class_exists('app\common\Hook')) {
    Hook::registerPluginInitializer('seo-optimizer', function() {
        // 检查是否激活
        if (!seo_optimizer_is_active()) {
            return;
        }
        
        // 使用命名函数而不是匿名函数（便于去重）
        Hook::addAction('plugin_activated_seo-optimizer', 'seo_optimizer_plugin_activated');
        Hook::addAction('plugin_deactivated_seo-optimizer', 'seo_optimizer_plugin_deactivated');
        Hook::addAction('admin_menu', 'seo_optimizer_admin_menu');
        Hook::addAction('plugin_route_seo-optimizer', 'seo_optimizer_plugin_route', 10, 2);
        Hook::addAction('wp_head', 'seo_optimizer_wp_head');
    });
}

// 保留旧的初始化函数以兼容
if (!function_exists('seo_optimizer_init_hooks')) {
    function seo_optimizer_init_hooks() {
        if (class_exists('app\common\Hook')) {
            Hook::reloadPluginHooks();
        }
    }
}

// 处理插件路由
if (!function_exists('seo_optimizer_handle_route')) {
    function seo_optimizer_handle_route($request, $path) {
        // 检查插件是否激活
        if (!seo_optimizer_is_active()) {
            return new \support\Response(404, ['Content-Type' => 'text/html; charset=utf-8'], '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>404</title></head><body><h1>页面未找到</h1></body></html>');
        }
        
        // 检查用户登录
        if (!session()->get('user_id')) {
            return new \support\Response(302, ['Location' => '/admin/login'], '');
        }
        
        // 主设置页面
        if (empty($path) || $path === 'settings') {
            return seo_optimizer_render_settings_page($request);
        }
        // 文章SEO列表
        elseif ($path === 'posts') {
            return seo_optimizer_render_posts_list($request);
        }
        // 文章SEO编辑
        elseif (preg_match('#^post/(\d+)$#', $path, $matches)) {
            return seo_optimizer_render_post_edit($request, $matches[1]);
        }
        // 页面SEO列表
        elseif ($path === 'pages') {
            return seo_optimizer_render_pages_list($request);
        }
        // 页面SEO编辑
        elseif (preg_match('#^page/(\d+)$#', $path, $matches)) {
            return seo_optimizer_render_page_edit($request, $matches[1]);
        }
        else {
            return seo_optimizer_render_settings_page($request);
        }
    }
}

// SEO 设置页面
if (!function_exists('seo_optimizer_render_settings_page')) {
    function seo_optimizer_render_settings_page($request) {
        $message = '';
        if ($request->isPost()) {
            // 保存设置
            Option::set('seo_site_title', $request->post('seo_site_title', ''));
            Option::set('seo_site_description', $request->post('seo_site_description', ''));
            Option::set('seo_site_keywords', $request->post('seo_site_keywords', ''));
            Option::set('seo_robots', $request->post('seo_robots', 'index, follow'));
            Option::set('seo_og_title', $request->post('seo_og_title', ''));
            Option::set('seo_og_description', $request->post('seo_og_description', ''));
            Option::set('seo_og_image', $request->post('seo_og_image', ''));
            Option::set('seo_og_type', $request->post('seo_og_type', 'website'));
            Option::set('seo_google_analytics', $request->post('seo_google_analytics', ''));
            $message = '设置已保存！';
        }
        
        // 获取当前设置
        $seoSettings = [
            'site_title' => Option::get('seo_site_title', ''),
            'site_description' => Option::get('seo_site_description', ''),
            'site_keywords' => Option::get('seo_site_keywords', ''),
            'robots' => Option::get('seo_robots', 'index, follow'),
            'og_title' => Option::get('seo_og_title', ''),
            'og_description' => Option::get('seo_og_description', ''),
            'og_image' => Option::get('seo_og_image', ''),
            'og_type' => Option::get('seo_og_type', 'website'),
            'google_analytics' => Option::get('seo_google_analytics', '')
        ];
        
        // 渲染页面
        ob_start();
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">SEO 优化设置</h1>
            
            <?php if ($message): ?>
                <div class="notice notice-success is-dismissible" id="seo-notice">
                    <span class="notice-icon">✓</span>
                    <p><?php echo esc_html($message); ?></p>
                    <style>
                        #seo-notice {
                            animation: slideDown 0.3s ease;
                            margin: 20px 0;
                            padding: 16px 20px;
                            border-radius: 8px;
                            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                            display: flex;
                            align-items: center;
                            gap: 12px;
                            background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
                            border-left: 4px solid #22c55e;
                        }
                        #seo-notice p {
                            margin: 0;
                            font-weight: 500;
                            font-size: 14px;
                            color: #166534;
                        }
                        #seo-notice .notice-icon {
                            font-size: 20px;
                            color: #22c55e;
                        }
                        @keyframes slideDown {
                            from {
                                opacity: 0;
                                transform: translateY(-10px);
                            }
                            to {
                                opacity: 1;
                                transform: translateY(0);
                            }
                        }
                        @keyframes fadeOut {
                            to {
                                opacity: 0;
                                transform: translateY(-10px);
                            }
                        }
                    </style>
                    <script>
                        setTimeout(function() {
                            var notice = document.getElementById('seo-notice');
                            notice.style.animation = 'fadeOut 0.4s ease forwards';
                            setTimeout(function() {
                                notice.remove();
                            }, 400);
                        }, 3000);
                    </script>
                </div>
            <?php endif; ?>
            
            <div style="background: #f0f7ff; padding: 15px; border-left: 4px solid #007cba; margin-bottom: 20px; border-radius: 0 4px 4px 0;">
                <h3 style="margin-top:0; font-size: 15px; color:#1d2327;"><i class="bi bi-info-circle"></i> 优先级说明</h3>
                <p style="margin:5px 0 0; color:#50575e; font-size:13px;">
                    <strong>1. SEO 插件设置</strong> → 最高优先级<br>
                    <strong>2. 主题设置</strong><br>
                    <strong>3. 常规设置</strong> → 最低优先级
                </p>
            </div>
            
            <form method="post" style="background: #fff; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h2 style="margin-top: 0; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                    <i class="bi bi-globe"></i> 基础 SEO 设置
                </h2>
                
                <table class="form-table" style="margin-top: 20px;">
                    <tr>
                        <th scope="row"><label for="seo_site_title">网站标题</label></th>
                        <td>
                            <input name="seo_site_title" type="text" id="seo_site_title" 
                                   value="<?php echo esc_attr($seoSettings['site_title']); ?>" 
                                   class="regular-text" placeholder="输入网站标题">
                            <p class="description">显示在浏览器标题栏和搜索引擎结果中</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="seo_site_description">网站描述</label></th>
                        <td>
                            <textarea name="seo_site_description" id="seo_site_description" 
                                      rows="3" class="regular-text" placeholder="输入网站描述"><?php echo esc_textarea($seoSettings['site_description']); ?></textarea>
                            <p class="description">搜索引擎结果中显示的网站简介（建议150-160字符）</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="seo_site_keywords">网站关键词</label></th>
                        <td>
                            <input name="seo_site_keywords" type="text" id="seo_site_keywords" 
                                   value="<?php echo esc_attr($seoSettings['site_keywords']); ?>" 
                                   class="regular-text" placeholder="关键词1, 关键词2, 关键词3">
                            <p class="description">用逗号分隔的关键词列表</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="seo_robots">Robots Meta</label></th>
                        <td>
                            <select name="seo_robots" id="seo_robots">
                                <option value="index, follow" <?php selected($seoSettings['robots'], 'index, follow'); ?>>索引并追踪（推荐）</option>
                                <option value="noindex, follow" <?php selected($seoSettings['robots'], 'noindex, follow'); ?>>不索引但追踪</option>
                                <option value="index, nofollow" <?php selected($seoSettings['robots'], 'index, nofollow'); ?>>索引但不追踪</option>
                                <option value="noindex, nofollow" <?php selected($seoSettings['robots'], 'noindex, nofollow'); ?>>不索引也不追踪</option>
                            </select>
                            <p class="description">控制搜索引擎的抓取行为</p>
                        </td>
                    </tr>
                </table>
                
                <hr style="margin: 30px 0; border: none; border-top: 1px solid #eee;">
                
                <h2 style="margin-top: 0; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                    <i class="bi bi-share"></i> Open Graph 设置
                </h2>
                <p class="description" style="margin-bottom: 20px;">用于社交平台（如 Facebook、Twitter）分享时的显示效果</p>
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="seo_og_title">OG 标题</label></th>
                        <td>
                            <input name="seo_og_title" type="text" id="seo_og_title" 
                                   value="<?php echo esc_attr($seoSettings['og_title']); ?>" 
                                   class="regular-text">
                            <p class="description">社交分享时显示的标题</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="seo_og_description">OG 描述</label></th>
                        <td>
                            <textarea name="seo_og_description" id="seo_og_description" 
                                      rows="3" class="regular-text"><?php echo esc_textarea($seoSettings['og_description']); ?></textarea>
                            <p class="description">社交分享时显示的描述</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="seo_og_image">OG 图片</label></th>
                        <td>
                            <input name="seo_og_image" type="text" id="seo_og_image" 
                                   value="<?php echo esc_attr($seoSettings['og_image']); ?>" 
                                   class="regular-text" placeholder="https://example.com/image.jpg">
                            <p class="description">社交分享时显示的图片URL（建议尺寸 1200x630）</p>
                            <?php if ($seoSettings['og_image']): ?>
                                <div style="margin-top: 10px;">
                                    <img src="<?php echo esc_url($seoSettings['og_image']); ?>" 
                                         style="max-width: 300px; height: auto; border: 1px solid #ddd; padding: 5px;">
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="seo_og_type">OG 类型</label></th>
                        <td>
                            <select name="seo_og_type" id="seo_og_type">
                                <option value="website" <?php selected($seoSettings['og_type'], 'website'); ?>>网站</option>
                                <option value="blog" <?php selected($seoSettings['og_type'], 'blog'); ?>>博客</option>
                                <option value="article" <?php selected($seoSettings['og_type'], 'article'); ?>>文章</option>
                            </select>
                            <p class="description">内容类型标识</p>
                        </td>
                    </tr>
                </table>
                
                <hr style="margin: 30px 0; border: none; border-top: 1px solid #eee;">
                
                <h2 style="margin-top: 0; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                    <i class="bi bi-bar-chart"></i> 统计分析
                </h2>
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="seo_google_analytics">Google Analytics ID</label></th>
                        <td>
                            <input name="seo_google_analytics" type="text" id="seo_google_analytics" 
                                   value="<?php echo esc_attr($seoSettings['google_analytics']); ?>" 
                                   class="regular-text" placeholder="G-XXXXXXXXXX">
                            <p class="description">输入Google Analytics跟踪ID</p>
                        </td>
                    </tr>
                </table>
                
                <p class="submit" style="margin-top: 30px;">
                    <button type="submit" name="submit" id="submit" class="button button-primary">
                        保存更改
                    </button>
                </p>
            </form>
        </div>
        <?php
        
        $content = ob_get_clean();
        return seo_optimizer_render_admin_layout('SEO 优化设置', $content);
    }
}

// 文章SEO列表页面
if (!function_exists('seo_optimizer_render_posts_list')) {
    function seo_optimizer_render_posts_list($request) {
    // 获取所有文章
    $posts = \app\common\model\Post::where('post_type', 'post')
        ->where('post_status', 'publish')
        ->orderBy('post_date', 'desc')
        ->get(['id', 'post_title', 'post_date']);
    
    ob_start();
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">文章 SEO</h1>
        
        <table class="wp-list-table widefat fixed striped" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>标题</th>
                    <th style="width: 200px;">发布日期</th>
                    <th style="width: 150px;">操作</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($posts)): ?>
                    <tr>
                        <td colspan="4" style="padding: 20px; text-align: center; color: #666;">
                            暂无文章
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td><?php echo intval($post->id); ?></td>
                            <td>
                                <strong><?php echo esc_html($post->post_title); ?></strong>
                            </td>
                            <td><?php echo esc_html($post->post_date); ?></td>
                            <td>
                                <a href="/admin/seo-optimizer/post/<?php echo intval($post->id); ?>" class="button button-primary">
                                    编辑SEO
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
    
    $content = ob_get_clean();
    return seo_optimizer_render_admin_layout('文章 SEO', $content);
    }
}

// 文章SEO编辑页面
if (!function_exists('seo_optimizer_render_post_edit')) {
    function seo_optimizer_render_post_edit($request, $postId) {
    $postId = intval($postId);
    $post = \app\common\model\Post::where('id', $postId)->first(['id', 'post_title']);
    
    if (!$post) {
        return seo_wp_die('文章不存在');
    }
    
    $message = '';
    if ($request->isPost()) {
        // 保存SEO数据到新表
        $seoData = [
            'seo_title' => $request->post('seo_title', ''),
            'seo_description' => $request->post('seo_description', ''),
            'seo_keywords' => $request->post('seo_keywords', ''),
            'seo_canonical' => $request->post('seo_canonical', ''),
            'og_title' => $request->post('seo_og_title', ''),
            'og_description' => $request->post('seo_og_description', ''),
            'og_image' => $request->post('seo_og_image', ''),
            'og_type' => 'article',
        ];
        PostSEO::updateSEO($postId, $seoData);
        $message = 'SEO设置已保存！';
    }
    
    // 获取当前SEO数据
    $seoDataFromDB = PostSEO::getSEO($postId);
    $seoData = [
        'title' => $seoDataFromDB['meta_title'],
        'description' => $seoDataFromDB['meta_description'],
        'keywords' => $seoDataFromDB['meta_keywords'],
        'canonical' => $seoDataFromDB['canonical_url'],
        'og_title' => $seoDataFromDB['og_title'],
        'og_description' => $seoDataFromDB['og_description'],
        'og_image' => $seoDataFromDB['og_image'],
    ];
    
    ob_start();
    ?>
    <div class="wrap">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 class="wp-heading-inline" style="margin:0;">
                编辑文章SEO: <?php echo esc_html($post->post_title); ?>
            </h1>
            <a href="/admin/seo-optimizer/posts" class="page-title-action">返回列表</a>
        </div>
        
        <?php if ($message): ?>
            <div class="notice notice-success is-dismissible" id="seo-notice">
                <span class="notice-icon">✓</span>
                <p><?php echo esc_html($message); ?></p>
                <style>
                    #seo-notice {
                        animation: slideDown 0.3s ease;
                        margin: 20px 0;
                        padding: 16px 20px;
                        border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
                        border-left: 4px solid #22c55e;
                    }
                    #seo-notice p {
                        margin: 0;
                        font-weight: 500;
                        font-size: 14px;
                        color: #166534;
                    }
                    #seo-notice .notice-icon {
                        font-size: 20px;
                        color: #22c55e;
                    }
                    @keyframes slideDown {
                        from {
                            opacity: 0;
                            transform: translateY(-10px);
                        }
                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }
                    @keyframes fadeOut {
                        to {
                            opacity: 0;
                            transform: translateY(-10px);
                        }
                    }
                </style>
                <script>
                    setTimeout(function() {
                        var notice = document.getElementById('seo-notice');
                        notice.style.animation = 'fadeOut 0.4s ease forwards';
                        setTimeout(function() {
                            notice.remove();
                        }, 400);
                    }, 3000);
                </script>
            </div>
        <?php endif; ?>
        
        <form method="post" style="background: #fff; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h2 style="margin-top: 0; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <i class="bi bi-file-text"></i> 基础 SEO
            </h2>
            
            <table class="form-table" style="margin-top: 20px;">
                <tr>
                    <th scope="row"><label for="seo_title">SEO 标题</label></th>
                    <td>
                        <input name="seo_title" type="text" id="seo_title" 
                               value="<?php echo esc_attr($seoData['title']); ?>" 
                               class="regular-text" style="width: 100%; max-width: 600px;">
                        <p class="description">留空则使用文章标题（建议50-60字符）</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="seo_description">Meta 描述</label></th>
                    <td>
                        <textarea name="seo_description" id="seo_description" 
                                  rows="3" class="regular-text" style="width: 100%; max-width: 600px;"><?php echo esc_textarea($seoData['description']); ?></textarea>
                        <p class="description">留空则使用文章摘要（建议150-160字符）</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="seo_keywords">Meta 关键词</label></th>
                    <td>
                        <input name="seo_keywords" type="text" id="seo_keywords" 
                               value="<?php echo esc_attr($seoData['keywords']); ?>" 
                               class="regular-text" style="width: 100%; max-width: 600px;">
                        <p class="description">用逗号分隔的关键词列表</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="seo_canonical">Canonical URL</label></th>
                    <td>
                        <input name="seo_canonical" type="text" id="seo_canonical" 
                               value="<?php echo esc_attr($seoData['canonical']); ?>" 
                               class="regular-text" style="width: 100%; max-width: 600px;">
                        <p class="description">用于指定规范URL，避免重复内容问题</p>
                    </td>
                </tr>
            </table>
            
            <hr style="margin: 30px 0; border: none; border-top: 1px solid #eee;">
            
            <h2 style="margin-top: 0; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <i class="bi bi-share"></i> Open Graph
            </h2>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="seo_og_title">OG 标题</label></th>
                    <td>
                        <input name="seo_og_title" type="text" id="seo_og_title" 
                               value="<?php echo esc_attr($seoData['og_title']); ?>" 
                               class="regular-text" style="width: 100%; max-width: 600px;">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="seo_og_description">OG 描述</label></th>
                    <td>
                        <textarea name="seo_og_description" id="seo_og_description" 
                                  rows="3" class="regular-text" style="width: 100%; max-width: 600px;"><?php echo esc_textarea($seoData['og_description']); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="seo_og_image">OG 图片</label></th>
                    <td>
                        <input name="seo_og_image" type="text" id="seo_og_image" 
                               value="<?php echo esc_attr($seoData['og_image']); ?>" 
                               class="regular-text" style="width: 100%; max-width: 600px;">
                        <?php if ($seoData['og_image']): ?>
                            <div style="margin-top: 10px;">
                                <img src="<?php echo esc_url($seoData['og_image']); ?>" 
                                     style="max-width: 300px; height: auto; border: 1px solid #ddd; padding: 5px;">
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
            
            <p class="submit" style="margin-top: 30px;">
                <button type="submit" name="submit" id="submit" class="button button-primary">
                    保存更改
                </button>
            </p>
        </form>
    </div>
    <?php
    
    $content = ob_get_clean();
    return seo_optimizer_render_admin_layout('编辑文章SEO', $content);
    }
}

// 页面SEO列表页面
if (!function_exists('seo_optimizer_render_pages_list')) {
    function seo_optimizer_render_pages_list($request) {
    $pages = \app\common\model\Post::where('post_type', 'page')
        ->where('post_status', 'publish')
        ->orderBy('post_date', 'desc')
        ->get(['id', 'post_title', 'post_date']);
    
    ob_start();
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">页面 SEO</h1>
        
        <table class="wp-list-table widefat fixed striped" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>标题</th>
                    <th style="width: 200px;">发布日期</th>
                    <th style="width: 150px;">操作</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pages)): ?>
                    <tr>
                        <td colspan="4" style="padding: 20px; text-align: center; color: #666;">
                            暂无页面
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pages as $page): ?>
                        <tr>
                            <td><?php echo intval($page->id); ?></td>
                            <td>
                                <strong><?php echo esc_html($page->post_title); ?></strong>
                            </td>
                            <td><?php echo esc_html($page->post_date); ?></td>
                            <td>
                                <a href="/admin/seo-optimizer/page/<?php echo intval($page->id); ?>" class="button button-primary">
                                    编辑SEO
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
    
    $content = ob_get_clean();
    return seo_optimizer_render_admin_layout('页面 SEO', $content);
    }
}

// 页面SEO编辑页面
if (!function_exists('seo_optimizer_render_page_edit')) {
    function seo_optimizer_render_page_edit($request, $pageId) {
    $pageId = intval($pageId);
    $page = \app\common\model\Post::where('id', $pageId)->first(['id', 'post_title']);
    
    if (!$page) {
        return seo_wp_die('页面不存在');
    }
    
    $message = '';
    if ($request->isPost()) {
        // 保存SEO数据到新表
        $seoData = [
            'seo_title' => $request->post('seo_title', ''),
            'seo_description' => $request->post('seo_description', ''),
            'seo_keywords' => $request->post('seo_keywords', ''),
            'seo_canonical' => $request->post('seo_canonical', ''),
            'og_title' => $request->post('seo_og_title', ''),
            'og_description' => $request->post('seo_og_description', ''),
            'og_image' => $request->post('seo_og_image', ''),
            'og_type' => 'website',
        ];
        PostSEO::updateSEO($pageId, $seoData);
        $message = 'SEO设置已保存！';
    }
    
    // 获取当前SEO数据
    $seoDataFromDB = PostSEO::getSEO($pageId);
    $seoData = [
        'title' => $seoDataFromDB['meta_title'],
        'description' => $seoDataFromDB['meta_description'],
        'keywords' => $seoDataFromDB['meta_keywords'],
        'canonical' => $seoDataFromDB['canonical_url'],
        'og_title' => $seoDataFromDB['og_title'],
        'og_description' => $seoDataFromDB['og_description'],
        'og_image' => $seoDataFromDB['og_image'],
    ];
    
    ob_start();
    ?>
    <div class="wrap">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 class="wp-heading-inline" style="margin:0;">
                编辑页面SEO: <?php echo esc_html($page->post_title); ?>
            </h1>
            <a href="/admin/seo-optimizer/pages" class="page-title-action">返回列表</a>
        </div>
        
        <?php if ($message): ?>
            <div class="notice notice-success is-dismissible" id="seo-notice">
                <span class="notice-icon">✓</span>
                <p><?php echo esc_html($message); ?></p>
                <style>
                    #seo-notice {
                        animation: slideDown 0.3s ease;
                        margin: 20px 0;
                        padding: 16px 20px;
                        border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
                        border-left: 4px solid #22c55e;
                    }
                    #seo-notice p {
                        margin: 0;
                        font-weight: 500;
                        font-size: 14px;
                        color: #166534;
                    }
                    #seo-notice .notice-icon {
                        font-size: 20px;
                        color: #22c55e;
                    }
                    @keyframes slideDown {
                        from {
                            opacity: 0;
                            transform: translateY(-10px);
                        }
                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }
                    @keyframes fadeOut {
                        to {
                            opacity: 0;
                            transform: translateY(-10px);
                        }
                    }
                </style>
                <script>
                    setTimeout(function() {
                        var notice = document.getElementById('seo-notice');
                        notice.style.animation = 'fadeOut 0.4s ease forwards';
                        setTimeout(function() {
                            notice.remove();
                        }, 400);
                    }, 3000);
                </script>
            </div>
        <?php endif; ?>
        
        <form method="post" style="background: #fff; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <h2 style="margin-top: 0; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <i class="bi bi-file-earmark"></i> 基础 SEO
            </h2>
            
            <table class="form-table" style="margin-top: 20px;">
                <tr>
                    <th scope="row"><label for="seo_title">SEO 标题</label></th>
                    <td>
                        <input name="seo_title" type="text" id="seo_title" 
                               value="<?php echo esc_attr($seoData['title']); ?>" 
                               class="regular-text" style="width: 100%; max-width: 600px;">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="seo_description">Meta 描述</label></th>
                    <td>
                        <textarea name="seo_description" id="seo_description" 
                                  rows="3" class="regular-text" style="width: 100%; max-width: 600px;"><?php echo esc_textarea($seoData['description']); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="seo_keywords">Meta 关键词</label></th>
                    <td>
                        <input name="seo_keywords" type="text" id="seo_keywords" 
                               value="<?php echo esc_attr($seoData['keywords']); ?>" 
                               class="regular-text" style="width: 100%; max-width: 600px;">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="seo_canonical">Canonical URL</label></th>
                    <td>
                        <input name="seo_canonical" type="text" id="seo_canonical" 
                               value="<?php echo esc_attr($seoData['canonical']); ?>" 
                               class="regular-text" style="width: 100%; max-width: 600px;">
                    </td>
                </tr>
            </table>
            
            <hr style="margin: 30px 0; border: none; border-top: 1px solid #eee;">
            
            <h2 style="margin-top: 0; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <i class="bi bi-share"></i> Open Graph
            </h2>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="seo_og_title">OG 标题</label></th>
                    <td>
                        <input name="seo_og_title" type="text" id="seo_og_title" 
                               value="<?php echo esc_attr($seoData['og_title']); ?>" 
                               class="regular-text" style="width: 100%; max-width: 600px;">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="seo_og_description">OG 描述</label></th>
                    <td>
                        <textarea name="seo_og_description" id="seo_og_description" 
                                  rows="3" class="regular-text" style="width: 100%; max-width: 600px;"><?php echo esc_textarea($seoData['og_description']); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="seo_og_image">OG 图片</label></th>
                    <td>
                        <input name="seo_og_image" type="text" id="seo_og_image" 
                               value="<?php echo esc_attr($seoData['og_image']); ?>" 
                               class="regular-text" style="width: 100%; max-width: 600px;">
                        <?php if ($seoData['og_image']): ?>
                            <div style="margin-top: 10px;">
                                <img src="<?php echo esc_url($seoData['og_image']); ?>" 
                                     style="max-width: 300px; height: auto; border: 1px solid #ddd; padding: 5px;">
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
            
            <p class="submit" style="margin-top: 30px;">
                <button type="submit" name="submit" id="submit" class="button button-primary">
                    保存更改
                </button>
            </p>
        </form>
    </div>
    <?php
    
    $content = ob_get_clean();
    return seo_optimizer_render_admin_layout('编辑页面SEO', $content);
    }
}

// 输出前台SEO标签
if (!function_exists('seo_optimizer_output_seo_tags')) {
    function seo_optimizer_output_seo_tags() {
    $request = request();
    $currentUrl = $request ? $request->fullUrl() : '';
    
    // 确定当前页面类型
    $isHome = false;
    $isSingle = false;
    $isPage = false;
    $postId = null;
    $postType = null;
    
    $path = $request ? $request->path() : '/';
    if ($path === '/' || $path === '') {
        $isHome = true;
    } elseif (preg_match('#^post/(\d+)$#', $path, $matches)) {
        $isSingle = true;
        $postId = intval($matches[1]);
        $postType = 'post';
    } elseif (preg_match('#^page/(\d+)$#', $path, $matches)) {
        $isPage = true;
        $postId = intval($matches[1]);
        $postType = 'page';
    }
    
    // 获取优先级1: SEO插件设置
    $seoPluginTitle = Option::get('seo_site_title', '');
    $seoPluginDescription = Option::get('seo_site_description', '');
    $seoPluginKeywords = Option::get('seo_site_keywords', '');
    $siteRobots = Option::get('seo_robots', 'index, follow');
    $ogTitle = Option::get('seo_og_title', '');
    $ogDescription = Option::get('seo_og_description', '');
    $ogImage = Option::get('seo_og_image', '');
    $ogType = Option::get('seo_og_type', 'website');
    
    // 获取优先级2: 主题设置
    $activeTheme = \app\common\model\Option::get('active_theme', 'default');
    $themeOptions = \app\common\model\Theme::getThemeOptions($activeTheme);
    $themeTitle = isset($themeOptions['site_title']) ? $themeOptions['site_title'] : '';
    $themeDescription = isset($themeOptions['site_description']) ? $themeOptions['site_description'] : '';
    
    // 获取优先级3: 常规设置
    $generalTitle = \app\common\model\Option::get('blogname', '');
    $generalDescription = \app\common\model\Option::get('blogdescription', '');
    
    // 按优先级确定最终基础值
    $siteTitle = $seoPluginTitle ?: $themeTitle ?: $generalTitle;
    $siteDescription = $seoPluginDescription ?: $themeDescription ?: $generalDescription;
    $siteKeywords = $seoPluginKeywords;
    
    // 如果是文章或页面，获取对应的SEO数据
    $title = $siteTitle;
    $description = $siteDescription;
    $keywords = $siteKeywords;
    $canonical = '';
    $ogTitleFinal = $ogTitle ?: $title;
    $ogDescriptionFinal = $ogDescription ?: $description;
    $ogImageFinal = $ogImage;
    
    if (($isSingle || $isPage) && $postId) {
        $post = \app\common\model\Post::where('id', $postId)->first(['id', 'post_title', 'post_excerpt']);
        
        if ($post) {
            // 从新表获取SEO数据
            $seoDataFromDB = PostSEO::getSEO($postId);
            
            // 应用SEO数据
            $title = $seoDataFromDB['meta_title'] ?: $post->post_title;
            $description = $seoDataFromDB['meta_description'] ?: ($post->post_excerpt ?: $siteDescription);
            $keywords = $seoDataFromDB['meta_keywords'] ?: $siteKeywords;
            $canonical = $seoDataFromDB['canonical_url'];
            $ogTitleFinal = $seoDataFromDB['og_title'] ?: $title;
            $ogDescriptionFinal = $seoDataFromDB['og_description'] ?: $description;
            $ogImageFinal = $seoDataFromDB['og_image'] ?: $ogImage;
            $ogType = $postType === 'post' ? 'article' : 'website';
        }
    }
    
    // 输出SEO标签
    echo "\n";
    echo "<!-- SEO Optimizer Plugin -->\n";
    
    // Title
    if ($title) {
        echo "<title>" . esc_html($title) . "</title>\n";
    }
    
    // Meta Description
    if ($description) {
        echo "<meta name=\"description\" content=\"" . esc_attr($description) . "\">\n";
    }
    
    // Meta Keywords
    if ($keywords) {
        echo "<meta name=\"keywords\" content=\"" . esc_attr($keywords) . "\">\n";
    }
    
    // Robots
    echo "<meta name=\"robots\" content=\"" . esc_attr($siteRobots) . "\">\n";
    
    // Canonical
    if ($canonical) {
        echo "<link rel=\"canonical\" href=\"" . esc_url($canonical) . "\">\n";
    }
    
    // Open Graph
    echo "<meta property=\"og:type\" content=\"" . esc_attr($ogType) . "\">\n";
    echo "<meta property=\"og:url\" content=\"" . esc_url($currentUrl) . "\">\n";
    echo "<meta property=\"og:title\" content=\"" . esc_attr($ogTitleFinal) . "\">\n";
    
    if ($ogDescriptionFinal) {
        echo "<meta property=\"og:description\" content=\"" . esc_attr($ogDescriptionFinal) . "\">\n";
    }
    
    if ($ogImageFinal) {
        echo "<meta property=\"og:image\" content=\"" . esc_url($ogImageFinal) . "\">\n";
    }
    
    // Twitter Card
    echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
    echo "<meta name=\"twitter:title\" content=\"" . esc_attr($ogTitleFinal) . "\">\n";
    
    if ($ogDescriptionFinal) {
        echo "<meta name=\"twitter:description\" content=\"" . esc_attr($ogDescriptionFinal) . "\">\n";
    }
    
    if ($ogImageFinal) {
        echo "<meta name=\"twitter:image\" content=\"" . esc_url($ogImageFinal) . "\">\n";
    }
    
    // Google Analytics
    $gaId = Option::get('seo_google_analytics', '');
    if ($gaId) {
        ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_js($gaId); ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '<?php echo esc_js($gaId); ?>');
        </script>
        <?php
    }
    
    echo "<!-- /SEO Optimizer Plugin -->\n";
    echo "\n";
    }
}

// 渲染后台布局
if (!function_exists('seo_optimizer_render_admin_layout')) {
    function seo_optimizer_render_admin_layout($pageTitle, $content) {
    // 确定当前页面类型，用于侧边栏高亮 - 必须在包含侧边栏前设置
    // 注意：传入的标题是 "文章 SEO"（有空格），不是 "文章SEO"
    if (str_contains($pageTitle, '文章')) {
        $GLOBALS['currentPage'] = 'seo-optimizer-post';
    } elseif (str_contains($pageTitle, '页面')) {
        $GLOBALS['currentPage'] = 'seo-optimizer-page';
    } else {
        $GLOBALS['currentPage'] = 'seo-optimizer';
    }
    
    // 确保 $currentPage 变量在侧边栏渲染时可用（在当前作用域中）
    $currentPage = $GLOBALS['currentPage'];
    
    ob_start();
    ?>
    <!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo esc_html($pageTitle); ?> &lsaquo; WebmanPress</title>
        
        <?php include app_path() . '/admin/view/components/styles.php'; ?>
        
        <style>
            .wrap {
                margin: 10px 20px 0 2px;
                padding: 0;
            }
            .page-title-action {
                font-size: 13px;
                font-weight: 600;
                padding: 4px 8px;
                background: #fff;
                border: 1px solid #2271b1;
                border-radius: 2px;
                color: #2271b1;
                text-decoration: none;
                margin-left: 5px;
                display: inline-block;
                transition: none;
            }
            .page-title-action:hover { background: #f0f0f1; }
            .form-table th {
                vertical-align: top;
                text-align: left;
                padding: 20px 10px 20px 0;
                width: 200px;
                font-weight: 600;
                font-size: 14px;
            }
            .form-table td {
                padding: 15px 10px;
                font-size: 14px;
                vertical-align: middle;
            }
            .regular-text {
                width: 25em;
                padding: 0 8px;
                line-height: 2;
                min-height: 30px;
                border-radius: 3px;
                border: 1px solid #8c8f94;
                background: #fff;
            }
            .button {
                display: inline-block;
                text-decoration: none;
                font-size: 13px;
                line-height: 2.15384615;
                min-height: 30px;
                margin: 0;
                padding: 0 10px;
                cursor: pointer;
                border: 1px solid #2271b1;
                border-radius: 3px;
                white-space: nowrap;
                box-sizing: border-box;
                color: #2271b1;
                background: #f0f0f1;
            }
            .button:hover { background: #f0f0f1; }
            .button-primary {
                background: #2271b1;
                border-color: #135e96;
                color: #fff;
            }
            .button-primary:hover {
                background: #135e96;
                color: #fff;
            }
            .submit { padding: 0; margin: 0; }
            .wp-list-table {
                border: 1px solid #c3c4c7;
                box-shadow: 0 1px 1px rgba(0,0,0,.04);
                background: #fff;
                border-spacing: 0;
                width: 100%;
                clear: both;
                margin: 0;
            }
            .wp-list-table th, .wp-list-table td {
                padding: 8px 10px;
                text-align: left;
                border-bottom: 1px solid #c3c4c7;
            }
            .wp-list-table th {
                font-weight: 600;
                background: #f6f7f7;
            }
            .wp-list-table .striped > tbody > tr:nth-child(odd) {
                background-color: #f6f7f7;
            }
            a { color: #2271b1; }
        </style>
    </head>
    <body>
        <?php include app_path() . '/admin/view/components/header.php'; ?>
        <?php include app_path() . '/admin/view/components/sidebar.php'; ?>

        <!-- 主内容 -->
        <div id="wpcontent">
            <?php echo $content; ?>
        </div>

        <!-- jQuery -->
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>
        <?php include app_path() . '/admin/view/components/scripts.php'; ?>

        <?php include app_path() . '/admin/view/components/footer.php'; ?>
    </body>
    </html>
    <?php
    
    return new \support\Response(200, [], ob_get_clean());
    }
}

// 辅助函数：安全退出
if (!function_exists('seo_wp_die')) {
    function seo_wp_die($message) {
    $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>错误</title>';
    $html .= '<style>body{font-family:sans-serif;padding:20px;}</style></head><body>';
    $html .= '<h1>错误</h1><p>' . esc_html($message) . '</p>';
    $html .= '<p><a href="javascript:history.back()">返回上一页</a></p>';
    $html .= '</body></html>';
    return new \support\Response(200, [], $html);
    }
}

// 辅助函数：转义HTML
if (!function_exists('esc_html')) {
    function esc_html($text) {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

// 辅助函数：转义属性
if (!function_exists('esc_attr')) {
    function esc_attr($text) {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

// 辅助函数：转义URL
if (!function_exists('esc_url')) {
    function esc_url($url) {
        return filter_var($url, FILTER_SANITIZE_URL);
    }
}

// 辅助函数：转义JS
if (!function_exists('esc_js')) {
    function esc_js($text) {
        return json_encode($text, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}

// 辅助函数：selected
if (!function_exists('selected')) {
    function selected($selected, $current = true, $echo = true) {
        $output = '';
        if ((string) $selected === (string) $current) {
            $output = " selected='selected'";
        }
        if ($echo) {
            echo $output;
        }
        return $output;
    }
}

// 辅助函数：esc_textarea
if (!function_exists('esc_textarea')) {
    function esc_textarea($text) {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

// 调用初始化函数来注册钩子（每次都执行）
seo_optimizer_init_hooks();
