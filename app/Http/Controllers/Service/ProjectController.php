<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Models\Projects;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(){
        $projects = Projects::all();
        return view("backend.projects.index", compact('projects'));
    }

    public function create(){
        return view("backend.projects.create");
    }

    public function store(Request $request){
        $thumbnail_name = '';
        $featured_image_name = '';

        if($request->hasFile('thumbnail')){
            $thumbnail_name = time().'_'.$request->file('thumbnail')->getClientOriginalName();
            $request->file('thumbnail')->move(public_path('uploads/projects'),$thumbnail_name);
        }
        if($request->hasFile('featured_image')){
            $featured_image_name = time().'_featured_'.$request->file('featured_image')->getClientOriginalName();
            $request->file('featured_image')->move(public_path('uploads/projects'),$featured_image_name);
        }

        Projects::create([
            'title'              => $request->title,
            'short_description' => $request->short_description,
            'long_description'  => $request->long_description,
            'thumbnail'         => $thumbnail_name,
            'featured_image'    => $featured_image_name,
            'video_url'         => $request->video_url,
            'client_name'       => $request->client_name,
            'project_url'       => $request->project_url,
            'technologies'      => $request->technologies,
            'display_order'     => $request->display_order,
            'status'            => $request->status,
            'created_by'        => $request->created_by
        ]);

        return redirect()->route('project.list')->with(['massage' => 'Project Added Successfully!']);
    }

    public function edit($id){
        $project = Projects::findOrFail($id);
        return view("backend.projects.edit", compact('project'));
    }

    public function update(Request $request, $id){
        $project = Projects::findOrFail($id);

        $thumbnail_name = $project->thumbnail;
        $featured_image_name = $project->featured_image;

        if($request->hasFile('thumbnail')){
            $thumbnail_name = time().'_'.$request->file('thumbnail')->getClientOriginalName();
            $request->file('thumbnail')->move(public_path('uploads/projects'),$thumbnail_name);
        }
        if($request->hasFile('featured_image')){
            $featured_image_name = time().'_featured_'.$request->file('featured_image')->getClientOriginalName();
            $request->file('featured_image')->move(public_path('uploads/projects'),$featured_image_name);
        }

        $project->update([
            'title'              => $request->title,
            'short_description' => $request->short_description,
            'long_description'  => $request->long_description,
            'thumbnail'         => $thumbnail_name,
            'featured_image'    => $featured_image_name,
            'video_url'         => $request->video_url,
            'client_name'       => $request->client_name,
            'project_url'       => $request->project_url,
            'technologies'      => $request->technologies,
            'display_order'     => $request->display_order,
            'status'            => $request->status,
            'updated_by'        => $request->created_by
        ]);

        return redirect()->route('project.list')->with(['massage' => 'Project Updated Successfully!']);
    }

    public function delete($id){
        Projects::findOrFail($id)->delete();
        return redirect()->route('project.list')->with(['massage' => 'Project Deleted Successfully!']);
    }
}
