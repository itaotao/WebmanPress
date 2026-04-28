<?php

namespace app\common\model;

use support\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'role_id';

    protected $fillable = [
        'role_id',
        'role_name',
        'role_key',
        'role_capabilities',
        'role_level'
    ];

    public static function getByKey($key)
    {
        return self::where('role_key', $key)->first();
    }

    public function hasCapability($capability)
    {
        $caps = @unserialize($this->role_capabilities);
        return is_array($caps) && isset($caps[$capability]) && $caps[$capability];
    }
}