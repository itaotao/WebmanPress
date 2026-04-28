<?php
/**
 * 小工具函数库
 */

if (!function_exists('dynamic_sidebar')) {
    /**
     * 显示侧边栏
     */
    function dynamic_sidebar($index = 1)
    {
        echo '<!-- Widget area: ' . $index . ' -->';
    }
}

if (!function_exists('is_active_sidebar')) {
    /**
     * 检查侧边栏是否激活
     */
    function is_active_sidebar($index = 1)
    {
        return true;
    }
}

if (!function_exists('wp_list_categories')) {
    /**
     * 显示分类列表
     */
    function wp_list_categories($args = '')
    {
        $defaults = [
            'echo' => true,
            'title_li' => __('Categories'),
            'show_count' => 0,
            'hide_empty' => 1
        ];
        
        if (is_string($args)) {
            parse_str($args, $r);
        } else {
            $r = $args;
        }
        
        $args = array_merge($defaults, $r);
        
        $categories = \app\common\lib\Theme::getCategories();
        
        $output = '';
        if (!empty($categories)) {
            if ($args['title_li']) {
                $output .= '<li class="categories">' . esc_html($args['title_li']) . '<ul>';
            }
            
            foreach ($categories as $category) {
                if ($args['hide_empty'] && $category['count'] == 0) {
                    continue;
                }
                
                $output .= '<li class="cat-item cat-item-' . $category['term_id'] . '">';
                $output .= '<a href="/category/' . esc_attr($category['slug']) . '">';
                $output .= esc_html($category['name']);
                $output .= '</a>';
                
                if ($args['show_count']) {
                    $output .= ' (' . intval($category['count']) . ')';
                }
                
                $output .= '</li>';
            }
            
            if ($args['title_li']) {
                $output .= '</ul></li>';
            }
        }
        
        if ($args['echo']) {
            echo $output;
        } else {
            return $output;
        }
    }
}

if (!function_exists('wp_get_archives')) {
    /**
     * 显示归档列表
     */
    function wp_get_archives($args = '')
    {
        $defaults = [
            'type' => 'monthly',
            'limit' => 10,
            'format' => 'html',
            'echo' => 1,
            'show_post_count' => false
        ];
        
        if (is_string($args)) {
            parse_str($args, $r);
        } else {
            $r = $args;
        }
        
        $args = array_merge($defaults, $r);
        
        $posts = \app\common\lib\Theme::getPosts(['limit' => 100, 'post_type' => 'post']);
        
        $archives = [];
        foreach ($posts as $post) {
            $year = date('Y', strtotime($post->post_date));
            $month = date('m', strtotime($post->post_date));
            $key = $year . '-' . $month;
            
            if (!isset($archives[$key])) {
                $archives[$key] = [
                    'year' => $year,
                    'month' => $month,
                    'count' => 0
                ];
            }
            $archives[$key]['count']++;
        }
        
        $archives = array_slice($archives, 0, $args['limit']);
        
        $output = '';
        if ($args['format'] === 'html') {
            foreach ($archives as $archive) {
                $monthName = date('F', mktime(0, 0, 0, $archive['month'], 1));
                $output .= '<li>';
                $output .= '<a href="/archive/' . $archive['year'] . '/' . $archive['month'] . '">';
                $output .= $monthName . ' ' . $archive['year'];
                $output .= '</a>';
                
                if ($args['show_post_count']) {
                    $output .= ' (' . intval($archive['count']) . ')';
                }
                
                $output .= '</li>';
            }
        }
        
        if ($args['echo']) {
            echo $output;
        } else {
            return $output;
        }
    }
}

if (!function_exists('wp_get_recent_posts')) {
    /**
     * 获取最近文章
     */
    function wp_get_recent_posts($args = [])
    {
        $defaults = [
            'numberposts' => 10,
            'post_status' => 'publish',
            'post_type' => 'post'
        ];
        
        $args = array_merge($defaults, $args);
        
        $posts = \app\common\lib\Theme::getPosts([
            'limit' => $args['numberposts'],
            'post_status' => $args['post_status'],
            'post_type' => $args['post_type']
        ]);
        
        $result = [];
        foreach ($posts as $post) {
            $result[] = (array)$post;
        }
        
        return $result;
    }
}

if (!function_exists('__')) {
    /**
     * 翻译函数
     */
    function __($text, $domain = 'default')
    {
        return $text;
    }
}

if (!function_exists('_e')) {
    /**
     * 输出翻译文本
     */
    function _e($text, $domain = 'default')
    {
        echo esc_html($text);
    }
}

