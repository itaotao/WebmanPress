<?php

namespace app\common\model;

use support\Model;

class Page extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'id';
    public $timestamps = false;  // 禁用自动时间戳管理
    protected $fillable = [
        'id',
        'post_author',
        'post_date',
        'post_date_gmt',
        'post_content',
        'post_title',
        'post_excerpt',
        'post_status',
        'comment_status',
        'ping_status',
        'post_password',
        'post_name',
        'to_ping',
        'pinged',
        'post_modified',
        'post_modified_gmt',
        'post_content_filtered',
        'post_parent',
        'guid',
        'menu_order',
        'post_type',
        'post_mime_type',
        'comment_count'
    ];

    public static function getPages($where = [], $page = 1, $perPage = 10)
    {
        $offset = ($page - 1) * $perPage;
        $query = self::where('post_type', 'page');

        foreach ($where as $key => $value) {
            $query->where($key, $value);
        }

        return $query->orderBy('post_date', 'DESC')
            ->offset($offset)
            ->limit($perPage)
            ->get();
    }

    public static function getPageCount($where = [])
    {
        $query = self::where('post_type', 'page');

        foreach ($where as $key => $value) {
            $query->where($key, $value);
        }

        return $query->count();
    }

    public static function getPage($pageId)
    {
        $page = self::find($pageId);
        return $page ? $page->toArray() : null;
    }

    public static function createPage($data)
    {
        return self::create($data);
    }

    public static function updatePage($pageId, $data)
    {
        return self::where('id', $pageId)->update($data) > 0;
    }

    public static function deletePage($pageId)
    {
        return self::where('id', $pageId)->delete() > 0;
    }

    /**
     * 分页获取页面列表
     */
    public static function getPagesWithPagination($page, $limit, $search = '', $sort = 'id', $order = 'asc')
    {
        $query = self::where('post_type', 'page');

        if ($search) {
            $query->where('post_title', 'like', "%{$search}%");
        }

        $sortField = $sort === 'id' ? 'id' : $sort;

        return $query->orderBy($sortField, $order)
                     ->offset(($page - 1) * $limit)
                     ->limit($limit)
                     ->get()
                     ->toArray();
    }

    /**
     * 获取页面总数
     */
    public static function getPageCountWithSearch($search = '')
    {
        $query = self::where('post_type', 'page');

        if ($search) {
            $query->where('post_title', 'like', "%{$search}%");
        }

        return $query->count();
    }
}