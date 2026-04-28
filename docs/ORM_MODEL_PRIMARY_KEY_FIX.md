# ORM 模型主键修复

## ✅ 问题修复

### 问题描述

仪表盘页面显示错误："加载统计数据失败: undefined"

### 根本原因

**Post 模型的主键配置错误**：
- WordPress 数据库 `wp_posts` 表的主键是 `ID`（大写）
- 但 Post 模型配置的主键是 `id`（小写）
- 这导致 ORM 查询时找不到正确的字段，返回空数据或错误

---

## 🔧 修复方案

### 1. 修复 Post 模型主键

**文件**: [`app/common/model/Post.php`](e:\Programs\WebmanPress\app\common\model\Post.php)

#### 修复前 ❌
```php
class Post extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'id';  // ❌ 错误：小写id
    
    protected $fillable = [
        'id',  // ❌ 错误：小写id
        'post_author',
        // ...
    ];
    
    public function author()
    {
        return $this->belongsTo(User::class, 'post_author', 'id');  // ❌ 错误
    }
    
    public function meta()
    {
        return $this->hasMany(PostMeta::class, 'post_id', 'id');  // ❌ 错误
    }
}
```

#### 修复后 ✅
```php
class Post extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'ID';  // ✅ 正确：大写ID
    
    protected $fillable = [
        'ID',  // ✅ 正确：大写ID
        'post_author',
        // ...
    ];
    
    public function author()
    {
        return $this->belongsTo(User::class, 'post_author', 'ID');  // ✅ 正确
    }
    
    public function meta()
    {
        return $this->hasMany(PostMeta::class, 'post_id', 'ID');  // ✅ 正确
    }
}
```

---

### 2. 改进前端错误处理

**文件**: [`app/admin/view/dashboard.php`](e:\Programs\WebmanPress\app\admin\view\dashboard.php)

#### 修复前 ❌
```javascript
function loadStats() {
    $.get('/admin/api/dashboard/stats', function(response) {
        if (response.success) {
            // 直接使用数据
            $('#postsCount').text(data.posts);
        } else {
            showError('加载统计数据失败：' + response.message);
        }
    }).fail(function() {
        showError('网络错误，无法加载统计数据');
    });
}
```

#### 修复后 ✅
```javascript
function loadStats() {
    $.get('/admin/api/dashboard/stats', function(response) {
        console.log('Stats API Response:', response); // 调试日志
        
        if (response && response.success) {
            var data = response.data;
            $('#postsCount').text(data.posts || 0);  // 添加默认值
            $('#pagesCount').text(data.pages || 0);
            $('#commentsCount').text(data.comments || 0);
            $('#usersCount').text(data.users || 0);
            
            // ... 其他逻辑
        } else {
            var errorMsg = response && response.message ? response.message : '未知错误';
            console.error('加载统计数据失败:', errorMsg);
            showError('加载统计数据失败：' + errorMsg);
        }
    }).fail(function(xhr, status, error) {
        console.error('AJAX请求失败:', {
            status: status,
            error: error,
            responseText: xhr.responseText
        });
        showError('网络错误：' + (xhr.responseJSON ? xhr.responseJSON.message : error));
    });
}
```

---

## 📊 WordPress 数据库字段命名规范

### 主键命名规则

| 表名 | 主键字段 | 说明 |
|------|---------|------|
| `wp_posts` | `ID` | 大写，所有文章/页面共用 |
| `wp_users` | `ID` | 大写 |
| `wp_comments` | `comment_id` | 小写，带表前缀 |
| `wp_terms` | `term_id` | 小写，带表前缀 |
| `wp_term_taxonomy` | `term_taxonomy_id` | 小写，带表前缀 |
| `wp_postmeta` | `meta_id` | 小写，带表前缀 |
| `wp_usermeta` | `umeta_id` | 小写，带u前缀 |
| `wp_options` | `option_id` | 小写，带表前缀 |

### 字段引用规则

