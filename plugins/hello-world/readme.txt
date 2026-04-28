=== Hello World 示例插件 ===
Contributors: webmanpress-team
Tags: example, demo, tutorial, beginner
Requires at least: 1.0
Tested up to: 1.0.0
Stable tag: 1.0.0
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

这是一个示例插件，用于演示如何开发 WebmanPress 插件。

== 描述 ==

Hello World 插件是一个简单的示例插件，展示了 WebmanPress 插件开发的基本概念和最佳实践。

**功能特性：**

* 在单篇文章末尾添加问候语
* 在页面头部添加自定义 meta 标签
* 提供短代码 [hello] 用于显示问候语
* 包含完整的激活/停用/卸载钩子示例
* 提供辅助函数示例（选项管理、短代码处理等）

**学习要点：**

1. 插件头部注释的标准格式
2. 如何使用 Hook 系统（add_action 和 add_filter）
3. 插件生命周期管理（激活、停用、卸载）
4. 短代码的开发和使用
5. 选项的增删改查操作
6. 数据安全和转义处理

== 安装 ==

1. 将 `hello-world` 文件夹上传到 `/plugins/` 目录
2. 在后台"插件"页面激活"Hello World 示例插件"
3. 访问任意文章即可看到效果

或者使用短代码：

在文章中插入 `[hello]` 或 `[hello name="YourName"]`

== 常见问题 ==

= 如何修改问候语文本？ =

编辑 `hello-world.php` 文件，找到 `Hook::add_filter('the_content', ...)` 部分，修改 `$greeting` 变量的内容。

= 短代码如何使用？ =

在文章编辑器中输入 `[hello]` 即可显示默认问候语，或使用 `[hello name="张三"]` 自定义名称。

= 如何禁用插件？ =

在后台"插件"页面找到"Hello World 示例插件"，点击"停用"按钮即可。

== 代码示例 ==

=== 添加动作钩子 ===

```php
use app\common\Hook;

// 在 wp_head 钩子中添加自定义代码
Hook::add_action('wp_head', function() {
    echo '<meta name="custom" content="value">';
});
```

=== 添加过滤器钩子 ===

```php
// 修改文章内容
Hook::add_filter('the_content', function($content) {
    return $content . '<p>自定义内容</p>';
});
```

=== 注册短代码 ===

```php
add_shortcode('my_shortcode', function($atts) {
    return '短代码输出内容';
});
```

== 更新日志 ==

= 1.0.0 =
* 首次发布
* 基础功能实现
* 完整的文档和示例

== 升级注意事项 ==

这是初始版本，无需升级。

== 常见问题 ==

这个插件是纯教学用途，不会对你的网站造成任何影响。如需删除，直接停用并删除插件文件即可。
