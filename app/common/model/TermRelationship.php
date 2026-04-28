<?php

namespace app\common\model;

use support\Model;

class TermRelationship extends Model
{
    protected $table = 'term_relationships';
    protected $primaryKey = 'object_id';
    public $timestamps = false;
    protected $connection = 'mysql';

    protected $fillable = [
        'object_id',
        'term_taxonomy_id',
        'term_order'
    ];

    public function post()
    {
        return $this->belongsTo(Post::class, 'object_id', 'id');
    }

    public function taxonomy()
    {
        return $this->belongsTo(TermTaxonomy::class, 'term_taxonomy_id', 'term_taxonomy_id');
    }
}