<?php

namespace App\Http\Controllers\backend\blogs;

use App\Models\backend\blogs\Blogs;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;

use function Pest\Laravel\call;

class blogController extends Controller
{
    //
    public function index(){
        $blogs = Blogs::with(['category', 'user'])->get();
        return view('backend.blogs.index',compact('blogs'));
    }

    public function create(){
        $categories = Category::all();
        return view("backend.blogs.create", compact('categories'));
    }
    public function store(Request $request){

        $image_name = '';
        $video_name = '';

        if($request->hasFile('image')){
            $image_name = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/blogs'),$image_name);
        }
        if($request->hasFile('video')){
            $video_name = time().'_'.$request->file('video')->getClientOriginalName();
            $request->file('video')->move(public_path('uploads/blogs'),$video_name);
        }

        Blogs::create([

        'category_id'        => $request->category_id,
        'title'              => $request->title,
        'slug'               => Str::slug($request->title),
        'email'              => $request->email,
        'short_description'  => $request->short_description,
        'long_description'   => $request->long_description,
        'image'              => $image_name,
        'video'              => $video_name,
        'publish_date'       => $request->publish_date,
        'create_by'          => auth()->id(),
        'created_by_id'      => auth()->id(),
        'status'             => $request->status,
        ]);

        return redirect()->route('blog.list')->with(['massage' => 'Blog Post Added Successfully!']);
    
    } 


    public function edit($id){
        $pageSettings = Blogs::findOrfail($id);
        $categories = Category::all();
        return view('backend.blogs.edit',compact('pageSettings', 'categories'));
    }


        public function update(Request $request, $id){

        // dd($id);
        $blog = Blogs::findOrfail($id);

        $image_name = $blog->image;
        $video_name = $blog->video;

        if($request->hasFile('image')){
            $image_name = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/blogs'),$image_name);
        }
        if($request->hasFile('video')){
            $video_name = time().'_'.$request->file('video')->getClientOriginalName();
            $request->file('video')->move(public_path('uploads/blogs'),$video_name);
        }

        $blog->update([

        'category_id'       => $request->category_id,
        'title'             => $request->title,
        'slug'              => Str::slug($request->title),
        'email'             => $request->email,
        'short_description' => $request->short_description,
        'long_description'  => $request->long_description,
        'image'             => $image_name,
        'video'             => $video_name,
        'publish_date'      => $request->publish_date,
        'update_by'         => auth()->id(),
        'updated_by_id'     => auth()->id(),
        'status'            => $request->status
        ]);

        return redirect()->route('blog.list')->with(['massage' => 'Blog Post Updated Successfully!']);

        }

    public function delete(Request $request, $id){
        Blogs::findOrFail($id)->delete();
        return redirect()->route('blog.list')->with(['massage' => 'Blog Post Deleted Successfully!']);
    }
}
