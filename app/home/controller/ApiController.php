<?php

namespace app\home\controller;

use support\Request;
use support\Response;
use app\common\model\Post;

class ApiController
{
    /**
     * 加载公共库
     */
    protected function loadCommonLibraries()
    {
        $libPath = app_path() . '/common/lib/';
        $libFiles = ['Db.php', 'Theme.php', 'functions.php', 'widgets.php', 'hook.php'];
        
        foreach ($libFiles as $file) {
            $filePath = $libPath . $file;
            if (file_exists($filePath)) {
                require_once $filePath;
            }
        }
    }
    
    /**
     * 获取日历HTML
     */
    public function calendar(Request $request)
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
     * 按日期获取文章
     */
    public function postsByDate(Request $request)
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
        
        // 查询该日期的文章
        $startDate = $date . ' 00:00:00';
        $endDate = $date . ' 23:59:59';
        
        $posts = Post::where('post_date', '>=', $startDate)
            ->where('post_date', '<=', $endDate)
            ->where('post_status', 'publish')
            ->where('post_type', 'post')
            ->orderBy('post_date', 'desc')
            ->get();
        
        $this->loadCommonLibraries();
        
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
}
