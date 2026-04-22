<?php

namespace App\Http\Controllers;

use App\Models\PageSetting;
use Illuminate\Http\Request;

class PageSettingController extends Controller
{
    //
    //
    public function index(){


        
        $pageSettings = PageSetting::all();
        return view('backend.page_setting.index',compact('pageSettings'));
    }

    public function create(){
        return view("backend.page_setting.create");
    }
    public function store(Request $request){


        $logo_name = '';
        $favicon_name ='';

        if($request->hasFile('logo_file')){
            $logo_name = time().'_'.$request->file('logo_file')->getClientOriginalName();
            $request->file('logo_file')->move(public_path('uploads/logo'),$logo_name);
        }
        if($request->hasFile('favicon_file')){
            $favicon_name = time().'_'.$request->file('favicon_file')->getClientOriginalName();
            $request->file('favicon_file')->move(public_path('uploads/favicon'),$favicon_name);
        }


        PageSetting::create([
           
        'title'         => $request->title,
        'email'         => $request->email,
        'phone_number'  => $request->phone_number,
        'logo'          => $logo_name,
        'favicon'       => $favicon_name,
        'facebook_link' => $request->facebook_link,
        'instagram_link'=> $request->instagram_link,
        'linkedin_link'      => $request->linkedin_link,
        'x_link'        => $request->x_link
        ]);

        return redirect()->route('pageSetting.list')->with(['massage' => 'Page Info Addded Successfully!']);
    
    } 


    public function edit($id){

        // dd($id);
        $pageSettings = PageSetting::findOrfail($id);
        return view('backend.page_setting.edit',compact('pageSettings'));
    }


        public function update(Request $request, $id){

        // dd($id);
        $pageSettings = PageSetting::findOrfail($id);

        $logo_name = $pageSettings->logo;
        $favicon_name = $pageSettings->favicon;

        if($request->hasFile('logo_file')){
            $logo_name = time().'_'.$request->file('logo_file')->getClientOriginalName();
            $request->file('logo_file')->move(public_path('uploads/logo'),$logo_name);
        }
        if($request->hasFile('favicon_file')){
            $favicon_name = time().'_'.$request->file('favicon_file')->getClientOriginalName();
            $request->file('favicon_file')->move(public_path('uploads/favicon'),$favicon_name);
        }

        $pageSettings->update([
           
        'title'         => $request->title,
        'email'         => $request->email,
        'phone_number'  => $request->phone_number,
        'logo'          => $logo_name,
        'favicon'       => $favicon_name,
        'facebook_link' => $request->facebook_link,
        'instagram_link'=> $request->instagram_link,
        'linkedin_link' => $request->linkedin_link,
        'x_link'        => $request->x_link
        ]);

        return redirect()->route('pageSetting.list')->with(['massage' => 'Page Info Updated Successfully!']);

        }

            public function delete(Request $request, $id){

        // dd($id);
        $pageSettings = PageSetting::findOrfail($id)->delete();
        return redirect()->route('pageSetting.list')->with(['massage' => 'Page Info Deleted Successfully!']);


        }


        public function show(){
            $pageSettings = PageSetting::all();
            return view('frontend.pages.home',compact('pageSettings'));
        }

}
