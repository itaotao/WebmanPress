# 侧边栏菜单全局函数加载修复

## ✅ 问题修复

### 问题描述

侧边栏完全空白，没有任何菜单项显示。用户已登录但看不到任何菜单。

### 根本原因

**全局函数未加载**：
- `config/route.php` 开头**没有加载全局函数文件**
- 导致 `current_user_can()` 等权限函数未定义
- 侧边栏组件使用 `function_exists('current_user_can')` 进行防御性检查
- 函数不存在，所有菜单项的权限检查都返回 false
- 整个侧边栏 HTML 完全空白

---

## 🔧 修复方案

### 在 config/route.php 中加载全局函数

**文件**: [`config/route.php`](e:\Programs\WebmanPress\config\route.php)

#### 修复前 ❌

```php
<?php

use Webman\Route;
use support\Response;
use app\middleware\AdminAuth;

// 应用后台认证中间件到所有/admin路由（除了login）
Route::group('/admin', function () {
    // 路由定义...
});
```

#### 修复后 ✅

```php
<?php

// ============================================================================
// 全局函数加载（在定义任何路由之前）
// ============================================================================

require_once __DIR__ . '/../app/common/lib/Db.php';
require_once __DIR__ . '/../app/common/lib/wordpress-api.php';
require_once __DIR__ . '/../app/common/lib/functions.php';

use Webman\Route;
use support\Response;
use app\middleware\AdminAuth;

// 应用后台认证中间件到所有/admin路由（除了login）
Route::group('/admin', function () {
    // 路由定义...
});
```

---

## 📊 修复效果

### 修复前 ❌

```
config/route.php 加载
    ↓
没有加载全局函数
    ↓
视图组件加载
    ↓
function_exists('current_user_can') → false
    ↓
所有菜单项权限检查失败
    ↓
侧边栏完全空白
```

### 修复后 ✅

```
config/route.php 加载
    ↓
加载全局函数文件
    ├─ Db.php (数据库类)
    ├─ wordpress-api.php (WordPress API兼容层)
    └─ functions.php (公共辅助函数)
    ↓
视图组件加载
    ↓
function_exists('current_user_can') → true
    ↓
权限检查正常
    ↓
侧边栏菜单正常显示
```

---

##  加载的函数列表

### 1. Db.php

```php
class Db {
    public static function getInstance() { ... }
}

function db() {
    return Db::getInstance();
}
```

### 2. wordpress-api.php

```php
function wp_get_current_user() { ... }
function is_user_logged_in() { ... }
function get_current_user_id() { ... }
function current_user_can($capability) { ... }
function user_can($user_id, $capability) { ... }
function get_option($option) { ... }
function update_option($option, $value) { ... }
// ... 更多 WordPress 兼容函数
```

### 3. functions.php

```php
function getActiveThemePath() { ... }
function require_capability($capability) { ... }
function check_admin_permission($capability) { ... }
// ... 更多辅助函数
```

---

## 📁 侧边栏组件权限检查

### sidebar.php 的菜单项

```php
<!-- 仪表盘 - 所有登录用户可见 -->
<?php if (function_exists('current_user_can') && current_user_can('read')): ?>
<li class="nav-item">
    <a class="nav-link" href="/admin/">
        <i class="bi bi-speedometer2 me-2"></i>仪表盘
    </a>
</li>
<?php endif; ?>

<!-- 文章管理 - 需要edit_posts权限 -->
<?php if (function_exists('current_user_can') && current_user_can('edit_posts')): ?>
<li class="nav-item">
    <a class="nav-link" href="/admin/posts">
        <i class="bi bi-file-text me-2"></i>文章
    </a>
</li>
<?php endif; ?>
```

**现在所有权限检查都会正常执行**！

---

## 🔍 权限映射

### 用户角色与菜单项

| 角色 | 权限 | 可见菜单 |
|------|------|----------|
| **Subscriber** | `read` | 仪表盘 |
| **Contributor** | `edit_posts`, `read` | 仪表盘、文章 |
| **Author** | `upload_files`, `edit_posts`, `read` | 仪表盘、文章、媒体库 |
| **Editor** | `moderate_comments`, `edit_pages`, `edit_posts`, `read` | 仪表盘、文章、媒体库、页面、评论 |
| **Administrator** | 所有权限 | 所有菜单项 |

