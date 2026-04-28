<?php
namespace app\common\lib;

use support\Db as BaseDb;

/**
 * 数据库操作类
 * 提供对 WordPress 数据库表的访问
 */
class Db
{
    /**
     * 获取数据库连接
     */
    public static function connection($name = null)
    {
        return BaseDb::connection($name);
    }

    /**
     * 获取表前缀
     */
    public static function prefix()
    {
        return 'wp_';
    }

    /**
     * 获取完整表名
     */
    public static function table($table)
    {
        return self::prefix() . $table;
    }

    /**
     * 查询操作
     */
    public static function select($query, $bindings = [])
    {
        return BaseDb::select($query, $bindings);
    }

    /**
     * 插入操作
     */
    public static function insert($query, $bindings = [])
    {
        return BaseDb::insert($query, $bindings);
    }

    /**
     * 更新操作
     */
    public static function update($query, $bindings = [])
    {
        return BaseDb::update($query, $bindings);
    }

    /**
     * 删除操作
     */
    public static function delete($query, $bindings = [])
    {
        return BaseDb::delete($query, $bindings);
    }

    /**
     * 获取选项值
     */
    public static function get_option($option, $default = false)
    {
        try {
            $result = self::select(
                "SELECT option_value FROM " . self::table('options') . " WHERE option_name = ?",
                [$option]
            );
            
            if (!empty($result)) {
                $value = $result[0]->option_value;
                if (is_serialized($value)) {
                    return @unserialize($value);
                }
                return $value;
            }
        } catch (\Exception $e) {
            error_log('获取选项失败: ' . $e->getMessage());
        }
        
        return $default;
    }

    /**
     * 更新选项值
     */
    public static function update_option($option, $value)
    {
        try {
            if (is_array($value) || is_object($value)) {
                $value = serialize($value);
            }
            
            $existing = self::select(
                "SELECT option_id FROM " . self::table('options') . " WHERE option_name = ?",
                [$option]
            );
            
            if (!empty($existing)) {
                return self::update(
                    "UPDATE " . self::table('options') . " SET option_value = ? WHERE option_name = ?",
                    [$value, $option]
                );
            } else {
                return self::insert(
                    "INSERT INTO " . self::table('options') . " (option_name, option_value, autoload) VALUES (?, ?, 'yes')",
                    [$option, $value]
                );
            }
        } catch (\Exception $e) {
            error_log('更新选项失败: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 获取文章
     */
    public static function get_post($postId)
    {
        try {
            $result = self::select(
                "SELECT * FROM " . self::table('posts') . " WHERE ID = ? AND post_status = 'publish'",
                [$postId]
            );
            
            if (!empty($result)) {
                return $result[0];
            }
        } catch (\Exception $e) {
            error_log('获取文章失败: ' . $e->getMessage());
        }
        
        return null;
    }

    /**
     * 获取文章列表
     */
    public static function get_posts($args = [])
    {
        $defaults = [
            'post_type' => 'post',
            'post_status' => 'publish',
            'orderby' => 'post_date',
            'order' => 'DESC',
            'limit' => 10,
            'offset' => 0
        ];
        
        $args = array_merge($defaults, $args);
        
        try {
            $sql = "SELECT * FROM " . self::table('posts') . 
                   " WHERE post_type = ? AND post_status = ?" .
                   " ORDER BY " . $args['orderby'] . " " . $args['order'] .
                   " LIMIT ? OFFSET ?";
            
            return self::select($sql, [
                $args['post_type'],
                $args['post_status'],
                $args['limit'],
                $args['offset']
            ]);
        } catch (\Exception $e) {
            error_log('获取文章列表失败: ' . $e->getMessage());
            return [];
        }
    }
}

/**
 * 检查数据是否已序列化
 */
function is_serialized($data)
{
    if (!is_string($data)) {
        return false;
    }
    
    $data = trim($data);
    if ('N;' === $data) {
        return true;
    }
    
    if (strlen($data) < 4) {
        return false;
    }
    
    if (':' !== $data[1]) {
        return false;
    }
    
    $lastc = substr($data, -1);
    if (';' !== $lastc && '}' !== $lastc) {
        return false;
    }
    
    $token = $data[0];
    switch ($token) {
        case 's':
            if ('"' !== substr($data, -2, 1)) {
                return false;
            }
        case 'a':
        case 'O':
            return (bool) preg_match("/^{$token}:[0-9]+:/s", $data);
        case 'b':
        case 'i':
        case 'd':
            return (bool) preg_match("/^{$token}:[0-9.E+-]+;/s", $data);
    }
    
    return false;
}
