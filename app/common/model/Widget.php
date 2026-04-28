<?php

namespace app\common\model;

use support\Model;
use app\common\model\Option;

class Widget extends Model
{
    protected $table = 'options';
    protected $primaryKey = 'option_id';

    protected $fillable = [
        'option_id',
        'option_name',
        'option_value',
        'autoload'
    ];

    public static function getWidgets()
    {
        $widgetsJson = Option::get('sidebar_widgets', '{}');
        $widgets = json_decode($widgetsJson, true) ?: [];
        return $widgets;
    }

    public static function saveWidget($widgetType, $widgetTitle, $widgetPosition, $widgetOptions = [])
    {
        $widgets = self::getWidgets();

        if (!isset($widgets[$widgetPosition])) {
            $widgets[$widgetPosition] = [];
        }

        $widgets[$widgetPosition][] = [
            'type' => $widgetType,
            'title' => $widgetTitle,
            'options' => $widgetOptions,
            'id' => uniqid('widget_'),
            'created_at' => time()
        ];

        Option::set('sidebar_widgets', json_encode($widgets));
        return true;
    }

    public static function deleteWidget($position, $index)
    {
        $widgets = self::getWidgets();

        if (isset($widgets[$position]) && isset($widgets[$position][$index])) {
            array_splice($widgets[$position], $index, 1);
            Option::set('sidebar_widgets', json_encode($widgets));
            return true;
        }

        return false;
    }

    public static function getWidgetDefinitions()
    {
        return [
            [
                'widget_slug' => 'text',
                'widget_name' => '文本',
                'widget_description' => '显示任意文本或HTML内容',
                'widget_icon' => 'bi-fonts',
                'default_title' => '文本',
                'options_schema' => json_encode([
                    'content' => [
                        'type' => 'textarea',
                        'label' => '内容',
                        'default' => ''
                    ]
                ])
            ],
            [
                'widget_slug' => 'recent_posts',
                'widget_name' => '最新文章',
                'widget_description' => '显示最新发布的文章列表',
                'widget_icon' => 'bi-file-text',
                'default_title' => '最新文章',
                'options_schema' => json_encode([
                    'count' => [
                        'type' => 'number',
                        'label' => '显示数量',
                        'default' => 5,
                        'min' => 1,
                        'max' => 20
                    ]
                ])
            ],
            [
                'widget_slug' => 'categories',
                'widget_name' => '分类目录',
                'widget_description' => '显示所有文章分类',
                'widget_icon' => 'bi-folder',
                'default_title' => '分类目录',
                'options_schema' => json_encode([])
            ],
            [
                'widget_slug' => 'tag_cloud',
                'widget_name' => '标签云',
                'widget_description' => '以云形式展示标签，大小按热度变化',
                'widget_icon' => 'bi-tags',
                'default_title' => '标签云',
                'options_schema' => json_encode([])
            ],
            [
                'widget_slug' => 'search',
                'widget_name' => '搜索框',
                'widget_description' => '提供站点搜索功能',
                'widget_icon' => 'bi-search',
                'default_title' => '搜索',
                'options_schema' => json_encode([])
            ],
            [
                'widget_slug' => 'calendar',
                'widget_name' => '日历',
                'widget_description' => '显示日历，标记有文章的日期',
                'widget_icon' => 'bi-calendar',
                'default_title' => '日历',
                'options_schema' => json_encode([])
            ],
            [
                'widget_slug' => 'pages',
                'widget_name' => '页面链接',
                'widget_description' => '显示所有页面链接',
                'widget_icon' => 'bi-file-earmark',
                'default_title' => '页面',
                'options_schema' => json_encode([])
            ],
            [
                'widget_slug' => 'recent_comments',
                'widget_name' => '最新评论',
                'widget_description' => '显示最近的评论',
                'widget_icon' => 'bi-chat-text',
                'default_title' => '最新评论',
                'options_schema' => json_encode([
                    'count' => [
                        'type' => 'number',
                        'label' => '显示数量',
                        'default' => 5,
                        'min' => 1,
                        'max' => 20
                    ]
                ])
            ],
            [
                'widget_slug' => 'archives',
                'widget_name' => '文章归档',
                'widget_description' => '按月或按年归档文章',
                'widget_icon' => 'bi-archive',
                'default_title' => '归档',
                'options_schema' => json_encode([])
            ],
            [
                'widget_slug' => 'custom_menu',
                'widget_name' => '自定义菜单',
                'widget_description' => '显示指定的导航菜单',
                'widget_icon' => 'bi-list',
                'default_title' => '菜单',
                'options_schema' => json_encode([
                    'menu_name' => [
                        'type' => 'select',
                        'label' => '选择菜单',
                        'default' => '',
                        'description' => '选择要显示的菜单'
                    ]
                ])
            ],
            [
                'widget_slug' => 'rss',
                'widget_name' => 'RSS订阅',
                'widget_description' => '显示RSS订阅链接',
                'widget_icon' => 'bi-rss',
                'default_title' => 'RSS订阅',
                'options_schema' => json_encode([])
            ],
            [
                'widget_slug' => 'meta',
                'widget_name' => '功能链接',
                'widget_description' => '管理后台、写文章等快捷链接',
                'widget_icon' => 'bi-info-circle',
                'default_title' => '功能链接',
                'options_schema' => json_encode([])
            ]
        ];
    }

    public static function updateWidget($position, $index, $data)
    {
        $widgets = self::getWidgets();

        if (isset($widgets[$position]) && isset($widgets[$position][$index])) {
            $widgets[$position][$index] = array_merge($widgets[$position][$index], $data);
            Option::set('sidebar_widgets', json_encode($widgets));
            return true;
        }

        return false;
    }

    public static function reorderWidgets($position, $newOrder)
    {
        $widgets = self::getWidgets();

        if (isset($widgets[$position])) {
            $reordered = [];
            foreach ($newOrder as $index) {
                if (isset($widgets[$position][$index])) {
                    $reordered[] = $widgets[$position][$index];
                }
            }
            $widgets[$position] = $reordered;
            Option::set('sidebar_widgets', json_encode($widgets));
            return true;
        }

        return false;
    }

    public static function getWidget($position, $index)
    {
        $widgets = self::getWidgets();
        return $widgets[$position][$index] ?? null;
    }
}
