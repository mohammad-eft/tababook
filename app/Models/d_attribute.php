<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class d_attribute extends Model
{
    protected $fillable = [
        'product_id',
        'category_id',
        'key',
    ];

    public function product()
    {
        return $this->belongsTo(product::class, 'product_id');
    }

    public function d_cats()
    {
        return $this->belongsTo(d_cats::class, 'category_id');
    }
}
