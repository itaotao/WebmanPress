# 文件上传类型限制功能说明

## 功能概述
为媒体库上传功能添加了完善的文件类型限制和友好的错误提示机制，确保系统安全并提升用户体验。

## 实现的功能

### 1. **前端验证** ⭐

#### 1.1 上传前验证
在文件选择后立即进行类型验证，阻止非法文件上传：

**允许的文件类型**：
- 📷 **图片**：JPG、PNG、GIF、BMP、WebP、SVG
- 📄 **文档**：PDF、Word（DOC/DOCX）、Excel（XLS/XLSX）、TXT
- 📦 **压缩包**：ZIP、RAR
- 🎥 **视频**：MP4、AVI
- 🎵 **音频**：MP3、WAV

#### 1.2 智能提示
当用户选择不支持的文件时：

1. **弹窗警告**：显示详细的错误信息
   - 红色警告图标和标题
   - 列出所有被拒绝的文件及其扩展名
   - 显示允许的文件类型说明
   
2. **智能处理**：
   - 如果混合了有效和无效文件，询问用户是否继续上传有效文件
   - 如果全部无效，只显示"知道了"按钮
   - 用户可以选择继续上传有效文件或取消

#### 1.3 上传区域提示
在上传区域底部添加了允许文件类型的说明文字：
```
支持格式：图片（JPG、PNG、GIF、BMP、WebP、SVG） | 
         文档（PDF、Word、Excel、TXT） | 
         压缩包（ZIP、RAR） | 
         视频（MP4、AVI） | 
         音频（MP3、WAV）
```

### 2. **后端验证** ⭐

#### 2.1 双重保障
即使前端验证被绕过，后端也会进行严格验证：

**验证顺序**：
1. ✅ 文件有效性检查
2. ✅ **文件大小限制**（新增）：最大50MB
3. ✅ **文件类型验证**：检查扩展名是否在白名单中
4. ✅ 文件移动和保存
5. ✅ 数据库记录

#### 2.2 详细错误信息
后端返回的错误信息包含：
- 文件名
- 失败原因
- 允许的文件类型列表

**示例错误信息**：
```json
{
  "success": false,
  "filename": "test.exe",
  "message": "不支持的文件类型（.exe）。允许的类型：图片（JPG、PNG、GIF、BMP、WebP、SVG）、文档（PDF、Word、Excel、TXT）、压缩包（ZIP、RAR）、视频（MP4、AVI）、音频（MP3、WAV）"
}
```

#### 2.3 文件大小限制
- **最大限制**：50MB
- **超限提示**：`文件大小超过限制（最大50MB）`
- **作用**：防止恶意上传大文件导致服务器资源耗尽

### 3. **用户体验优化** ⭐

#### 3.1 批量上传处理
支持同时上传多个文件，智能处理混合情况：

**场景1：全部有效**
```
上传成功 3 个文件 ✓
```

**场景2：部分有效**
```
弹窗提示：发现不支持的文件类型
- 列出被拒绝的文件
- 提示：其他 2 个文件将正常上传
- 按钮：[继续上传有效文件] [取消]
```

**场景3：全部无效**
```
弹窗提示：发现不支持的文件类型
- 列出所有被拒绝的文件
- 按钮：[知道了]
```

#### 3.2 上传结果统计
上传完成后显示详细统计：
- 成功数量
- 失败数量
- 失败原因（如有）

**显示效果**：
```
上传完成：成功 5 个，失败 2 个
```

## 技术实现

### 前端代码（admin/media.php）

```javascript
function uploadFiles(files) {
    // 允许的文件类型
    var allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg', 
                       'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 
                       'zip', 'rar', 'mp4', 'avi', 'mp3', 'wav'];
    
    // 分离有效和无效文件
    var invalidFiles = [];
    var validFiles = [];
    
    for (var i = 0; i < files.length; i++) {
        var ext = files[i].name.split('.').pop().toLowerCase();
        if (allowedExts.indexOf(ext) === -1) {
            invalidFiles.push({name: files[i].name, ext: ext});
        } else {
            validFiles.push(files[i]);
        }
    }
    
    // 如果有非法文件，弹窗提示
    if (invalidFiles.length > 0) {
        layer.open({
            type: 1,
            title: '文件类型错误',
            content: '详细的错误信息...',
            btn: ['继续上传有效文件', '取消'],
            yes: function() {
                performUpload(validFiles);
            }
        });
    } else {
        performUpload(files);
    }
}
```

