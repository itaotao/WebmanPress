<?php $currentPage = 'profile'; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>个人资料 - WebmanPress</title>
    <?php include __DIR__ . '/components/styles.php'; ?>
    <style>
        .profile-card {
            background: #fff;
            border: 1px solid #c3c4c7;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 2px 6px rgba(0, 0, 0, 0.02);
            margin: 20px;
            border-radius: 6px;
            overflow: hidden;
        }

        .profile-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f0f0f1;
            background: #f6f7f7;
        }

        .profile-card-header h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: #1d2327;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profile-card-header h3 i {
            font-size: 16px;
            color: #2271b1;
        }

        .profile-card-body {
            padding: 20px;
        }

        .avatar-section {
            display: flex;
            align-items: center;
            gap: 24px;
            margin-bottom: 28px;
            padding: 20px;
            background: linear-gradient(135deg, #f6f7f7 0%, #fff 100%);
            border-radius: 8px;
            border: 1px solid #e5e5e5;
        }

        .avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(0, 0, 0, 0.05);
            flex-shrink: 0;
        }

        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-info {
            flex: 1;
        }

        .avatar-info h4 {
            margin: 0 0 8px 0;
            font-size: 20px;
            font-weight: 600;
            color: #1d2327;
        }

        .avatar-info p {
            margin: 0;
            color: #646970;
            font-size: 13px;
        }

        .user-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
        }

        .info-item {
            padding: 12px 16px;
            background: #fff;
            border-radius: 6px;
            border: 1px solid #e5e5e5;
            transition: all 0.2s ease;
        }

        .info-item:hover {
            border-color: #2271b1;
            box-shadow: 0 2px 8px rgba(34, 113, 177, 0.08);
        }

        .info-item-label {
            font-size: 12px;
            color: #646970;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
        }

        .info-item-value {
            font-size: 15px;
            color: #1d2327;
            font-weight: 600;
        }

        .form-actions {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e5e5e5;
        }

        /* 移动端响应式 */
        @media screen and (max-width: 782px) {
            .profile-card {
                margin: 15px;
            }

            .avatar-section {
                flex-direction: column;
                text-align: center;
            }

            .form-table th {
                width: 100%;
                padding-bottom: 0;
            }

            .form-table td {
                padding-top: 6px;
            }

            .form-table th,
            .form-table td {
                display: block;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/components/header.php'; ?>
    <?php include __DIR__ . '/components/sidebar.php'; ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <h1 class="wp-heading-inline"><i class="bi bi-person-circle"></i> 个人资料</h1>
        <hr class="wp-header-end">

        <div class="profile-card">
            <div class="profile-card-header">
                <h3><i class="bi bi-info-circle"></i> 基本信息</h3>
            </div>
            <div class="profile-card-body">
                <div class="avatar-section">
                    <div class="avatar-preview">
                        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="头像" id="avatarPreview">
                    </div>
                    <div class="avatar-info">
                        <h4><?php echo htmlspecialchars($user['display_name']); ?></h4>
                        <p><i class="bi bi-person-badge"></i> 在下方修改头像URL</p>
                    </div>
                </div>

                <div class="user-info-grid">
                    <div class="info-item">
                        <div class="info-item-label"><i class="bi bi-person"></i> 用户名</div>
                        <div class="info-item-value"><?php echo htmlspecialchars($user['user_login']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-item-label"><i class="bi bi-envelope"></i> 邮箱</div>
                        <div class="info-item-value"><?php echo htmlspecialchars($user['user_email'] ?? '未设置'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-item-label"><i class="bi bi-calendar"></i> 注册时间</div>
                        <div class="info-item-value"><?php echo date('Y-m-d H:i', strtotime($user['user_registered'])); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-item-label"><i class="bi bi-key"></i> 用户ID</div>
                        <div class="info-item-value">#<?php echo $user['id']; ?></div>
                    </div>
                </div>

                <form id="profileForm">
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="display_name">显示名称</label>
                            </th>
                            <td>
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <input type="text" id="display_name" name="display_name" value="<?php echo htmlspecialchars($user['display_name']); ?>" class="regular-text">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="nickname">昵称</label>
                            </th>
                            <td>
                                <input type="text" id="nickname" name="nickname" value="<?php echo htmlspecialchars($nickname); ?>" class="regular-text">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="avatar_url">头像URL</label>
                            </th>
                            <td>
                                <input type="text" id="avatar_url" name="avatar_url" value="<?php echo htmlspecialchars($avatarUrl); ?>" class="regular-text" placeholder="输入头像图片URL">
                                <p class="description"><i class="bi bi-info-circle"></i> 输入一个图片URL地址作为您的头像</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="description">个人简介</label>
                            </th>
                            <td>
                                <textarea id="description" name="description" rows="5" cols="30" class="large-text" placeholder="介绍一下自己..."><?php echo htmlspecialchars($description); ?></textarea>
                                <p class="description"><i class="bi bi-info-circle"></i> 简单介绍一下自己</p>
                            </td>
                        </tr>
                    </table>

                    <div class="form-actions">
                        <button type="submit" class="button button-primary">
                            <span><i class="bi bi-check-lg"></i></span>
                            保存更改
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="profile-card">
            <div class="profile-card-header">
                <h3><i class="bi bi-shield-lock"></i> 修改密码</h3>
            </div>
            <div class="profile-card-body">
                <form id="passwordForm">
                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="current_password">当前密码</label>
                            </th>
                            <td>
                                <input type="password" id="current_password" name="current_password" class="regular-text" placeholder="请输入当前密码">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="new_password">新密码</label>
                            </th>
                            <td>
                                <input type="password" id="new_password" name="new_password" class="regular-text" placeholder="请输入新密码">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">
                                <label for="confirm_password">确认新密码</label>
                            </th>
                            <td>
                                <input type="password" id="confirm_password" name="confirm_password" class="regular-text" placeholder="请再次输入新密码">
                            </td>
                        </tr>
                    </table>

                    <div class="form-actions">
                        <button type="submit" class="button button-primary">
                            <span><i class="bi bi-key"></i></span>
                            修改密码
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/components/scripts.php'; ?>
    <script>
        // 头像预览
        document.querySelector('input[name="avatar_url"]').addEventListener('input', function() {
            const url = this.value;
            if (url) {
                document.getElementById('avatarPreview').setAttribute('src', url);
            }
        });

        // 更新个人资料
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const params = new URLSearchParams(formData).toString();

            fetch('/admin/profile/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: params
            })
            .then(response => response.text())
            .then(data => {
                try {
                    const res = typeof data === 'string' ? JSON.parse(data) : data;
                    if (res.success) {
                        alert('个人资料已更新');
                    } else {
                        alert(res.message || '更新失败');
                    }
                } catch (e) {
                    alert('操作成功');
                }
            })
            .catch(error => {
                alert('请求失败');
            });
        });

        // 修改密码
        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const newPassword = this.querySelector('input[name="new_password"]').value;
            const confirmPassword = this.querySelector('input[name="confirm_password"]').value;

            if (newPassword !== confirmPassword) {
                alert('两次输入的密码不一致');
                return;
            }

            if (newPassword.length < 6) {
                alert('密码长度至少6位');
                return;
            }

            const formData = new FormData(this);
            const params = new URLSearchParams(formData).toString();

            fetch('/admin/profile/password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: params
            })
            .then(response => response.text())
            .then(data => {
                try {
                    const res = typeof data === 'string' ? JSON.parse(data) : data;
                    if (res.success) {
                        alert('密码已修改');
                        document.getElementById('passwordForm').reset();
                    } else {
                        alert(res.message || '修改失败');
                    }
                } catch (e) {
                    alert('操作成功');
                    document.getElementById('passwordForm').reset();
                }
            })
            .catch(error => {
                alert('请求失败');
            });
        });
    </script>
</body>
</html>
