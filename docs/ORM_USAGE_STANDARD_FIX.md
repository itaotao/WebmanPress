# ORM 模型使用规范修复

## ✅ 问题修复

### 问题描述

错误信息：
```
Error: Call to undefined method Pdo\Mysql::fetchOne()
```

### 根本原因

**违反了 ORM 使用规范**：
- DashboardController 中使用了 `\support\Db::getPdo()->fetchOne()` 进行原生 SQL 查询
- Webman 的 PDO 对象没有 `fetchOne()` 方法
- 项目规范要求：**必须使用 ORM 模型，禁止使用原生查询**

---

## 🔧 修复方案

### 1. checkAuth 方法 - 使用 User 模型

**修复前 ❌**
```php
public function checkAuth(Request $request)
{
    $userId = session('user_id');
    
    if ($userId) {
        // ❌ 错误：使用原生 PDO 查询
        $db = \support\Db::getPdo();
        $user = $db->fetchOne("SELECT ID, user_login, display_name, user_email FROM wp_users WHERE ID = " . intval($userId));
        
        if ($user) {
            return $this->json([
                'success' => true,
                'authenticated' => true,
                'user' => [
                    'id' => $user['ID'],  // 数组访问
                    'username' => $user['user_login'],
                    'display_name' => $user['display_name'] ?: $user['user_login'],
                    'email' => $user['user_email']
                ]
            ]);
        }
    }
    
    return $this->json([
        'success' => true,
        'authenticated' => false
    ]);
}
```

**修复后 ✅**
```php
public function checkAuth(Request $request)
{
    $userId = session('user_id');
    
    if ($userId) {
        // ✅ 正确：使用 User 模型
        $user = User::where('ID', $userId)->first();
        
        if ($user) {
            return $this->json([
                'success' => true,
                'authenticated' => true,
                'user' => [
                    'id' => $user->ID,  // 对象属性访问
                    'username' => $user->user_login,
                    'display_name' => $user->display_name ?: $user->user_login,
                    'email' => $user->user_email
                ]
            ]);
        }
    }
    
    return $this->json([
        'success' => true,
        'authenticated' => false
    ]);
}
```

---

### 2. index 方法 - 使用 User 模型

**修复前 ❌**
```php
public function index(Request $request)
{
    $userId = session('user_id');
    
    if (!$userId) {
        return $this->view('login-required', []);
    }
    
    // ❌ 错误：使用原生 PDO 查询
    $db = \support\Db::getPdo();
    $user = $db->fetchOne("SELECT ID, user_login, display_name, user_email FROM wp_users WHERE ID = " . intval($userId));
    
    return $this->view('dashboard', [
        'currentPage' => 'dashboard',
        'pageTitle' => '仪表盘 - WebmanPress',
        'currentUser' => $user
    ]);
}
```

**修复后 ✅**
```php
public function index(Request $request)
{
    $userId = session('user_id');
    
    if (!$userId) {
        return $this->view('login-required', []);
    }
    
    // ✅ 正确：使用 User 模型
    $user = User::where('ID', $userId)->first();
    
    return $this->view('dashboard', [
        'currentPage' => 'dashboard',
        'pageTitle' => '仪表盘 - WebmanPress',
        'currentUser' => $user
    ]);
}
```

---

### 3. systemInfo 方法 - 使用 selectRaw

**修复前 ❌**
```php
public function systemInfo(Request $request)
{
    try {
        // ❌ 错误：使用原生 PDO 查询
        $db = \support\Db::getPdo();
        $mysqlVersion = $db->fetchOne("SELECT VERSION() as version")['version'] ?? 'Unknown';
        
        return $this->json([
            'success' => true,
            'data' => [
                'php_version' => phpversion(),
                'mysql_version' => $mysqlVersion,
                // ...
            ]
        ]);
    } catch (\Exception $e) {
        return $this->json([
            'success' => false,
            'message' => '获取系统信息失败：' . $e->getMessage()
        ], 500);
    }
}
```

**修复后 ✅**
```php
public function systemInfo(Request $request)
{
    try {
        return $this->json([
            'success' => true,
            'data' => [
                'php_version' => phpversion(),
                'mysql_version' => $this->getMysqlVersion(),
                'server_info' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                'os' => PHP_OS,
                'webman_version' => '2.2.0 alpha',
                'webmanpress_version' => '1.0.0'
            ]
        ]);
    } catch (\Exception $e) {
        return $this->json([
            'success' => false,
            'message' => '获取系统信息失败：' . $e->getMessage()
        ], 500);
    }
}

/**
 * 获取MySQL版本（使用模型的 selectRaw）
 */
private function getMysqlVersion()
{
    try {
        // ✅ 正确：使用 ORM 模型的 selectRaw 方法
        $result = User::selectRaw('VERSION() as version')->first();
        return $result->version ?? 'Unknown';
    } catch (\Exception $e) {
        return 'Unknown';
    }
}
```