### 后端代码（config/route.php）

```php
// 验证文件大小（限制为50MB）
$maxSize = 50 * 1024 * 1024;
if ($filesize > $maxSize) {
    $results[] = [
        'success' => false,
        'filename' => $originalName,
        'message' => '文件大小超过限制（最大50MB）'
    ];
    continue;
}

// 验证文件扩展名
$allowedExts = ['jpg', 'jpeg', 'png', /* ... */];
if (!in_array(strtolower($ext), $allowedExts)) {
    $results[] = [
        'success' => false,
        'filename' => $originalName,
        'message' => '不支持的文件类型（.' . $ext . '）...'
    ];
    continue;
}
```

## 安全特性

### 1. **白名单机制**
- 只允许明确列出的文件类型
- 任何未在白名单中的类型都被拒绝
- 防止恶意文件（.exe、.php、.sh等）上传

### 2. **大小限制**
- 防止大文件占用服务器资源
- 防止拒绝服务攻击（DoS）

### 3. **双重验证**
- 前端验证提升用户体验
- 后端验证确保安全
- 即使绕过前端，后端也会拦截

### 4. **扩展名验证**
- 检查文件扩展名而非MIME类型
- 更可靠的验证方式
- 防止MIME类型伪造

## 修改的文件

### 1. [admin/media.php](file://e:\Programs\WebmanPress\admin\media.php)
- 添加上传前文件类型验证
- 添加智能弹窗提示
- 优化上传结果统计
- 上传区域添加文件类型说明

### 2. [config/route.php](file://e:\Programs\WebmanPress\config\route.php)
- 添加文件大小限制（50MB）
- 增强错误提示信息
- 保持与前端一致的文件类型白名单

## 使用示例

### 场景1：上传合法文件
1. 选择 `photo.jpg`、`document.pdf`
2. 直接上传
3. 显示：`上传成功 2 个文件 ✓`

### 场景2：上传非法文件
1. 选择 `virus.exe`、`script.php`
2. 弹窗警告：
   ```
   ⚠️ 发现不支持的文件类型
   
   允许上传的文件类型：图片、文档、压缩包、视频、音频
   
   以下文件被拒绝：
   • virus.exe (.exe)
   • script.php (.php)
   
   [知道了]
   ```

### 场景3：混合上传
1. 选择 `image.png`、`data.xls`、`game.exe`
2. 弹窗提示：
   ```
   ⚠️ 发现不支持的文件类型
   
   以下文件被拒绝：
   • game.exe (.exe)
   
   ✓ 其他 2 个文件将正常上传
   
   [继续上传有效文件] [取消]
   ```
3. 点击"继续上传有效文件"
4. 上传 `image.png` 和 `data.xls`
5. 显示：`上传成功 2 个文件 ✓`

## 扩展建议

### 1. 按用户角色限制
```php
// 管理员可以上传更多类型
if ($userRole === 'admin') {
    $allowedExts = array_merge($allowedExts, ['psd', 'ai', 'sketch']);
}
```

### 2. 按文件类型分类限制大小
```php
// 图片限制10MB，视频限制100MB
$maxSizeMap = [
    'image' => 10 * 1024 * 1024,
    'video' => 100 * 1024 * 1024,
    'other' => 50 * 1024 * 1024
];
```

### 3. 病毒扫描
集成ClamAV等杀毒软件扫描上传文件

### 4. 文件内容验证
- 检查图片文件头（魔术数字）
- 验证文件完整性
- 防止伪装文件

## 测试清单

- [x] 上传允许的图片类型
- [x] 上传允许的文档类型
- [x] 上传允许的压缩包类型
- [x] 上传允许的视频类型
- [x] 上传允许的音频类型
- [x] 上传非法文件（.exe）
- [x] 上传非法文件（.php）
- [x] 混合上传（有效+无效）
- [x] 上传超大文件（>50MB）
- [x] 批量上传多个有效文件
- [x] 批量上传多个无效文件
- [x] 前端验证提示显示
- [x] 后端验证错误返回
- [x] 上传区域提示文字显示
