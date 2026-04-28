<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\User;
use app\common\model\UserMeta;

class UserController
{
    /**
     * 用户列表
     * @return Response
     */
    public function index(Request $request)
    {
        if (!current_user_can('list_users')) {
            return get_403_response();
        }
        
        $users = User::getAllUsers();
        return $this->view('users', ['users' => $users]);
    }

    /**
     * 添加用户
     * @return Response
     */
    public function create(Request $request)
    {
        if (!current_user_can('create_users')) {
            return get_403_response();
        }
        
        if ($request->isPost()) {
            $data = [
                'user_login' => $request->post('username'),
                'user_pass' => password_hash($request->post('password'), PASSWORD_DEFAULT),
                'user_nicename' => $request->post('username'),
                'user_email' => $request->post('email'),
                'display_name' => $request->post('display_name'),
                'user_registered' => date('Y-m-d H:i:s')
            ];

            $userId = User::createUser($data);
            if ($userId) {
                $role = $request->post('role', 'subscriber');
                UserMeta::updateMeta($userId, 'wp_capabilities', serialize([$role => true]));
                return $this->redirect('/admin/users');
            }
        }

        return $this->view('user-new');
    }

    /**
     * 用户编辑
     * @param int $id 用户ID
     * @return Response
     */
    public function edit(Request $request, $id)
    {
        if (!current_user_can('edit_users')) {
            return get_403_response();
        }
        
        $user = User::find($id);
        if (!$user) {
            return $this->redirect('/admin/users');
        }

        if ($request->isPost()) {
            $data = [
                'user_email' => $request->post('email'),
                'display_name' => $request->post('display_name')
            ];

            if ($request->post('password')) {
                $data['user_pass'] = password_hash($request->post('password'), PASSWORD_DEFAULT);
            }

            User::updateUser($id, $data);

            $role = $request->post('role', 'subscriber');
            UserMeta::updateMeta($id, 'wp_capabilities', serialize([$role => true]));

            return $this->redirect('/admin/users');
        }

        // 转换为数组格式供视图使用
        $userData = $user->toArray();
        $role = User::getRole($id);
        return $this->view('user-edit', ['user' => $userData, 'role' => $role]);
    }

    /**
     * 删除用户
     * @param int $id 用户ID
     * @return Response
     */
    public function delete(Request $request, $id)
    {
        if (!current_user_can('delete_users')) {
            return get_403_response();
        }
        
        User::deleteUser($id);
        return $this->redirect('/admin/users');
    }

    /**
     * 用户列表 API
     * @param Request $request
     * @return Response
     */
    public function apiIndex(Request $request)
    {
        if (!current_user_can('list_users')) {
            return get_403_json_response();
        }
        
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);
        $search = $request->get('search', '');
        $sort = $request->get('sort', 'id');
        $order = $request->get('order', 'asc');

        $users = User::getUsersWithPagination($page, $limit, $search, $sort, $order);
        $total = User::getUserCount($search);

        $rows = [];
        foreach ($users as $user) {
            $rows[] = [
                'id' => $user['id'],
                'user_login' => $user['user_login'],
                'user_email' => $user['user_email'],
                'display_name' => $user['display_name'],
                'user_registered' => $user['user_registered'],
                'actions' => ''
            ];
        }

        return $this->json([
            'total' => $total,
            'rows' => $rows
        ]);
    }

    /**
     * 渲染视图
     * @param string $view 视图文件路径
     * @param array $data 模板数据
     * @return Response
     */
    protected function view($view, $data = [])
    {
        ob_start();
        extract($data);
        include app_path() . '/admin/view/' . $view . '.php';
        $content = ob_get_clean();
        return new Response(200, [], $content);
    }

    /**
     * 返回 JSON 响应
     * @param array $data 响应数据
     * @param int $code HTTP 状态码
     * @return Response
     */
    protected function json($data, $code = 200)
    {
        return new Response($code, ['Content-Type' => 'application/json'], json_encode($data));
    }

    /**
     * 重定向
     * @param string $url 重定向 URL
     * @param int $code HTTP 状态码
     * @return Response
     */
    protected function redirect($url, $code = 302)
    {
        return new Response($code, ['Location' => $url], '');
    }
}