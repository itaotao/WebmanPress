<?php

namespace app\common\model;

use support\Model;
use app\common\model\Option;

class Menu extends Model
{
    protected $table = 'options';
    protected $primaryKey = 'option_id';

    public static function getMenus()
    {
        $menusJson = Option::get('wp_menus', '[]');
        return json_decode($menusJson, true) ?: [];
    }

    public static function saveMenu($menuName, $menuItems)
    {
        $menus = self::getMenus();

        $menus[$menuName] = [
            'name' => $menuName,
            'items' => $menuItems ?: [],
            'updated' => time()
        ];

        Option::set('wp_menus', json_encode($menus));
        return true;
    }

    public static function deleteMenu($menuName)
    {
        $menus = self::getMenus();

        if (isset($menus[$menuName])) {
            unset($menus[$menuName]);
            Option::set('wp_menus', json_encode($menus));
            return true;
        }

        return false;
    }

    public static function getMenu($menuName)
    {
        $menus = self::getMenus();
        return $menus[$menuName] ?? null;
    }
}