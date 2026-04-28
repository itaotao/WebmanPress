<?php
/**
 * 主题公共函数库
 * 提供主题开发常用的辅助函数
 */

if (!function_exists('wp_title')) {
    /**
     * 获取或显示页面标题
     */
    function wp_title($sep = '|', $echo = true, $seplocation = 'right')
    {
        $title = '';
        
        if (isset($_GET['post_id'])) {
            $post = \app\common\lib\Theme::getPost($_GET['post_id']);
            if ($post) {
                $title = $post->post_title;
            }
        } elseif (isset($_GET['page_id'])) {
            $page = \app\common\lib\Theme::getPage($_GET['page_id']);
            if ($page) {
                $title = $page->post_title;
            }
        } else {
            $title = \app\common\lib\Theme::getSiteTitle();
        }
        
        $siteTitle = \app\common\lib\Theme::getSiteTitle();
        
        if ($seplocation === 'right') {
            $fullTitle = $title . ' ' . $sep . ' ' . $siteTitle;
        } else {
            $fullTitle = $siteTitle . ' ' . $sep . ' ' . $title;
        }
        
        if ($echo) {
            echo esc_html($fullTitle);
        } else {
            return $fullTitle;
        }
    }
}

if (!function_exists('wp_head')) {
    /**
     * 在<head>标签中执行钩子
     */
    function wp_head()
    {
        \app\common\Hook::do_action('wp_head');
    }
}

if (!function_exists('wp_footer')) {
    /**
     * 在</body>标签前执行钩子
     */
    function wp_footer()
    {
        \app\common\Hook::do_action('wp_footer');
    }
}

if (!function_exists('the_content')) {
    /**
     * 显示文章内容
     */
    function the_content($more_link_text = null, $strip_teaser = false)
    {
        global $post;
        
        if (!isset($post) || empty($post->post_content)) {
            if (isset($_GET['post_id'])) {
                $post = \app\common\lib\Theme::getPost($_GET['post_id']);
            } elseif (isset($_GET['page_id'])) {
                $post = \app\common\lib\Theme::getPage($_GET['page_id']);
            }
        }
        
        if ($post) {
            $content = $post->post_content;
            $content = \app\common\Hook::apply_filters('the_content', $content);
            echo do_shortcode($content);
        }
    }
}

if (!function_exists('the_title')) {
    /**
     * 显示文章标题
     */
    function the_title($before = '', $after = '', $echo = true)
    {
        global $post;
        
        if (!isset($post)) {
            if (isset($_GET['post_id'])) {
                $post = \app\common\lib\Theme::getPost($_GET['post_id']);
            } elseif (isset($_GET['page_id'])) {
                $post = \app\common\lib\Theme::getPage($_GET['page_id']);
            }
        }
        
        if ($post) {
            $title = $before . $post->post_title . $after;
            if ($echo) {
                echo esc_html($title);
            } else {
                return $title;
            }
        }
    }
}

if (!function_exists('the_excerpt')) {
    /**
     * 显示文章摘要
     */
    function the_excerpt()
    {
        global $post;
        
        if (!isset($post)) {
            if (isset($_GET['post_id'])) {
                $post = \app\common\lib\Theme::getPost($_GET['post_id']);
            }
        }
        
        if ($post) {
            $excerpt = \app\common\lib\Theme::getPostExcerpt($post);
            $excerpt = \app\common\Hook::apply_filters('the_excerpt', $excerpt);
            echo esc_html($excerpt);
        }
    }
}

if (!function_exists('the_permalink')) {
    /**
     * 显示文章固定链接
     */
    function the_permalink($post = null)
    {
        if ($post === null) {
            global $post;
        }
        
        if (is_numeric($post)) {
            $permalink = \app\common\lib\Theme::getPostUrl($post);
        } elseif (is_object($post) && isset($post->ID)) {
            $permalink = \app\common\lib\Theme::getPostUrl($post->ID);
        } elseif (isset($_GET['post_id'])) {
            $permalink = \app\common\lib\Theme::getPostUrl($_GET['post_id']);
        } else {
            $permalink = '#';
        }
        
        echo esc_url($permalink);
    }
}

if (!function_exists('get_permalink')) {
    /**
     * 获取文章固定链接
     */
    function get_permalink($post = null)
    {
        if ($post === null) {
            global $post;
        }
        
        if (is_numeric($post)) {
            return \app\common\lib\Theme::getPostUrl($post);
        } elseif (is_object($post) && isset($post->ID)) {
            return \app\common\lib\Theme::getPostUrl($post->ID);
        } elseif (isset($_GET['post_id'])) {
            return \app\common\lib\Theme::getPostUrl($_GET['post_id']);
        }
        
        return '#';
    }
}

if (!function_exists('the_time')) {
    /**
     * 显示文章发布时间
     */
    function the_time($format = '')
    {
        global $post;
        
        if (!isset($post)) {
            if (isset($_GET['post_id'])) {
                $post = \app\common\lib\Theme::getPost($_GET['post_id']);
            }
        }
        
        if ($post) {
            if (empty($format)) {
                $format = get_option('date_format', 'Y-m-d');
            }
            echo date($format, strtotime($post->post_date));
        }
    }
}

