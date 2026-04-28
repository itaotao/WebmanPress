# 主题自定义内容功能说明

## 概述

WebmanPress 支持为不同主题保存独立的自定义内容设置。当用户切换主题时，系统会自动从 `wp_themes` 表的 `theme_data` 字段中加载对应主题的自定义设置。

## 数据存储结构

### 数据库表：`wp_themes`

主题的所有配置信息都存储在 `wp_themes` 表的 `theme_data` 字段中（JSON格式）：

```json
{
  "name": "Default Theme",
  "version": "1.0.0",
  "author": "WebmanPress",
  "description": "默认主题",
  "screenshot": "/themes/default/screenshot.png",
  "custom_options": {
    "site_title": "My Website",
    "site_description": "A wonderful website",
    "post_layout": "grid",
    "sidebar_position": "left",
    "footer_text": "© 2026 My Website"
  }
}
```

**关键点**：
- `custom_options` 键存储主题的自定义配置
- 每个主题的配置完全独立，互不干扰
- 使用 JSON 格式存储，便于扩展和维护

## 工作原理

### 1. 后台保存流程

```
用户在后台修改配置
    ↓
themes.php 收集表单数据，添加 _theme 参数
    ↓
调用 save_theme_customize API
    ↓
API 读取 wp_themes 表中该主题的 theme_data
    ↓
解析 JSON，更新 custom_options 部分
    ↓
将更新后的 JSON 写回 theme_data 字段
```

### 2. 前台读取流程

```
用户访问前台页面
    ↓
主题模板调用 Theme::getCustomize()
    ↓
系统通过 Theme::getCurrentTheme() 获取当前激活的主题
    ↓
从 wp_themes 表读取该主题的 theme_data 字段
    ↓
解析 JSON，提取 custom_options
    ↓
返回配置值供模板使用
```

## 核心函数

### 1. 后台 API 函数（`admin/api.php`）

#### `getThemeCustomize(array $data = []): array`

获取主题的自定义配置

**参数**：
- `$data['theme']` - 主题名称（可选，默认使用当前激活的主题）

**返回**：
```php
[
    'success' => true,
    'data' => [
        'site_title' => 'My Website',
        'post_layout' => 'grid',
        // ... 其他配置
    ],
    'theme' => 'default'
]
```

#### `saveThemeCustomize(array $data): array`

保存主题的自定义配置

**参数**：
- `$data['_theme']` - 主题名称（必需）
- 其他键值对 - 要保存的配置项

**返回**：
```php
[
    'success' => true,
    'message' => '设置保存成功',
    'theme' => 'default'
]
```

### 2. Theme 类方法（`app/common/lib/Theme.php`）

#### `Theme::getCurrentTheme(): string`

获取当前激活的主题名称

#### `Theme::setCurrentTheme(string $theme): bool`

切换当前激活的主题

#### `Theme::getCustomize($key = null, $default = '', $theme = null): mixed`

获取主题的自定义设置

**参数**：
- `$key` - 配置键名（`null` 表示获取所有配置）
- `$default` - 默认值（当配置不存在时返回）
- `$theme` - 主题名称（`null` 表示使用当前激活的主题）

**示例**：
```php
// 获取单个配置
$siteTitle = Theme::getCustomize('site_title', '默认标题');

// 获取所有配置
$allSettings = Theme::getCustomize();

// 获取指定主题的配置
$fluxTitle = Theme::getCustomize('site_title', 'Flux', 'flux');
```

#### `Theme::setCustomize(array $data, $theme = null): bool`

保存主题的自定义设置

**参数**：
- `$data` - 配置数据数组
- `$theme` - 主题名称（可选，默认使用当前主题）

**示例**：
```php
Theme::setCustomize([
    'site_title' => '新标题',
    'post_layout' => 'grid'
], 'default');
```

## 使用示例

### 后台管理页面（`admin/themes.php`）

#### 加载主题配置

```javascript
// 加载指定主题的自定义配置
window.loadThemeCustomize = function(themeName) {
    var theme = themeName || currentActiveTheme || 'default';
    $.ajax({
        url: '/admin/api.php?action=get_theme_customize',
        type: 'GET',
        data: {theme: theme},
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                // 填充表单字段
                $.each(response.data, function(key, value) {
                    $('[name="' + key + '"]').val(value);
                });
                updatePreview(); // 更新预览
            }
        }
    });
}
```

#### 保存主题配置

```javascript
$('#customizeForm').on('submit', function(e) {
    e.preventDefault();
    var formData = $(this).serialize();
    // 添加主题名称
    formData += '&_theme=' + (currentActiveTheme || 'default');
    
    $.ajax({
        url: '/admin/api.php?action=save_theme_customize',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                layer.msg('设置保存成功', {icon: 1});
            } else {
                layer.msg('保存失败: ' + response.message, {icon: 5});
            }
        }
    });
});
```

### 前台主题模板

#### default 主题（`themes/default/index.php`）

