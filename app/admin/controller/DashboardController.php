<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Post;
use app\common\model\Comment;
use app\common\model\User;

class DashboardController
{
    /**
     * 检查登录状态
     */
    public function checkAuth(Request $request)
    {
        // 使用Webman的session API检查登录状态
        $userId = session('user_id');
        
        if ($userId) {
            // 使用 User 模型获取用户信息
            $user = User::where('ID', $userId)->first();
            
            if ($user) {
                return $this->json([
                    'success' => true,
                    'authenticated' => true,
                    'user' => [
                        'id' => $user->ID,
                        'username' => $user->user_login,
                        'display_name' => $user->display_name ?: $user->user_login,
                        'email' => $user->user_email
                    ]
                ]);
            }
        }
        
        return $this->json([
            'success' => true,
            'authenticated' => false
        ]);
    }

    /**
     * 获取仪表盘统计数据
     */
    public function stats(Request $request)
    {
        try {
            $postsCount = Post::where('post_type', 'post')
                ->where('post_status', 'publish')
                ->count();

            $pagesCount = Post::where('post_type', 'page')
                ->where('post_status', 'publish')
                ->count();

            $commentsCount = Comment::where('comment_approved', '1')->count();
            $pendingCommentsCount = Comment::where('comment_approved', '0')->count();

            $todayPostsCount = Post::where('post_type', 'post')
                ->where('post_status', 'publish')
                ->whereDate('post_date', date('Y-m-d'))
                ->count();

            $usersCount = User::count();

            return $this->json([
                'success' => true,
                'data' => [
                    'posts' => $postsCount,
                    'pages' => $pagesCount,
                    'comments' => $commentsCount,
                    'pending_comments' => $pendingCommentsCount,
                    'today_posts' => $todayPostsCount,
                    'users' => $usersCount
                ]
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => '获取统计数据失败：' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 获取最近文章列表
     */
    public function recentPosts(Request $request)
    {
        try {
            $limit = $request->get('limit', 5);
            
            // 使用 Eloquent ORM 查询，带作者关联
            $posts = Post::where('post_type', 'post')
                ->where('post_status', '<>', 'trash')
                ->orderBy('post_date', 'DESC')
                ->limit($limit)
                ->with(['author' => function($query) {
                    $query->select('ID', 'display_name');
                }])
                ->get(['ID', 'post_title', 'post_date', 'post_status', 'post_author'])
                ->map(function($post) {
                    return [
                        'ID' => $post->ID,
                        'post_title' => $post->post_title,
                        'post_date' => $post->post_date,
                        'post_status' => $post->post_status,
                        'author_name' => $post->author ? $post->author->display_name : '未知作者'
                    ];
                })
                ->toArray();

            return $this->json([
                'success' => true,
                'data' => $posts
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => '获取文章列表失败：' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 获取系统信息
     */
    public function systemInfo(Request $request)
    {
        try {
            return $this->json([
                'success' => true,
                'data' => [
                    'php_version' => phpversion(),
                    'mysql_version' => $this->getMysqlVersion(),
                    'server_info' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                    'os' => PHP_OS,
                    'webman_version' => '2.2.0 alpha',
                    'webmanpress_version' => '1.0.0'
                ]
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => '获取系统信息失败：' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 获取MySQL版本（使用模型查询）
     */
    private function getMysqlVersion()
    {
        try {
            // 使用 User 模型执行原生查询
            $result = User::selectRaw('VERSION() as version')->first();
            return $result->version ?? 'Unknown';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    /**
     * 仪表盘页面（仅渲染HTML结构）
     */
    public function index(Request $request)
    {
        // 检查登录状态
        $userId = session('user_id');
        
        if (!$userId) {
            // 未登录，显示独立的登录提示页面
            return $this->view('login-required', []);
        }
        
        // 使用 User 模型获取当前用户信息
        $user = User::where('ID', $userId)->first();
        
        return $this->view('dashboard', [
            'currentPage' => 'dashboard',
            'pageTitle' => '仪表盘 - WebmanPress',
            'currentUser' => $user
        ]);
    }

    protected function view($view, $data = [])
    {
        ob_start();
        extract($data);
        include app_path() . '/admin/view/' . $view . '.php';
        $content = ob_get_clean();
        return new Response(200, [], $content);
    }

    protected function json($data, $code = 200)
    {
        return new Response($code, ['Content-Type' => 'application/json'], json_encode($data));
    }
}