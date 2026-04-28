# WebmanPress 后台 Bootstrap 5 改造说明

## 📋 改造概述

本次改造将WebmanPress后台管理系统从 **Layui** 框架全面升级到 **Bootstrap 5 + jQuery**，并使用 **Bootstrap Table** 作为表格组件。

## ✨ 主要改进

### 1. 技术栈升级
- ✅ **前端框架**: Layui → Bootstrap 5.3.0
- ✅ **JavaScript库**: 原生JS → jQuery 3.7.0
- ✅ **表格组件**: 自定义表格 → Bootstrap Table 1.22.1
- ✅ **图标库**: Font Awesome → Bootstrap Icons 1.11.0
- ✅ **响应式**: 更完善的移动端适配

### 2. 视觉优化
- 🎨 现代化的卡片式设计
- 🎨 更优雅的阴影和圆角效果
- 🎨 平滑的过渡动画
- 🎨 统一的色彩体系
- 🎨 更好的视觉层次

### 3. 功能增强
- 📊 Bootstrap Table内置搜索、排序、分页
- 📊 列显示/隐藏控制
- 📊 数据导出支持（可扩展）
- 📊 响应式表格自动适配
- 📊 更友好的交互体验

## 📁 文件结构

```
WebmanPress/
├── admin/                          # 后台页面目录
│   ├── index.php                  # 仪表盘（已改造）
│   ├── posts.php                  # 文章列表（已改造，使用Bootstrap Table）
│   ├── components/                # 共享组件
│   │   ├── header.php            # 头部导航（Bootstrap版本）
│   │   └── sidebar.php           # 侧边栏（Bootstrap版本）
│   └── ...                        # 其他页面待改造
├── app/admin/view/components/     # MVC视图组件
│   ├── header.php                 # 页面头部模板（Bootstrap版本）
│   ├── sidebar.php                # 侧边栏模板（Bootstrap版本）
│   └── footer.php                 # 页面底部模板（引入所有库）
└── public/assets/css/
    └── admin.css                  # 自定义样式（Bootstrap增强）
```

## 🚀 快速开始

### 1. 已完成改造的页面

#### 仪表盘 (admin/index.php)
- ✅ 统计卡片展示
- ✅ 最近文章列表
- ✅ 系统信息面板
- ✅ 快捷操作按钮

#### 文章管理 (admin/posts.php)
- ✅ Bootstrap Table实现
- ✅ 搜索、排序、分页
- ✅ 状态徽章显示
- ✅ 批量操作支持

### 2. 使用Bootstrap Table

```php
<table id="postsTable" 
       data-toggle="table"
       data-search="true"
       data-pagination="true"
       data-page-size="20"
       data-show-columns="true"
       data-show-refresh="true">
    <thead class="table-light">
        <tr>
            <th data-field="ID" data-sortable="true">ID</th>
            <th data-field="title" data-sortable="true">标题</th>
            <th data-field="action" data-formatter="actionFormatter">操作</th>
        </tr>
    </thead>
    <tbody>
        <!-- 数据行 -->
    </tbody>
</table>

<script>
// 自定义格式化函数
function actionFormatter(value, row, index) {
    return '<a href="/edit?id=' + row.ID + '" class="btn btn-sm btn-primary">编辑</a>';
}
</script>
```

### 3. 创建新页面模板

```php
<?php
$currentPage = 'your-page';  // 用于侧边栏高亮
$pageTitle = '页面标题 - WebmanPress';

include __DIR__ . '/../app/admin/view/components/header.php';
?>

<!-- 你的页面内容 -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">标题</h5>
    </div>
    <div class="card-body">
        内容...
    </div>
</div>

<?php include __DIR__ . '/../app/admin/view/components/footer.php'; ?>
```

## 📖 Bootstrap 常用类参考

### 布局类
- `container-fluid`: 全宽容器
- `row`: 行
- `col-md-6`: 中等屏幕占6列
- `d-flex`: Flexbox布局
- `justify-content-between`: 两端对齐
- `align-items-center`: 垂直居中

### 间距类
- `m-3`: 外边距（margin）
- `p-3`: 内边距（padding）
- `mt-4`: 上外边距
- `mb-2`: 下外边距
- `mx-auto`: 水平居中
- `g-4`: 栅格间距

