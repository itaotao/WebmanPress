<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Comment;

class CommentController
{
    /**
     * 评论列表
     * @return Response
     */
    public function index(Request $request)
    {
        if (!current_user_can('moderate_comments')) {
            return get_403_response();
        }
        
        $page = $request->get('page', 1);
        $status = $request->get('status', 'all');

        $result = Comment::getList(['page' => $page, 'status' => $status]);

        return $this->view('comments', [
            'comments' => $result['data'],
            'total' => $result['total'],
            'page' => $result['page'],
            'status' => $status
        ]);
    }

    /**
     * 获取评论列表（API 风格）
     * @return Response
     */
    public function getList(Request $request)
    {
        if (!current_user_can('moderate_comments')) {
            return get_403_json_response();
        }
        
        $params = [
            'status' => $request->get('status', 'all'),
            'page' => $request->get('page', 1)
        ];

        $result = Comment::getList($params);
        return $this->json($result);
    }

    /**
     * 获取评论列表（Bootstrap Table 风格）
     * @return Response
     */
    public function apiIndex(Request $request)
    {
        if (!current_user_can('moderate_comments')) {
            return get_403_json_response();
        }
        
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);
        $search = $request->get('search', '');
        $status = $request->get('status', 'all');
        $sort = $request->get('sort', 'comment_date');
        $order = $request->get('order', 'desc');

        $params = [
            'status' => $status,
            'page' => $page,
            'limit' => $limit,
            'search' => $search,
            'sort' => $sort,
            'order' => $order
        ];

        $result = Comment::getList($params);

        return $this->json([
            'total' => $result['total'],
            'rows' => $result['data']
        ]);
    }

    /**
     * 标记评论为垃圾
     * @param int $id 评论ID
     * @return Response
     */
    public function spam(Request $request, $id)
    {
        if (!current_user_can('moderate_comments')) {
            return get_403_json_response();
        }
        
        Comment::spamComment($id);
        return $this->json(['success' => true, 'message' => '评论已标记为垃圾']);
    }

    /**
     * 取消垃圾标记
     * @param int $id 评论ID
     * @return Response
     */
    public function unspam(Request $request, $id)
    {
        if (!current_user_can('moderate_comments')) {
            return get_403_json_response();
        }
        
        Comment::unspamComment($id);
        return $this->json(['success' => true, 'message' => '评论已取消垃圾标记']);
    }

    /**
     * 删除评论到回收站
     * @param int $id 评论ID
     * @return Response
     */
    public function trash(Request $request, $id)
    {
        if (!current_user_can('moderate_comments')) {
            return get_403_json_response();
        }
        
        Comment::trashComment($id);
        return $this->json(['success' => true, 'message' => '评论已移到回收站']);
    }

    /**
     * 批准评论
     * @param int $id 评论ID
     * @return Response
     */
    public function approve(Request $request, $id)
    {
        if (!current_user_can('moderate_comments')) {
            return get_403_json_response();
        }
        
        Comment::updateStatus($id, '1');
        return $this->json(['success' => true, 'message' => '评论已批准']);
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
     * 前台评论提交 API
     * @param Request $request
     * @return Response
     */
    public function submitComment(Request $request)
    {
        try {
            // 获取请求数据
            $contentType = $request->header('content-type', '');
            
            if (strpos($contentType, 'application/json') !== false) {
                $data = $request->post();
            } else {
                // 处理表单数据
                $data = [
                    'post_id' => $request->post('post_id'),
                    'author' => $request->post('author'),
                    'email' => $request->post('email'),
                    'url' => $request->post('url'),
                    'content' => $request->post('content')
                ];
            }
            
            // 添加客户端IP
            $data['ip'] = $request->getRemoteIp();
            
            // 调用模型方法添加评论
            $result = Comment::addComment($data);
            
            return $this->json($result);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => '服务器错误: ' . $e->getMessage()
            ], 500);
        }
    }
}
