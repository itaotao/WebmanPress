<?php

// 加载 WebmanPress 公共函数库
require_once __DIR__ . '/../app/functions.php';

require_once __DIR__ . '/../vendor/workerman/webman-framework/src/support/bootstrap.php';

return [
    support\bootstrap\Session::class,
];