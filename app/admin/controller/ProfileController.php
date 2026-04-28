<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Profile;
use app\common\model\User;

class ProfileController
{
    public function index(Request $request)
    {
        $currentUserId = $request->session()->get('user_id') ?? 1;
        $user = Profile::getUser($currentUserId);

        if (!$user) {
            $user = Profile::getUser(1);
        }

        // 获取 User 模型用于 header 显示
        $currentUser = User::where('id', $currentUserId)->first();

        $avatarUrl = $user['meta']['avatar_url'] ?? 'https://randomuser.me/api/portraits/men/1.jpg';
        $nickname = $user['meta']['nickname'] ?? $user['display_name'];
        $description = $user['meta']['description'] ?? '';

        ob_start();
        extract([
            'currentPage' => 'profile',
            'pageTitle' => '个人资料 - WebmanPress',
            'currentUser' => $currentUser,
            'user' => $user,
            'avatarUrl' => $avatarUrl,
            'nickname' => $nickname,
            'description' => $description
        ]);
        include __DIR__ . '/../view/profile.php';
        $content = ob_get_clean();

        return new Response(200, [], $content);
    }

    public function updateProfile(Request $request)
    {
        $userId = $request->post('user_id');
        $displayName = $request->post('display_name');
        $nickname = $request->post('nickname');
        $avatarUrl = $request->post('avatar_url');
        $description = $request->post('description');

        if (!$userId) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '用户ID不能为空'
            ]));
        }

        $data = [];
        if ($displayName) $data['display_name'] = $displayName;
        if ($nickname) $data['nickname'] = $nickname;
        if ($avatarUrl) $data['avatar_url'] = $avatarUrl;
        if (isset($description)) $data['description'] = $description;

        $result = Profile::updateProfile($userId, $data);
        if ($result) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => true,
                'message' => '个人资料已更新'
            ]));
        } else {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '更新失败'
            ]));
        }
    }

    public function updatePassword(Request $request)
    {
        $userId = $request->post('user_id');
        $currentPassword = $request->post('current_password');
        $newPassword = $request->post('new_password');

        if (!$userId || !$currentPassword || !$newPassword) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '缺少必要参数'
            ]));
        }

        if (strlen($newPassword) < 6) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '密码长度至少6位'
            ]));
        }

        $result = Profile::updatePassword($userId, $currentPassword, $newPassword);
        if ($result) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => true,
                'message' => '密码已修改'
            ]));
        } else {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '当前密码错误'
            ]));
        }
    }
}