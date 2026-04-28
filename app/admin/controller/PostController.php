<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Post;

class PostController
{
    /**
     * 文章列表页面
     * @return Response
     */
    public function index(Request $request)
    {
        if (!current_user_can('edit_posts')) {
            return get_403_response();
        }
        
        return $this->view('posts');
    }

    /**
     * 获取文章列表API
     * @return Response
     */
    public function apiIndex(Request $request)
    {
        if (!current_user_can('edit_posts')) {
            return get_403_json_response();
        }
        
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);
        $search = $request->get('search', '');
        $sort = $request->get('sort', 'ID');
        $order = $request->get('order', 'desc');

        $where = ['post_type' => 'post'];

        if ($search) {
            $where['post_title'] = ['like', '%' . $search . '%'];
        }

        $posts = Post::getPosts($where, $page, $limit, $sort, $order);
        $total = Post::getPostCount($where);

        // 处理返回数据，确保作者姓名正确显示
        $rows = [];
        foreach ($posts as $post) {
            $rows[] = [
                'ID' => $post->id,
                'post_title' => $post->post_title,
                'post_author' => $post->author ? $post->author->display_name ?: $post->author->user_login : '未知作者',
                'post_date' => $post->post_date,
                'post_status' => $post->post_status,
                'actions' => ''
            ];
        }

        return $this->json([
            'total' => $total,
            'rows' => $rows
        ]);
    }

    /**
     * 删除文章API
     * @return Response
     */
    public function apiDelete(Request $request)
    {
        if (!current_user_can('delete_posts')) {
            return get_403_json_response();
        }
        
        $id = $request->post('id');
        
        if (!$id) {
            return $this->json(['success' => false, 'message' => '文章ID不能为空']);
        }
        
        Post::deletePost($id);
        return $this->json(['success' => true, 'message' => '删除成功']);
    }

    /**
     * 添加文章
     * @return Response
     */
    public function create(Request $request)
    {
        if (!current_user_can('edit_posts')) {
            return get_403_response();
        }
        
        if ($request->isPost()) {
            $category = $request->post('category', []);
            $tag = $request->post('tag', []);

            if (!is_array($category)) {
                $category = $category ? [$category] : [];
            }
            if (!is_array($tag)) {
                $tag = $tag ? [$tag] : [];
            }

            $data = [
                'post_title' => $request->post('post_title'),
                'post_content' => $request->post('post_content'),
                'post_excerpt' => $request->post('post_excerpt'),
                'post_status' => $request->post('post_status', 'publish'),
                'post_type' => 'post',
                'post_author' => $request->session()->get('user_id', 1),
                'post_date' => date('Y-m-d H:i:s'),
                'post_modified' => date('Y-m-d H:i:s'),
                'category' => $category,
                'tag' => $tag
            ];

            $postId = Post::createPost($data);
            if ($postId) {
                return $this->redirect('/admin/posts');
            }
        }

        return $this->view('post-new');
    }

    /**
     * 编辑文章
     * @param int $postId 文章ID
     * @return Response
     */
    public function edit(Request $request, $postId)
    {
        if (!current_user_can('edit_posts')) {
            return get_403_response();
        }
        
        $post = Post::getPost($postId);
        if (!$post) {
            return $this->redirect('/admin/posts');
        }

        if ($request->isPost()) {
            $data = [
                'post_title' => $request->post('post_title'),
                'post_content' => $request->post('post_content'),
                'post_excerpt' => $request->post('post_excerpt'),
                'post_modified' => date('Y-m-d H:i:s')
            ];

            Post::updatePost($postId, $data);
            return $this->redirect('/admin/posts');
        }

        return $this->view('post-edit', ['post' => $post]);
    }

    /**
     * 删除文章
     * @param int $postId 文章ID
     * @return Response
     */
    public function delete(Request $request, $postId)
    {
        if (!current_user_can('delete_posts')) {
            return get_403_response();
        }
        
        Post::deletePost($postId);
        return $this->redirect('/admin/posts');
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