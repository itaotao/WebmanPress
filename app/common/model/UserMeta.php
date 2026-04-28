<?php

namespace app\common\model;

use support\Model;

class UserMeta extends Model
{
    protected $table = 'usermeta';

    protected $primaryKey = 'umeta_id';

    protected $fillable = [
        'umeta_id',
        'user_id',
        'meta_key',
        'meta_value'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'ID');
    }

    public static function getMeta($userId, $metaKey)
    {
        return self::where('user_id', $userId)
            ->where('meta_key', $metaKey)
            ->value('meta_value');
    }

    public static function updateMeta($userId, $metaKey, $metaValue)
    {
        return self::updateOrInsert(
            ['user_id' => $userId, 'meta_key' => $metaKey],
            ['meta_value' => $metaValue]
        );
    }

    public static function deleteMeta($userId, $metaKey)
    {
        return self::where('user_id', $userId)
            ->where('meta_key', $metaKey)
            ->delete();
    }

    public static function getAllMeta($userId)
    {
        $metas = self::where('user_id', $userId)->get();
        $result = [];
        foreach ($metas as $meta) {
            $result[$meta->meta_key] = $meta->meta_value;
        }
        return $result;
    }
}