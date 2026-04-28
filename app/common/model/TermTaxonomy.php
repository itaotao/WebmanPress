<?php

namespace app\common\model;

use support\Model;

class TermTaxonomy extends Model
{
    protected $table = 'term_taxonomy';
    protected $primaryKey = 'term_taxonomy_id';
    public $timestamps = false;
    protected $connection = 'mysql';

    protected $fillable = [
        'term_taxonomy_id',
        'term_id',
        'taxonomy',
        'description',
        'parent',
        'count'
    ];

    public function term()
    {
        return $this->belongsTo(Term::class, 'term_id', 'term_id');
    }

    public static function getByTaxonomy($taxonomy)
    {
        return self::with('term')
            ->where('taxonomy', $taxonomy)
            ->orderBy('term_id')
            ->get();
    }

    public static function getCategoryTree()
    {
        return self::with('term')
            ->where('taxonomy', 'category')
            ->orderBy('term_id')
            ->get();
    }
}