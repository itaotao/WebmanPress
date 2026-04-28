<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'WebmanPress 后台管理'; ?></title>

    <?php include __DIR__ . '/components/styles.php'; ?>
    <style>
        /* 调试信息样式 */
        .debug-info {
            background: #fff8e1;
            border: 1px solid #ffc107;
            padding: 15px;
            margin: 10px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 12px;
        }
        .debug-info h3 {
            margin: 0 0 10px 0;
            color: #f57c00;
        }
        .debug-row {
            margin: 5px 0;
        }
        .debug-label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }
        /* 欢迎面板特有样式 */
        .welcome-panel h2 {
            font-size: 16px;
            font-weight: 400;
            margin: 0 0 15px 0;
            color: var(--wp-text);
        }

        .welcome-panel-content {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .welcome-panel-column {
            flex: 1;
            min-width: 250px;
        }

        .welcome-panel-column h3 {
            font-size: 14px;
            font-weight: 600;
            margin: 0 0 10px 0;
        }

        .welcome-panel-column ul {
            list-style: none;
        }

        .welcome-panel-column li {
            margin-bottom: 6px;
        }

        .welcome-panel-column a {
            color: var(--wp-accent);
            text-decoration: none;
        }

        .welcome-panel-column a:hover {
            color: var(--wp-accent-hover);
        }

        .welcome-panel .button-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--wp-accent);
            color: #fff;
            padding: 6px 12px;
            border: none;
            border-radius: 3px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .welcome-panel .button-primary:hover {
            background: var(--wp-accent-hover);
        }

        /* 仪表盘小工具特有样式 */
        #dashboard-widgets-wrap {
            margin: 20px 20px 0 20px;
            padding-bottom: 20px;
        }

        #dashboard-widgets {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .postbox {
            background: var(--wp-card-bg);
            border: 1px solid var(--wp-border);
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.04);
        }

        .postbox-header {
            padding: 8px 12px;
            border-bottom: 1px solid var(--wp-border);
            display: flex;
            align-items: center;
        }

        .postbox-header h2 {
            font-size: 14px;
            font-weight: 600;
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }

        .postbox-header h2 span {
            margin-right: 8px;
        }

        .postbox .inside {
            padding: 12px;
        }

        /* 统计卡片特有样式 */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--wp-card-bg);
            border: 1px solid var(--wp-border);
            padding: 15px;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.04);
        }

        .stat-card .stat-icon {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .stat-card .stat-number {
            font-size: 28px;
            font-weight: 600;
            line-height: 1.2;
        }

        .stat-card .stat-label {
            color: var(--wp-text-muted);
            font-size: 13px;
            margin-top: 4px;
        }

        /* 仪表盘响应式样式 */
        @media screen and (max-width: 960px) {
            .dashboard-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            #dashboard-widgets {
                grid-template-columns: 1fr;
            }
        }

        @media screen and (max-width: 600px) {
            .dashboard-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/components/header.php'; ?>
    <?php include __DIR__ . '/components/sidebar.php'; ?>

    <!-- 主内容 -->
    <div id="wpcontent">
        <h1 class="wp-heading-inline"><i class="bi bi-speedometer2"></i> 仪表盘</h1>
        <hr class="wp-header-end">

        <!-- 欢迎面板 -->
        <div class="welcome-panel">
            <h2><i class="bi bi-house-door"></i> 欢迎使用 WebmanPress！</h2>
            <div class="welcome-panel-content">
                <div class="welcome-panel-column">
                    <h3>开始使用</h3>
                    <ul>
                        <li><a href="/admin/post-new"><i class="bi bi-pencil-square"></i> 撰写您的第一篇博客文章</a></li>
                        <li><a href="/admin/options/general"><i class="bi bi-gear"></i> 设置您的站点标题</a></li>
                        <li><a href="/admin/themes"><i class="bi bi-palette"></i> 选择您的主题</a></li>
                    </ul>
                </div>
                <div class="welcome-panel-column">
                    <h3>下一步</h3>
                    <ul>
                        <li><a href="/admin/post-new" class="button-primary">
                                <span><i class="bi bi-pencil"></i></span>
                                写文章
                            </a></li>
                        <li><a href="/admin/page-new"><i class="bi bi-file-earmark-plus"></i> 添加一个页面</a></li>
                        <li><a href="/" target="_blank"><i class="bi bi-box-arrow-up-right"></i> 查看您的站点</a></li>
                    </ul>
                </div>
                <div class="welcome-panel-column">
                    <h3>更多操作</h3>
                    <ul>
                        <li><a href="/admin/media"><i class="bi bi-image"></i> 管理媒体文件</a></li>
                        <li><a href="/admin/users"><i class="bi bi-people"></i> 查看用户</a></li>
                        <li><a href="/admin/options/general"><i class="bi bi-sliders"></i> 更改设置</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 统计卡片 -->
        <div id="dashboard-widgets-wrap">
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-file-text"></i></div>
                    <div class="stat-number" id="postsCount">-</div>
                    <div class="stat-label">篇文章</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-file-earmark"></i></div>
                    <div class="stat-number" id="pagesCount">-</div>
                    <div class="stat-label">个页面</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-chat-dots"></i></div>
                    <div class="stat-number" id="commentsCount">-</div>
                    <div class="stat-label">条评论</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                    <div class="stat-number" id="usersCount">-</div>
                    <div class="stat-label">位用户</div>
                </div>
            </div>

            <!-- 仪表盘小工具 -->
            <div id="dashboard-widgets">
                <!-- 最近文章 -->
                <div class="postbox">
                    <div class="postbox-header">
                        <h2><span><i class="bi bi-clock-history"></i></span>最近文章</h2>
                    </div>
                    <div class="inside">
                        <div id="recentPostsLoading" class="loading-spinner">
                            <div class="spinner"></div>
                        </div>
                        <div id="recentPostsContent" style="display: none;">
                            <table class="widefat">
                                <thead>
                                    <tr>
                                        <th>标题</th>
                                        <th>日期</th>
                                        <th>状态</th>
                                    </tr>
                                </thead>
                                <tbody id="recentPostsTableBody">
                                </tbody>
                            </table>
                        </div>
                        <div id="recentPostsEmpty" class="empty-state" style="display: none;">
                            <i class="bi bi-inbox"></i>
                            <p>暂无文章</p>
                            <a href="/admin/post-new" class="button-primary">写第一篇文章</a>
                        </div>
                    </div>
                </div>

                <!-- 系统信息 -->
                <div class="postbox">
                    <div class="postbox-header">
                        <h2><span><i class="bi bi-info-circle"></i></span>系统信息</h2>
                    </div>
                    <div class="inside">
                        <div id="systemInfoLoading" class="loading-spinner">
                            <div class="spinner"></div>
                        </div>
                        <ul class="system-info-list" id="systemInfoContent" style="display: none;">
                            <li>
                                <span class="label"><i class="bi bi-cpu"></i> PHP版本</span>
                                <span class="value" id="phpVersion">-</span>
                            </li>
                            <li>
                                <span class="label"><i class="bi bi-database"></i> MySQL版本</span>
                                <span class="value" id="mysqlVersion">-</span>
                            </li>
                            <li>
                                <span class="label"><i class="bi bi-server"></i> 服务器</span>
                                <span class="value" id="serverInfo">-</span>
                            </li>
                            <li>
                                <span class="label"><i class="bi bi-window"></i> 操作系统</span>
                                <span class="value" id="osInfo">-</span>
                            </li>
                            <li>
                                <span class="label"><i class="bi bi-code-slash"></i> Webman版本</span>
                                <span class="value" id="webmanVersion">-</span>
                            </li>
                            <li>
                                <span class="label"><i class="bi bi-wordpress"></i> WebmanPress</span>
                                <span class="value" id="webmanpressVersion">-</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>

    <?php include __DIR__ . '/components/scripts.php'; ?>

    <script>
        // 仪表盘数据加载
        $(document).ready(function() {
            loadDashboardData();
            loadUserInfo();
        });

        function loadDashboardData() {
            loadStats();
            loadRecentPosts();
            loadSystemInfo();
        }

        function loadUserInfo() {
            $.get('/admin/api/dashboard/check-auth', function(response) {
                if (response.success && response.authenticated && response.user) {
                    $('#headerUsername').text(response.user.display_name);
                }
            });
        }

        function loadStats() {
            $.get('/admin/api/dashboard/stats', function(response) {
                if (response && response.success) {
                    var data = response.data;
                    $('#postsCount').text(data.posts || 0);
                    $('#pagesCount').text(data.pages || 0);
                    $('#commentsCount').text(data.comments || 0);
                    $('#usersCount').text(data.users || 0);
                }
            });
        }

        function loadRecentPosts() {
            $.get('/admin/api/dashboard/recent-posts', {
                limit: 5
            }, function(response) {
                $('#recentPostsLoading').hide();

                if (response.success && response.data.length > 0) {
                    var tbody = $('#recentPostsTableBody');
                    tbody.empty();

                    response.data.forEach(function(post) {
                        var statusBadge = '';
                        if (post.post_status === 'publish') {
                            statusBadge = '<span class="status-publish">已发布</span>';
                        } else if (post.post_status === 'draft') {
                            statusBadge = '<span class="status-draft">草稿</span>';
                        } else if (post.post_status === 'pending') {
                            statusBadge = '<span class="status-pending">待审核</span>';
                        } else {
                            statusBadge = '<span class="status-draft">' + post.post_status + '</span>';
                        }

                        var title = post.post_title.length > 30 ?
                            post.post_title.substring(0, 30) + '...' :
                            post.post_title;

                        var date = new Date(post.post_date);
                        var formattedDate = date.getFullYear() + '-' +
                            String(date.getMonth() + 1).padStart(2, '0') + '-' +
                            String(date.getDate()).padStart(2, '0');

                        var row = '<tr>' +
                            '<td><a href="/admin/post-edit?id=' + post.ID + '" style="color: var(--wp-accent); text-decoration: none;">' + escapeHtml(title) + '</a></td>' +
                            '<td>' + formattedDate + '</td>' +
                            '<td>' + statusBadge + '</td>' +
                            '</tr>';

                        tbody.append(row);
                    });

                    $('#recentPostsContent').show();
                } else {
                    $('#recentPostsEmpty').show();
                }
            }).fail(function() {
                $('#recentPostsLoading').hide();
                $('#recentPostsEmpty').show();
            });
        }

        function loadSystemInfo() {
            $.get('/admin/api/dashboard/system-info', function(response) {
                $('#systemInfoLoading').hide();

                if (response.success) {
                    var data = response.data;
                    $('#phpVersion').text(data.php_version);
                    $('#mysqlVersion').text(data.mysql_version);
                    $('#serverInfo').text(data.server_info.substring(0, 25));
                    $('#osInfo').text(data.os);
                    $('#webmanVersion').text(data.webman_version);
                    $('#webmanpressVersion').text(data.webmanpress_version);

                    $('#systemInfoContent').show();
                }
            }).fail(function() {
                $('#systemInfoLoading').hide();
            });
        }

        function escapeHtml(text) {
            if (!text) return '';
            var map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return String(text).replace(/[&<>"']/g, function(m) {
                return map[m];
            });
        }


    </script>

    <?php include __DIR__ . '/components/footer.php'; ?>
    </content>