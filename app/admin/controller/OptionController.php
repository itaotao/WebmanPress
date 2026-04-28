<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Option;

class OptionController
{
    /**
     * 选项设置页面
     * @return Response
     */
    public function index(Request $request)
    {
        if (!current_user_can('manage_options')) {
            return get_403_response();
        }
        
        // 初始化所有选项
        Option::initializeOptions();
        
        $tab = $request->get('tab', 'general');
        $options = Option::getOptions();

        if ($request->isPost()) {
            $data = $request->post();
            Option::updateOptions($data, $tab);
            return $this->redirect('/admin/options/' . $tab);
        }

        return $this->view('options', ['options' => $options, 'tab' => $tab]);
    }

    /**
     * 常规设置
     * @return Response
     */
    public function general(Request $request)
    {
        if (!current_user_can('manage_options')) {
            return get_403_response();
        }
        
        // 初始化所有选项
        Option::initializeOptions();
        
        $options = Option::getGeneralOptions();

        if ($request->isPost()) {
            $data = $request->post();
            // 处理 checkbox - 未勾选的设置为 0
            $checkboxKeys = ['users_can_register'];
            foreach ($checkboxKeys as $key) {
                if (!isset($data[$key])) {
                    $data[$key] = '0';
                }
            }
            Option::updateGeneralOptions($data);
            return $this->redirect('/admin/options/general');
        }

        return $this->view('options-general', ['options' => $options]);
    }

    /**
     * 讨论设置
     * @return Response
     */
    public function discussion(Request $request)
    {
        if (!current_user_can('manage_options')) {
            return get_403_response();
        }
        
        // 初始化所有选项
        Option::initializeOptions();
        
        $options = Option::getDiscussionOptions();

        if ($request->isPost()) {
            $data = $request->post();
            // 处理 checkbox - 未勾选的设置为 0
            $checkboxKeys = [
                'default_pingback_flag',
                'default_ping_status',
                'default_comment_status',
                'require_name_email',
                'comment_registration',
                'close_comments_for_old_posts',
                'thread_comments',
                'page_comments',
                'comments_notify',
                'moderation_notify',
                'comment_moderation',
                'comment_whitelist'
            ];
            foreach ($checkboxKeys as $key) {
                if (!isset($data[$key])) {
                    $data[$key] = '0';
                }
            }
            // 特殊处理 ping 和 comment_status
            if (isset($data['default_ping_status']) && $data['default_ping_status'] === '1') {
                $data['default_ping_status'] = 'open';
            } elseif (!isset($data['default_ping_status'])) {
                $data['default_ping_status'] = 'closed';
            }
            if (isset($data['default_comment_status']) && $data['default_comment_status'] === '1') {
                $data['default_comment_status'] = 'open';
            } elseif (!isset($data['default_comment_status'])) {
                $data['default_comment_status'] = 'closed';
            }
            Option::updateDiscussionOptions($data);
            return $this->redirect('/admin/options/discussion');
        }

        return $this->view('options-discussion', ['options' => $options]);
    }

    /**
     * 媒体设置
     * @return Response
     */
    public function media(Request $request)
    {
        if (!current_user_can('manage_options')) {
            return get_403_response();
        }
        
        // 初始化所有选项
        Option::initializeOptions();
        
        $options = Option::getMediaOptions();
        $allowedFormats = Option::getAllowedFormats();

        if ($request->isPost()) {
            $data = $request->post();
            // 处理 checkbox - 未勾选的设置为 0
            $checkboxKeys = ['uploads_use_yearmonth_folders'];
            foreach ($checkboxKeys as $key) {
                if (!isset($data[$key])) {
                    $data[$key] = '0';
                }
            }
            // 处理允许的文件格式
            $selectedFormats = $request->post('allowed_formats', []);
            $data['allowed_formats'] = json_encode($selectedFormats);
            Option::updateMediaOptions($data);
            return $this->redirect('/admin/options/media');
        }

        return $this->view('options-media', [
            'options' => $options,
            'allowedFormats' => $allowedFormats
        ]);
    }

    /**
     * 固定链接设置
     * @return Response
     */
    public function permalinks(Request $request)
    {
        if (!current_user_can('manage_options')) {
            return get_403_response();
        }
        
        // 初始化所有选项
        Option::initializeOptions();
        
        $options = Option::getPermalinkOptions();

        if ($request->isPost()) {
            $data = $request->post();
            Option::updatePermalinkOptions($data);
            return $this->redirect('/admin/options/permalinks');
        }

        return $this->view('options-permalinks', ['options' => $options]);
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
