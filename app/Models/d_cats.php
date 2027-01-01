<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class d_cats extends Model
{
    protected $fillable = [
        'title',
        'description',
        'parent_id',
        'image',
    ];

    public function children()
    {
        return $this->hasMany(d_cats::class, 'parent_id')->with('children');
    }

    public function parent()
    {
        return $this->belongsTo(d_cats::class, 'parent_id');
    }

    public function d_attribute()
    {
        return $this->hasMany(d_attribute::class, 'category_id');
    }

    public function products()
    {
        return $this->belongsToMany(
            product::class,
            'category_products',
            'category_id',
            'product_id'
        );
    }
}
