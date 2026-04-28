<?php
/**
 * 后台权限检查中间件
 */

namespace app\middleware;

use Webman\MiddlewareInterface;
use Webman\Http\Response;
use Webman\Http\Request;

class AdminAuth implements MiddlewareInterface
{
    public function process(Request $request, callable $handler): Response
    {
        // 检查用户是否已登录
        $userId = $request->session()->get('user_id');
        
        if (!$userId) {
            // 未登录，重定向到登录页
            return new Response(302, ['Location' => '/admin/login'], '');
        }
        
        // 已登录，继续处理请求
        return $handler($request);
    }
}
