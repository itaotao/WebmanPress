<!-- 侧边栏 -->
<div id="adminmenu">
    <div style="padding-bottom: 36px;">
        <div style="padding: 10px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 6px;">
            <span style="color: #fff; font-size: 16px; font-weight: 600;"><i class="bi bi-wordpress"></i> <span class="brand-text">WebmanPress</span></span>
        </div>
        <div class="wp-menu-separator"></div>

        <!-- 仪表盘 - 所有用户都能看到 -->
        <div class="wp-has-submenu <?php echo ($currentPage ?? '') === 'dashboard' ? 'current' : ''; ?>">
            <a href="/admin/">
                <span class="wp-menu-image"><i class="bi bi-speedometer2"></i></span>
                <span class="menu-text">仪表盘</span>
            </a>
        </div>

        <?php if (current_user_can('edit_posts')): ?>
        <!-- 文章 - 需要编辑文章权限 -->
        <div class="wp-has-submenu <?php echo in_array($currentPage ?? '', ['posts', 'post-new', 'categories', 'tags']) ? 'menu-open current' : ''; ?>" id="postsSubmenu">
            <a href="javascript:void(0);" onclick="toggleSubmenu('postsSubmenu')">
                <span class="wp-menu-image"><i class="bi bi-file-text"></i></span>
                <span class="menu-text">文章</span>
                <span class="wp-menu-arrow"><i class="bi bi-chevron-down"></i></span>
            </a>
            <div class="wp-submenu">
                <ul>
                    <li class="<?php echo ($currentPage ?? '') === 'posts' ? 'current' : ''; ?>">
                        <a href="/admin/posts"><i class="bi bi-list-ul"></i> 所有文章</a>
                    </li>
                    <li class="<?php echo ($currentPage ?? '') === 'post-new' ? 'current' : ''; ?>">
                        <a href="/admin/post/new"><i class="bi bi-pencil"></i> 写文章</a>
                    </li>
                    <?php if (current_user_can('manage_categories')): ?>
                    <li class="<?php echo ($currentPage ?? '') === 'categories' ? 'current' : ''; ?>">
                        <a href="/admin/categories"><i class="bi bi-folder"></i> 分类目录</a>
                    </li>
                    <li class="<?php echo ($currentPage ?? '') === 'tags' ? 'current' : ''; ?>">
                        <a href="/admin/tags"><i class="bi bi-tags"></i> 标签</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <?php if (current_user_can('upload_files')): ?>
        <!-- 媒体 - 需要上传文件权限 -->
        <div class="wp-has-submenu <?php echo ($currentPage ?? '') === 'media' ? 'current' : ''; ?>">
            <a href="/admin/media">
                <span class="wp-menu-image"><i class="bi bi-image"></i></span>
                <span class="menu-text">媒体</span>
            </a>
        </div>
        <?php endif; ?>

        <?php if (current_user_can('edit_pages')): ?>
        <!-- 页面 - 需要编辑页面权限 -->
        <div class="wp-has-submenu <?php echo in_array($currentPage ?? '', ['pages', 'page-new', 'page-edit']) ? 'menu-open current' : ''; ?>" id="pagesSubmenu">
            <a href="javascript:void(0);" onclick="toggleSubmenu('pagesSubmenu')">
                <span class="wp-menu-image"><i class="bi bi-file-earmark"></i></span>
                <span class="menu-text">页面</span>
                <span class="wp-menu-arrow"><i class="bi bi-chevron-down"></i></span>
            </a>
            <div class="wp-submenu">
                <ul>
                    <li class="<?php echo in_array($currentPage ?? '', ['pages', 'page-edit']) ? 'current' : ''; ?>">
                        <a href="/admin/pages"><i class="bi bi-list-ul"></i> 所有页面</a>
                    </li>
                    <li class="<?php echo ($currentPage ?? '') === 'page-new' ? 'current' : ''; ?>">
                        <a href="/admin/page-new"><i class="bi bi-plus-circle"></i> 新建页面</a>
                    </li>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <?php if (current_user_can('moderate_comments')): ?>
        <!-- 评论 - 需要审核评论权限 -->
        <div class="wp-has-submenu <?php echo ($currentPage ?? '') === 'comments' ? 'current' : ''; ?>">
            <a href="/admin/comments">
                <span class="wp-menu-image"><i class="bi bi-chat-dots"></i></span>
                <span class="menu-text">评论</span>
            </a>
        </div>
        <?php endif; ?>

        <?php if (current_user_can('list_users')): ?>
        <!-- 用户 - 需要管理用户权限 -->
        <div class="wp-has-submenu <?php echo in_array($currentPage ?? '', ['users', 'user-new']) ? 'menu-open current' : ''; ?>" id="usersSubmenu">
            <a href="javascript:void(0);" onclick="toggleSubmenu('usersSubmenu')">
                <span class="wp-menu-image"><i class="bi bi-people"></i></span>
                <span class="menu-text">用户</span>
                <span class="wp-menu-arrow"><i class="bi bi-chevron-down"></i></span>
            </a>
            <div class="wp-submenu">
                <ul>
                    <li class="<?php echo ($currentPage ?? '') === 'users' ? 'current' : ''; ?>">
                        <a href="/admin/users"><i class="bi bi-list-ul"></i> 所有用户</a>
                    </li>
                    <?php if (current_user_can('create_users')): ?>
                    <li class="<?php echo ($currentPage ?? '') === 'user-new' ? 'current' : ''; ?>">
                        <a href="/admin/user-new"><i class="bi bi-person-plus"></i> 添加用户</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <?php if (current_user_can('manage_options')): ?>
        <!-- 设置 - 需要管理选项权限 -->
        <div class="wp-has-submenu menu-open <?php echo in_array($currentPage ?? '', ['options', 'themes', 'menus', 'widgets', 'plugins', 'seo', 'option-general', 'option-discussion', 'option-media', 'option-permalinks']) ? 'current' : ''; ?>" id="settingsSubmenu">
            <a href="javascript:void(0);" onclick="toggleSubmenu('settingsSubmenu')">
                <span class="wp-menu-image"><i class="bi bi-gear"></i></span>
                <span class="menu-text">设置</span>
                <span class="wp-menu-arrow"><i class="bi bi-chevron-up"></i></span>
            </a>
            <div class="wp-submenu">
                <ul>
                    <li class="<?php echo in_array($currentPage ?? '', ['options', 'options-general']) ? 'current' : ''; ?>">
                        <a href="/admin/options/general"><i class="bi bi-gear"></i> 常规设置</a>
                    </li>
                    <li class="<?php echo ($currentPage ?? '') === 'options-discussion' ? 'current' : ''; ?>">
                        <a href="/admin/options/discussion"><i class="bi bi-chat-dots"></i> 讨论设置</a>
                    </li>
                    <li class="<?php echo ($currentPage ?? '') === 'options-media' ? 'current' : ''; ?>">
                        <a href="/admin/options/media"><i class="bi bi-image"></i> 媒体设置</a>
                    </li>
                    <li class="<?php echo ($currentPage ?? '') === 'options-permalinks' ? 'current' : ''; ?>">
                        <a href="/admin/options/permalinks"><i class="bi bi-link"></i> 固定链接</a>
                    </li>
                    <?php if (current_user_can('switch_themes')): ?>
                    <li class="<?php echo ($currentPage ?? '') === 'themes' ? 'current' : ''; ?>">
                        <a href="/admin/themes"><i class="bi bi-palette"></i> 外观</a>
                    </li>
                    <?php endif; ?>
                    <?php if (current_user_can('edit_theme_options')): ?>
                    <li class="<?php echo ($currentPage ?? '') === 'menus' ? 'current' : ''; ?>">
                        <a href="/admin/menus"><i class="bi bi-menu-button-wide"></i> 菜单</a>
                    </li>
                    <li class="<?php echo ($currentPage ?? '') === 'widgets' ? 'current' : ''; ?>">
                        <a href="/admin/widgets"><i class="bi bi-grid-3x3"></i> 小工具</a>
                    </li>
                    <?php endif; ?>
                    <?php if (current_user_can('activate_plugins')): ?>
                    <li class="<?php echo ($currentPage ?? '') === 'plugins' ? 'current' : ''; ?>">
                        <a href="/admin/plugins"><i class="bi bi-wrench"></i> 插件</a>
                    </li>
                    <?php endif; ?>
                    <?php
                    // 确保插件钩子已加载
                    load_active_plugins();
                    // 动态添加插件菜单项
                    \app\common\Hook::doAction('admin_menu');
                    ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- 折叠按钮 -->
<div id="collapse-menu" onclick="toggleCollapse()">
    <div class="collapse-button">
        <span><i class="bi bi-chevron-left"></i></span>
        <span class="menu-text">折叠菜单</span>
    </div>
</div>
