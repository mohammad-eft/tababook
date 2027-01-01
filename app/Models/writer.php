<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class writer extends Model
{
    protected $fillable = [
        'fullName',
        'bio',
        'image',
    ];

    public function products(){
        return $this->hasMany(product::class);
    }
}