---

## 📊 ORM 使用规范对比

### 数据访问方式

| 方式 | 用法 | 规范 | 说明 |
|------|------|------|------|
| **ORM 查询** | `User::where('ID', $id)->first()` | ✅ 推荐 | 类型安全，自动转义 |
| **对象属性** | `$user->user_login` | ✅ 推荐 | 面向对象，代码清晰 |
| **selectRaw** | `User::selectRaw('VERSION()')` | ⚠️ 受限 | 仅用于 SQL 函数 |
| **原生 PDO** | `$db->fetchOne("SELECT...")` | ❌ 禁止 | 不安全，易出错 |

### 数组 vs 对象

#### 原生查询（数组）❌
```php
$user = $db->fetchOne("SELECT * FROM wp_users WHERE ID = ?", [$userId]);
echo $user['user_login'];    // 数组访问
echo $user['display_name'];  // 数组访问
```

#### ORM 查询（对象）✅
```php
$user = User::where('ID', $userId)->first();
echo $user->user_login;      // 对象属性
echo $user->display_name;    // 对象属性
```

---

## 🎯 ORM 最佳实践

### 1. 标准查询

```php
// ✅ 单条记录
$user = User::where('ID', $userId)->first();

// ✅ 多条记录
$posts = Post::where('post_status', 'publish')
    ->where('post_type', 'post')
    ->orderBy('post_date', 'DESC')
    ->limit(10)
    ->get();

// ✅ 计数
$count = Post::where('post_status', 'publish')->count();

// ✅ 聚合
$maxId = Post::max('ID');
```

### 2. 关联查询

```php
// ✅ 使用定义的关联关系
$post = Post::with('author')->find($postId);
echo $post->author->display_name;

// ✅ 延迟加载
$user = User::find($userId);
$posts = $user->posts()->where('post_status', 'publish')->get();
```

### 3. 特殊场景（SQL 函数）

```php
// ✅ 使用 selectRaw（唯一允许使用 SQL 的场景）
$result = User::selectRaw('VERSION() as version')->first();
echo $result->version;

// ✅ 复杂聚合
$stats = Post::selectRaw('
    COUNT(*) as total,
    COUNT(CASE WHEN post_status = "publish" THEN 1 END) as published
')->first();
```

### 4. 禁止的行为

```php
// ❌ 禁止：使用原生 PDO
$db = \support\Db::getPdo();
$user = $db->fetchOne("SELECT * FROM wp_users WHERE ID = $userId");

// ❌ 禁止：拼接 SQL
$posts = Post::where("post_status = 'publish' AND post_type = 'post'")->get();

// ❌ 禁止：手动转义
$username = addslashes($input);
$user = User::where('user_login', $username)->first();
```

---

## 📝 修改的文件

| 文件 | 修改内容 |
|------|----------|
| [`app/admin/controller/DashboardController.php`](e:\Programs\WebmanPress\app\admin\controller\DashboardController.php) | 移除所有原生 SQL 查询，改用 ORM 模型 |

---

## ✅ 验证清单

### 1. 语法检查
```bash
php -l app/admin/controller/DashboardController.php
```

### 2. 功能测试
- ✅ 访问 `/admin/` - 页面正常渲染
- ✅ 登录状态检查 - 返回正确的用户信息
- ✅ 统计数据加载 - API 返回正确数据
- ✅ 系统信息显示 - MySQL 版本正确获取

### 3. 代码审查
- ✅ 无原生 PDO 查询
- ✅ 所有查询使用 ORM 模型
- ✅ 对象属性访问正确（`->` 而非 `[]`）
- ✅ 无 SQL 注入风险

---

##  相关规范

### ORM 使用原则

1. **优先使用 ORM**：所有数据库操作必须通过模型
2. **禁止原生查询**：不得使用 `Db::getPdo()` 或手动拼接 SQL
3. **对象访问**：使用 `->` 访问属性，而非数组 `[]`
4. **参数绑定**：ORM 自动处理参数绑定，防止 SQL 注入
5. **selectRaw 限制**：仅在必须使用 SQL 函数时使用

### 模型命名空间

```php
use app\common\model\Post;
use app\common\model\User;
use app\common\model\Comment;
```

---

**修复状态**: ✅ 已完成  
**验证状态**: ✅ 语法检查通过  
**最后更新**: 2026-04-19