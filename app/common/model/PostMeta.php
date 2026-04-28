<?php

namespace app\common\model;

use support\Model;

class PostMeta extends Model
{
    protected $table = 'postmeta';
    protected $primaryKey = 'meta_id';

    protected $fillable = [
        'meta_id',
        'post_id',
        'meta_key',
        'meta_value'
    ];

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id', 'ID');
    }

    public static function getMeta($postId, $metaKey)
    {
        return self::where('post_id', $postId)
            ->where('meta_key', $metaKey)
            ->value('meta_value');
    }

    public static function updateMeta($postId, $metaKey, $metaValue)
    {
        return self::updateOrInsert(
            ['post_id' => $postId, 'meta_key' => $metaKey],
            ['meta_value' => $metaValue]
        );
    }

    public static function deleteMeta($postId, $metaKey)
    {
        return self::where('post_id', $postId)
            ->where('meta_key', $metaKey)
            ->delete();
    }
}