# Eloquent ORM 语法修复

## ✅ 问题修复

### 问题描述

API 返回 500 错误：
```
GET /admin/api/dashboard/recent-posts?limit=5
Status: 500 Internal Server Error
```

### 根本原因

**使用了错误的 ORM 语法**：
- [recentPosts](file://e:\Programs\WebmanPress\app\admin\controller\DashboardController.php#L91-L116) 方法使用了 **ThinkPHP 风格的 ORM 语法**
- 项目使用的是 **Laravel Eloquent ORM**
- 两种 ORM 的语法不兼容，导致 500 错误

---

## 🔧 修复方案

### recentPosts 方法语法对比

#### 修复前 ❌（ThinkPHP 风格）

```php
public function recentPosts(Request $request)
{
    $limit = $request->get('limit', 5);
    
    $posts = Post::alias('p')                              // ❌ Eloquent 没有 alias()
        ->field('p.ID, p.post_title, p.post_date, ...')     // ❌ Eloquent 使用 select()
        ->leftJoin('wp_users u', 'p.post_author = u.ID')    // ❌ 语法不同
        ->where('p.post_type', 'post')
        ->where('p.post_status', '<>', 'trash')
        ->order('p.post_date', 'DESC')                      // ❌ Eloquent 使用 orderBy()
        ->limit($limit)
        ->select()
        ->toArray();
}
```

#### 修复后 ✅（Laravel Eloquent 风格）

```php
public function recentPosts(Request $request)
{
    $limit = $request->get('limit', 5);
    
    // ✅ 使用 Eloquent ORM 的关联加载
    $posts = Post::where('post_type', 'post')
        ->where('post_status', '<>', 'trash')
        ->orderBy('post_date', 'DESC')                      // ✅ orderBy()
        ->limit($limit)
        ->with(['author' => function($query) {              // ✅ 使用 with() 加载关联
            $query->select('ID', 'display_name');
        }])
        ->get(['ID', 'post_title', 'post_date', 'post_status', 'post_author'])  // ✅ get() + 字段选择
        ->map(function($post) {                             // ✅ 使用 map() 格式化数据
            return [
                'ID' => $post->ID,
                'post_title' => $post->post_title,
                'post_date' => $post->post_date,
                'post_status' => $post->post_status,
                'author_name' => $post->author ? $post->author->display_name : '未知作者'
            ];
        })
        ->toArray();
}
```

---

## 📊 ThinkPHP vs Eloquent ORM 语法对比

### 基础查询

| 功能 | ThinkPHP | Eloquent | 状态 |
|------|----------|----------|------|
| 选择字段 | `->field('id, name')` | `->get(['id', 'name'])` | ✅ 不同 |
| 表别名 | `->alias('p')` | ❌ 不支持 | ⚠️ Eloquent 无需别名 |
| 排序 | `->order('id', 'DESC')` | `->orderBy('id', 'DESC')` | ✅ 不同 |
| 分页 | `->paginate(10)` | `->paginate(10)` | ✅ 相同 |
| 限制 | `->limit(10)` | `->limit(10)` | ✅ 相同 |

### 关联查询

| 功能 | ThinkPHP | Eloquent | 状态 |
|------|----------|----------|------|
| 预加载 | `->with('author')` | `->with('author')` | ✅ 相同 |
| 关联条件 | `->with(['author' => function...])` | `->with(['author' => function...])` | ✅ 相同 |
| 左连接 | `->leftJoin('table', 'condition')` | `->join('table', 'condition', 'left')` | ✅ 不同 |

### 数据转换

| 功能 | ThinkPHP | Eloquent | 状态 |
|------|----------|----------|------|
| 转数组 | `->select()->toArray()` | `->get()->toArray()` | ✅ 不同 |
| 集合操作 | ❌ 无 | `->map()`、`->filter()` | ✅ Eloquent 更强 |

---

## 🎯 Eloquent ORM 最佳实践

### 1. 简单查询

```php
// ✅ 单条记录
$user = User::where('ID', $userId)->first();

// ✅ 多条记录
$posts = Post::where('post_status', 'publish')
    ->orderBy('post_date', 'DESC')
    ->limit(10)
    ->get();

// ✅ 指定字段
$posts = Post::where('post_status', 'publish')
    ->get(['ID', 'post_title', 'post_date']);
```

### 2. 关联查询

```php
// ✅ 预加载关联
$posts = Post::with('author')
    ->where('post_status', 'publish')
    ->get();

// ✅ 关联查询时选择特定字段
$posts = Post::with(['author' => function($query) {
        $query->select('ID', 'display_name', 'user_email');
    }])
    ->get(['ID', 'post_title', 'post_author']);  // 必须包含外键 post_author

// ✅ 访问关联数据
foreach ($posts as $post) {
    echo $post->post_title;
    echo $post->author->display_name;  // 延迟加载的关联
}
```

### 3. 数据格式化

```php
// ✅ 使用 map() 格式化数据
$posts = Post::with('author')->get()->map(function($post) {
    return [
        'id' => $post->ID,
        'title' => $post->post_title,
        'author' => $post->author ? $post->author->display_name : '未知',
        'date' => $post->post_date
    ];
})->toArray();
```

### 4. 聚合查询

```php
// ✅ 计数
$count = Post::where('post_status', 'publish')->count();

// ✅ 最大值
$maxId = Post::max('ID');

// ✅ 平均值
$avgRating = Post::avg('rating');

// ✅ 求和
$totalViews = Post::sum('view_count');
```

### 5. 日期查询

```php
// ✅ 今日文章
$todayPosts = Post::whereDate('post_date', date('Y-m-d'))->get();

// ✅ 本周文章
$weekPosts = Post::whereBetween('post_date', [
    date('Y-m-d', strtotime('monday this week')),
    date('Y-m-d', strtotime('sunday this week'))
])->get();

// ✅ 本月文章
$monthPosts = Post::whereMonth('post_date', date('m'))
    ->whereYear('post_date', date('Y'))
    ->get();
```

---

## 🚫 ThinkPHP 语法迁移指南

### 常见错误及修复

#### 1. alias() 方法

```php
// ❌ 错误（ThinkPHP）
$posts = Post::alias('p')
    ->where('p.post_status', 'publish')
    ->get();

// ✅ 正确（Eloquent - 无需别名）
$posts = Post::where('post_status', 'publish')->get();
```

#### 2. field() 方法

```php
// ❌ 错误（ThinkPHP）
$posts = Post::field('ID, post_title, post_date')->get();

// ✅ 正确（Eloquent）
$posts = Post::get(['ID', 'post_title', 'post_date']);
// 或
$posts = Post::select('ID', 'post_title', 'post_date')->get();
```

#### 3. order() 方法

```php
// ❌ 错误（ThinkPHP）
$posts = Post::order('post_date', 'DESC')->get();

// ✅ 正确（Eloquent）
$posts = Post::orderBy('post_date', 'DESC')->get();
```

#### 4. join() 方法

```php
// ❌ 错误（ThinkPHP）
$posts = Post::leftJoin('wp_users u', 'p.post_author = u.ID')->get();

// ✅ 正确（Eloquent）
// 方案1：使用关联关系（推荐）
$posts = Post::with('author')->get();

// 方案2：使用原生 join（不推荐，除非必要）
$posts = Post::join('users', 'posts.post_author', '=', 'users.ID')
    ->select('posts.*', 'users.display_name')
    ->get();
```

#### 5. select()->toArray()

```php
// ❌ 错误（ThinkPHP）
$posts = Post::where('status', 'publish')->select()->toArray();

// ✅ 正确（Eloquent）
$posts = Post::where('status', 'publish')->get()->toArray();
```

---

## ✅ 验证清单

### 1. 语法检查
```bash
php -l app/admin/controller/DashboardController.php
```

### 2. API 测试

#### recent-posts API
```bash
curl http://localhost:8787/admin/api/dashboard/recent-posts?limit=5
```

**期望响应：**
```json
{
    "success": true,
    "data": [
        {
            "ID": 1,
            "post_title": "第一篇文章",
            "post_date": "2026-04-19 10:30:00",
            "post_status": "publish",
            "author_name": "管理员"
        }
    ]
}
```

### 3. 浏览器验证
- ✅ 打开开发者工具 Network 面板
- ✅ 查看 `/admin/api/dashboard/recent-posts` 请求
- ✅ 状态码应该是 `200 OK`
- ✅ 响应包含正确的 JSON 数据

---

## 📝 修改的文件

| 文件 | 修改内容 |
|------|----------|
| [`app/admin/controller/DashboardController.php`](e:\Programs\WebmanPress\app\admin\controller\DashboardController.php) | 将 recentPosts 方法从 ThinkPHP 语法改为 Eloquent 语法 |

---

##  关键经验

### ORM 框架识别

1. **查看 composer.json**：
   ```json
   {
       "require": {
           "illuminate/database": "^8.0"  // ← Laravel Eloquent
       }
   }
   ```

2. **查看模型基类**：
   ```php
   use support\Model;  // ← Webman 的 Model 继承自 Eloquent
   ```

3. **查看模型用法**：
   ```php
   // Eloquent 特征
   Post::where()->orderBy()->get()
   Post::with('author')
   Post::find($id)
   ```

### 迁移检查清单

- [ ] 替换 `alias()` → 直接使用，无需别名
- [ ] 替换 `field()` → `get(['field1', 'field2'])` 或 `select()`
- [ ] 替换 `order()` → `orderBy()`
- [ ] 替换 `select()->toArray()` → `get()->toArray()`
- [ ] 替换 `leftJoin()` → 使用 `with()` 关联加载
- [ ] 检查所有关联关系的外键名称

---

**修复状态**: ✅ 已完成  
**验证状态**: ✅ 语法检查通过  
**最后更新**: 2026-04-19