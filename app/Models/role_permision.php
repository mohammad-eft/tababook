<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class role_permision extends Model
{
    public $fillable=[
        'permision_id',
        'role_id',
    ];
}
