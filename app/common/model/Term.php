<?php

namespace app\common\model;

use support\Model;

class Term extends Model
{
    protected $table = 'terms';
    protected $primaryKey = 'term_id';
    protected $connection = 'mysql';

    protected $fillable = [
        'term_id',
        'name',
        'slug',
        'term_group'
    ];

    public function taxonomies()
    {
        return $this->hasMany(TermTaxonomy::class, 'term_id', 'term_id');
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'term_relationships', 'term_id', 'object_id');
    }

    public static function getBySlug($slug)
    {
        return self::where('slug', $slug)->first();
    }
}