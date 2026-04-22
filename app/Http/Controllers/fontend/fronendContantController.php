<?php

namespace App\Http\Controllers\fontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PageSetting;



class fronendContantController extends Controller
{

// frontend home page section
    public function home()
    {
        $pageSettings = PageSetting::first();
        return view('frontend.pages.home', compact('pageSettings'));
    }








// frontend about page section

    public function about()
    {
        $pageSettings = PageSetting::first();
        return view('frontend.pages.about', compact('pageSettings'));
    }








// frontend blog page section
    
    public function blog()
    {
        $pageSettings = PageSetting::first();
        return view('frontend.pages.blog', compact('pageSettings'));
    }






// frontend projects page section

    public function projects()
    {
        $pageSettings = PageSetting::first();
        return view('frontend.pages.projects', compact('pageSettings'));
    }






// frontend services page section

    public function services()
    {
        $pageSettings = PageSetting::first();
        return view('frontend.pages.services', compact('pageSettings'));
    }


// frontend contact page section

    public function contacts()
    {
        $pageSettings = PageSetting::first();
        return view('frontend.pages.contacts', compact('pageSettings'));

    }



}
