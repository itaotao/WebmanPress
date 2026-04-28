<!-- 顶部管理栏 -->
<div id="wpadminbar">
    <div class="ab-top-menu">
        <!-- <a href="/admin/" class="ab-item" style="font-weight:600;">
            <span class="ab-icon"><i class="bi bi-wordpress"></i></span>
            <span class="menu-text">WebmanPress</span>
        </a> -->
        <a href="/" class="ab-item" target="_blank">
            <span class="ab-icon"><i class="bi bi-house-door"></i></span>
            <span class="menu-text">查看站点</span>
        </a>
        <div class="ab-right">
            <div class="mobile-menu-toggle ab-item" id="mobileMenuToggle">
                <span class="ab-icon"><i class="bi bi-list"></i></span>
                <span class="menu-text">菜单</span>
            </div>
            <div class="ab-item" id="headerUserMenu">
                <img src="https://randomuser.me/api/portraits/men/1.jpg" class="ab-avatar" alt="Avatar">
                <span id="headerUsername"><?php echo $currentUser['display_name'] ?? $currentUser['user_login'] ?? '管理员'; ?></span>
                <span class="ab-icon" style="margin-left: 6px;"><i class="bi bi-chevron-down"></i></span>
            </div>
            <div class="user-dropdown" id="userDropdown">
                <ul>
                    <li><a href="/admin/profile"><i class="bi bi-person"></i> 个人资料</a></li>
                    <li><a href="#" id="logoutBtn"><i class="bi bi-box-arrow-right"></i> 退出登录</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- 移动端遮罩 -->
<div class="adminmenu-backdrop" id="adminmenuBackdrop" style="display: none;"></div>