<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    //
    public function index(){
        return view("backend.member.index");
    }

    public function create(){
        return view("backend.member.create");
    }
    public function store(Request $request){
     
    dd($request->allmember);
    }
}