### 颜色类
- `text-primary`: 主色文字
- `bg-success`: 成功背景色
- `border-0`: 无边框
- `shadow-sm`: 小阴影

### 组件类
- `card`: 卡片
- `btn btn-primary`: 主按钮
- `badge bg-success`: 成功徽章
- `table table-hover`: 悬停表格

## 🔧 待改造页面清单

以下页面需要按照相同模式进行改造：

- [ ] categories.php - 分类管理
- [ ] comments.php - 评论管理
- [ ] media.php - 媒体库
- [ ] pages.php - 页面管理
- [ ] users.php - 用户管理
- [ ] tags.php - 标签管理
- [ ] plugins.php - 插件管理
- [ ] themes.php - 主题管理
- [ ] menus.php - 菜单管理
- [ ] widgets.php - 小工具
- [ ] options.php - 设置
- [ ] seo.php - SEO设置
- [ ] profile.php - 个人资料
- [ ] post-new.php - 新建文章
- [ ] page-new.php - 新建页面
- [ ] user-new.php - 新建用户

## 💡 改造步骤

1. **更新页面头部**
   ```php
   $currentPage = 'page-name';
   $pageTitle = '页面标题';
   include __DIR__ . '/../app/admin/view/components/header.php';
   ```

2. **替换HTML结构**
   - 移除所有Layui相关类
   - 使用Bootstrap网格系统
   - 使用Bootstrap组件（card、table、form等）

3. **更新表格**
   - 添加`data-toggle="table"`属性
   - 配置Bootstrap Table选项
   - 实现自定义formatter函数

4. **更新表单**
   - 使用Bootstrap表单类
   - 添加表单验证
   - 统一按钮样式

5. **添加页面底部**
   ```php
   <?php include __DIR__ . '/../app/admin/view/components/footer.php'; ?>
   ```

## 🎯 最佳实践

### 1. 表格使用
```html
<!-- 推荐：使用Bootstrap Table -->
<table data-toggle="table" data-search="true" data-pagination="true">
    ...
</table>
```

### 2. 卡片布局
```html
<!-- 推荐：统一使用卡片包裹内容 -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-icon me-2"></i>标题</h5>
    </div>
    <div class="card-body">
        内容...
    </div>
</div>
```

### 3. 按钮组
```html
<!-- 推荐：使用按钮组 -->
<div class="btn-group btn-group-sm">
    <button class="btn btn-outline-primary"><i class="bi bi-pencil"></i></button>
    <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
</div>
```

### 4. 状态徽章
```html
<!-- 推荐：使用语义化徽章 -->
<span class="badge bg-success">已发布</span>
<span class="badge bg-warning text-dark">待审核</span>
<span class="badge bg-secondary">草稿</span>
```

## ⚠️ 注意事项

1. **CDN依赖**: 所有库通过CDN引入，确保网络可访问
2. **浏览器兼容**: Bootstrap 5需要现代浏览器（IE不支持）
3. **jQuery依赖**: Bootstrap Table需要jQuery
4. **响应式测试**: 在所有页面完成后进行完整的响应式测试
5. **权限控制**: 保持原有的PHP权限检查逻辑不变

## 📚 参考资源

- [Bootstrap 5 文档](https://getbootstrap.com/docs/5.3/)
- [Bootstrap Table 文档](https://bootstrap-table.com/)
- [Bootstrap Icons](https://icons.getbootstrap.com/)
- [jQuery 文档](https://api.jquery.com/)

## 🔄 回滚方案

如需回滚到Layui版本：
1. 恢复`admin/components/`目录下的原始文件
2. 恢复`app/admin/view/components/`目录下的原始文件
3. 恢复`public/assets/css/admin.css`原始版本
4. 逐个恢复已改造的页面文件

## 📞 技术支持

如有问题，请查看：
1. 浏览器控制台错误信息
2. Bootstrap Table配置是否正确
3. jQuery是否成功加载
4. CDN资源是否可访问

---

**最后更新**: 2026-04-19  
**版本**: Bootstrap 5.3.0 + jQuery 3.7.0 + Bootstrap Table 1.22.1