<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class d_book_media extends Model
{
    protected $fillable = [
        'd_book_id',
        'media_path',
        'media_type',
        'is_main',
    ];

    public function book()
    {
        return $this->belongsTo(d_books::class, 'd_book_id');
    }
}
