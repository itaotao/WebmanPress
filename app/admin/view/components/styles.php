<?php
// 通用样式组件
?>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    /* SimpleMDE 编辑器全屏模式 z-index 修复 */
    .CodeMirror-fullscreen {
        z-index: 10000 !important;
    }
    .editor-toolbar.fullscreen {
        z-index: 10001 !important;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        --wp-admin-bar-bg: #1d2327;
        --wp-admin-bar-hover: #2c3338;
        --wp-menu-bg: #1e1e2f;
        --wp-menu-hover: #2a2a3a;
        --wp-menu-text: #fff;
        --wp-submenu-bg: #1e1e2f;
        --wp-submenu-hover: #2a2a3a;
        --wp-accent: #2271b1;
        --wp-accent-hover: #135e96;
        --wp-border: #c3c4c7;
        --wp-bg: #f0f0f1;
        --wp-card-bg: #fff;
        --wp-text: #1d2327;
        --wp-text-muted: #646970;
        --wp-success: #00a32a;
        --wp-warning: #dba617;
        --wp-error: #d63638;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
        background: var(--wp-bg);
        color: var(--wp-text);
        font-size: 13px;
        line-height: 1.4;
        overflow-x: hidden !important;
        width: 100%;
        max-width: 100vw;
    }

    html {
        overflow-x: hidden !important;
        width: 100%;
        max-width: 100vw;
    }

    /* 确保主内容区域也禁止横向滚动 */
    #wpcontent {
        overflow-x: hidden !important;
    }

    /* Bootstrap Icons */
    .bi {
        display: inline-block;
        width: 1em;
        height: 1em;
        vertical-align: -0.125em;
        font-size: 16px;
    }

    /* 顶部管理栏 */
    #wpadminbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 32px;
        background: var(--wp-admin-bar-bg);
        z-index: 9999;
    }

    /* 桌面端最小宽度 */
    @media screen and (min-width: 961px) {
        #wpadminbar {
            min-width: 600px;
        }
    }

    /* 移动端优化 */
    @media screen and (max-width: 960px) {
        /* 禁止整体页面横向滚动 */
        html, body, #wpcontent, #wpadminbar, .ab-top-menu {
            max-width: 100vw !important;
            overflow-x: hidden !important;
            box-sizing: border-box;
        }

        /* 顶部栏 */
        #wpadminbar {
            min-width: auto !important;
            width: 100% !important;
        }

        /* 顶部栏菜单 */
        #wpadminbar .ab-top-menu {
            padding: 0 8px !important;
            width: 100% !important;
        }

        /* 隐藏菜单文字 */
        #wpadminbar .ab-item .menu-text {
            display: none !important;
        }

        /* 只显示头像和下拉箭头，隐藏用户名 */
        #wpadminbar #headerUsername {
            display: none !important;
        }

        /* 确保头像可见 */
        #wpadminbar .ab-avatar {
            display: inline-block !important;
            margin-right: 2px !important;
        }

        /* 保留下拉箭头 */
        #wpadminbar .ab-right .ab-item .ab-icon {
            display: inline-block !important;
            margin-left: 2px !important;
        }

        /* 调整项间距 */
        #wpadminbar .ab-item {
            padding: 0 6px !important;
        }
    }

    #wpadminbar .ab-top-menu {
        display: flex;
        align-items: center;
        height: 32px;
        padding: 0 10px;
    }

    #wpadminbar .ab-item {
        display: flex;
        align-items: center;
        height: 32px;
        padding: 0 10px;
        color: #c3c4c7;
        text-decoration: none;
        cursor: pointer;
    }

    #wpadminbar .ab-item:hover {
        color: #72aee6;
    }

    #wpadminbar .ab-item .ab-icon {
        margin-right: 6px;
    }

    #wpadminbar .ab-right {
        margin-left: auto;
        display: flex;
        align-items: center;
    }

    #wpadminbar .ab-avatar {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        margin-right: 6px;
    }

    /* 桌面端隐藏顶部「菜单」按钮 */
    @media screen and (min-width: 961px) {
        .mobile-menu-toggle {
            display: none !important;
        }
    }

    .ab-right {
        position: relative;
    }

    .user-dropdown {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        background: #2c3338;
        min-width: 150px;
        box-shadow: 0 3px 5px rgba(0, 0, 0, 0.2);
        z-index: 99999;
    }

    /* 调试：显示时更明显 */
    .user-dropdown.show {
        display: block;
    }
    
    /* 移动端下拉菜单确保显示 */
    @media screen and (max-width: 960px) {
        .user-dropdown {
            min-width: 150px !important;
            position: fixed !important;
            right: 10px !important;
            top: 40px !important;
        }
    }

    .user-dropdown.show {
        display: block;
    }

    .user-dropdown ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .user-dropdown li {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .user-dropdown li:last-child {
        border-bottom: none;
    }

    .user-dropdown li a {
        display: block;
        padding: 8px 12px;
        color: #a3a3a3;
        text-decoration: none;
    }

    .user-dropdown li a:hover {
        background: #383e42;
        color: #72aee6;
    }

    /* 侧边栏 */
    #adminmenu {
        position: fixed;
        top: 32px;
        left: 0;
        width: 200px;
        height: calc(100vh - 32px);
        background: var(--wp-menu-bg);
        z-index: 9998;
        transition: width 0.2s ease;
        overflow-y: auto;
        overflow-x: hidden;
    }

    #adminmenu.collapsed {
        width: 36px;
    }

    #adminmenu.collapsed .menu-text,
    #adminmenu.collapsed .wp-submenu,
    #adminmenu.collapsed .wp-menu-arrow,
    #adminmenu.collapsed .brand-text {
        display: none;
    }

    #adminmenu.collapsed .wp-menu-image {
        margin-right: 0;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #adminmenu.collapsed .wp-has-submenu > a {
        padding: 10px 0;
        margin: 0 4px;
        justify-content: center;
    }

    #adminmenu.collapsed .wp-has-submenu > a .wp-menu-image {
        margin: 0;
    }

    /* 折叠按钮 */
    #collapse-menu {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 200px;
        height: 36px;
        background: var(--wp-menu-bg);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 9999;
        transition: width 0.2s ease;
    }
    
    #collapse-menu.collapsed {
        width: 36px;
    }

    #collapse-menu .collapse-button {
        color: rgba(240, 245, 250, 0.6);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    #collapse-menu:hover .collapse-button {
        color: #72aee6;
    }

    /* 菜单 */
    .wp-menu-separator {
        height: 6px;
    }

    .wp-has-submenu {
        position: relative;
        margin: 2px 0;
    }

    .wp-has-submenu>a {
        display: flex;
        align-items: center;
        padding: 10px 12px;
        color: var(--wp-menu-text);
        text-decoration: none;
        cursor: pointer;
        transition: background 0.2s ease;
        border-radius: 6px;
        margin: 0 10px;
        white-space: nowrap;
    }

    .wp-has-submenu>a:hover,
    .wp-has-submenu>a:focus {
        background: var(--wp-menu-hover);
        color: #fff;
    }

    .wp-has-submenu.current>a {
        background: transparent;
    }

    .wp-has-submenu .wp-menu-image {
        width: 20px;
        height: 20px;
        margin-right: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .wp-has-submenu .wp-menu-arrow {
        margin-left: auto;
        display: flex;
        align-items: center;
        transition: transform 0.2s ease;
    }

    .wp-has-submenu.menu-open .wp-menu-arrow {
        transform: rotate(180deg);
    }

    /* 子菜单 */
    .wp-submenu {
        background: var(--wp-submenu-bg);
        display: none;
        border-left: 4px solid transparent;
        padding: 4px 0;
    }

    .wp-submenu ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .wp-submenu li {
        margin: 0;
        padding: 0;
    }

    .wp-has-submenu.menu-open .wp-submenu {
        display: block;
    }

    .wp-submenu li a {
        display: flex;
        align-items: center;
        padding: 8px 12px 8px 36px;
        color: rgba(240, 245, 250, 0.7);
        text-decoration: none;
        margin: 2px 10px;
        border-radius: 6px;
        transition: all 0.2s ease;
        white-space: nowrap;
        overflow: hidden;
        text-align: left;
        justify-content: flex-start;
    }

    .wp-submenu li a:hover,
    .wp-submenu li a:focus {
        background: var(--wp-submenu-hover);
        color: #72aee6;
    }

    .wp-submenu li.current a {
        background: #2271b1;
        color: #fff;
        font-weight: 600;
    }
    
    .wp-submenu li a i {
        margin-right: 8px;
        font-size: 16px;
        flex-shrink: 0;
    }

    /* 主内容区域 */
    #wpcontent {
        margin-left: 200px;
        padding-top: 32px;
        transition: margin-left 0.2s ease;
        min-height: calc(100vh - 32px);
    }
    
    #wpcontent.collapsed {
        margin-left: 36px;
    }

    .wp-heading-inline {
        font-size: 23px;
        font-weight: 400;
        margin: 0;
        padding: 20px 20px 0 20px;
        line-height: 1.3;
    }

    .wp-header-end {
        margin: 20px 0 0 20px;
        padding: 0;
        border: none;
    }

    /* 欢迎面板 */
    .welcome-panel {
        background: var(--wp-card-bg);
        border: 1px solid var(--wp-border);
        margin: 20px 20px 0 20px;
        padding: 20px 20px 20px;
        box-shadow: 0 1px 1px rgba(0, 0, 0, 0.04);
    }

    /* 表格 */
    .widefat {
        width: 100%;
        border-collapse: collapse;
        background: var(--wp-card-bg);
    }

    .widefat thead th {
        background: #fff;
        border-bottom: 1px solid var(--wp-border);
        padding: 8px 10px;
        text-align: left;
        font-weight: 600;
        color: var(--wp-text);
    }

    .widefat tbody td {
        padding: 8px 10px;
        border-bottom: 1px solid var(--wp-border);
        vertical-align: top;
    }

    .widefat tbody tr:hover {
        background: #f6f7f7;
    }

    /* 状态标签 */
    .status-publish {
        display: inline-block;
        background: #00a32a;
        color: #fff;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 11px;
    }

    .status-draft {
        display: inline-block;
        background: #dba617;
        color: #fff;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 11px;
    }

    .status-pending {
        display: inline-block;
        background: #d63638;
        color: #fff;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 11px;
    }

    /* 加载状态 */
    .loading-spinner {
        text-align: center;
        padding: 30px;
    }

    .spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid #f3f4f5;
        border-top: 2px solid var(--wp-accent);
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--wp-text-muted);
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        display: block;
    }

    /* 系统信息列表 */
    .system-info-list {
        list-style: none;
    }

    .system-info-list li {
        padding: 6px 0;
        display: flex;
        justify-content: space-between;
        border-bottom: 1px solid #f0f0f1;
    }

    .system-info-list li:last-child {
        border-bottom: none;
    }

    .system-info-list .label {
        color: var(--wp-text-muted);
    }

    .system-info-list .value {
        font-weight: 500;
    }

    /* 响应式设计 */
    @media screen and (max-width: 960px) {
        #adminmenu {
            transform: translateX(-100%);
            width: 190px;
        }

        #adminmenu.mobile-open {
            transform: translateX(0);
        }

        #wpcontent {
            margin-left: 0;
        }

        #collapse-menu {
            display: none;
        }
    }

    /* 移动端遮罩 */
    .adminmenu-backdrop {
        display: none;
        position: fixed;
        top: 32px;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9997;
    }

    .adminmenu-backdrop.mobile-open {
        display: block;
    }

    /* 按钮通用样式 */
    .button {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        font-size: 13px;
        font-weight: 400;
        line-height: 2.15384615;
        border-radius: 4px;
        border: 1px solid #c3c4c7;
        background: #f6f7f7;
        color: #2271b1;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.1s ease;
    }

    .button:hover {
        background: #f0f0f1;
        border-color: #8c8f94;
        color: #135e96;
    }

    .button:active {
        transform: translateY(1px);
    }

    /* 主要按钮样式 */
    .button-primary {
        background: linear-gradient(135deg, #2271b1 0%, #135e96 100%);
        border: 1px solid #135e96;
        color: #fff;
        box-shadow: 0 1px 0 #0d4e7a;
        text-shadow: 0 -1px 1px #135e96, 1px 0 1px #135e96, 0 1px 1px #135e96, -1px 0 1px #135e96;
    }

    .button-primary:hover {
        background: linear-gradient(135deg, #135e96 0%, #0d4e7a 100%);
        border-color: #0d4e7a;
        color: #fff;
        box-shadow: 0 1px 0 #0a3d5f;
    }

    .button-primary:active {
        background: #0d4e7a;
        border-color: #0a3d5f;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.15);
    }

    /* 输入框通用样式 */
    .regular-text,
    .large-text,
    input[type="text"],
    input[type="password"],
    input[type="email"],
    input[type="url"],
    textarea {
        padding: 8px 12px;
        font-size: 14px;
        line-height: 1.5;
        color: #2c3338;
        background: #fff;
        border: 1px solid #8c8f94;
        border-radius: 6px;
        transition: all 0.15s ease;
        box-shadow: 0 0 0 transparent;
    }

    .regular-text:hover,
    .large-text:hover,
    input[type="text"]:hover,
    input[type="password"]:hover,
    input[type="email"]:hover,
    input[type="url"]:hover,
    textarea:hover {
        border-color: #5c5f64;
    }

    .regular-text:focus,
    .large-text:focus,
    input[type="text"]:focus,
    input[type="password"]:focus,
    input[type="email"]:focus,
    input[type="url"]:focus,
    textarea:focus {
        border-color: #2271b1;
        box-shadow: 0 0 0 3px rgba(34, 113, 177, 0.15);
        outline: 2px solid transparent;
        outline-offset: 0;
    }

    .regular-text {
        width: 25em;
    }

    .large-text {
        width: 100%;
        min-height: 120px;
        resize: vertical;
    }

    /* 表单表格样式 */
    .form-table {
        border: 0;
        clear: both;
        margin: 0;
        width: 100%;
        border-collapse: collapse;
    }

    .form-table th,
    .form-table td {
        margin-bottom: 9px;
        padding: 15px 10px;
        line-height: 1.3;
        vertical-align: middle;
    }

    .form-table th {
        vertical-align: top;
        text-align: left;
        padding: 20px 10px 20px 0;
        width: 200px;
        font-weight: 600;
        color: #1d2327;
    }

    .form-table td p.description {
        margin: 6px 0 0;
        font-size: 13px;
        color: #646970;
        font-style: normal;
    }

    /* 移动端菜单按钮 */
    .mobile-menu-toggle {
        display: none;
    }

    @media screen and (max-width: 960px) {
        .mobile-menu-toggle {
            display: flex;
            align-items: center;
        }
    }

    /* 移动端表单响应式 */
    @media screen and (max-width: 782px) {
        .regular-text {
            width: 100%;
        }
    }
</style>