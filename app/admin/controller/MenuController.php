<?php

namespace app\admin\controller;

use support\Request;
use support\Response;
use app\common\model\Menu;

class MenuController
{
    public function index(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_response();
        }
        
        $menus = Menu::getMenus();

        ob_start();
        include __DIR__ . '/../view/menus.php';
        $content = ob_get_clean();

        return new Response(200, [], $content);
    }

    public function getMenus(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_json_response();
        }
        
        $menus = Menu::getMenus();
        return new Response(200, ['Content-Type' => 'application/json'], json_encode([
            'success' => true,
            'data' => $menus
        ]));
    }

    public function saveMenu(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_json_response();
        }
        
        $menuName = $request->post('menu_name');
        $menuItems = $request->post('menu_items');

        if (!$menuName) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '菜单名称不能为空'
            ]));
        }

        $result = Menu::saveMenu($menuName, $menuItems);
        if ($result) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => true,
                'message' => '菜单保存成功'
            ]));
        } else {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '菜单保存失败'
            ]));
        }
    }

    public function deleteMenu(Request $request)
    {
        if (!current_user_can('edit_theme_options')) {
            return get_403_json_response();
        }
        
        $menuName = $request->post('menu_name');

        if (!$menuName) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '菜单名称不能为空'
            ]));
        }

        $result = Menu::deleteMenu($menuName);
        if ($result) {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => true,
                'message' => '菜单删除成功'
            ]));
        } else {
            return new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'success' => false,
                'message' => '菜单删除失败'
            ]));
        }
    }
}
