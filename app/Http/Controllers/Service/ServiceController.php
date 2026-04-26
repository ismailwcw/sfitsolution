<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(){
        $services = Service::all();
        return view("backend.service.index", compact('services'));
    }

    public function create(){
        return view("backend.service.create");
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'short_description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'price' => 'nullable|numeric',
            'display_order' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        $image_name = '';

        if($request->hasFile('image')){
            $image_name = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/services'),$image_name);
        }

        Service::create([
            'title'              => $request->title,
            'slug'               => Str::slug($request->title),
            'category'           => $request->category,
            'short_description' => $request->short_description,
            'long_description'  => $request->long_description,
            'icon'              => $request->icon,
            'image'             => $image_name,
            'price'             => $request->price,
            'display_order'     => $request->display_order,
            'status'            => $request->status,
            'created_by'        => auth()->id() ?? 1,
        ]);

        return redirect()->route('service.list')->with(['massage' => 'Service Added Successfully!']);
    }

    public function edit($id){
        $service = Service::findOrFail($id);
        return view("backend.service.edit", compact('service'));
    }

    public function update(Request $request, $id){
        $service = Service::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'short_description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'price' => 'nullable|numeric',
            'display_order' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        $image_name = $service->image;

        if($request->hasFile('image')){
            $image_name = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/services'),$image_name);
        }

        $service->update([
            'title'              => $request->title,
            'slug'               => Str::slug($request->title),
            'category'           => $request->category,
            'short_description' => $request->short_description,
            'long_description'  => $request->long_description,
            'icon'              => $request->icon,
            'image'             => $image_name,
            'price'             => $request->price,
            'display_order'     => $request->display_order,
            'status'            => $request->status,
            'updated_by'        => auth()->id() ?? 1,
        ]);

        return redirect()->route('service.list')->with(['massage' => 'Service Updated Successfully!']);
    }

    public function delete($id){
        Service::findOrFail($id)->delete();
        return redirect()->route('service.list')->with(['massage' => 'Service Deleted Successfully!']);
    }
}