if (!function_exists('render_widgets')) {
    /**
     * 渲染小工具
     */
    function render_widgets($widgetArea = 'sidebar')
    {
        $output = '';
        
        // 添加小工具样式
        $output .= '<style>
            .widget {
                margin-bottom: 32px;
            }
            .widget-title {
                font-size: 18px;
                font-weight: 600;
                margin-bottom: 16px;
                padding-bottom: 8px;
                border-bottom: 2px solid #3b82f6;
                color: #1a1a1a;
            }
            .widget ul {
                list-style: none;
                padding: 0;
                margin: 0;
            }
            .widget ul li {
                margin-bottom: 10px;
            }
            .widget ul li a {
                color: #4b5563;
                text-decoration: none;
                transition: color 0.2s ease;
            }
            .widget ul li a:hover {
                color: #3b82f6;
            }
            .widget-content {
                line-height: 1.7;
            }
            /* 搜索框样式 */
            .search-form {
                display: flex;
                gap: 8px;
            }
            .search-input {
                flex: 1;
                padding: 10px 14px;
                border: 1px solid #e5e7eb;
                border-radius: 6px;
                outline: none;
                transition: border-color 0.2s ease;
            }
            .search-input:focus {
                border-color: #3b82f6;
            }
            .search-submit {
                padding: 10px 20px;
                background: #3b82f6;
                color: white;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                transition: background 0.2s ease;
            }
            .search-submit:hover {
                background: #1d4ed8;
            }
            /* 页面链接横向显示 */
            .page-links {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                padding: 8px 0;
            }
            .page-link {
                display: inline-block;
                padding: 6px 14px;
                background: #f3f4f6;
                color: #4b5563;
                text-decoration: none;
                border-radius: 20px;
                font-size: 14px;
                transition: all 0.2s ease;
            }
            .page-link:hover {
                background: #3b82f6;
                color: white;
                transform: translateY(-2px);
            }
            /* 功能链接横向显示 */
            .meta-links {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                padding: 8px 0;
            }
            .meta-link {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 16px;
                background: #f3f4f6;
                color: #4b5563;
                text-decoration: none;
                border-radius: 20px;
                font-size: 14px;
                transition: all 0.2s ease;
            }
            .meta-link:hover {
                background: #3b82f6;
                color: white;
                transform: translateY(-2px);
            }
            /* 日历样式 */
            .widget-calendar .widget-content {
                padding: 0;
            }
            .calendar-nav {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 12px;
                padding: 10px 12px;
                background: #f8fafc;
                border-radius: 8px;
            }
            .calendar-nav-prev,
            .calendar-nav-next {
                color: #64748b;
                text-decoration: none;
                padding: 6px 14px;
                border-radius: 6px;
                transition: all 0.2s ease;
                font-size: 16px;
                font-weight: bold;
                cursor: pointer;
            }
            .calendar-nav-prev:hover,
            .calendar-nav-next:hover {
                background: #3b82f6;
                color: white;
            }
            .calendar-month-title {
                font-weight: 600;
                color: #1a1a1a;
                font-size: 16px;
            }
            .calendar-table {
                width: 100%;
                border-collapse: separate;
                border-spacing: 2px;
                table-layout: fixed;
            }
            .calendar-table .calendar-header {
                padding: 12px 4px;
                text-align: center;
                font-weight: 600;
                color: #64748b;
                font-size: 13px;
                background: #f8fafc;
                border-radius: 6px;
            }
            .calendar-day {
                text-align: center;
                padding: 8px 4px;
                position: relative;
                background: white;
                border-radius: 6px;
                vertical-align: top;
                height: 50px;
            }
            .calendar-day-empty {
                background: #f8fafc;
            }
            .calendar-today {
                background: #dbeafe;
            }
            .calendar-today .calendar-day-number,
            .calendar-today .calendar-day-link {
                background: #3b82f6;
                color: white;
                font-weight: 600;
                box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
            }
            .calendar-day-number {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 34px;
                height: 34px;
                line-height: 34px;
                border-radius: 50%;
                color: #4b5563;
                font-size: 14px;
            }
            .calendar-day-link {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 34px;
                height: 34px;
                line-height: 34px;
                border-radius: 50%;
                color: #1a1a1a;
                text-decoration: none;
                font-weight: 500;
                transition: all 0.2s ease;
                font-size: 14px;
                cursor: pointer;
            }
            .calendar-day-link:hover {
                background: #3b82f6;
                color: white;
                transform: scale(1.1);
            }
            .calendar-day-dot {
                position: absolute;
                bottom: 8px;
                left: 50%;
                transform: translateX(-50%);
                width: 6px;
                height: 6px;
                background: #3b82f6;
                border-radius: 50%;
            }
        </style>';
        
        try {
            // 从数据库读取已配置的小工具
            $widgetsJson = \app\common\model\Option::get('sidebar_widgets', '[]');
            $widgets = json_decode($widgetsJson, true) ?: [];
            
            if (!isset($widgets[$widgetArea]) || empty($widgets[$widgetArea])) {
                return $output;
            }
            
            // 渲染每个小工具
            foreach ($widgets[$widgetArea] as $widget) {
                $widgetType = $widget['type'] ?? '';
                $widgetTitle = $widget['title'] ?? '';
                $widgetOptions = $widget['options'] ?? [];
                
                $output .= render_single_widget($widgetType, $widgetTitle, $widgetOptions, $widgetArea);
            }
        } catch (\Exception $e) {
            // 出错时不显示任何内容
        }
        
        return $output;
    }
}

if (!function_exists('render_single_widget')) {
    /**
     * 渲染单个小工具
     */
    function render_single_widget($widgetType, $widgetTitle, $widgetOptions = [], $widgetArea = 'sidebar')
    {
        $output = '';
        
        switch ($widgetType) {
            case 'text':
                // 文本小工具
                $content = $widgetOptions['content'] ?? '';
                $output .= '<div class="widget widget-text">';
                if ($widgetTitle) {
                    $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                }
                $output .= '<div class="widget-content">' . $content . '</div>';
                $output .= '</div>';
                break;
                
            case 'recent_posts':
                // 最新文章小工具
                $numPosts = $widgetOptions['count'] ?? 5;
                $posts = \app\common\lib\Theme::getPosts([
                    'limit' => $numPosts,
                    'post_status' => 'publish',
                    'post_type' => 'post'
                ]);
                
                $output .= '<div class="widget widget-recent-posts">';
                $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                $output .= '<ul>';
                foreach ($posts as $post) {
                    $output .= '<li><a href="' . getPostUrl($post->id) . '">' . esc_html($post->post_title) . '</a></li>';
                }
                $output .= '</ul>';
                $output .= '</div>';
                break;
                
            case 'categories':
                // 分类小工具
                $categories = \app\common\lib\Theme::getCategories();
                
                $output .= '<div class="widget widget-categories">';
                $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                $output .= '<ul>';
                foreach ($categories as $category) {
                    $output .= '<li><a href="/category/' . $category['slug'] . '">' . esc_html($category['name']) . '</a></li>';
                }
                $output .= '</ul>';
                $output .= '</div>';
                break;
                
            case 'tag_cloud':
                // 标签云小工具
                $tags = \app\common\lib\Theme::getTags();
                
                $output .= '<div class="widget widget-tags">';
                $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                $output .= '<div class="widget-content tag-cloud">';
                foreach ($tags as $tag) {
                    $size = min(22, 12 + ($tag['count'] ?? 0) * 2);
                    $output .= '<a href="/tag/' . $tag['slug'] . '" style="font-size: ' . $size . 'px;">' . esc_html($tag['name']) . '</a>';
                }
                $output .= '</div>';
                $output .= '</div>';
                break;
                
            case 'search':
                // 搜索小工具
                $output .= '<div class="widget widget-search">';
                $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                $output .= '<div class="widget-content">';
                $output .= '<form class="search-form" action="/search" method="get">';
                $output .= '<input type="text" name="q" class="search-input" placeholder="搜索文章...">';
                $output .= '<button type="submit" class="search-submit">搜索</button>';
                $output .= '</form>';
                $output .= '</div>';
                $output .= '</div>';
                break;
                
            case 'calendar':
                // 日历小工具
                $output .= '<div class="widget widget-calendar">';
                $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                $output .= '<div class="widget-content">';
                
                // 获取当前日期
                $currentYear = date('Y');
                $currentMonth = date('m');
                
                // 渲染日历
                $output .= render_calendar($currentYear, $currentMonth);
                
                $output .= '</div>';
                $output .= '</div>';
                break;
                
            case 'pages':
                // 页面链接小工具
                try {
                    $pages = \app\common\model\Page::where('post_type', 'page')
                        ->where('post_status', 'publish')
                        ->orderBy('menu_order', 'asc')
                        ->get();
                    
                    $output .= '<div class="widget widget-pages">';
                    $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                    $output .= '<div class="widget-content page-links">';
                    foreach ($pages as $page) {
                        $output .= '<a href="/page/' . $page->post_name . '" class="page-link">' . esc_html($page->post_title) . '</a>';
                    }
                    $output .= '</div>';
                    $output .= '</div>';
                } catch (\Exception $e) {
                    // 忽略错误
                }
                break;
                
            case 'recent_comments':
                // 最新评论小工具
                try {
                    $numComments = $widgetOptions['count'] ?? 5;
                    $comments = \app\common\model\Comment::where('comment_approved', '1')
                        ->orderBy('comment_date', 'desc')
                        ->limit($numComments)
                        ->get();
                    
                    $output .= '<div class="widget widget-recent-comments">';
                    $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                    $output .= '<ul>';
                    foreach ($comments as $comment) {
                        $post = \app\common\model\Post::find($comment->comment_post_id);
                        if ($post) {
                            $output .= '<li>';
                            $output .= '<a href="' . getPostUrl($post->id) . '#comment-' . $comment->comment_id . '">';
                            $output .= '<span class="comment-author">' . esc_html($comment->comment_author) . '</span>';
                            $output .= ' 评论了 ';
                            $output .= '<span class="comment-post">' . esc_html($post->post_title) . '</span>';
                            $output .= '</a>';
                            $output .= '</li>';
                        }
                    }
                    $output .= '</ul>';
                    $output .= '</div>';
                } catch (\Exception $e) {
                    // 忽略错误
                }
                break;
                
            case 'archives':
                // 归档小工具
                $posts = \app\common\lib\Theme::getPosts([
                    'limit' => 100,
                    'post_status' => 'publish',
                    'post_type' => 'post'
                ]);
                
                $archives = [];
                foreach ($posts as $post) {
                    $year = date('Y', strtotime($post->post_date));
                    $month = date('m', strtotime($post->post_date));
                    $key = $year . '-' . $month;
                    if (!isset($archives[$key])) {
                        $archives[$key] = ['year' => $year, 'month' => $month, 'count' => 0];
                    }
                    $archives[$key]['count']++;
                }
                
                $output .= '<div class="widget widget-archives">';
                $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                $output .= '<ul>';
                foreach ($archives as $archive) {
                    $monthNames = ['', '一月', '二月', '三月', '四月', '五月', '六月', '七月', '八月', '九月', '十月', '十一月', '十二月'];
                    $output .= '<li><a href="/archive/' . $archive['year'] . '/' . $archive['month'] . '">' . $monthNames[(int)$archive['month']] . ' ' . $archive['year'] . '</a> (' . $archive['count'] . ')</li>';
                }
                $output .= '</ul>';
                $output .= '</div>';
                break;
                
            case 'custom_menu':
                // 自定义菜单小工具
                // 如果是页眉位置，不在侧边栏/页脚显示
                if ($widgetArea === 'header') {
                    return $output;
                }
                
                try {
                    $menuName = $widgetOptions['menu_name'] ?? '';
                    
                    if ($menuName) {
                        $menu = \app\common\model\Menu::getMenu($menuName);
                        if ($menu && isset($menu['items']) && is_array($menu['items'])) {
                            $output .= '<div class="widget widget-menu">';
                            $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                            $output .= '<ul>';
                            foreach ($menu['items'] as $item) {
                                $title = $item['title'] ?? '';
                                $url = $item['url'] ?? '#';
                                if ($title) {
                                    $output .= '<li><a href="' . esc_url($url) . '">' . esc_html($title) . '</a></li>';
                                }
                            }
                            $output .= '</ul>';
                            $output .= '</div>';
                        }
                    }
                } catch (\Exception $e) {
                    // 忽略错误
                }
                break;
                
            case 'rss':
                // RSS订阅小工具
                $output .= '<div class="widget widget-rss">';
                $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                $output .= '<div class="widget-content">';
                $output .= '<ul>';
                $output .= '<li><a href="/feed" target="_blank"><i class="bi bi-rss"></i> RSS订阅</a></li>';
                $output .= '<li><a href="/feed/comments" target="_blank"><i class="bi bi-chat"></i> 评论RSS</a></li>';
                $output .= '</ul>';
                $output .= '</div>';
                $output .= '</div>';
                break;
                
            case 'meta':
                // 功能链接小工具
                $output .= '<div class="widget widget-meta">';
                $output .= '<h3 class="widget-title">' . esc_html($widgetTitle) . '</h3>';
                $output .= '<div class="widget-content meta-links">';
                $output .= '<a href="/admin" class="meta-link"><i class="bi bi-gear"></i> 管理后台</a>';
                $output .= '<a href="/admin/posts/new" class="meta-link"><i class="bi bi-pencil"></i> 写文章</a>';
                $output .= '<a href="/feed" class="meta-link"><i class="bi bi-rss"></i> RSS订阅</a>';
                $output .= '<a href="https://webmanpress.com" class="meta-link"><i class="bi bi-link"></i> WebmanPress</a>';
                $output .= '</div>';
                $output .= '</div>';
                break;
                
            default:
                // 默认不显示
                break;
        }
        
        return $output;
    }
}

