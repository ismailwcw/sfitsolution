<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\backend\blogs\blogs;
use App\Models\PageSetting;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $pageSettings = PageSetting::first();
        $blogs = blogs::with(['category', 'user'])
            ->where('status', 'published')
            ->orderBy('publish_date', 'desc')
            ->paginate(10);

        return view('frontend.pages.blog.index', compact('pageSettings', 'blogs'));
    }

    public function show($slug)
    {
        $pageSettings = PageSetting::first();
        $blog = blogs::with(['category', 'user'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('frontend.pages.blog.detail', compact('pageSettings', 'blog'));
    }
}