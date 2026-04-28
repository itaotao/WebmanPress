<?php
// 前台导航组件 - 从数据库读取页面和自定义菜单

// 加载Theme类
require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/app/common/lib/Theme.php';
use app\common\lib\Theme;

// 加载数据库配置
$envFile = dirname(dirname(dirname(dirname(__FILE__)))) . '/.env';
$dbConfig = [];
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $dbConfig[trim($key)] = trim($value);
        }
    }
}

$dbHost = $dbConfig['DB_HOST'] ?? '127.0.0.1';
$dbUser = $dbConfig['DB_USERNAME'] ?? 'root';
$dbPass = 'root'; // 直接设置密码
$dbName = $dbConfig['DB_DATABASE'] ?? 'webmanpress';

// 获取主题自定义设置
$siteTitle = getCustomize('site_title', 'WebmanPress');

// 获取小工具数据，查找设置为页眉位置的自定义菜单
$headerMenuItems = null;
try {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if (!$mysqli->connect_error) {
        // 查找小工具数据
        $result = $mysqli->query("SELECT option_value FROM wp_options WHERE option_name = 'sidebar_widgets' LIMIT 1");
        if ($result) {
            $row = $result->fetch_assoc();
            if ($row && !empty($row['option_value'])) {
                $widgets = json_decode($row['option_value'], true);
                
                // 查找 header 位置的自定义菜单小工具
                if (isset($widgets['header'])) {
                    foreach ($widgets['header'] as $widget) {
                        if ($widget['type'] === 'custom_menu' && 
                            isset($widget['options']['menu_name'])) {
                            
                            // 找到了页眉菜单，获取菜单数据
                            $menuName = $widget['options']['menu_name'];
                            $menuResult = $mysqli->query("SELECT option_value FROM wp_options WHERE option_name = 'wp_menus' LIMIT 1");
                            if ($menuResult) {
                                $menuRow = $menuResult->fetch_assoc();
                                if ($menuRow && !empty($menuRow['option_value'])) {
                                    $menus = json_decode($menuRow['option_value'], true);
                                    if (isset($menus[$menuName]) && isset($menus[$menuName]['items'])) {
                                        $headerMenuItems = $menus[$menuName]['items'];
                                    }
                                }
                                $menuResult->free();
                            }
                            break;
                        }
                    }
                }
            }
            $result->free();
        }
        $mysqli->close();
    }
} catch (Exception $e) {
    // 忽略错误，继续使用默认菜单
}

// 如果没有找到页眉菜单，使用默认页面菜单
if ($headerMenuItems === null) {
    $navPages = [];
    try {
        $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
        if (!$mysqli->connect_error) {
            $result = $mysqli->query("SELECT ID, post_title, post_name FROM wp_posts WHERE post_status = 'publish' AND post_type = 'page' ORDER BY menu_order ASC, post_title ASC");
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $navPages[] = $row;
                }
                $result->free();
            }
            $mysqli->close();
        }
    } catch (Exception $e) {
        $navPages = [];
    }
}
?>
<header class="header">
    <div class="container">
        <nav class="nav">
            <div class="logo"><a href="/"><?php echo htmlspecialchars($siteTitle); ?></a></div>
            <button class="menu-toggle" id="menuToggle" aria-label="菜单">
                <i class="fa fa-bars"></i>
            </button>
            <ul class="nav-links" id="navLinks">
                <?php if ($headerMenuItems !== null): ?>
                    <!-- 使用自定义页眉菜单 -->
                    <?php foreach ($headerMenuItems as $item): ?>
                    <li><a href="<?php echo htmlspecialchars($item['url']); ?>"><?php echo htmlspecialchars($item['title']); ?></a></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- 使用默认菜单 -->
                    <li><a href="/"<?php echo (isset($currentPage) && $currentPage === 'home') ? ' class="active"' : ''; ?>>首页</a></li>
                    <li><a href="/posts"<?php echo (isset($currentPage) && $currentPage === 'posts') ? ' class="active"' : ''; ?>>文章</a></li>
                    <?php if (isset($navPages) && !empty($navPages)): ?>
                        <?php foreach ($navPages as $p): ?>
                        <li><a href="/page/<?php echo htmlspecialchars($p['post_name'] ?: $p['ID']); ?>"<?php echo (isset($currentPage) && $currentPage === 'page-' . $p['ID']) ? ' class="active"' : ''; ?>><?php echo htmlspecialchars($p['post_title']); ?></a></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <li><a href="/admin/login.html">后台</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<script>
// 移动端菜单切换
(function() {
    var menuToggle = document.getElementById('menuToggle');
    var navLinks = document.getElementById('navLinks');
    
    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
            
            // 切换图标
            var icon = menuToggle.querySelector('i');
            if (icon) {
                if (navLinks.classList.contains('active')) {
                    icon.className = 'fa fa-times';
                } else {
                    icon.className = 'fa fa-bars';
                }
            }
        });
        
        // 点击导航链接后自动关闭菜单
        var links = navLinks.querySelectorAll('a');
        links.forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    navLinks.classList.remove('active');
                    var icon = menuToggle.querySelector('i');
                    if (icon) {
                        icon.className = 'fa fa-bars';
                    }
                }
            });
        });
        
        // 窗口大小改变时重置菜单状态
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                navLinks.classList.remove('active');
                var icon = menuToggle.querySelector('i');
                if (icon) {
                    icon.className = 'fa fa-bars';
                }
            }
        });
    }
})();
</script>
