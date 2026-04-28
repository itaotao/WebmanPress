<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Tag;

class TagController
{
    /**
     * 标签列表
     * @return Response
     */
    public function index(Request $request)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_response();
        }
        
        $tags = Tag::getTags();
        return $this->view('tags', ['tags' => $tags]);
    }

    /**
     * 添加标签
     * @return Response
     */
    public function create(Request $request)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_response();
        }
        
        $error = '';
        
        if ($request->isPost()) {
            $data = [
                'name' => $request->post('name'),
                'slug' => $request->post('slug'),
                'description' => $request->post('description')
            ];

            $tagId = Tag::createTag($data);
            if ($tagId) {
                return $this->redirect('/admin/tags');
            } else {
                $error = is_array($tagId) ? ('创建失败: ' . $tagId['error']) : '标签名称已存在，请使用其他名称';
            }
        }

        return $this->view('tag-new', ['error' => $error]);
    }

    /**
     * 编辑标签
     * @param int $id 标签ID
     * @return Response
     */
    public function edit(Request $request, $id)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_response();
        }
        
        $tag = Tag::getTag($id);
        if (!$tag) {
            return $this->redirect('/admin/tags');
        }

        $error = '';

        if ($request->isPost()) {
            $data = [
                'name' => $request->post('name'),
                'slug' => $request->post('slug'),
                'description' => $request->post('description')
            ];

            $success = Tag::updateTag($id, $data);
            if ($success) {
                return $this->redirect('/admin/tags');
            } else {
                $error = '标签名称已存在，请使用其他名称';
            }
        }

        return $this->view('tag-edit', ['tag' => $tag, 'error' => $error]);
    }

    /**
     * 删除标签
     * @param int $tagId 标签ID
     * @return Response
     */
    public function delete(Request $request, $tagId)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_response();
        }
        
        Tag::deleteTag($tagId);
        return $this->redirect('/admin/tags');
    }

    /**
     * 获取标签列表API
     * @return Response
     */
    public function apiIndex(Request $request)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_json_response();
        }
        
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);
        $search = $request->get('search', '');
        $sort = $request->get('sort', 'term_id');
        $order = $request->get('order', 'asc');

        $tags = Tag::getTagsWithCount($page, $limit, $search, $sort, $order);
        $total = Tag::getTagCount($search);

        $rows = [];
        foreach ($tags as $tag) {
            $rows[] = [
                'term_id' => $tag['term_id'],
                'name' => $tag['name'],
                'slug' => $tag['slug'],
                'description' => $tag['description'],
                'count' => $tag['count'],
                'actions' => ''
            ];
        }

        return $this->json([
            'total' => $total,
            'rows' => $rows
        ]);
    }

    /**
     * 获取单个标签API
     * @return Response
     */
    public function apiGet(Request $request)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_json_response();
        }
        
        $id = intval($request->get('id', 0));
        if ($id <= 0) {
            return $this->json(['success' => false, 'message' => '参数错误']);
        }

        $tag = Tag::getTagWithActualCount($id);
        if (!$tag) {
            return $this->json(['success' => false, 'message' => '标签不存在']);
        }

        return $this->json([
            'success' => true,
            'data' => $tag
        ]);
    }

    /**
     * 更新标签API
     * @return Response
     */
    public function apiUpdate(Request $request)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_json_response();
        }
        
        if (!$request->isPost()) {
            return $this->json(['success' => false, 'message' => '请求方法错误']);
        }

        $id = intval($request->post('id', 0));
        $name = trim($request->post('name', ''));
        $slug = trim($request->post('slug', ''));
        $description = trim($request->post('description', ''));

        if ($id <= 0 || empty($name)) {
            return $this->json(['success' => false, 'message' => '参数错误']);
        }

        // 检查标签名称是否已存在（排除当前标签）
        if (Tag::tagNameExists($name, $id)) {
            return $this->json(['success' => false, 'message' => '标签名称已存在，请使用其他名称']);
        }

        $result = Tag::updateTag($id, [
            'name' => $name,
            'slug' => $slug,
            'description' => $description
        ]);

        if ($result) {
            return $this->json(['success' => true, 'message' => '保存成功']);
        } else {
            return $this->json(['success' => false, 'message' => '保存失败']);
        }
    }

    /**
     * 删除标签API
     * @return Response
     */
    public function apiDelete(Request $request)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_json_response();
        }
        
        if (!$request->isPost()) {
            return $this->json(['success' => false, 'message' => '请求方法错误']);
        }

        $id = intval($request->post('id', 0));
        if ($id <= 0) {
            return $this->json(['success' => false, 'message' => '参数错误']);
        }

        $result = Tag::deleteTag($id);

        if ($result) {
            return $this->json(['success' => true, 'message' => '删除成功']);
        } else {
            return $this->json(['success' => false, 'message' => '删除失败']);
        }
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
