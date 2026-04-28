# WebmanPress Bootstrap 快速参考手册

## 📦 已引入的库（CDN）

```html
<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.1/dist/bootstrap-table.min.css">

<!-- JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.1/dist/bootstrap-table.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.1/dist/locale/bootstrap-table-zh-CN.min.js"></script>
```

---

## 🏗️ 页面模板

### 基础页面结构
```php
<?php
$currentPage = 'page-name';
$pageTitle = '页面标题 - WebmanPress';
include __DIR__ . '/../app/admin/view/components/header.php';
?>

<!-- 内容 -->

<?php include __DIR__ . '/../app/admin/view/components/footer.php'; ?>
```

### 卡片布局
```html
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-icon me-2"></i>标题</h5>
    </div>
    <div class="card-body">
        内容...
    </div>
</div>
```

### 统计卡片
```html
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
                <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                    <i class="bi bi-icon text-primary fs-3"></i>
                </div>
            </div>
            <div class="flex-grow-1 ms-3">
                <h6 class="text-muted mb-1">标签</h6>
                <h3 class="mb-0 fw-bold">数值</h3>
            </div>
        </div>
    </div>
</div>
```

---

## 📊 Bootstrap Table

### 基础用法
```html
<table id="tableId" 
       data-toggle="table"
       data-search="true"
       data-pagination="true"
       data-page-size="20">
    <thead>
        <tr>
            <th data-field="id">ID</th>
            <th data-field="name">名称</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>测试</td>
        </tr>
    </tbody>
</table>
```

### 常用配置
```javascript
data-search="true"              // 搜索
data-pagination="true"          // 分页
data-show-columns="true"        // 列选择
data-show-refresh="true"        // 刷新按钮
data-striped="true"             // 条纹样式
data-sortable="true"            // 可排序
data-page-size="20"             // 每页条数
data-side-pagination="client"   // 客户端分页
```

### 自定义格式化
```javascript
function statusFormatter(value, row, index) {
    return value === 1 ? 
        '<span class="badge bg-success">启用</span>' : 
        '<span class="badge bg-danger">禁用</span>';
}

function actionFormatter(value, row, index) {
    return '<button class="btn btn-sm btn-primary">编辑</button>';
}
```

### 事件处理
```javascript
window.actionEvents = {
    'click .edit-btn': function(e, value, row, index) {
        console.log('编辑', row.id);
    },
    'click .delete-btn': function(e, value, row, index) {
        if (confirm('确定删除？')) {
            $('#tableId').bootstrapTable('remove', {
                field: 'id',
                values: [row.id]
            });
        }
    }
};
```

---

## 🎨 常用Bootstrap类

### 间距
```
m-0, m-1, m-2, m-3, m-4, m-5     // margin
p-0, p-1, p-2, p-3, p-4, p-5     // padding
mt-3, mb-3, ms-3, me-3           // 方向性间距
mx-auto                           // 水平居中
g-3                               // 栅格间距
```

### 颜色
```
text-primary, text-success, text-danger, text-warning, text-info
bg-primary, bg-success, bg-danger, bg-warning, bg-info
bg-opacity-10, bg-opacity-25, bg-opacity-50, bg-opacity-75
```

### 布局
```
d-flex, d-grid, d-block, d-none
justify-content-between, justify-content-center
align-items-center, align-items-start
flex-wrap, flex-column
w-100, h-100                      // 宽高
```

### 响应式
```
col-12, col-md-6, col-lg-4, col-xl-3
d-none d-md-block                 // 中等屏幕以上显示
d-block d-md-none                 // 仅小屏幕显示
```

### 组件
```
card, card-header, card-body, card-footer
btn, btn-primary, btn-sm, btn-lg
badge, badge bg-success
table, table-hover, table-striped
form-control, form-select
alert, alert-success
```

### 效果
```
shadow-sm, shadow, shadow-lg       // 阴影
rounded, rounded-circle, rounded-pill // 圆角
fw-bold, fw-normal, fw-light       // 字重
fs-1 to fs-6                       // 字体大小
opacity-50, opacity-75             // 透明度
```

---

## 🔤 Bootstrap Icons

