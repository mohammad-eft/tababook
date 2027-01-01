<?php

namespace App\Http\Controllers;

use App\Models\d_books;
use App\classes\homeSetting;

class RentalController extends Controller
{
    public function books()
    {
        $books = d_books::with([
            'media',
            'publication',
            'writer',
            'translator',
            'categories',
        ])->latest()->get();
        $setting = homeSetting::all();

        return view('user.rental.books', ['books'=>$books , 'setting'=>$setting]);
    }
}
