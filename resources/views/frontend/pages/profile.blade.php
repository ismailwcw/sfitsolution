@extends('frontend.layouts.app')

@section('title', 'My Profile | ')
@section('show_intouch', true)

@section('content')
<section class="cb-tophead">
    <div class="cb-tophead-container -lg">
        <div class="cb-tophead-header"><h1>My Profile</h1></div>
        <div class="cb-tophead-title -lg">
            <h2>Manage your account information</h2>
        </div>
    </div>
</section>
<section class="cb-summary" data-cursor="-inverse">
    <div class="cb-summary-content -rt">
        <div class="cb-summary-container -lg">
            <div class="cb-summary-header">
                <h2>Profile Details</h2>
            </div>
            <div class="cb-summary-divider">
                <div class="cb-divider"></div>
            </div>
            <div class="cb-summary-grid">
                <div class="cb-summary-grid-col -left">
                    <div class="cb-summary-caption">
                        <h3>Personal Information</h3>
                    </div>
                </div>
                <div class="cb-summary-grid-col -right">
                    <div class="cb-summary-info">
                        <div class="cb-summary-text">
                            <p><strong>Name:</strong> {{ $user->name }}</p>
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                            @if($user->email_verified_at)
                                <p><strong>Email Verified:</strong> Yes</p>
                            @else
                                <p><strong>Email Verified:</strong> No</p>
                            @endif
                            <p><strong>Joined:</strong> {{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cb-summary-divider">
                <div class="cb-divider"></div>
            </div>
            <div class="cb-summary-grid">
                <div class="cb-summary-grid-col -left">
                    <div class="cb-summary-caption">
                        <h3>Actions</h3>
                    </div>
                </div>
                <div class="cb-summary-grid-col -right">
                    <div class="cb-summary-info">
                        <div class="cb-summary-text">
                            <p><a href="{{ route('profile.edit') }}" class="cb-btn cb-btn_cta">Edit Profile</a></p>
                            <p><a href="{{ route('logout') }}" class="cb-btn cb-btn_secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></p>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection