<?php

namespace App\Http\Controllers\fontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PageSetting;
use App\Models\Projects;
use App\Models\Service;
use App\Models\Member;

class fronendContantController extends Controller
{

// frontend home page section
    public function home()
    {
        $pageSettings = PageSetting::first();
        return view('frontend.pages.home', compact('pageSettings'));
    }





// frontend about page section

    public function about()
    {
        $pageSettings = PageSetting::first();
        return view('frontend.pages.about', compact('pageSettings'));
    }





// frontend projects page section

    public function projects()
    {
        $pageSettings = PageSetting::first();
        $projects = Projects::where('status', 'active')->orderBy('display_order')->get();
        return view('frontend.pages.project.index', compact('pageSettings', 'projects'));
    }

    public function projectDetail($slug)
    {
        $pageSettings = PageSetting::first();
        $project = Projects::where('slug', $slug)->firstOrFail();
        return view('frontend.pages.project.detail', compact('pageSettings', 'project'));
    }



// frontend services page section

    public function services()
    {
        $pageSettings = PageSetting::first();
        $services = Service::where('status', 'active')->orderBy('display_order')->get();
        return view('frontend.pages.service.index', compact('pageSettings', 'services'));
    }

    public function serviceDetail($slug)
    {
        $pageSettings = PageSetting::first();
        $service = Service::where('slug', $slug)->where('status', 'active')->firstOrFail();
        return view('frontend.pages.service.detail', compact('pageSettings', 'service'));
    }


// frontend contact page section

    public function contacts()
    {
        $pageSettings = PageSetting::first();
        return view('frontend.pages.contacts', compact('pageSettings'));

    }

    public function profile()
    {
        $pageSettings = PageSetting::first();
        $user = auth()->user();
        return view('frontend.pages.profile', compact('pageSettings', 'user'));
    }

// frontend members page section

    public function members()
    {
        $pageSettings = PageSetting::first();
        $members = Member::where('status', 'active')->get();
        return view('frontend.pages.member.index', compact('pageSettings', 'members'));
    }

    public function memberDetail($memberid)
    {
        $pageSettings = PageSetting::first();
        $member = Member::where('memberid', $memberid)->firstOrFail();
        return view('frontend.pages.member.detail', compact('pageSettings', 'member'));
    }

    public function cvRequest(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id'
        ]);

        $member = Member::findOrFail($request->member_id);
        $userEmail = auth()->user()?->email ?? $request->input('email', 'Guest');
        
        // Get site admin email from PageSetting or config
        $pageSettings = PageSetting::first();
        $adminEmail = $pageSettings->email ?? config('mail.from.address', 'admin@example.com');

        try {
            // Send email to admin
            \Mail::raw(
                "A user has requested the CV for {$member->name} ({$member->designation}).\n\n" .
                "User Email: {$userEmail}\n" .
                "Member ID: {$member->memberid}\n" .
                "Request Date: " . now()->format('Y-m-d H:i:s'),
                function($message) use ($adminEmail, $member) {
                    $message->to($adminEmail)
                            ->subject("CV Request for {$member->name}");
                }
            );

            return back()->with('message', 'Your CV request has been sent to the admin. They will contact you soon.');
        } catch (\Exception $e) {
            return back()->with('error', 'Unable to send request. Please try again later.');
        }
    }

}
