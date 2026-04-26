@extends('frontend.layouts.app')

@section('title', 'Our Team | Members')
@section('show_intouch', true)

@section('content')
<section class="cb-tophead">
    <div class="cb-tophead-container -lg">
        <div class="cb-tophead-header"><h1>Our Team</h1></div>
        <div class="cb-tophead-title -lg">
            <h2>Meet our talented and dedicated team members</h2>
        </div>
    </div>
</section>

<section class="cb-entrylist">
    <div class="cb-entrylist-container">
        <div class="cb-entrylist-header">
            <h2>Team Members</h2>
        </div>
        <div class="cb-entrylist-text">
            <p>Our team consists of skilled professionals dedicated to delivering excellence.</p>
        </div>
        <div class="cb-entrylist-items">
            @forelse($members as $member)
                <div class="cb-entrylist-item">
                    <a class="cb-entry" href="{{ route('member.detail', $member->memberid) }}">
                        <div class="cb-entry-thumbnail">
                            <picture>
                                <img 
                                    src="{{ $member->photo ? asset('uploads/members/' . $member->photo) : asset('frontend/assets/uploads/default-member.jpg') }}"
                                    alt="{{ $member->name }}"
                                >
                            </picture>
                        </div>
                        <div class="cb-entry-content">
                            <h3 class="cb-entry-title">{{ $member->name }}</h3>
                            <p class="cb-entry-meta">{{ $member->designation }}</p>
                            <p class="cb-entry-excerpt">{{ \Illuminate\Support\Str::limit($member->address, 100, '...') }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 2rem;">
                    <p>No team members found.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
