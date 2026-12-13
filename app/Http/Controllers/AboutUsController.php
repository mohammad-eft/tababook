<?php

namespace App\Http\Controllers;

use App\Models\aboutUs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\classes\homeSetting;

class AboutUsController extends Controller
{
    public function create_edit(aboutUs $aboutUs = null)
    {
        $aboutUs = aboutUs::first();
        $setting = homeSetting::document();
        return view('admin.aboutUs.create', ['aboutUs' => $aboutUs, 'setting'=>$setting]);
    }

    public function updateOrcreate(Request $request)
    {
        $path = null;
        if($request->hasFile('image')){
            $name = $request->image->getClientOriginalName();
            $path = $request->image->storeAs('abouUs', $name, 'public');
        }
        aboutUs::upsert([
            'id' => isset($request->id) ? $request->id : 1,
            'title' => $request->title,
            'description' => $request->description,
            'image_title' => $request->image_title,
            'image_subtitle' => $request->image_subtitle,
            'image' => $path,
        ],
        ['id'], // unique
        ['title', 'description', 'image_title', 'image_subtitle', 'image']);

        return redirect()->back()->with('success', 'اطلاعات درباره ما ثبت شد');
    }

    public function index()
    {
        $allAboutUs = aboutUs::all();
        $setting = homeSetting::document();
        return view('admin.aboutUs.index', ['allAboutUs' => $allAboutUs, 'setting'=>$setting]);
    }

    public function delete(aboutUs $aboutUs)
    {
        $aboutUs->delete();
        return redirect('/aboutUs/aboutUs');
    }

    public function clientList()
    {
        $aboutUs = aboutUs::first();
        $setting = homeSetting::document();
        return view("about", ['aboutUs' => $aboutUs, 'setting'=>$setting]);
    }
}
