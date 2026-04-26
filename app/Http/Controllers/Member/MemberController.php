<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Response;

class MemberController extends Controller
{
    public function index(){
        $members = Member::all();
        return view("backend.member.index", compact('members'));
    }

    public function create(){
        return view("backend.member.create");
    }

    public function show($id){
        $member = Member::findOrFail($id);
        return view("backend.member.show", compact('member'));
    }

    public function downloadQr($id)
    {
        $member = Member::findOrFail($id);
        $qrData = urlencode(route('member.detail', $member->memberid));
        $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=400x400&format=png&data={$qrData}";
        $response = Http::get($qrUrl);

        if (!$response->successful()) {
            abort(500, 'Unable to generate QR code.');
        }

        $filename = 'member-profile-'. $member->memberid .'.png';
        return Response::make($response->body(), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function store(Request $request){
        $photo_name = '';
        $cv_name = '';

        if($request->hasFile('photo')){
            $photo_name = time().'_'.$request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('uploads/members'),$photo_name);
        }
        if($request->hasFile('cv')){
            $cv_name = time().'_'.$request->file('cv')->getClientOriginalName();
            $request->file('cv')->move(public_path('uploads/members'),$cv_name);
        }

        Member::create([
            'name'          => $request->name,
            'designation'   => $request->designation,
            'blood_group'   => $request->blood_group,
            'dob'           => $request->dob,
            'memberid'      => $request->memberid,
            'photo'         => $photo_name,
            'cv'            => $cv_name,
            'address'       => $request->address,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'status'        => $request->status,
            'created_by'    => $request->created_by
        ]);

        return redirect()->route('member.list')->with(['massage' => 'Member Added Successfully!']);
    }

    public function edit($id){
        $members = Member::findOrFail($id);
        return view("backend.member.edit", compact('members'));
    }

    public function update(Request $request, $id){
        $members = Member::findOrFail($id);

        $photo_name = $members->photo;
        $cv_name = $members->cv;

        if($request->hasFile('photo')){
            $photo_name = time().'_'.$request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('uploads/members'),$photo_name);
        }
        if($request->hasFile('cv')){
            $cv_name = time().'_'.$request->file('cv')->getClientOriginalName();
            $request->file('cv')->move(public_path('uploads/members'),$cv_name);
        }

        $members->update([
            'name'          => $request->name,
            'designation'   => $request->designation,
            'blood_group'   => $request->blood_group,
            'dob'           => $request->dob,
            'memberid'      => $request->memberid,
            'photo'         => $photo_name,
            'cv'            => $cv_name,
            'address'       => $request->address,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'status'        => $request->status,
            'updated_by'    => $request->created_by
        ]);

        return redirect()->route('member.list')->with(['massage' => 'Member Updated Successfully!']);
    }

    public function delete($id){
        Member::findOrFail($id)->delete();
        return redirect()->route('member.list')->with(['massage' => 'Member Deleted Successfully!']);
    }
}