if (!function_exists('render_calendar')) {
    /**
     * 渲染日历
     */
    function render_calendar($year, $month)
    {
        // 确保月份是整数
        $month = (int)$month;
        $year = (int)$year;
        
        // 获取当月第一天和最后一天
        $firstDay = mktime(0, 0, 0, $month, 1, $year);
        $lastDay = mktime(0, 0, 0, $month, date('t', $firstDay), $year);
        
        // 获取当月第一天是星期几 (0 = Sunday, 1 = Monday...)
        $startDay = date('w', $firstDay);
        
        // 获取当月总天数
        $numDays = date('t', $firstDay);
        
        // 月份名称
        $monthNames = [
            1 => '一月', 2 => '二月', 3 => '三月', 4 => '四月',
            5 => '五月', 6 => '六月', 7 => '七月', 8 => '八月',
            9 => '九月', 10 => '十月', 11 => '十一月', 12 => '十二月'
        ];
        
        $output = '<div class="calendar-nav">';
        $prevMonth = $month == 1 ? 12 : $month - 1;
        $prevYear = $month == 1 ? $year - 1 : $year;
        $nextMonth = $month == 12 ? 1 : $month + 1;
        $nextYear = $month == 12 ? $year + 1 : $year;
        $output .= '<a href="javascript:void(0)" class="calendar-nav-prev" data-year="' . $prevYear . '" data-month="' . $prevMonth . '">&laquo;</a>';
        $output .= '<span class="calendar-month-title">' . $monthNames[$month] . ' ' . $year . '</span>';
        $output .= '<a href="javascript:void(0)" class="calendar-nav-next" data-year="' . $nextYear . '" data-month="' . $nextMonth . '">&raquo;</a>';
        $output .= '</div>';
        
        $output .= '<table class="calendar-table">';
        $output .= '<thead><tr>';
        $output .= '<th class="calendar-header">日</th>';
        $output .= '<th class="calendar-header">一</th>';
        $output .= '<th class="calendar-header">二</th>';
        $output .= '<th class="calendar-header">三</th>';
        $output .= '<th class="calendar-header">四</th>';
        $output .= '<th class="calendar-header">五</th>';
        $output .= '<th class="calendar-header">六</th>';
        $output .= '</tr></thead>';
        
        $output .= '<tbody><tr>';
        
        // 填充上个月的空白
        for ($i = 0; $i < $startDay; $i++) {
            $output .= '<td class="calendar-day calendar-day-empty">&nbsp;</td>';
        }
        
        // 获取当月有文章的日期
        $postsWithDates = [];
        try {
            $posts = \app\common\lib\Theme::getPosts([
                'limit' => 100,
                'post_status' => 'publish',
                'post_type' => 'post'
            ]);
            foreach ($posts as $post) {
                $postDate = date('Y-m-j', strtotime($post->post_date));
                $postsWithDates[$postDate] = true;
            }
        } catch (\Exception $e) {
            // 忽略错误
        }
        
        // 填充当月日期
        for ($day = 1; $day <= $numDays; $day++) {
            $currentDate = sprintf('%04d-%02d-%d', $year, $month, $day);
            $isToday = date('Y-m-d') == sprintf('%04d-%02d-%02d', $year, $month, $day);
            $hasPost = isset($postsWithDates[$currentDate]);
            
            $output .= '<td class="calendar-day' . ($isToday ? ' calendar-today' : '') . ($hasPost ? ' has-post' : '') . '">';
            
            if ($hasPost) {
                $output .= '<a href="javascript:void(0)" class="calendar-day-link" data-date="' . $currentDate . '">' . $day . '</a>';
            } else {
                $output .= '<span class="calendar-day-number">' . $day . '</span>';
            }
            
            if ($hasPost) {
                $output .= '<span class="calendar-day-dot"></span>';
            }
            
            $output .= '</td>';
            
            // 每周结束换行
            if (($startDay + $day) % 7 == 0) {
                $output .= '</tr><tr>';
            }
        }
        
        // 填充下个月的空白
        $remaining = 7 - (($startDay + $numDays) % 7);
        if ($remaining < 7) {
            for ($i = 0; $i < $remaining; $i++) {
                $output .= '<td class="calendar-day calendar-day-empty">&nbsp;</td>';
            }
        }
        
        $output .= '</tr></tbody></table>';
        
        return $output;
    }
}
