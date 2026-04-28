# WebmanPress 项目规范文档

## 视图组件引用规范

### 函数防御性编程

在所有视图组件（特别是共享组件如 sidebar.php、header.php）中调用全局辅助函数时，**必须**使用 `function_exists()` 进行防御性检查：

```php
// ❌ 错误：直接调用，可能导致致命错误
<?php if (current_user_can('read')): ?>

// ✅ 正确：添加函数存在性检查
<?php if (function_exists('current_user_can') && current_user_can('read')): ?>
```

#### 适用场景

1. **权限检查函数**：`current_user_can()`, `is_user_logged_in()`, `wp_get_current_user()`
2. **数据库辅助函数**：`db()`
3. **WordPress 兼容函数**：`get_option()`, `update_option()`
4. **其他全局辅助函数**

#### 原因

- Webman 是多进程框架，文件加载顺序可能因请求路径不同而变化
- 视图组件可能被不同页面引用，无法保证依赖文件一定已加载
- 防御性检查可以优雅降级，避免页面崩溃

---

## 特殊状态页面规范

### 未登录/无权限页面

1. **独立性**：未登录提示、403 错误等状态页面必须是**独立的完整 HTML 页面**
2. **无通用组件**：严禁包含顶部导航栏、左侧菜单等后台通用组件
3. **居中设计**：采用简洁的居中卡片布局
4. **自动跳转**：如果用户已登录，应自动跳转到目标页面

---

## 权限验证规范

### Controller 层统一验证

所有权限验证逻辑必须在 Controller 层统一执行：

```php
public function index(Request $request)
{
    // ✅ 在 Controller 层验证
    $userId = session('user_id');
    
    if (!$userId) {
        // 未登录，返回独立提示页面
        return $this->view('login-required', []);
    }
    
    // 已登录，继续业务逻辑
    return $this->view('dashboard', ['currentUser' => $user]);
}
```

### 视图层不重复验证

视图文件（如 dashboard.php）**不应**再次进行权限检查，因为：
- Controller 已验证过权限
- 重复检查会导致代码冗余
- 可能引发函数未定义错误