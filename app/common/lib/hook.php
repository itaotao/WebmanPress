<?php
/**
 * 钩子系统
 * 提供 add_action, do_action, add_filter, apply_filters 等函数
 */

if (!function_exists('add_action')) {
    function add_action($hook, $callback, $priority = 10, $accepted_args = 1)
    {
        return \app\common\Hook::addAction($hook, $callback, $priority, $accepted_args);
    }
}

if (!function_exists('do_action')) {
    function do_action($hook, ...$args)
    {
        return \app\common\Hook::doAction($hook, ...$args);
    }
}

if (!function_exists('add_filter')) {
    function add_filter($hook, $callback, $priority = 10, $accepted_args = 1)
    {
        return \app\common\Hook::addFilter($hook, $callback, $priority, $accepted_args);
    }
}

if (!function_exists('apply_filters')) {
    function apply_filters($hook, $value, ...$args)
    {
        return \app\common\Hook::applyFilters($hook, $value, ...$args);
    }
}

if (!function_exists('has_action')) {
    function has_action($hook, $callback = false)
    {
        return \app\common\Hook::hasAction($hook, $callback);
    }
}

if (!function_exists('has_filter')) {
    function has_filter($hook, $callback = false)
    {
        return \app\common\Hook::hasFilter($hook, $callback);
    }
}

if (!function_exists('remove_action')) {
    function remove_action($hook, $callback = false, $priority = 10)
    {
        return \app\common\Hook::removeAction($hook, $callback, $priority);
    }
}

if (!function_exists('remove_filter')) {
    function remove_filter($hook, $callback = false, $priority = 10)
    {
        return \app\common\Hook::removeFilter($hook, $callback, $priority);
    }
}

if (!function_exists('remove_all_actions')) {
    function remove_all_actions($hook = '', $priority = false)
    {
        return \app\common\Hook::removeAllActions($hook, $priority);
    }
}

if (!function_exists('remove_all_filters')) {
    function remove_all_filters($hook = '', $priority = false)
    {
        return \app\common\Hook::removeAllFilters($hook, $priority);
    }
}

if (!function_exists('did_action')) {
    function did_action($hook)
    {
        return \app\common\Hook::didAction($hook);
    }
}
