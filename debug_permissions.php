<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/app/functions.php';

// 启动会话
session_start();

// 模拟用户登录（测试用）
$_SESSION['user_id'] = 1;

echo "=== 调试权限系统 ===\n\n";

// 获取当前用户
$user = wp_get_current_user();
echo "用户信息:\n";
echo "  ID: " . ($user->ID ?? 'null') . "\n";
echo "  用户名: " . ($user->user_login ?? 'null') . "\n";
echo "  角色: " . ($user->role ?? 'null') . "\n\n";

// 从数据库直接查询用户角色
echo "直接查询数据库:\n";
$userModel = new \app\common\model\User();
$dbUser = $userModel->find(1);
echo "  数据库用户: " . ($dbUser ? $dbUser->user_login : 'null') . "\n";

$userMetaModel = new \app\common\model\UserMeta();
$roleMeta = $userMetaModel->where('user_id', 1)
    ->where('meta_key', 'wp_capabilities')
    ->first();
echo "  角色元数据:\n";
if ($roleMeta) {
    echo "    meta_value: " . $roleMeta->meta_value . "\n";
    $caps = unserialize($roleMeta->meta_value);
    echo "    解析后: ";
    print_r($caps);
} else {
    echo "    未找到角色数据\n";
}

echo "\n=== 权限检查 ===\n";
$testCaps = [
    'administrator',
    'editor', 
    'author',
    'contributor',
    'subscriber',
    'manage_options',
    'edit_posts',
    'upload_files'
];

foreach ($testCaps as $cap) {
    $result = current_user_can($cap) ? '✅ 有权限' : '❌ 无权限';
    echo "  $cap: $result\n";
}

echo "\n=== 角色层级 ===\n";
$role_hierarchy = [
    'administrator' => ['administrator', 'editor', 'author', 'contributor', 'subscriber'],
    'editor' => ['editor', 'author', 'contributor', 'subscriber'],
    'author' => ['author', 'contributor', 'subscriber'],
    'contributor' => ['contributor', 'subscriber'],
    'subscriber' => ['subscriber']
];

echo "当前用户角色: " . ($user->role ?? 'null') . "\n";
foreach ($role_hierarchy as $role => $allowed) {
    echo "  $role: " . implode(', ', $allowed) . "\n";
}