```php
<?php
require_once dirname(dirname(__DIR__)) . '/app/common/lib/Theme.php';
use app\common\lib\Theme;

// 从当前主题的 theme_data 中读取配置
$siteTitle = Theme::getCustomize('site_title', 'WebmanPress');
$siteDescription = Theme::getCustomize('site_description', '一个简化版的 WordPress 内容管理系统');
$postLayout = Theme::getCustomize('post_layout', 'list');
$sidebarPosition = Theme::getCustomize('sidebar_position', 'right');
$footerText = Theme::getCustomize('footer_text', '&copy; ' . date('Y') . ' WebmanPress');
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($siteTitle); ?></title>
</head>
<body>
    <!-- 根据配置显示侧边栏位置 -->
    <div class="container <?php echo $sidebarPosition === 'left' ? 'sidebar-left' : 'sidebar-right'; ?>">
        <header>
            <h1><?php echo htmlspecialchars($siteTitle); ?></h1>
            <p><?php echo htmlspecialchars($siteDescription); ?></p>
        </header>
        
        <main>
            <!-- 根据配置选择文章布局 -->
            <?php if ($postLayout === 'grid'): ?>
                <div class="posts-grid">
                    <!-- 网格布局 -->
                </div>
            <?php else: ?>
                <div class="posts-list">
                    <!-- 列表布局 -->
                </div>
            <?php endif; ?>
        </main>
        
        <footer>
            <?php echo $footerText; ?>
        </footer>
    </div>
</body>
</html>
```

#### flux 主题（`themes/flux/index.php`）

```php
<?php
require_once dirname(dirname(__DIR__)) . '/app/common/lib/Theme.php';
use app\common\lib\Theme;

// flux 主题的配置读取方式相同
$siteTitle = Theme::getCustomize('site_title', 'Flux');
$siteDescription = Theme::getCustomize('site_description', '一个专注于内容与美学的现代化博客平台');
$footerText = Theme::getCustomize('footer_text', '&copy; ' . date('Y') . ' Flux');
?>
```

## 配置项示例

主题可以自定义以下配置项（示例）：

| 配置键 | 类型 | 说明 | 默认值 |
|--------|------|------|--------|
| `site_title` | string | 站点标题 | 主题名称 |
| `site_description` | string | 站点描述 | 空 |
| `post_layout` | string | 文章布局方式（list/grid） | list |
| `sidebar_position` | string | 侧边栏位置（left/right/none） | right |
| `footer_text` | string | 页脚文本 | © 年份 站点名称 |
| `home_layout` | string | 首页布局 | default |
| `post_list_layout` | string | 文章列表布局 | list |
| `custom_css` | string | 自定义CSS | 空 |
| `custom_js` | string | 自定义JS | 空 |

## 注意事项

1. **数据存储位置**：所有主题自定义配置都存储在 `wp_themes.theme_data` 字段的 JSON 中，不再是 `wp_options` 表
2. **自动主题检测**：前台模板中使用 `Theme::getCustomize()` 时不指定主题参数，系统会自动使用当前激活的主题
3. **配置隔离**：每个主题的配置完全独立，切换主题不会影响其他主题的配置
4. **默认值机制**：如果配置项不存在，可以提供一个默认值作为后备
5. **JSON 编码**：保存时使用 `JSON_UNESCAPED_UNICODE` 标志，确保中文字符正确存储
6. **数据库字段类型**：`theme_data` 是 `longtext` 类型，可以存储大量配置数据

## 测试验证

运行测试脚本验证功能：
```bash
php test-theme-customize.php
```

测试内容包括：
- ✅ 为不同主题保存独立的自定义配置
- ✅ 读取指定主题的配置
- ✅ 切换主题后自动读取对应主题的配置
- ✅ 获取主题的所有自定义配置
- ✅ 验证数据库存储结构（custom_options 在 theme_data 中）

## 数据库操作示例

### 直接查询主题配置

```sql
-- 查看某个主题的所有配置
SELECT theme_slug, theme_data 
FROM wp_themes 
WHERE theme_slug = 'default';

-- 在应用层解析后使用
```

### PHP 中直接操作

```php
$db = db();

// 获取主题的完整 theme_data
$theme = $db->fetchOne("SELECT theme_data FROM wp_themes WHERE theme_slug = 'default'");
$data = json_decode($theme['theme_data'], true);

// 访问自定义配置
$customOptions = $data['custom_options'] ?? [];
echo $customOptions['site_title'];
```

## 相关文件

- `admin/api.php` - API 函数定义（`getThemeCustomize`, `saveThemeCustomize`）
- `admin/themes.php` - 外观管理页面
- `app/common/lib/Theme.php` - Theme 工具类
- `themes/default/index.php` - default 主题模板
- `themes/flux/index.php` - flux 主题模板
- `test-theme-customize.php` - 功能测试脚本

## 更新日志

### v2.0 (当前版本)
- ✨ 将主题配置从 `wp_options` 表迁移到 `wp_themes.theme_data` 字段
- ✨ 使用 JSON 格式存储配置，支持更多配置项
- ✨ 每个主题的配置完全独立隔离
- ✨ 改进 `Theme::getCustomize()` 和 `Theme::setCustomize()` 方法
- ✨ 重写 `getThemeCustomize()` 和 `saveThemeCustomize()` API 函数

### v1.0 (旧版本)
- 使用 `wp_options` 表存储配置，键名格式：`theme_{主题名}_{配置名}`
