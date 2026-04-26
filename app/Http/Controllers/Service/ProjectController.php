<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Models\Projects;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Projects::orderBy('display_order')->get();
        return view('backend.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('backend.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'short_description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'client_name' => 'nullable|string|max:255',
            'project_url' => 'nullable|url|max:255',
            'technologies' => 'nullable|string',
            'display_order' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
            'thumbnail' => 'nullable|image|max:2048',
            'featured_image' => 'nullable|image|max:2048',
            'video_url' => 'nullable|url|max:255',
        ]);

        $thumbnail_name = '';
        $featured_image_name = '';

        if ($request->hasFile('thumbnail')) {
            $thumbnail_name = time() . '_' . $request->file('thumbnail')->getClientOriginalName();
            $request->file('thumbnail')->move(public_path('uploads/projects'), $thumbnail_name);
        }

        if ($request->hasFile('featured_image')) {
            $featured_image_name = time() . '_featured_' . $request->file('featured_image')->getClientOriginalName();
            $request->file('featured_image')->move(public_path('uploads/projects'), $featured_image_name);
        }

        $slug = Str::slug($request->slug ?: $request->title);
        if (Projects::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . time();
        }

        Projects::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'slug' => $slug,
            'category' => $request->category,
            'short_description' => $request->short_description,
            'long_description' => $request->long_description,
            'thumbnail' => $thumbnail_name,
            'featured_image' => $featured_image_name,
            'video_url' => $request->video_url,
            'client_name' => $request->client_name,
            'project_url' => $request->project_url,
            'technologies' => $request->technologies,
            'display_order' => $request->display_order,
            'status' => $request->status,
            'created_by' => auth()->id() ?? 1,
        ]);

        return redirect()->route('project.list')->with(['massage' => 'Project Added Successfully!']);
    }

    public function edit($id)
    {
        $project = Projects::findOrFail($id);
        return view('backend.projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = Projects::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'short_description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'client_name' => 'nullable|string|max:255',
            'project_url' => 'nullable|url|max:255',
            'technologies' => 'nullable|string',
            'display_order' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
            'thumbnail' => 'nullable|image|max:2048',
            'featured_image' => 'nullable|image|max:2048',
            'video_url' => 'nullable|url|max:255',
        ]);

        $thumbnail_name = $project->thumbnail;
        $featured_image_name = $project->featured_image;

        if ($request->hasFile('thumbnail')) {
            $thumbnail_name = time() . '_' . $request->file('thumbnail')->getClientOriginalName();
            $request->file('thumbnail')->move(public_path('uploads/projects'), $thumbnail_name);
        }

        if ($request->hasFile('featured_image')) {
            $featured_image_name = time() . '_featured_' . $request->file('featured_image')->getClientOriginalName();
            $request->file('featured_image')->move(public_path('uploads/projects'), $featured_image_name);
        }

        $slug = Str::slug($request->slug ?: $request->title);
        if ($slug !== $project->slug && Projects::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . time();
        }

        $project->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'slug' => $slug,
            'category' => $request->category,
            'short_description' => $request->short_description,
            'long_description' => $request->long_description,
            'thumbnail' => $thumbnail_name,
            'featured_image' => $featured_image_name,
            'video_url' => $request->video_url,
            'client_name' => $request->client_name,
            'project_url' => $request->project_url,
            'technologies' => $request->technologies,
            'display_order' => $request->display_order,
            'status' => $request->status,
            'updated_by' => auth()->id() ?? 1,
        ]);

        return redirect()->route('project.list')->with(['massage' => 'Project Updated Successfully!']);
    }

    public function delete($id)
    {
        Projects::findOrFail($id)->delete();
        return redirect()->route('project.list')->with(['massage' => 'Project Deleted Successfully!']);
    }
}
