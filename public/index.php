<?php

use Workerman\Worker;
use Webman\App;
use Webman\Config;

require_once __DIR__ . '/../vendor/autoload.php';

// 加载配置
Config::load(__DIR__ . '/../config');

// 加载环境变量
if (file_exists(__DIR__ . '/../.env')) {
    $env = parse_ini_file(__DIR__ . '/../.env');
    foreach ($env as $key => $value) {
        putenv("$key=$value");
    }
}

// 定义常量
define('BASE_PATH', realpath(__DIR__ . '/..'));
define('WEBMAN_PRESS', true);

// 初始化插件系统
if (file_exists(__DIR__ . '/../app/common/lib/PluginManager.php')) {
    require_once __DIR__ . '/../app/common/lib/PluginManager.php';
    try {
        \app\common\PluginManager::init();
    } catch (\Exception $e) {
        error_log('Plugin system initialization failed: ' . $e->getMessage());
    }
}

// 启动应用
if (!defined('GLOBAL_START')) {
    Worker::runAll();
}
