<?php

namespace app\common;

class Hook
{
    /**
     * 存储所有钩子
     * @var array
     */
    protected static $hooks = [];
    
    /**
     * 存储插件的钩子注册函数
     * @var array
     */
    protected static $pluginInitializers = [];
    
    /**
     * 当前正在加载的插件
     * @var string|null
     */
    protected static $currentPlugin = null;
    
    /**
     * 存储已执行的钩子计数
     * @var array
     */
    protected static $didActions = [];
    
    /**
     * 清除所有钩子和插件初始化器
     */
    public static function clearAll()
    {
        self::$hooks = [];
    }
    
    /**
     * 设置当前正在加载的插件
     * @param string|null $pluginName
     */
    public static function setCurrentPlugin($pluginName)
    {
        self::$currentPlugin = $pluginName;
    }
    
    /**
     * 注册插件的初始化函数
     * @param string $pluginName
     * @param callable $initializer
     */
    public static function registerPluginInitializer($pluginName, $initializer)
    {
        self::$pluginInitializers[$pluginName] = $initializer;
    }
    
    /**
     * 重新加载所有插件的钩子
     */
    public static function reloadPluginHooks()
    {
        self::$hooks = [];
        foreach (self::$pluginInitializers as $pluginName => $initializer) {
            call_user_func($initializer);
        }
    }
    
    /**
     * 添加动作钩子
     * @param string $tag 钩子名称
     * @param callable $function 回调函数
     * @param int $priority 优先级，数字越小优先级越高
     * @param int $acceptedArgs 接受的参数数量
     */
    public static function addAction($tag, $function, $priority = 10, $acceptedArgs = 1) {
        if (!isset(self::$hooks['actions'][$tag])) {
            self::$hooks['actions'][$tag] = [];
        }
        
        if (!isset(self::$hooks['actions'][$tag][$priority])) {
            self::$hooks['actions'][$tag][$priority] = [];
        }
        
        // 防止重复添加钩子 - 对于匿名函数，我们限制同一个优先级下的数量
        $isAnonymous = $function instanceof \Closure;
        if ($isAnonymous) {
            // 对于匿名函数，我们只允许同一个标签和优先级下有一个（为了防止菜单重复）
            // 但对于 admin_menu 这样的钩子，我们允许多个不同的插件添加
            // 所以这里我们不做严格限制，而是在插件层面做控制
        } else {
            // 对于命名函数，检查是否已存在
            foreach (self::$hooks['actions'][$tag][$priority] as $existingFunction) {
                if ($existingFunction['function'] === $function) {
                    return;
                }
            }
        }
        
        self::$hooks['actions'][$tag][$priority][] = [
            'function' => $function,
            'accepted_args' => $acceptedArgs
        ];
    }
    
    /**
     * 执行动作钩子
     * @param string $tag 钩子名称
     * @param mixed ...$args 传递给回调函数的参数
     */
    public static function doAction($tag, ...$args)
    {
        if (!isset(self::$didActions[$tag])) {
            self::$didActions[$tag] = 0;
        }
        self::$didActions[$tag]++;
        
        if (isset(self::$hooks['actions'][$tag])) {
            ksort(self::$hooks['actions'][$tag]);
            foreach (self::$hooks['actions'][$tag] as $priority => $functions) {
                foreach ($functions as $functionInfo) {
                    $argsToPass = array_slice($args, 0, $functionInfo['accepted_args']);
                    call_user_func_array($functionInfo['function'], $argsToPass);
                }
            }
        }
    }
    
    /**
     * 移除动作钩子
     * @param string $tag 钩子名称
     * @param callable|false $function 回调函数，false表示移除所有
     * @param int $priority 优先级
     * @return bool
     */
    public static function removeAction($tag, $function = false, $priority = 10)
    {
        if (!isset(self::$hooks['actions'][$tag][$priority])) {
            return false;
        }
        
        if ($function === false) {
            unset(self::$hooks['actions'][$tag][$priority]);
            return true;
        }
        
        foreach (self::$hooks['actions'][$tag][$priority] as $index => $functionInfo) {
            if ($functionInfo['function'] === $function) {
                unset(self::$hooks['actions'][$tag][$priority][$index]);
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * 移除所有动作钩子
     * @param string $tag 钩子名称，空表示移除所有
     * @param int|false $priority 优先级，false表示移除所有优先级
     * @return bool
     */
    public static function removeAllActions($tag = '', $priority = false)
    {
        if (empty($tag)) {
            self::$hooks['actions'] = [];
            return true;
        }
        
        if (!isset(self::$hooks['actions'][$tag])) {
            return false;
        }
        
        if ($priority === false) {
            unset(self::$hooks['actions'][$tag]);
        } else {
            unset(self::$hooks['actions'][$tag][$priority]);
        }
        
        return true;
    }
    
    /**
     * 检查动作钩子是否已注册
     * @param string $tag 钩子名称
     * @param callable|false $function 回调函数，false表示只检查是否有钩子
     * @return bool|string
     */
    public static function hasAction($tag, $function = false)
    {
        if (!isset(self::$hooks['actions'][$tag])) {
            return false;
        }
        
        if ($function === false) {
            return true;
        }
        
        foreach (self::$hooks['actions'][$tag] as $priority => $functions) {
            foreach ($functions as $functionInfo) {
                if ($functionInfo['function'] === $function) {
                    return (string)$priority;
                }
            }
        }
        
        return false;
    }
    
    /**
     * 获取动作钩子执行次数
     * @param string $tag 钩子名称
     * @return int
     */
    public static function didAction($tag)
    {
        return isset(self::$didActions[$tag]) ? self::$didActions[$tag] : 0;
    }
    
    /**
     * 添加过滤器钩子
     * @param string $tag 钩子名称
     * @param callable $function 回调函数
     * @param int $priority 优先级，数字越小优先级越高
     * @param int $acceptedArgs 接受的参数数量
     */
    public static function addFilter($tag, $function, $priority = 10, $acceptedArgs = 1)
    {
        if (!isset(self::$hooks['filters'][$tag])) {
            self::$hooks['filters'][$tag] = [];
        }
        
        if (!isset(self::$hooks['filters'][$tag][$priority])) {
            self::$hooks['filters'][$tag][$priority] = [];
        }
        
        // 防止重复添加钩子
        foreach (self::$hooks['filters'][$tag][$priority] as $existingFunction) {
            if ($existingFunction['function'] === $function) {
                return;
            }
        }
        
        self::$hooks['filters'][$tag][$priority][] = [
            'function' => $function,
            'accepted_args' => $acceptedArgs
        ];
    }
    
    /**
     * 应用过滤器钩子
     * @param string $tag 钩子名称
     * @param mixed $value 要过滤的值
     * @param mixed ...$args 传递给回调函数的额外参数
     * @return mixed 过滤后的值
     */
    public static function applyFilters($tag, $value, ...$args)
    {
        if (!isset(self::$didActions[$tag])) {
            self::$didActions[$tag] = 0;
        }
        self::$didActions[$tag]++;
        
        if (isset(self::$hooks['filters'][$tag])) {
            ksort(self::$hooks['filters'][$tag]);
            foreach (self::$hooks['filters'][$tag] as $priority => $functions) {
                foreach ($functions as $functionInfo) {
                    $argsToPass = array_merge([$value], array_slice($args, 0, $functionInfo['accepted_args'] - 1));
                    $value = call_user_func_array($functionInfo['function'], $argsToPass);
                }
            }
        }
        return $value;
    }
    
    /**
     * 移除过滤器钩子
     * @param string $tag 钩子名称
     * @param callable|false $function 回调函数，false表示移除所有
     * @param int $priority 优先级
     * @return bool
     */
    public static function removeFilter($tag, $function = false, $priority = 10)
    {
        if (!isset(self::$hooks['filters'][$tag][$priority])) {
            return false;
        }
        
        if ($function === false) {
            unset(self::$hooks['filters'][$tag][$priority]);
            return true;
        }
        
        foreach (self::$hooks['filters'][$tag][$priority] as $index => $functionInfo) {
            if ($functionInfo['function'] === $function) {
                unset(self::$hooks['filters'][$tag][$priority][$index]);
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * 移除所有过滤器钩子
     * @param string $tag 钩子名称，空表示移除所有
     * @param int|false $priority 优先级，false表示移除所有优先级
     * @return bool
     */
    public static function removeAllFilters($tag = '', $priority = false)
    {
        if (empty($tag)) {
            self::$hooks['filters'] = [];
            return true;
        }
        
        if (!isset(self::$hooks['filters'][$tag])) {
            return false;
        }
        
        if ($priority === false) {
            unset(self::$hooks['filters'][$tag]);
        } else {
            unset(self::$hooks['filters'][$tag][$priority]);
        }
        
        return true;
    }
    
    /**
     * 检查过滤器钩子是否已注册
     * @param string $tag 钩子名称
     * @param callable|false $function 回调函数，false表示只检查是否有钩子
     * @return bool|string
     */
    public static function hasFilter($tag, $function = false)
    {
        if (!isset(self::$hooks['filters'][$tag])) {
            return false;
        }
        
        if ($function === false) {
            return true;
        }
        
        foreach (self::$hooks['filters'][$tag] as $priority => $functions) {
            foreach ($functions as $functionInfo) {
                if ($functionInfo['function'] === $function) {
                    return (string)$priority;
                }
            }
        }
        
        return false;
    }
    
    /**
     * 别名方法：add_action
     */
    public static function add_action($tag, $function, $priority = 10, $acceptedArgs = 1)
    {
        return self::addAction($tag, $function, $priority, $acceptedArgs);
    }
    
    /**
     * 别名方法：do_action
     */
    public static function do_action($tag, ...$args)
    {
        return self::doAction($tag, ...$args);
    }
    
    /**
     * 别名方法：add_filter
     */
    public static function add_filter($tag, $function, $priority = 10, $acceptedArgs = 1)
    {
        return self::addFilter($tag, $function, $priority, $acceptedArgs);
    }
    
    /**
     * 别名方法：apply_filters
     */
    public static function apply_filters($tag, $value, ...$args)
    {
        return self::applyFilters($tag, $value, ...$args);
    }
    
    /**
     * 别名方法：remove_action
     */
    public static function remove_action($tag, $function = false, $priority = 10)
    {
        return self::removeAction($tag, $function, $priority);
    }
    
    /**
     * 别名方法：remove_filter
     */
    public static function remove_filter($tag, $function = false, $priority = 10)
    {
        return self::removeFilter($tag, $function, $priority);
    }
    
    /**
     * 别名方法：has_action
     */
    public static function has_action($tag, $function = false)
    {
        return self::hasAction($tag, $function);
    }
    
    /**
     * 别名方法：has_filter
     */
    public static function has_filter($tag, $function = false)
    {
        return self::hasFilter($tag, $function);
    }
    
    /**
     * 别名方法：did_action
     */
    public static function did_action($tag)
    {
        return self::didAction($tag);
    }
    
    /**
     * 别名方法：remove_all_actions
     */
    public static function remove_all_actions($tag = '', $priority = false)
    {
        return self::removeAllActions($tag, $priority);
    }
    
    /**
     * 别名方法：remove_all_filters
     */
    public static function remove_all_filters($tag = '', $priority = false)
    {
        return self::removeAllFilters($tag, $priority);
    }
}
