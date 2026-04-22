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


        $logoName = null;

    if ($request->hasFile('favicon_file')) {
        $file = $request->file('favicon_file');

        // generate unique name
        $faviconName = time() . '_' . $file->getClientOriginalName();

        // store in public/storage/logos
        $faviconPath = $file->storeAs('favicons', $faviconName, 'public');
    }
    

    if ($request->hasFile('logo_file')) {
        $file = $request->file('logo_file');

        // generate unique name
        $logoName = time() . '_' . $file->getClientOriginalName();

        // store in public/storage/logos
        $logoPath= $file->storeAs('logos', $logoName, 'public');
    }
    
        PageSetting::create([
           
        'title'         => $request->title,
        'email'         => $request->email,
        'phone_number'  => $request->phone_number,
        'logo'          => $request->logo_file,
        'favicon'       => $request->favicon_file,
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

        $pageSettings->update([
           
        'title'         => $request->title,
        'email'         => $request->email,
        'phone_number'  => $request->phone_number,
        'logo'          => $request->logo_file,
        'favicon'       => $request->favicon_file,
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

}