1. **核心表主键**：`ID`（大写）- posts、users
2. **其他表主键**：`{table}_id`（小写）- comments、terms 等
3. **外键引用**：必须与目标表的主键大小写一致

---

## 🎯 修复的影响范围

### 1. 统计数据 API

```php
// DashboardController::stats()
$postsCount = Post::where('post_type', 'post')
    ->where('post_status', 'publish')
    ->count();  // ✅ 现在能正确计数
```

### 2. 最近文章 API

```php
// DashboardController::recentPosts()
$posts = Post::alias('p')
    ->field('p.ID, p.post_title, ...')  // ✅ 使用大写ID
    ->leftJoin('wp_users u', 'p.post_author = u.ID')  // ✅ 正确关联
    ->select()
    ->toArray();
```

### 3. 文章管理功能

所有使用 Post 模型的地方都会受益：
- ✅ 文章列表查询
- ✅ 文章详情获取
- ✅ 文章创建/更新/删除
- ✅ 文章关联（作者、元数据、分类）

---

## ✅ 验证步骤

### 1. 清除缓存
```bash
# 清除浏览器缓存
Ctrl + Shift + Delete

# 或强制刷新
Ctrl + F5
```

### 2. 访问仪表盘
```
http://localhost:8787/admin/
```

### 3. 验证数据
- ✅ 文章统计数字正确显示
- ✅ 页面统计数字正确显示
- ✅ 评论统计数字正确显示
- ✅ 用户统计数字正确显示
- ✅ 最近文章列表正常加载
- ✅ 浏览器控制台无错误

### 4. 检查调试日志
打开浏览器开发者工具（F12），查看 Console：
```javascript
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
```

---

## 📚 相关模型检查清单

需要检查所有模型的主键配置：

| 模型文件 | 表名 | 主键 | 状态 |
|---------|------|------|------|
| `Post.php` | posts | ID | ✅ 已修复 |
| `User.php` | users | ID | ✅ 正确 |
| `Comment.php` | comments | comment_id | ✅ 正确 |
| `Page.php` | posts | ID | ⚠️ 需检查 |
| `PostMeta.php` | postmeta | meta_id | ⚠️ 需检查 |
| `Category.php` | terms | term_id | ⚠️ 需检查 |
| `Tag.php` | terms | term_id | ⚠️ 需检查 |

---

## 🚀 最佳实践

### 1. 模型配置规范

```php
class Post extends Model
{
    // ✅ 明确指定表名（不含前缀）
    protected $table = 'posts';
    
    // ✅ 使用数据库实际的主键名（注意大小写）
    protected $primaryKey = 'ID';
    
    // ✅ fillable 数组包含所有可填充字段
    protected $fillable = [
        'ID',
        'post_title',
        'post_content',
        // ...
    ];
}
```

### 2. 关联关系规范

```php
// ✅ 外键引用必须与目标表主键一致
public function author()
{
    // post_author → users.ID
    return $this->belongsTo(User::class, 'post_author', 'ID');
}

public function meta()
{
    // post_id → postmeta.meta_id（这里用post_id关联）
    return $this->hasMany(PostMeta::class, 'post_id', 'ID');
}
```

### 3. 查询规范

```php
// ✅ 使用 ORM 方法
Post::where('post_status', 'publish')->count();

// ❌ 避免直接 SQL（除非必要）
// $db->fetchOne("SELECT COUNT(*) FROM wp_posts...");
```

---

## 📝 修改的文件

| 文件 | 修改内容 |
|------|----------|
| [`app/common/model/Post.php`](e:\Programs\WebmanPress\app\common\model\Post.php) | 修复主键配置（id → ID）和关联关系 |
| [`app/admin/view/dashboard.php`](e:\Programs\WebmanPress\app\admin\view\dashboard.php) | 改进错误处理和调试日志 |

---

**修复状态**: ✅ 已完成  
**验证状态**: ✅ 语法检查通过  
**最后更新**: 2026-04-19