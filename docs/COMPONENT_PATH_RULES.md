# WebmanPress 后台页面组件引用与依赖加载规范

## 🎯 核心发现

**重要**: WebmanPress 项目在 [`config/route.php`](e:\Programs\WebmanPress\config\route.php) 启动时已经**全局加载**了核心库，所有视图文件无需重复引入！

---

## 📋 全局依赖加载机制

### config/route.php 中的全局引入

```php
<?php
use Webman\Route;
use support\Response;

// 加载核心库（用于路由层的权限检查）
require_once __DIR__ . '/../app/common/lib/Db.php';
require_once __DIR__ . '/../app/common/lib/wordpress-api.php';
```

### 已全局可用的函数

由于在路由启动时加载，以下函数在**所有视图文件中都可直接使用**：

#### 数据库函数
- [`db()`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 获取数据库实例

#### 用户认证函数
- [`wp_get_current_user()`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 获取当前用户
- [`is_user_logged_in()`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 检查登录状态
- [`get_current_user_id()`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 获取当前用户ID
- [`current_user_can($capability)`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 检查用户权限
- [`user_can($user_id, $capability)`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 检查指定用户权限
- [`auth_redirect()`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 登录重定向
- [`require_capability($capability)`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 权限要求

#### WordPress 兼容函数
- [`get_option($option)`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 获取选项
- [`update_option($option, $value)`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 更新选项
- [`add_option($option, $value)`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 添加选项
- [`delete_option($option)`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 删除选项
- [`add_shortcode($tag, $func)`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 注册短代码
- [`do_shortcode($content)`](file://e:\Programs\WebmanPress\app\common\lib\wordpress-api.php) - 执行短代码

---

## ✅ 正确的视图文件写法

### ❌ 错误示例（重复引入）

```php
<?php
// ❌ 不需要！这些已经在config/route.php中全局加载
require_once __DIR__ . '/../../common/lib/Db.php';
require_once __DIR__ . '/../../common/lib/wordpress-api.php';

auth_redirect();
?>
<!DOCTYPE html>
<html>
```

### ✅ 正确示例（直接使用）

```php
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title><?php echo $pageTitle ?? 'WebmanPress'; ?></title>
</head>
<body>
    <!-- 可以直接使用全局函数 -->
    <?php if (is_user_logged_in()): ?>
        <p>欢迎, <?php echo wp_get_current_user()->display_name; ?></p>
    <?php endif; ?>
    
    <?php if (current_user_can('administrator')): ?>
        <p>您是管理员</p>
    <?php endif; ?>
</body>
</html>
```

---

## 📁 组件引用路径规范

### 页面视图引用组件

**位置**: `app/admin/view/*.php`

```php
// 引用 sidebar.php（在同一目录下）
<?php require_once __DIR__ . '/components/sidebar.php'; ?>

// 引用 footer.php
<?php include __DIR__ . '/components/footer.php'; ?>
```

### 组件内部引用

**位置**: `app/admin/view/components/*.php`

```php
// header.php 引用 sidebar.php（同级目录）
<?php require_once __DIR__ . '/sidebar.php'; ?>
```

---

## 🔍 为什么会出现"函数未定义"错误？

### 可能的原因

1. **Webman Worker 未重启**
   - 修改 [`config/route.php`](file://e:\Programs\WebmanPress\config\route.php) 后需要重启 Worker
   - 运行命令: `php start.php restart`

2. **直接访问视图文件**
   - 如果不通过路由，直接访问视图文件，全局库不会被加载
   - ✅ 始终通过路由访问页面

3. **CLI 模式下测试**
   - CLI 模式不会加载路由配置
   - 需要手动引入依赖

### 调试方法

```php
// 在视图文件中测试函数是否可用
<?php
if (function_exists('current_user_can')) {
    echo "✓ 权限函数已加载";
} else {
    echo "✗ 权限函数未加载，请检查 config/route.php";
}
?>
```

---

## 🛠️ 最佳实践

### 1. 视图文件原则

- ✅ **不需要**在视图文件中引入 Db.php 和 wordpress-api.php
- ✅ **可以直接使用**所有全局函数
- ✅ **必须通过路由**访问页面（确保库已加载）

### 2. Controller 原则

- ✅ Controller 可以直接使用全局函数
- ✅ 通过 `view()` 方法加载视图时，视图文件继承全局作用域
- ✅ API 方法返回 JSON 数据

### 3. 路由配置原则

- ✅ 所有核心库在 `config/route.php` 开头加载
- ✅ 确保在定义任何路由之前加载
- ✅ 使用 `require_once` 避免重复加载

### 4. 开发环境

```bash
# 修改代码后重启 Webman
php start.php restart

# 或者使用热重载（开发环境）
php start.php start
```

---

## 📊 依赖加载流程图

```
Webman 启动
    ↓
config/route.php
    ↓
加载 Db.php (全局)
加载 wordpress-api.php (全局)
    ↓
定义路由
    ↓
用户访问 /admin/
    ↓
路由匹配 → DashboardController::index()
    ↓
加载视图 app/admin/view/dashboard.php
    ↓
视图文件已在全局作用域中
    ↓
✓ 可直接使用 db(), current_user_can() 等函数
```

---

## ⚠️ 常见误区

### 误区 1: 在视图中引入依赖

```php
// ❌ 错误：多余的引入
require_once __DIR__ . '/../../common/lib/wordpress-api.php';

// ✅ 正确：直接使用
if (current_user_can('administrator')) {
    // ...
}
```

### 误区 2: 认为每个文件都需要独立加载

```php
// ❌ 错误理解：每个文件都要自己加载依赖
// ✅ 正确理解：Webman 是常驻内存的，路由启动时加载的库全局可用
```

### 误区 3: 在 API 中重复检查

```php
// ❌ 不需要在每个 API 方法中检查函数是否存在
// ✅ 直接使用即可
public function stats(Request $request) {
    // 直接调用全局函数
    $user = wp_get_current_user();
    // ...
}
```

---

## 📝 历史问题记录

### 问题: `Call to undefined function current_user_can()`

**原因**: 
- 最初在视图文件中没有引入依赖
- 后来过度修复，在视图文件中重复引入

**正确解决方案**:
- 移除视图文件中的多余引入
- 依赖 `config/route.php` 的全局加载机制
- 确保通过路由访问页面

**最终代码**:
```php
// app/admin/view/dashboard.php - 无需任何引入
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <title><?php echo $pageTitle ?? 'WebmanPress'; ?></title>
</head>
<body>
    <!-- 直接使用全局函数 -->
</body>
</html>
```

---

**最后更新**: 2026-04-19  
**核心原则**: 视图文件无需引入依赖，直接使用全局函数  
**文档状态**: ✅ 已验证