# API 路由配置修复

## ✅ 问题修复

### 问题描述

仪表盘页面 JavaScript 控制台显示：
```
Stats API Response: {code: 404, msg: '404 Not Found', data: []}
```

### 根本原因

**API 路由未正确注册**：
1. `app/admin/routes.php` 中定义了 API 路由
2. 但该文件**没有被 Webman 引入**
3. `config/route.php` 是 Webman 的唯一路由配置文件
4. API 路由需要在 `config/route.php` 中定义

---

## 🔧 修复方案

### 1. 在 config/route.php 中添加仪表盘 API 路由

**文件**: [`config/route.php`](e:\Programs\WebmanPress\config\route.php)

#### 添加的路由

```php
// 在仪表盘路由组内添加 API 路由
Route::group('/admin', function () {
    // 仪表盘页面
    Route::get('/', 'app\admin\controller\DashboardController@index');
    
    // ✅ 新增：仪表盘 API
    Route::get('/api/dashboard/check-auth', 'app\admin\controller\DashboardController@checkAuth');
    Route::get('/api/dashboard/stats', 'app\admin\controller\DashboardController@stats');
    Route::get('/api/dashboard/recent-posts', 'app\admin\controller\DashboardController@recentPosts');
    Route::get('/api/dashboard/system-info', 'app\admin\controller\DashboardController@systemInfo');
    
    // ... 其他路由
    
    // ✅ 新增：退出登录 API
    Route::post('/api/logout', function () {
        session([]);
        return json(['success' => true, 'message' => '退出成功']);
    });
    
})->middleware(AdminAuth::class);
```

### 2. 路由结构说明

#### 完整的路由路径

| 路由定义 | 实际路径 | 方法 | 说明 |
|---------|---------|------|------|
| `/api/dashboard/check-auth` | `/admin/api/dashboard/check-auth` | GET | 检查登录状态 |
| `/api/dashboard/stats` | `/admin/api/dashboard/stats` | GET | 获取统计数据 |
| `/api/dashboard/recent-posts` | `/admin/api/dashboard/recent-posts` | GET | 获取最近文章 |
| `/api/dashboard/system-info` | `/admin/api/dashboard/system-info` | GET | 获取系统信息 |
| `/api/logout` | `/admin/api/logout` | POST | 退出登录 |

#### 为什么路径是 `/admin/api/...`？

```php
Route::group('/admin', function () {
    Route::get('/api/dashboard/stats', ...);
    // ↑ 最终路径：/admin + /api/dashboard/stats = /admin/api/dashboard/stats
});
```

---

## 📋 路由配置规范

### 1. Webman 路由配置原则

- ✅ **唯一入口**：所有路由必须在 `config/route.php` 中定义
- ✅ **路由组**：使用 `Route::group()` 组织相关路由
- ✅ **中间件**：在路由组上应用中间件（如 `AdminAuth`）
- ✅ **绝对路径**：前端 AJAX 请求必须使用绝对路径（以 `/` 开头）

### 2. API 路由命名规范

```php
// ✅ 推荐：RESTful 风格
Route::get('/api/dashboard/stats', ...);      // 获取数据
Route::post('/api/dashboard/create', ...);    // 创建数据
Route::put('/api/dashboard/update', ...);     // 更新数据
Route::delete('/api/dashboard/delete', ...);  // 删除数据

// ❌ 避免：使用动词前缀
Route::get('/getStats', ...);                 // 不推荐
Route::post('/doCreate', ...);                // 不推荐
```

### 3. Controller 方法命名

```php
class DashboardController
{
    public function index(Request $request) { ... }         // 显示页面
    public function stats(Request $request) { ... }         // API - 统计数据
    public function recentPosts(Request $request) { ... }   // API - 最近文章
    public function systemInfo(Request $request) { ... }    // API - 系统信息
}
```

---

## 🚀 重要：需要重启 Webman

修改 `config/route.php` 后，**必须重启 Webman 服务**才能生效：

### 重启命令

```bash
# Windows
php windows.php restart

# Linux/Mac
php start.php restart
```

### 或者停止后重新启动

```bash
# 停止
php windows.php stop

# 启动
php windows.php start
```

---

## ✅ 验证步骤

### 1. 重启 Webman

```bash
php windows.php restart
```

### 2. 清除浏览器缓存

```
Ctrl + Shift + Delete
或
Ctrl + F5 强制刷新
```

### 3. 访问仪表盘

```
http://localhost:8787/admin/
```

### 4. 检查浏览器控制台

打开开发者工具（F12），查看 Console：

```javascript
// ✅ 成功响应
Stats API Response: {
    success: true,
    data: {
        posts: 10,
        pages: 5,
        comments: 20,
        pending_comments: 3,
        today_posts: 2,
        users: 1
    }
}

// ❌ 失败响应（修复前）
Stats API Response: {
    code: 404,
    msg: '404 Not Found',
    data: []
}
```

### 5. 验证 Network 面板

在开发者工具的 Network 面板中：

1. 找到 `stats` 请求
2. 查看 Request URL：应该是 `/admin/api/dashboard/stats`
3. 查看 Status：应该是 `200 OK`
4. 查看 Response：应该是 JSON 格式的统计数据

---

## 📊 路由对比

### 修复前 ❌

```php
// app/admin/routes.php（未被引入）
Route::get('/admin/api/dashboard/stats', function () {
    require_once app_path() . '/admin/controller/DashboardController.php';
    $controller = new app\admin\controller\DashboardController();
    return $controller->stats(request());
});

// 结果：404 Not Found
```

### 修复后 ✅

```php
// config/route.php（正确位置）
Route::group('/admin', function () {
    Route::get('/api/dashboard/stats', 'app\admin\controller\DashboardController@stats');
});

// 结果：200 OK，返回统计数据
```

---

## 📝 修改的文件

| 文件 | 修改内容 |
|------|----------|
| [`config/route.php`](e:\Programs\WebmanPress\config\route.php) | 添加仪表盘 API 路由和退出登录路由 |

---

## 🎯 关键经验

### 1. Webman 路由配置要点

- ✅ 所有路由必须在 `config/route.php` 中定义
- ✅ 不要在子目录创建路由文件期望自动加载
- ✅ 修改路由后必须重启 Webman 服务
- ✅ 使用路由组组织相关路由

### 2. API 路径规范

- ✅ 前端使用绝对路径：`/admin/api/dashboard/stats`
- ✅ 路由定义使用相对路径：`/api/dashboard/stats`
- ✅ 路由组会自动拼接前缀

### 3. 调试技巧

- ✅ 使用浏览器 Network 面板查看实际请求
- ✅ 检查 Request URL 是否正确
- ✅ 查看 Response 内容确认返回数据
- ✅ 使用 Console.log 输出调试信息

---

**修复状态**: ✅ 已完成  
**待操作**: ⚠️ 需要重启 Webman 服务  
**最后更新**: 2026-04-19