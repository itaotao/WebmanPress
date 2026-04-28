<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Page;

class PageController
{
    /**
     * 页面列表
     * @return Response
     */
    public function index(Request $request)
    {
        if (!current_user_can('edit_pages')) {
            return get_403_response();
        }
        
        $pageNum = $request->get('page', 1);
        $perPage = 10;
        $where = ['post_type' => 'page', 'post_status' => 'publish'];

        $pages = Page::getPages($where, $pageNum, $perPage);
        $total = Page::getPageCount($where);
        $totalPages = ceil($total / $perPage);

        return $this->view('pages', [
            'pages' => $pages,
            'total' => $total,
            'page' => $pageNum,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 添加页面
     * @return Response
     */
    public function create(Request $request)
    {
        if (!current_user_can('edit_pages')) {
            return get_403_response();
        }
        
        if ($request->isPost()) {
            $data = [
                'post_title' => $request->post('post_title'),
                'post_content' => $request->post('post_content'),
                'post_excerpt' => $request->post('post_excerpt'),
                'post_status' => $request->post('post_status', 'publish'),
                'post_type' => 'page',
                'post_author' => $request->session()->get('user_id', 1),
                'post_date' => date('Y-m-d H:i:s'),
                'post_modified' => date('Y-m-d H:i:s')
            ];

            $pageId = Page::createPage($data);
            if ($pageId) {
                return $this->redirect('/admin/pages');
            }
        }

        return $this->view('page-new');
    }

    /**
     * 编辑页面
     * @param int $id 页面ID
     * @return Response
     */
    public function edit(Request $request, $id)
    {
        if (!current_user_can('edit_pages')) {
            return get_403_response();
        }
        
        $page = Page::getPage($id);
        if (!$page) {
            return $this->redirect('/admin/pages');
        }

        if ($request->isPost()) {
            $data = [
                'post_title' => $request->post('post_title'),
                'post_content' => $request->post('post_content'),
                'post_excerpt' => $request->post('post_excerpt'),
                'post_status' => $request->post('post_status', 'publish'),
                'post_modified' => date('Y-m-d H:i:s')
            ];

            Page::updatePage($id, $data);
            return $this->redirect('/admin/pages');
        }

        return $this->view('page-edit', ['page' => $page]);
    }

    /**
     * 删除页面
     * @param int $id 页面ID
     * @return Response
     */
    public function delete(Request $request, $id)
    {
        if (!current_user_can('edit_pages')) {
            return get_403_response();
        }
        
        Page::deletePage($id);
        return $this->redirect('/admin/pages');
    }

    /**
     * 页面列表 API
     * @param Request $request
     * @return Response
     */
    public function apiIndex(Request $request)
    {
        if (!current_user_can('edit_pages')) {
            return get_403_json_response();
        }
        
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);
        $search = $request->get('search', '');
        $sort = $request->get('sort', 'id');
        $order = $request->get('order', 'asc');

        $pages = Page::getPagesWithPagination($page, $limit, $search, $sort, $order);
        $total = Page::getPageCountWithSearch($search);

        $rows = [];
        foreach ($pages as $pageItem) {
            $rows[] = [
                'id' => $pageItem['id'],
                'post_title' => $pageItem['post_title'],
                'post_author' => $pageItem['post_author'],
                'post_date' => $pageItem['post_date'],
                'post_status' => $pageItem['post_status'],
                'actions' => ''
            ];
        }

        return $this->json([
            'total' => $total,
            'rows' => $rows
        ]);
    }

    /**
     * 删除页面 API
     * @param Request $request
     * @return Response
     */
    public function apiDelete(Request $request)
    {
        if (!current_user_can('edit_pages')) {
            return get_403_json_response();
        }
        
        $id = $request->post('id');
        if (!$id) {
            return $this->json(['success' => false, 'message' => '缺少ID参数']);
        }

        Page::deletePage($id);
        return $this->json(['success' => true]);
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
