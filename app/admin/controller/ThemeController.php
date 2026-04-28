<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Theme;

class ThemeController
{
    /**
     * 主题列表
     * @return Response
     */
    public function index(Request $request)
    {
        if (!current_user_can('switch_themes')) {
            return get_403_response();
        }
        
        $themes = Theme::getThemes();
        $activeTheme = Theme::getActiveTheme();

        return $this->view('themes', ['themes' => $themes, 'activeTheme' => $activeTheme]);
    }

    /**
     * 激活主题
     * @param Request $request
     * @return Response
     */
    public function activate(Request $request)
    {
        if (!current_user_can('switch_themes')) {
            return get_403_json_response();
        }
        
        $path = $request->path();
        $parts = explode('/', $path);
        $themeName = end($parts);
        
        $result = Theme::activateTheme($themeName);
        if ($result['success']) {
            return $this->redirect('/admin/themes');
        } else {
            return $this->json(['success' => false, 'message' => $result['message']], 400);
        }
    }

    /**
     * 预览主题
     * @param Request $request
     * @return Response
     */
    public function preview(Request $request)
    {
        if (!current_user_can('switch_themes')) {
            return get_403_response();
        }
        
        $path = $request->path();
        $parts = explode('/', $path);
        $themeName = end($parts);
        
        $theme = Theme::getTheme($themeName);
        if (!$theme) {
            return $this->redirect('/admin/themes');
        }

        return $this->view('theme-preview', ['theme' => $theme]);
    }

    /**
     * 上传主题
     * @return Response
     */
    public function upload(Request $request)
    {
        if (!current_user_can('edit_themes')) {
            return get_403_json_response();
        }
        
        if ($request->isPost() && $request->hasFile('theme')) {
            $file = $request->file('theme');
            $result = Theme::uploadTheme($file);
            return $this->json($result);
        }

        return $this->json(['success' => false, 'message' => '无效的请求'], 400);
    }

    /**
     * 删除主题
     * @param Request $request
     * @return Response
     */
    public function delete(Request $request)
    {
        if (!current_user_can('edit_themes')) {
            return get_403_response();
        }
        
        $path = $request->path();
        $parts = explode('/', $path);
        $themeName = end($parts);
        
        $result = Theme::deleteTheme($themeName);
        if ($result['success']) {
            return $this->redirect('/admin/themes');
        } else {
            return $this->json(['success' => false, 'message' => $result['message']], 400);
        }
    }

    /**
     * 主题设置
     * @param Request $request
     * @return Response
     */
    public function settings(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_response();
        }
        
        $path = $request->path();
        $parts = explode('/', $path);
        $themeName = end($parts);
        
        $theme = Theme::getTheme($themeName);
        if (!$theme) {
            return $this->redirect('/admin/themes');
        }

        $saved = false;
        
        if ($request->isPost()) {
            // 保存设置
            $options = [
                'site_title' => $request->post('theme_site_title', ''),
                'site_description' => $request->post('theme_site_description', ''),
                'home_layout' => $request->post('theme_home_layout', 'default'),
                'post_layout' => $request->post('theme_post_layout', 'list'),
                'sidebar_position' => $request->post('theme_sidebar_position', 'right'),
                'footer_text' => $request->post('theme_footer_text', ''),
                'copyright' => $request->post('theme_copyright', ''),
                'show_author' => $request->post('theme_show_author', 0),
                'show_related' => $request->post('theme_show_related', 0),
                'related_count' => $request->post('theme_related_count', 6)
            ];
            
            Theme::saveThemeOptions($themeName, $options);
            $saved = true;
        }

        $themeOptions = Theme::getThemeOptions($themeName);

        return $this->view('theme-settings', [
            'themeName' => $themeName,
            'themeTitle' => $theme['title'],
            'themeOptions' => $themeOptions,
            'saved' => $saved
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
        // 设置当前页面和用户变量
        $data['currentPage'] = $view;
        $data['pageTitle'] = '主题 - WebmanPress';
        $data['currentUser'] = [
            'display_name' => session('display_name', '管理员'),
            'user_login' => session('user_login', 'admin')
        ];
        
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
