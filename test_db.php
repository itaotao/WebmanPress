<?php

require_once __DIR__ . '/vendor/autoload.php';

echo "Testing direct illuminate/database without webman bootstrap...\n";

use Illuminate\Database\Capsule\Manager as DB;

$db = new DB();

// 添加连接
$db->addConnection([
    'driver' => 'mysql',
    'host' => 'localhost',
    'port' => 3306,
    'database' => 'webmanpress',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => 'wp_',
]);

// 设置为全局实例
$db->setAsGlobal();

// 启动 Eloquent ORM
$db->bootEloquent();

echo "Eloquent booted successfully\n";

echo "\nTesting DB query...\n";
try {
    $result = DB::table('users')->select('ID', 'user_login')->limit(5)->get();
    echo "DB query succeeded!\n";
    var_dump($result);
} catch (\Throwable $e) {
    echo "DB query failed: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}

echo "\nTesting Model...\n";
// 现在测试 Model
require_once __DIR__ . '/vendor/autoload.php';

use app\admin\model\User;

$user = new User();
echo "Model created successfully\n";

try {
    $result = $user->select();
    echo "Model query succeeded!\n";
    var_dump($result);
} catch (\Throwable $e) {
    echo "Model query failed: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}