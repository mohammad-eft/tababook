<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class permision extends Model
{
    public $fillable=[
        'en_title',
        'fa_title',
    ];
    public function roles(){
        return $this->belongsToMany(role::class,'role_permisions');
    }
}
