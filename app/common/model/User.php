<?php

namespace app\common\model;

use support\Model;
use app\common\model\UserMeta;

class User extends Model
{
    protected $table = 'users';

    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id',
        'user_login',
        'user_pass',
        'user_nicename',
        'user_email',
        'user_url',
        'display_name',
        'user_registered',
        'user_status'
    ];

    public static function getByUsername($username)
    {
        return self::where('user_login', $username)->first();
    }

    public static function getRole($userId)
    {
        $role = 'subscriber';
        $roleData = UserMeta::getMeta($userId, 'wp_capabilities');

        if ($roleData) {
            $caps = @unserialize($roleData);
            if (is_array($caps) && !empty($caps)) {
                // 获取所有键名并取第一个
                $keys = array_keys($caps);
                if (!empty($keys)) {
                    $role = $keys[0];
                }
            }
        }
        return $role;
    }

    public static function updateUser($userId, $data)
    {
        return self::where('id', $userId)->update($data) > 0;
    }

    public static function createUser($data)
    {
        return self::insertGetId($data);
    }

    public static function getAllUsers()
    {
        return self::all();
    }

    public static function deleteUser($userId)
    {
        return self::destroy($userId) > 0;
    }

    /**
     * 分页获取用户列表
     */
    public static function getUsersWithPagination($page, $limit, $search = '', $sort = 'id', $order = 'asc')
    {
        $query = self::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('user_login', 'like', "%{$search}%")
                  ->orWhere('user_email', 'like', "%{$search}%")
                  ->orWhere('display_name', 'like', "%{$search}%");
            });
        }

        return $query->orderBy($sort, $order)
                     ->offset(($page - 1) * $limit)
                     ->limit($limit)
                     ->get()
                     ->toArray();
    }

    /**
     * 获取用户总数
     */
    public static function getUserCount($search = '')
    {
        $query = self::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('user_login', 'like', "%{$search}%")
                  ->orWhere('user_email', 'like', "%{$search}%")
                  ->orWhere('display_name', 'like', "%{$search}%");
            });
        }

        return $query->count();
    }
}