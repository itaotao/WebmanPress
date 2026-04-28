<?php

return [
    'listen' => 'http://0.0.0.0:8789',
    'transport' => 'tcp',
    'context' => [],
    'name' => 'WebmanPress',
    'count' => 4,
    'user' => '',
    'group' => '',
    'reloadable' => [],
    'reload_excluded' => [],
    'pid_file' => runtime_path() . '/webman.pid',
    'log_file' => runtime_path() . '/logs/webman.log',
    'stdout_file' => runtime_path() . '/logs/stdout.log',
];