if (!function_exists('has_post_thumbnail')) {
    /**
     * 检查文章是否有特色图片
     */
    function has_post_thumbnail($post = null)
    {
        if ($post === null) {
            global $post;
        }
        
        if (is_numeric($post)) {
            $thumbnail = \app\common\lib\Theme::getPostThumbnail($post);
        } elseif (is_object($post) && isset($post->ID)) {
            $thumbnail = \app\common\lib\Theme::getPostThumbnail($post->ID);
        } elseif (isset($_GET['post_id'])) {
            $thumbnail = \app\common\lib\Theme::getPostThumbnail($_GET['post_id']);
        } else {
            return false;
        }
        
        return !empty($thumbnail);
    }
}

if (!function_exists('the_post_thumbnail')) {
    /**
     * 显示文章特色图片
     */
    function the_post_thumbnail($size = 'post-thumbnail', $attr = '')
    {
        global $post;
        
        if (!isset($post)) {
            if (isset($_GET['post_id'])) {
                $post = \app\common\lib\Theme::getPost($_GET['post_id']);
            }
        }
        
        if ($post) {
            $thumbnail = \app\common\lib\Theme::getPostThumbnail($post->ID);
            if ($thumbnail) {
                $class = '';
                if (is_array($attr) && isset($attr['class'])) {
                    $class = $attr['class'];
                }
                echo '<img src="' . esc_url($thumbnail) . '" alt="' . esc_attr($post->post_title) . '" class="' . esc_attr($class) . '">';
            }
        }
    }
}

if (!function_exists('bloginfo')) {
    /**
     * 显示站点信息
     */
    function bloginfo($show = '')
    {
        switch ($show) {
            case 'name':
                echo esc_html(\app\common\lib\Theme::getSiteTitle());
                break;
            case 'description':
                echo esc_html(\app\common\lib\Theme::getSiteDescription());
                break;
            case 'url':
            case 'home':
                echo esc_url(\app\common\lib\Theme::getHomeUrl());
                break;
            case 'charset':
                echo 'UTF-8';
                break;
            default:
                echo esc_html(\app\common\lib\Theme::getSiteTitle());
        }
    }
}

if (!function_exists('get_bloginfo')) {
    /**
     * 获取站点信息
     */
    function get_bloginfo($show = '')
    {
        switch ($show) {
            case 'name':
                return \app\common\lib\Theme::getSiteTitle();
            case 'description':
                return \app\common\lib\Theme::getSiteDescription();
            case 'url':
            case 'home':
                return \app\common\lib\Theme::getHomeUrl();
            case 'charset':
                return 'UTF-8';
            default:
                return \app\common\lib\Theme::getSiteTitle();
        }
    }
}

if (!function_exists('esc_url')) {
    /**
     * 转义URL
     */
    function esc_url($url, $protocols = null, $_context = 'display')
    {
        if (empty($url)) {
            return '';
        }
        return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_html')) {
    /**
     * 转义HTML
     */
    function esc_html($text)
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_attr')) {
    /**
     * 转义HTML属性
     */
    function esc_attr($text)
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('getCustomize')) {
    /**
     * 获取主题自定义设置
     */
    function getCustomize($key, $default = null)
    {
        try {
            $optionModel = new \app\common\model\Option();
            $themeName = $optionModel->get('template', 'default');
            
            // 兼容名称映射
            $compatKeys = [
                'post_list_layout' => 'post_layout',
                'post_layout' => 'post_list_layout'
            ];
            
            // 首先尝试从独立的选项中读取 (新格式: theme_{themeName}_{key})
            $optionKey = 'theme_' . $themeName . '_' . $key;
            $value = $optionModel->get($optionKey, null);
            
            // 如果没找到，尝试兼容的键名
            if ($value === null && isset($compatKeys[$key])) {
                $compatKey = 'theme_' . $themeName . '_' . $compatKeys[$key];
                $value = $optionModel->get($compatKey, null);
            }
            
            if ($value !== null) {
                // 对于布尔值，确保返回适当的类型
                if ($key === 'show_author' || $key === 'show_related') {
                    return (int)$value;
                }
                if ($key === 'related_count') {
                    return (int)$value;
                }
                return $value;
            }
            
            // 如果没找到，尝试从旧格式的JSON中读取 (向后兼容)
            $themeData = $optionModel->get('theme_' . $themeName, '{}') ?? '{}';
            $themeOptions = json_decode($themeData, true) ?: [];
            
            // 先尝试原键，再尝试兼容键
            if (isset($themeOptions[$key])) {
                return $themeOptions[$key];
            } elseif (isset($compatKeys[$key]) && isset($themeOptions[$compatKeys[$key]])) {
                return $themeOptions[$compatKeys[$key]];
            }
            
            return $default;
        } catch (\Exception $e) {
            return $default;
        }
    }
}
