<?php

namespace app\common\model;

use support\Model;
use app\common\model\TermTaxonomy;

class Tag extends Model
{
    protected $table = 'terms';
    protected $primaryKey = 'term_id';
    protected $connection = 'mysql';
    public $timestamps = false;  // 禁用自动时间戳管理

    protected $fillable = [
        'term_id',
        'name',
        'slug',
        'term_group'
    ];

    public static function getTags()
    {
        return TermTaxonomy::with('term')
            ->where('taxonomy', 'post_tag')
            ->orderBy('term_id')
            ->get();
    }

    public static function getTag($tagId)
    {
        $termTaxonomy = TermTaxonomy::with('term')
            ->where('term_id', $tagId)
            ->where('taxonomy', 'post_tag')
            ->first();

        if (!$termTaxonomy) {
            return null;
        }

        return [
            'term_id' => $termTaxonomy->term_id,
            'name' => $termTaxonomy->term ? $termTaxonomy->term->name : '',
            'slug' => $termTaxonomy->term ? $termTaxonomy->term->slug : '',
            'description' => $termTaxonomy->description,
            'count' => $termTaxonomy->count
        ];
    }

    /**
     * 获取单个标签的完整信息，包含实际关联文章数
     */
    public static function getTagWithActualCount($tagId)
    {
        $termTaxonomy = TermTaxonomy::with('term')
            ->where('term_id', $tagId)
            ->where('taxonomy', 'post_tag')
            ->first();

        if (!$termTaxonomy) {
            return null;
        }

        // 使用模型查询统计关联文章数
        $actualCount = TermRelationship::where('term_taxonomy_id', $termTaxonomy->term_taxonomy_id)->count();

        // 如果实际统计数为0，但数据库中count字段有值，使用数据库中的值
        if ($actualCount == 0 && $termTaxonomy->count > 0) {
            $actualCount = $termTaxonomy->count;
        }

        return [
            'term_id' => $termTaxonomy->term_id,
            'name' => $termTaxonomy->term ? $termTaxonomy->term->name : '',
            'slug' => $termTaxonomy->term ? $termTaxonomy->term->slug : '',
            'description' => $termTaxonomy->description,
            'count' => $actualCount
        ];
    }

    /**
     * 检查标签名称是否已存在
     */
    public static function tagNameExists($name, $excludeId = 0)
    {
        $term = Term::where('name', $name)->first();

        if (!$term) {
            return false;
        }

        $query = TermTaxonomy::where('term_id', $term->term_id)
            ->where('taxonomy', 'post_tag');

        if ($excludeId > 0) {
            $query->where('term_id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public static function generateUniqueSlug($slug, $excludeId = 0)
    {
        $originalSlug = $slug;
        $counter = 1;

        while (true) {
            $query = Term::where('slug', $slug);
            if ($excludeId > 0) {
                $query->where('term_id', '!=', $excludeId);
            }

            if (!$query->exists()) {
                return $slug;
            }

            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
    }

    public static function createTag($data)
    {
        $self = new self();

        if (self::tagNameExists($data['name'])) {
            return false;
        }

        $slug = !empty($data['slug']) ? $data['slug'] : self::generateUniqueSlug($data['name']);

        $connection = $self->getConnection();
        $connection->beginTransaction();

        try {
            $term = $self->create([
                'name' => $data['name'],
                'slug' => $slug,
                'term_group' => 0
            ]);

            TermTaxonomy::create([
                'term_id' => $term->term_id,
                'taxonomy' => 'post_tag',
                'description' => $data['description'] ?? '',
                'parent' => 0,
                'count' => 0
            ]);

            $connection->commit();
            return $term->term_id;
        } catch (\Exception $e) {
            $connection->rollBack();
            error_log('Tag::createTag Error: ' . $e->getMessage() . ' | ' . $e->getFile() . ':' . $e->getLine());
            return ['error' => $e->getMessage()];
        }
    }

    public static function updateTag($tagId, $data)
    {
        $self = new self();

        if (self::tagNameExists($data['name'], $tagId)) {
            return false;
        }

        $slug = !empty($data['slug']) ? self::generateUniqueSlug($data['slug'], $tagId) : self::generateUniqueSlug($data['name'], $tagId);

        $connection = $self->getConnection();
        $connection->beginTransaction();

        try {
            $self->where('term_id', $tagId)->update([
                'name' => $data['name'],
                'slug' => $slug
            ]);

            TermTaxonomy::where('term_id', $tagId)
                ->where('taxonomy', 'post_tag')
                ->update([
                    'description' => $data['description'] ?? ''
                ]);

            $connection->commit();
            return true;
        } catch (\Exception $e) {
            $connection->rollBack();
            return false;
        }
    }

    public static function deleteTag($tagId)
    {
        $self = new self();
        $self->getConnection()->beginTransaction();

        try {
            TermTaxonomy::where('term_id', $tagId)
                ->where('taxonomy', 'post_tag')
                ->delete();

            $self->where('term_id', $tagId)->delete();

            $self->getConnection()->commit();
            return true;
        } catch (\Exception $e) {
            $self->getConnection()->rollBack();
            return false;
        }
    }

    public static function getTagsWithCount($page = 1, $limit = 10, $search = '', $sort = 'term_id', $order = 'asc')
    {
        // 使用原生SQL查询，直接获取准确的关联数量
        $self = new self();
        $connection = $self->getConnection();
        $tablePrefix = $connection->getTablePrefix();
        
        $sql = "SELECT 
            t.term_id,
            t.name,
            t.slug,
            tt.description,
            tt.count,
            (SELECT COUNT(*) FROM {$tablePrefix}term_relationships 
             WHERE term_taxonomy_id = tt.term_taxonomy_id) as actual_count
            FROM {$tablePrefix}terms t
            JOIN {$tablePrefix}term_taxonomy tt ON t.term_id = tt.term_id
            WHERE tt.taxonomy = 'post_tag'";

        if ($search) {
            $sql .= " AND t.name LIKE '%" . $connection->escape($search) . "%'";
        }

        $sql .= " ORDER BY t.{$sort} {$order}";

        if ($page > 0 && $limit > 0) {
            $offset = ($page - 1) * $limit;
            $sql .= " LIMIT {$offset}, {$limit}";
        }

        $results = $connection->select($sql);

        $tags = [];
        foreach ($results as $result) {
            // 确保返回实际的关联文章数，而不是数据库中可能过期的count字段
            $tags[] = [
                'term_id' => $result->term_id,
                'name' => $result->name,
                'slug' => $result->slug,
                'description' => $result->description,
                'count' => $result->actual_count // 使用实际计算出来的数量
            ];
        }

        return $tags;
    }

    public static function getTagCount($search = '')
    {
        $query = TermTaxonomy::where('taxonomy', 'post_tag');

        if ($search) {
            $query->whereHas('term', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        return $query->count();
    }
}