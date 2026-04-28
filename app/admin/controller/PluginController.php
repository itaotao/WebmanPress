<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Plugin;

class PluginController
{
    /**
     * 插件列表
     * @return Response
     */
    public function index(Request $request)
    {
        if (!current_user_can('activate_plugins')) {
            return get_403_response();
        }
        
        $plugins = Plugin::getPlugins();
        return $this->view('plugins', ['plugins' => $plugins]);
    }

    /**
     * 激活插件
     * @param string $name 插件名称
     * @return Response
     */
    public function activate(Request $request, $name)
    {
        if (!current_user_can('activate_plugins')) {
            return get_403_json_response();
        }
        
        $result = Plugin::activatePlugin($name);
        if ($result['success']) {
            return $this->redirect('/admin/plugins');
        } else {
            return $this->json(['success' => false, 'message' => $result['message']], 400);
        }
    }

    /**
     * 停用插件
     * @param string $name 插件名称
     * @return Response
     */
    public function deactivate(Request $request, $name)
    {
        if (!current_user_can('activate_plugins')) {
            return get_403_json_response();
        }
        
        $result = Plugin::deactivatePlugin($name);
        if ($result['success']) {
            return $this->redirect('/admin/plugins');
        } else {
            return $this->json(['success' => false, 'message' => $result['message']], 400);
        }
    }

    /**
     * 上传插件
     * @return Response
     */
    public function upload(Request $request)
    {
        if (!current_user_can('activate_plugins')) {
            return $request->isPost() ? get_403_json_response() : get_403_response();
        }
        
        if ($request->isPost()) {
            $file = $request->file('plugin');
            if ($file) {
                $result = Plugin::uploadPlugin($file);

                if ($result['success']) {
                    return $this->json(['success' => true]);
                } else {
                    return $this->json(['success' => false, 'message' => $result['message']], 400);
                }
            }
        }

        return $this->view('plugin-upload');
    }

    /**
     * 删除插件
     * @param string $name 插件名称
     * @return Response
     */
    public function delete(Request $request, $name)
    {
        if (!current_user_can('delete_plugins')) {
            return get_403_response();
        }
        
        $result = Plugin::deletePlugin($name);
        if ($result['success']) {
            return $this->redirect('/admin/plugins');
        } else {
            return $this->json(['success' => false, 'message' => $result['message']], 400);
        }
    }

    /**
     * 插件设置
     * @param string $name 插件名称
     * @return Response
     */
    public function settings(Request $request, $name)
    {
        if (!current_user_can('manage_options')) {
            return get_403_response();
        }
        
        $plugin = Plugin::getPlugin($name);
        if (!$plugin) {
            return $this->redirect('/admin/plugins');
        }

        if (isset($plugin['settings_callback']) && is_callable($plugin['settings_callback'])) {
            return call_user_func($plugin['settings_callback'], $request);
        }

        return $this->view('plugin-settings', ['plugin' => $plugin]);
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
