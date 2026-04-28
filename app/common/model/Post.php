<?php

namespace app\common\model;

use support\Model;

class Post extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'id';  // 修复：WordPress使用小写ID
    public $timestamps = false;  // 禁用自动时间戳管理

    protected $fillable = [
        'id',  // 修复：使用小写ID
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

    public function author()
    {
        return $this->belongsTo(User::class, 'post_author', 'id');  // 修复：使用小写ID
    }

    public function meta()
    {
        return $this->hasMany(PostMeta::class, 'post_id', 'id');  // 修复：使用小写ID
    }

    public function terms()
    {
        return $this->belongsToMany(Term::class, TermRelationship::class, 'object_id', 'term_id');
    }

    public static function getPublished($page = 1, $perPage = 10)
    {
        $offset = ($page - 1) * $perPage;
        return self::where('post_status', 'publish')
            ->where('post_type', 'post')
            ->orderBy('post_date', 'DESC')
            ->offset($offset)
            ->limit($perPage)
            ->get();
    }

    public static function countPublished()
    {
        return self::where('post_status', 'publish')
            ->where('post_type', 'post')
            ->count();
    }

    public static function getPosts($where = [], $page = 1, $limit = 10, $sort = 'id', $order = 'desc')
    {
        $query = self::where('post_type', 'post');
        
        // 处理查询条件
        if ($where) {
            foreach ($where as $key => $value) {
                if (is_array($value) && count($value) == 2 && $value[0] == 'like') {
                    $query->where($key, 'like', $value[1]);
                } else {
                    $query->where($key, $value);
                }
            }
        }
        
        // 处理排序
        $query->orderBy($sort, $order);
        
        // 处理分页
        if ($page > 0 && $limit > 0) {
            $offset = ($page - 1) * $limit;
            $query->offset($offset)->limit($limit);
        }
        
        // 关联作者信息
        return $query->with(['author' => function ($query) {
            $query->select('id', 'user_login', 'display_name');
        }])->get();
    }

    public static function getPages()
    {
        return self::where('post_type', 'page')
            ->orderBy('post_date', 'DESC')
            ->get();
    }

    public static function createPost($data)
    {
        $post = new self();
        $post->post_author = $data['post_author'];
        $post->post_date = $data['post_date'];
        $post->post_date_gmt = $data['post_date'];
        $post->post_content = $data['post_content'];
        $post->post_title = $data['post_title'];
        $post->post_excerpt = $data['post_excerpt'] ?? '';
        $post->post_status = $data['post_status'] ?? 'publish';
        $post->post_type = $data['post_type'] ?? 'post';
        $post->post_modified = $data['post_modified'];
        $post->post_modified_gmt = $data['post_modified'];
        $post->post_name = self::generateSlug($data['post_title']);
        $post->to_ping = '';
        $post->pinged = '';
        $post->post_content_filtered = '';
        $post->post_parent = 0;
        $post->guid = '';
        $post->menu_order = 0;
        $post->post_mime_type = '';
        $post->comment_count = 0;
        $post->comment_status = 'open';
        $post->ping_status = 'open';
        $post->save();

        $postId = $post->id;

        $categories = $data['category'] ?? [];
        $tags = $data['tag'] ?? [];

        if (!empty($categories) || !empty($tags)) {
            self::saveTermRelationships($postId, $categories, $tags);
        }

        return $postId;
    }

    private static function saveTermRelationships($postId, $categories, $tags)
    {
        $termIds = array_merge($categories, $tags);

        if (empty($termIds)) {
            return;
        }

        $termTaxonomies = TermTaxonomy::whereIn('term_id', $termIds)
            ->whereIn('taxonomy', ['category', 'post_tag'])
            ->get();

        foreach ($termTaxonomies as $taxonomy) {
            TermRelationship::create([
                'object_id' => $postId,
                'term_taxonomy_id' => $taxonomy->term_taxonomy_id,
                'term_order' => 0
            ]);
        }

        foreach ($termTaxonomies as $taxonomy) {
            $count = TermRelationship::where('term_taxonomy_id', $taxonomy->term_taxonomy_id)->count();
            $taxonomy->count = $count;
            $taxonomy->save();
        }
    }

    public static function updatePost($postId, $data)
    {
        $post = self::find($postId);
        if (!$post) {
            return false;
        }

        $post->post_title = $data['post_title'];
        $post->post_content = $data['post_content'];
        $post->post_excerpt = $data['post_excerpt'] ?? '';
        $post->post_modified = $data['post_modified'];
        $post->post_modified_gmt = $data['post_modified'];
        $post->post_name = self::generateSlug($data['post_title']);

        // 使用 where 更新，绕过 ORM 可能有问题
        return self::where('id', $postId)->update([
            'post_title' => $data['post_title'],
            'post_content' => $data['post_content'],
            'post_excerpt' => $data['post_excerpt'] ?? '',
            'post_modified' => $data['post_modified'],
            'post_modified_gmt' => $data['post_modified'],
            'post_name' => self::generateSlug($data['post_title']),
        ]);
    }

    private static function generateSlug($title)
    {
        if (empty($title)) {
            return '';
        }
        
        // 保留中文、英文、数字，其他字符用连字符
        $slug = preg_replace('/[^\p{L}\p{N}]/u', '-', $title);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // 只把英文部分转小写
        return $slug ?: 'post-' . time();
    }

    public static function deletePost($postId)
    {
        return self::destroy($postId) > 0;
    }

    public static function getPostCount($postType = 'post', $status = null)
    {
        $query = self::where('post_type', $postType);
        if ($status) {
            $query->where('post_status', $status);
        }
        return $query->count();
    }

    /**
     * 获取单个文章
     * @param int $postId 文章ID
     * @return array|null
     */
    public static function getPost($postId)
    {
        $post = self::find($postId);
        if (!$post) {
            return null;
        }
        
        // 转换为数组并关联作者信息
        $postArray = $post->toArray();
        
        // 获取作者信息
        $author = $post->author;
        if ($author) {
            $postArray['author_name'] = $author->display_name ?? $author->user_login;
        }
        
        return $postArray;
    }
}
