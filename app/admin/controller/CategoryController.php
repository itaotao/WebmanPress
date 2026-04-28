<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Category;

class CategoryController
{
    /**
     * 分类列表
     * @return Response
     */
    public function index(Request $request)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_response();
        }
        
        $categories = Category::getCategories();
        return $this->view('categories', ['categories' => $categories]);
    }

    /**
     * 添加分类
     * @return Response
     */
    public function create(Request $request)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_response();
        }
        
        if ($request->isPost()) {
            $data = [
                'name' => $request->post('name'),
                'slug' => $request->post('slug'),
                'description' => $request->post('description'),
                'parent' => intval($request->post('parent', 0))
            ];

            $categoryId = Category::createCategory($data);
            if ($categoryId) {
                return $this->redirect('/admin/categories');
            }
        }

        $categories = Category::getCategories();
        return $this->view('category-new', ['categories' => $categories]);
    }

    /**
     * 编辑分类
     * @param int $id 分类ID
     * @return Response
     */
    public function edit(Request $request, $id)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_response();
        }
        
        $category = Category::getCategory($id);
        if (!$category) {
            return $this->redirect('/admin/categories');
        }

        if ($request->isPost()) {
            $data = [
                'name' => $request->post('name'),
                'slug' => $request->post('slug'),
                'description' => $request->post('description'),
                'parent' => intval($request->post('parent', 0))
            ];

            Category::updateCategory($id, $data);
            return $this->redirect('/admin/categories');
        }

        $categories = Category::getCategories();
        return $this->view('category-edit', ['category' => $category, 'categories' => $categories]);
    }

    /**
     * 删除分类
     * @param int $categoryId 分类ID
     * @return Response
     */
    public function delete(Request $request, $categoryId)
    {
        if (!current_user_can('manage_categories')) {
            return get_403_response();
        }
        
        Category::deleteCategory($categoryId);
        return $this->redirect('/admin/categories');
    }

    /**
     * 获取分类列表API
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

        $categories = Category::getCategoriesWithCount($page, $limit, $search, $sort, $order);
        $total = Category::getCategoryCount($search);

        $rows = [];
        foreach ($categories as $category) {
            $rows[] = [
                'term_id' => $category['term_id'],
                'name' => $category['name'],
                'slug' => $category['slug'],
                'description' => $category['description'],
                'count' => $category['count'],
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
