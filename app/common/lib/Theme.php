<?php
namespace app\common\lib;

use app\common\model\Option;
use app\common\model\Post;
use app\common\model\Page;
use app\common\model\Term;
use app\common\model\TermTaxonomy;
use app\common\model\TermRelationship;

class Theme
{
    /**
     * 获取当前激活的主题名称
     */
    public static function getActiveTheme()
    {
        try {
            return Option::get('template', 'default');
        } catch (\Exception $e) {
            return 'default';
        }
    }

    /**
     * 获取主题目录路径
     */
    public static function getThemePath($themeName = null)
    {
        if ($themeName === null) {
            $themeName = self::getActiveTheme();
        }
        $themePath = base_path() . '/themes/' . $themeName;
        if (!is_dir($themePath)) {
            $themePath = base_path() . '/themes/default';
        }
        return $themePath;
    }

    /**
     * 获取主题URL
     */
    public static function getThemeUrl($themeName = null)
    {
        if ($themeName === null) {
            $themeName = self::getActiveTheme();
        }
        return '/themes/' . $themeName;
    }

    /**
     * 获取文章列表
     */
    public static function getPosts($args = [])
    {
        $defaults = [
            'post_type' => 'post',
            'post_status' => 'publish',
            'orderby' => 'post_date',
            'order' => 'desc',
            'limit' => 10,
            'offset' => 0
        ];
        
        $args = array_merge($defaults, $args);
        
        $query = Post::where('post_type', $args['post_type'])
            ->where('post_status', $args['post_status'])
            ->orderBy($args['orderby'], $args['order'])
            ->offset($args['offset'])
            ->limit($args['limit']);
        
        return $query->get();
    }

    /**
     * 获取单篇文章
     */
    public static function getPost($postId)
    {
        return Post::where('id', $postId)
            ->where('post_status', 'publish')
            ->first();
    }

    /**
     * 获取页面
     */
    public static function getPage($pageId)
    {
        return Page::where('id', $pageId)
            ->where('post_status', 'publish')
            ->first();
    }

    /**
     * 获取分类列表
     */
    public static function getCategories()
    {
        $termTaxonomies = TermTaxonomy::where('taxonomy', 'category')->get();
        $categories = [];
        
        foreach ($termTaxonomies as $termTaxonomy) {
            $term = Term::find($termTaxonomy->term_id);
            if ($term) {
                $categories[] = [
                    'term_id' => $term->term_id,
                    'name' => $term->name,
                    'slug' => $term->slug,
                    'description' => $termTaxonomy->description,
                    'count' => $termTaxonomy->count
                ];
            }
        }
        
        return $categories;
    }

    /**
     * 获取文章的分类
     */
    public static function getPostCategories($postId)
    {
        $termRelationships = TermRelationship::where('object_id', $postId)->get();
        $categories = [];
        
        foreach ($termRelationships as $termRelationship) {
            $termTaxonomy = TermTaxonomy::where('term_taxonomy_id', $termRelationship->term_taxonomy_id)
                ->where('taxonomy', 'category')
                ->first();
            
            if ($termTaxonomy) {
                $term = Term::find($termTaxonomy->term_id);
                if ($term) {
                    $categories[] = [
                        'term_id' => $term->term_id,
                        'name' => $term->name,
                        'slug' => $term->slug
                    ];
                }
            }
        }
        
        return $categories;
    }

    /**
     * 获取文章缩略图
     */
    public static function getPostThumbnail($postId, $size = 'medium')
    {
        $post = Post::find($postId);
        if (!$post) {
            return null;
        }
        
        $thumbnailId = $post->post_meta()->where('meta_key', '_thumbnail_id')->value('meta_value');
        if (!$thumbnailId) {
            return null;
        }
        
        $thumbnailPost = Post::find($thumbnailId);
        if (!$thumbnailPost || $thumbnailPost->post_type !== 'attachment') {
            return null;
        }
        
        $attachedFile = $thumbnailPost->post_meta()->where('meta_key', '_wp_attached_file')->value('meta_value');
        if ($attachedFile) {
            return '/uploads/' . $attachedFile;
        }
        
        return null;
    }

