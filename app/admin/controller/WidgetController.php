<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Widget;

class WidgetController
{
    public function index(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_response();
        }
        
        ob_start();
        include app_path() . '/admin/view/widgets.php';
        $content = ob_get_clean();
        return new Response(200, [], $content);
    }

    public function getWidgets(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_json_response();
        }
        
        $widgets = Widget::getWidgets();
        return $this->json([
            'success' => true,
            'data' => $widgets
        ]);
    }

    public function getWidgetDefinitions(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_json_response();
        }
        
        $definitions = Widget::getWidgetDefinitions();
        return $this->json([
            'success' => true,
            'data' => $definitions
        ]);
    }

    public function saveWidget(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_json_response();
        }
        
        $widgetType = $request->post('widget_type');
        $widgetTitle = $request->post('widget_title');
        $widgetPosition = $request->post('widget_position');
        $widgetOptions = $request->post('widget_options', '{}');

        // 解析JSON格式的options
        if (is_string($widgetOptions)) {
            $widgetOptions = json_decode($widgetOptions, true) ?? [];
        }

        if (!$widgetType || !$widgetTitle || !$widgetPosition) {
            return $this->json([
                'success' => false,
                'message' => '缺少必要参数'
            ]);
        }

        $result = Widget::saveWidget($widgetType, $widgetTitle, $widgetPosition, $widgetOptions);
        if ($result) {
            return $this->json([
                'success' => true,
                'message' => '小工具保存成功'
            ]);
        } else {
            return $this->json([
                'success' => false,
                'message' => '小工具保存失败'
            ]);
        }
    }

    public function deleteWidget(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_json_response();
        }
        
        $position = $request->post('position');
        $index = $request->post('index');

        if (!$position || !isset($index)) {
            return $this->json([
                'success' => false,
                'message' => '缺少必要参数'
            ]);
        }

        $result = Widget::deleteWidget($position, $index);
        if ($result) {
            return $this->json([
                'success' => true,
                'message' => '小工具删除成功'
            ]);
        } else {
            return $this->json([
                'success' => false,
                'message' => '小工具删除失败'
            ]);
        }
    }

    public function editWidget(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_json_response();
        }
        
        if ($request->isGet()) {
            return redirect('/admin/widgets');
        }
        
        $position = $request->post('position');
        $index = $request->post('index');
        $widgetTitle = $request->post('widget_title');
        $widgetOptions = $request->post('widget_options', '{}');

        if (!$position || !isset($index) || !$widgetTitle) {
            return $this->json([
                'success' => false,
                'message' => '缺少必要参数'
            ]);
        }

        if (is_string($widgetOptions)) {
            $widgetOptions = json_decode($widgetOptions, true) ?? [];
        }

        $data = [
            'title' => $widgetTitle,
            'options' => $widgetOptions
        ];

        $result = Widget::updateWidget($position, $index, $data);
        if ($result) {
            return $this->json([
                'success' => true,
                'message' => '小工具更新成功'
            ]);
        } else {
            return $this->json([
                'success' => false,
                'message' => '小工具更新失败'
            ]);
        }
    }

    protected function json($data, $code = 200)
    {
        return new Response($code, ['Content-Type' => 'application/json'], json_encode($data));
    }
}
