<script>
let isCollapsed = false;
let touchHandled = false;

// 切换侧边栏折叠
function toggleCollapse() {
    isCollapsed = !isCollapsed;
    const adminmenu = document.getElementById('adminmenu');
    const wpcontent = document.getElementById('wpcontent');
    const collapseMenu = document.getElementById('collapse-menu');

    if (isCollapsed) {
        adminmenu.classList.add('collapsed');
        wpcontent.classList.add('collapsed');
        collapseMenu.classList.add('collapsed');
        collapseMenu.querySelector('.collapse-button').innerHTML = '<span><i class="bi bi-chevron-right"></i></span>';
    } else {
        adminmenu.classList.remove('collapsed');
        wpcontent.classList.remove('collapsed');
        collapseMenu.classList.remove('collapsed');
        collapseMenu.querySelector('.collapse-button').innerHTML = '<span><i class="bi bi-chevron-left"></i></span><span class="menu-text">折叠菜单</span>';
    }
}

// 切换子菜单
function toggleSubmenu(submenuId) {
    const submenu = document.getElementById(submenuId);
    submenu.classList.toggle('menu-open');
}

// 移动端菜单
document.getElementById('mobileMenuToggle').addEventListener('click', function() {
    const adminmenu = document.getElementById('adminmenu');
    const backdrop = document.getElementById('adminmenuBackdrop');
    adminmenu.classList.toggle('mobile-open');
    backdrop.classList.toggle('mobile-open');
    // 直接控制 display 样式
    backdrop.style.display = backdrop.classList.contains('mobile-open') ? 'block' : 'none';
});

document.getElementById('adminmenuBackdrop').addEventListener('click', function() {
    const adminmenu = document.getElementById('adminmenu');
    const backdrop = document.getElementById('adminmenuBackdrop');
    adminmenu.classList.remove('mobile-open');
    backdrop.classList.remove('mobile-open');
    backdrop.style.display = 'none';
});

// 管理员下拉菜单
document.getElementById('headerUserMenu').addEventListener('click', function(e) {
    e.stopPropagation();
    // 如果已经被触摸事件处理过，就不再处理
    if (touchHandled) {
        touchHandled = false;
        return;
    }
    console.log('👤 用户菜单点击');
    document.getElementById('userDropdown').classList.toggle('show');
});

// 移动端触摸支持
document.getElementById('headerUserMenu').addEventListener('touchstart', function(e) {
    e.stopPropagation();
    touchHandled = true; // 标记已处理
    console.log('👤 用户菜单触摸');
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('show');
    console.log('📊 下拉菜单状态:', dropdown.classList.contains('show') ? '显示' : '隐藏');
}, { passive: false });

// 点击页面其他地方关闭下拉菜单
document.addEventListener('click', function() {
    if (touchHandled) {
        touchHandled = false;
        return;
    }
    document.getElementById('userDropdown').classList.remove('show');
});

// 触摸页面其他地方关闭下拉菜单
document.addEventListener('touchstart', function(e) {
    // 如果点击的不是用户菜单区域
    if (!document.getElementById('headerUserMenu').contains(e.target) && 
        !document.getElementById('userDropdown').contains(e.target)) {
        touchHandled = false;
        document.getElementById('userDropdown').classList.remove('show');
    }
});

// 阻止下拉菜单内部点击冒泡
document.getElementById('userDropdown').addEventListener('click', function(e) {
    e.stopPropagation();
});

// 阻止下拉菜单内部触摸冒泡
document.getElementById('userDropdown').addEventListener('touchstart', function(e) {
    e.stopPropagation();
});

// 退出登录
document.getElementById('logoutBtn').addEventListener('click', function(e) {
    e.preventDefault();
    // 只清除登录用户信息，保留记住的用户名
    localStorage.removeItem('user_id');
    localStorage.removeItem('user_login');
    localStorage.removeItem('display_name');
    localStorage.removeItem('user_role');
    sessionStorage.clear();
    // 直接跳转到退出登录页面
    window.location.href = '/admin/logout';
});
</script>
