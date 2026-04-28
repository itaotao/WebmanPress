<?php

namespace app\common\model;

use support\Model;
use app\common\model\TermTaxonomy;

class Category extends Model
{
    protected $table = 'terms';
    protected $primaryKey = 'term_id';
    public $timestamps = false;  // 禁用自动时间戳管理

    protected $fillable = [
        'term_id',
        'name',
        'slug',
        'term_group'
    ];

    public static function getCategories()
    {
        $results = TermTaxonomy::with('term')
            ->where('taxonomy', 'category')
            ->orderBy('term_id')
            ->get();

        $categories = [];
        foreach ($results as $result) {
            $categories[] = [
                'term_id' => $result->term_id,
                'name' => $result->term ? $result->term->name : '',
                'slug' => $result->term ? $result->term->slug : '',
                'description' => $result->description,
                'parent' => $result->parent,
                'count' => $result->count
            ];
        }

        return $categories;
    }

    public static function getCategory($categoryId)
    {
        $termTaxonomy = TermTaxonomy::with('term')
            ->where('term_id', $categoryId)
            ->where('taxonomy', 'category')
            ->first();

        if (!$termTaxonomy) {
            return null;
        }

        return [
            'term_id' => $termTaxonomy->term_id,
            'name' => $termTaxonomy->term ? $termTaxonomy->term->name : '',
            'slug' => $termTaxonomy->term ? $termTaxonomy->term->slug : '',
            'description' => $termTaxonomy->description,
            'parent' => $termTaxonomy->parent,
            'count' => $termTaxonomy->count
        ];
    }

    public static function categoryNameExists($name, $excludeId = 0)
    {
        $term = Term::where('name', $name)->first();

        if (!$term) {
            return false;
        }

        $query = TermTaxonomy::where('term_id', $term->term_id)
            ->where('taxonomy', 'category');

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

    public static function createCategory($data)
    {
        $self = new self();

        if (self::categoryNameExists($data['name'])) {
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
                'taxonomy' => 'category',
                'description' => $data['description'] ?? '',
                'parent' => $data['parent'] ?? 0,
                'count' => 0
            ]);

            $connection->commit();
            return $term->term_id;
        } catch (\Exception $e) {
            $connection->rollBack();
            return false;
        }
    }

    public static function updateCategory($categoryId, $data)
    {
        $self = new self();

        if (self::categoryNameExists($data['name'], $categoryId)) {
            return false;
        }

        $slug = !empty($data['slug']) ? self::generateUniqueSlug($data['slug'], $categoryId) : self::generateUniqueSlug($data['name'], $categoryId);

        $connection = $self->getConnection();
        $connection->beginTransaction();

        try {
            $self->where('term_id', $categoryId)->update([
                'name' => $data['name'],
                'slug' => $slug
            ]);

            TermTaxonomy::where('term_id', $categoryId)
                ->where('taxonomy', 'category')
                ->update([
                    'description' => $data['description'] ?? '',
                    'parent' => $data['parent'] ?? 0
                ]);

            $connection->commit();
            return true;
        } catch (\Exception $e) {
            $connection->rollBack();
            return false;
        }
    }

    public static function deleteCategory($categoryId)
    {
        $self = new self();
        $self->getConnection()->beginTransaction();

        try {
            TermTaxonomy::where('term_id', $categoryId)
                ->where('taxonomy', 'category')
                ->delete();

            $self->where('term_id', $categoryId)->delete();

            $self->getConnection()->commit();
            return true;
        } catch (\Exception $e) {
            $self->getConnection()->rollBack();
            return false;
        }
    }

    public static function getCategoriesWithCount($page = 1, $limit = 10, $search = '', $sort = 'term_id', $order = 'asc')
    {
        $query = TermTaxonomy::with('term')
            ->where('taxonomy', 'category');

        if ($search) {
            $query->whereHas('term', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        $query->orderBy($sort, $order);

        if ($page > 0 && $limit > 0) {
            $offset = ($page - 1) * $limit;
            $query->offset($offset)->limit($limit);
        }

        $results = $query->get();

        $categories = [];
        foreach ($results as $result) {
            $categories[] = [
                'term_id' => $result->term_id,
                'name' => $result->term ? $result->term->name : '',
                'slug' => $result->term ? $result->term->slug : '',
                'description' => $result->description,
                'count' => $result->count
            ];
        }

        return $categories;
    }

    public static function getCategoryCount($search = '')
    {
        $query = TermTaxonomy::where('taxonomy', 'category');

        if ($search) {
            $query->whereHas('term', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        return $query->count();
    }
}