    /**
     * 获取文章摘要
     */
    public static function getPostExcerpt($post, $length = 55)
    {
        if (!empty($post->post_excerpt)) {
            return $post->post_excerpt;
        }
        
        $content = strip_tags($post->post_content);
        if (mb_strlen($content) > $length) {
            $content = mb_substr($content, 0, $length) . '...';
        }
        
        return $content;
    }

    /**
     * 获取文章URL
     */
    public static function getPostUrl($postId)
    {
        return getPostUrl($postId);
    }
    
    /**
     * 通过标签slug获取标签
     */
    public static function getTagBySlug($slug)
    {
        $term = Term::where('slug', $slug)->first();
        if (!$term) {
            return null;
        }
        
        $termTaxonomy = TermTaxonomy::where('term_id', $term->term_id)
            ->where('taxonomy', 'post_tag')
            ->first();
            
        if (!$termTaxonomy) {
            return null;
        }
        
        return [
            'term_id' => $term->term_id,
            'name' => $term->name,
            'slug' => $term->slug,
            'description' => $termTaxonomy->description,
            'term_taxonomy_id' => $termTaxonomy->term_taxonomy_id
        ];
    }
    
    /**
     * 通过分类slug获取分类
     */
    public static function getCategoryBySlug($slug)
    {
        $term = Term::where('slug', $slug)->first();
        if (!$term) {
            return null;
        }
        
        $termTaxonomy = TermTaxonomy::where('term_id', $term->term_id)
            ->where('taxonomy', 'category')
            ->first();
            
        if (!$termTaxonomy) {
            return null;
        }
        
        return [
            'term_id' => $term->term_id,
            'name' => $term->name,
            'slug' => $term->slug,
            'description' => $termTaxonomy->description,
            'term_taxonomy_id' => $termTaxonomy->term_taxonomy_id
        ];
    }
    
    /**
     * 获取标签下的文章
     */
    public static function getPostsByTag($termTaxonomyId, $limit = 10)
    {
        $termRelationships = TermRelationship::where('term_taxonomy_id', $termTaxonomyId)->get();
        $postIds = [];
        
        foreach ($termRelationships as $relationship) {
            $postIds[] = $relationship->object_id;
        }
        
        if (empty($postIds)) {
            return [];
        }
        
        return Post::whereIn('id', $postIds)
            ->where('post_status', 'publish')
            ->where('post_type', 'post')
            ->orderBy('post_date', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * 获取分类下的文章
     */
    public static function getPostsByCategory($termTaxonomyId, $limit = 10)
    {
        $termRelationships = TermRelationship::where('term_taxonomy_id', $termTaxonomyId)->get();
        $postIds = [];
        
        foreach ($termRelationships as $relationship) {
            $postIds[] = $relationship->object_id;
        }
        
        if (empty($postIds)) {
            return [];
        }
        
        return Post::whereIn('id', $postIds)
            ->where('post_status', 'publish')
            ->where('post_type', 'post')
            ->orderBy('post_date', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * 获取站点标题
     */
    public static function getSiteTitle()
    {
        try {
            return Option::get('blogname', 'WebmanPress');
        } catch (\Exception $e) {
            return 'WebmanPress';
        }
    }

    /**
     * 获取站点描述
     */
    public static function getSiteDescription()
    {
        try {
            return Option::get('blogdescription', 'Just another WebmanPress site');
        } catch (\Exception $e) {
            return 'Just another WebmanPress site';
        }
    }

    /**
     * 获取首页URL
     */
    public static function getHomeUrl()
    {
        return '/';
    }

    /**
     * 获取标签列表
     */
    public static function getTags()
    {
        $termTaxonomies = TermTaxonomy::where('taxonomy', 'post_tag')->get();
        $tags = [];
        
        foreach ($termTaxonomies as $termTaxonomy) {
            $term = Term::find($termTaxonomy->term_id);
            if ($term) {
                $tags[] = [
                    'term_id' => $term->term_id,
                    'name' => $term->name,
                    'slug' => $term->slug,
                    'description' => $termTaxonomy->description,
                    'count' => $termTaxonomy->count
                ];
            }
        }
        
        return $tags;
    }
}
