<?php

namespace app\common\model;

use support\Model;

class Link extends Model
{
    protected $table = 'links';
    protected $primaryKey = 'link_id';

    protected $fillable = [
        'link_id',
        'link_url',
        'link_name',
        'link_image',
        'link_target',
        'link_description',
        'link_visible',
        'link_owner',
        'link_rating',
        'link_updated',
        'link_rel',
        'link_notes',
        'link_rss'
    ];

    public static function getVisible()
    {
        return self::where('link_visible', 'Y')->get();
    }
}