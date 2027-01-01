<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class d_books extends Model
{
    protected $fillable = [
        'title',
        'description',
        'summary',
        'primary_price',
        'count',
        'publication_id',
        'translator_id',
        'writer_id',
        'barcode',
    ];

    public function media()
    {
        return $this->hasMany(d_book_media::class, 'd_book_id');
    }
    public function publication()
    {
        return $this->belongsTo(publication::class);
    }

    public function categories()
    {
        return $this->belongsToMany(
            d_cats::class,
            'd_book_categories',
            'd_book_id',
            'd_cat_id'
        );
    }

    public function writer()
    {
        return $this->belongsTo(writer::class);
    }

    public function translator()
    {
        return $this->belongsTo(translator::class);
    }
}
