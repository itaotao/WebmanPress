-- WebmanPress 评论设置初始化脚本
-- 用于在数据库中创建评论相关的默认选项
-- 使用方法：在MySQL客户端中执行此脚本，或通过phpMyAdmin导入

-- 检查并插入评论显示顺序选项
INSERT INTO wp_options (option_name, option_value, autoload) 
SELECT 'comment_order', 'desc', 'yes'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM wp_options WHERE option_name = 'comment_order'
);

-- 检查并插入默认评论状态选项
INSERT INTO wp_options (option_name, option_value, autoload) 
SELECT 'default_comment_status', 'open', 'yes'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM wp_options WHERE option_name = 'default_comment_status'
);

-- 检查并插入默认Ping状态选项
INSERT INTO wp_options (option_name, option_value, autoload) 
SELECT 'default_ping_status', 'open', 'yes'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM wp_options WHERE option_name = 'default_ping_status'
);

-- 验证插入结果
SELECT option_name, option_value 
FROM wp_options 
WHERE option_name IN ('comment_order', 'default_comment_status', 'default_ping_status');
