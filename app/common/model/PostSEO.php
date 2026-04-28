<?php

namespace app\common\model;

use support\Model;

class PostSEO extends Model
{
    protected $table = 'post_seo';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'post_id',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'robots_meta',
        'og_title',
        'og_description',
        'og_image',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id', 'id');
    }

    /**
     * 获取文章SEO数据
     */
    public static function getSEO($postId)
    {
        $seo = self::where('post_id', $postId)->first();
        return $seo ? $seo->toArray() : [
            'meta_title' => '',
            'meta_description' => '',
            'meta_keywords' => '',
            'canonical_url' => '',
            'robots_meta' => 'index,follow',
            'og_title' => '',
            'og_description' => '',
            'og_image' => '',
        ];
    }

    /**
     * 更新文章SEO数据
     */
    public static function updateSEO($postId, $data)
    {
        $seo = self::where('post_id', $postId)->first();
        
        if (!$seo) {
            $seo = new self();
            $seo->post_id = $postId;
        }

        $seo->meta_title = $data['seo_title'] ?? '';
        $seo->meta_description = $data['seo_description'] ?? '';
        $seo->meta_keywords = $data['seo_keywords'] ?? '';
        $seo->canonical_url = $data['seo_canonical'] ?? '';
        $seo->robots_meta = $data['seo_robots'] ?? 'index,follow';
        $seo->og_title = $data['og_title'] ?? '';
        $seo->og_description = $data['og_description'] ?? '';
        $seo->og_image = $data['og_image'] ?? '';
        
        return $seo->save();
    }
}