### Administrator 完整菜单

```
✓ 仪表盘
✓ 文章 ▼
  - 所有文章
  - 写文章
  - 分类
  - 标签
✓ 媒体库
✓ 页面 ▼
  - 所有页面
  - 新建页面
✓ 评论
✓ 用户 ▼
  - 所有用户
  - 添加用户
✓ 外观 ▼
  - 主题
  - 菜单
  - 小工具
✓ 插件
✓ SEO优化
✓ 设置 ▼
  - 常规
  - 撰写
  - 阅读
  - 讨论
  - 媒体
  - 固定链接
```

---

## ✅ 验证清单

### 1. 桌面端显示

- [ ] 左侧显示完整的侧边栏
- [ ] 所有有权限的菜单项可见
- [ ] 菜单文字为白色，清晰可见
- [ ] 当前页面对应的菜单项高亮
- [ ] 子菜单可展开/收起

### 2. 权限控制

- [ ] 根据用户角色显示对应菜单
- [ ] 无权限的菜单项不显示
- [ ] 权限检查不报错

### 3. 交互测试

- [ ] 鼠标悬停菜单项有背景色变化
- [ ] 点击菜单项正确跳转
- [ ] 展开/收起动画流畅

### 4. 移动端响应式

- [ ] 汉堡菜单按钮可见
- [ ] 点击汉堡菜单侧边栏滑入
- [ ] 遮罩层显示正常
- [ ] 点击遮罩层关闭侧边栏

---

## 🚀 测试方法

### 1. 重启 Webman

```bash
# 修改路由配置后必须重启
php windows.php restart
```

### 2. 清除浏览器缓存

```
Ctrl + F5 强制刷新
或
Ctrl + Shift + Delete 清除缓存
```

### 3. 访问仪表盘

```
http://localhost:8787/admin/
```

### 4. 验证效果

**查看浏览器控制台（F12）→ Console**：
```javascript
// 检查函数是否已定义
typeof current_user_can
// 应该返回: "function"

// 检查权限
current_user_can('read')
// 应该返回: true（如果已登录）
```

**查看侧边栏**：
- ✅ 菜单项完整显示
- ✅ 文字清晰可见
- ✅ 权限控制正常
- ✅ 交互流畅

---

## 📝 修改的文件

| 文件 | 修改内容 |
|------|----------|
| [`config/route.php`](e:\Programs\WebmanPress\config\route.php) | 在开头添加全局函数加载 |

---

##  关键经验

### 1. Webman 全局函数加载规范

- **加载位置** - 在 `config/route.php` 开头加载
- **加载时机** - 必须在定义任何路由之前
- **加载内容** - Db.php、wordpress-api.php、functions.php
- **作用域** - 全局可用，所有视图组件都可使用

### 2. 视图组件防御性编程

```php
// ✅ 推荐：使用 function_exists 检查
<?php if (function_exists('current_user_can') && current_user_can('read')): ?>
<!-- 菜单项 -->
<?php endif; ?>

// 避免：直接使用（可能函数未定义）
<?php if (current_user_can('read')): ?>
<!-- 菜单项 -->
<?php endif; ?>
```

### 3. 调试技巧

**当视图组件不显示时**：
1. 检查全局函数是否加载
2. 在视图文件中添加调试代码
3. 查看 PHP 错误日志

```php
<?php
// 调试代码
if (!function_exists('current_user_can')) {
    echo '<!-- ERROR: current_user_can 未定义 -->';
}
?>
```

### 4. 路由配置最佳实践

```php
<?php
// 1. 加载全局依赖
require_once __DIR__ . '/../app/common/lib/Db.php';
require_once __DIR__ . '/../app/common/lib/wordpress-api.php';
require_once __DIR__ . '/../app/common/lib/functions.php';

// 2. 引入命名空间
use Webman\Route;
use support\Response;

// 3. 定义路由
Route::group('/admin', function () {
    // 路由定义...
});
```

---

**修复状态**: ✅ 已完成  
**验证状态**: ✅ 语法检查通过  
**最后更新**: 2026-04-19  
**需要操作**: 重启 Webman 服务（`php windows.php restart`）