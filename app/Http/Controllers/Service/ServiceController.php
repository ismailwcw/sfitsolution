<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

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
        $image_name = '';

        if($request->hasFile('image')){
            $image_name = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/services'),$image_name);
        }

        Service::create([
            'title'              => $request->title,
            'short_description' => $request->short_description,
            'long_description'  => $request->long_description,
            'icon'              => $request->icon,
            'image'             => $image_name,
            'price'             => $request->price,
            'display_order'     => $request->display_order,
            'status'            => $request->status,
            'created_by'        => $request->created_by
        ]);

        return redirect()->route('service.list')->with(['massage' => 'Service Added Successfully!']);
    }

    public function edit($id){
        $service = Service::findOrFail($id);
        return view("backend.service.edit", compact('service'));
    }

    public function update(Request $request, $id){
        $service = Service::findOrFail($id);

        $image_name = $service->image;

        if($request->hasFile('image')){
            $image_name = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/services'),$image_name);
        }

        $service->update([
            'title'              => $request->title,
            'short_description' => $request->short_description,
            'long_description'  => $request->long_description,
            'icon'              => $request->icon,
            'image'             => $image_name,
            'price'             => $request->price,
            'display_order'     => $request->display_order,
            'status'            => $request->status,
            'updated_by'        => $request->created_by
        ]);

        return redirect()->route('service.list')->with(['massage' => 'Service Updated Successfully!']);
    }

    public function delete($id){
        Service::findOrFail($id)->delete();
        return redirect()->route('service.list')->with(['massage' => 'Service Deleted Successfully!']);
    }
}