### 常用图标
```html
<i class="bi bi-house"></i>         <!-- 首页 -->
<i class="bi bi-file-text"></i>     <!-- 文章 -->
<i class="bi bi-image"></i>         <!-- 图片 -->
<i class="bi bi-people"></i>        <!-- 用户 -->
<i class="bi bi-chat-dots"></i>     <!-- 评论 -->
<i class="bi bi-gear"></i>          <!-- 设置 -->
<i class="bi bi-pencil"></i>        <!-- 编辑 -->
<i class="bi bi-trash"></i>         <!-- 删除 -->
<i class="bi bi-plus-circle"></i>   <!-- 添加 -->
<i class="bi bi-search"></i>        <!-- 搜索 -->
<i class="bi bi-check-circle"></i>  <!-- 成功 -->
<i class="bi bi-x-circle"></i>      <!-- 错误 -->
<i class="bi bi-exclamation-triangle"></i> <!-- 警告 -->
<i class="bi bi-info-circle"></i>   <!-- 信息 -->
```

完整图标列表: https://icons.getbootstrap.com/

---

## 📱 响应式断点

```
xs: < 576px    (手机)
sm: ≥ 576px    (大手机)
md: ≥ 768px    (平板)
lg: ≥ 992px    (桌面)
xl: ≥ 1200px   (大桌面)
xxl: ≥ 1400px  (超大桌面)
```

### 示例
```html
<!-- 手机1列，平板2列，桌面3列 -->
<div class="row">
    <div class="col-12 col-md-6 col-lg-4">内容</div>
</div>
```

---

## 🎯 最佳实践

### 1. 表单
```html
<form>
    <div class="mb-3">
        <label class="form-label">标签</label>
        <input type="text" class="form-control" placeholder="提示文字">
    </div>
    <button type="submit" class="btn btn-primary">提交</button>
</form>
```

### 2. 按钮组
```html
<div class="btn-group btn-group-sm">
    <button class="btn btn-outline-primary"><i class="bi bi-pencil"></i></button>
    <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
</div>
```

### 3. 徽章
```html
<span class="badge bg-success">成功</span>
<span class="badge bg-warning text-dark">警告</span>
<span class="badge bg-danger">危险</span>
<span class="badge bg-secondary">次要</span>
```

### 4. 网格布局
```html
<div class="row g-4">
    <div class="col-md-6">左列</div>
    <div class="col-md-6">右列</div>
</div>
```

### 5. 工具栏
```html
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">标题</h5>
    <button class="btn btn-primary">操作</button>
</div>
```

---

## ⚡ jQuery常用操作

### DOM操作
```javascript
// 选择元素
$('#id')
$('.class')
$('element')

// 事件绑定
$('#btn').on('click', function() { });
$(document).on('click', '.dynamic-element', function() { });

// 显示/隐藏
$('#element').show();
$('#element').hide();
$('#element').toggle();

// 添加/移除类
$('#element').addClass('active');
$('#element').removeClass('active');
$('#element').toggleClass('active');
```

### AJAX
```javascript
$.ajax({
    url: '/api/endpoint',
    method: 'POST',
    data: { key: 'value' },
    success: function(response) {
        console.log('成功', response);
    },
    error: function(xhr, status, error) {
        console.error('失败', error);
    }
});
```

### Fetch API（推荐）
```javascript
fetch('/api/endpoint', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ key: 'value' })
})
.then(response => response.json())
.then(data => console.log('成功', data))
.catch(error => console.error('失败', error));
```

---

## 🐛 调试技巧

### 检查库加载
```javascript
console.log('jQuery:', typeof $ !== 'undefined');
console.log('Bootstrap:', typeof bootstrap !== 'undefined');
console.log('BootstrapTable:', typeof $.fn.bootstrapTable !== 'undefined');
```

### 查看表格数据
```javascript
var data = $('#tableId').bootstrapTable('getData');
console.log('表格数据:', data);
```

### 刷新表格
```javascript
$('#tableId').bootstrapTable('refresh');
```

### 清空表格
```javascript
$('#tableId').bootstrapTable('removeAll');
```

---

## 📚 常用链接

- Bootstrap文档: https://getbootstrap.com/docs/5.3/
- Bootstrap Table文档: https://bootstrap-table.com/
- Bootstrap Icons: https://icons.getbootstrap.com/
- jQuery文档: https://api.jquery.com/
- WebmanPress规范: 查看项目记忆

---

**最后更新**: 2026-04-19  
**版本**: v1.0.0