@extends('frontend.layouts.app')

@section('title', $member->name . ' | Team Member')
@section('show_intouch', true)

@section('content')
<section class="cb-tophead">
    <div class="cb-tophead-container -lg">
        <div class="cb-tophead-header"><h1>{{ $member->name }}</h1></div>
        <div class="cb-tophead-title">
            <h2>{{ $member->designation }}</h2>
        </div>
    </div>
</section>

<section class="cb-overview" id="member-profile" style="background: #000; color: #fff;">
    <div class="cb-overview-content -rp" style="background: #111; border-radius: 30px; padding: 3rem 2rem; box-shadow: 0 32px 80px rgba(0,0,0,.55);">
        <div class="cb-overview-container -lg">
            <div class="cb-overview-grid" style="display: grid; grid-template-columns: minmax(280px, 320px) 1fr; gap: 2.5rem; align-items: start;">
                <!-- Photo Column -->
                <div class="cb-overview-grid-col -left">
                    <div class="cb-overview-media" style="display: flex; align-items: center; justify-content: center;">
                        @if($member->photo)
                            <img 
                                src="{{ asset('uploads/members/' . $member->photo) }}" 
                                alt="{{ $member->name }}"
                                style="
                                    width: 100%;
                                    max-width: 320px;
                                    aspect-ratio: 1 / 1;
                                    object-fit: cover;
                                    border-radius: 24px;
                                    border: 2px solid #222;
                                "
                            >
                        @else
                            <div style="
                                width: 100%;
                                max-width: 320px;
                                aspect-ratio: 1 / 1;
                                background: #222;
                                border-radius: 24px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                overflow: hidden;
                                border: 2px solid #333;
                            ">
                                <img src="{{ asset('frontend/assets/uploads/default-member.jpg') }}" 
                                     alt="{{ $member->name }}"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Info Column -->
                <div class="cb-overview-grid-col -right" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="background: #070707; border: 1px solid rgba(255,255,255,.08); border-radius: 24px; padding: 2rem;">
                        <div style="margin-bottom: 1.5rem;">
                            <div style="text-transform: uppercase; letter-spacing: 0.2em; color: #888; font-size: 0.8rem;">Profile details</div>
                            <h2 style="margin: 0.75rem 0 0; font-size: 2rem; color: #fff;">{{ $member->name }}</h2>
                            <p style="margin: 0.8rem 0 0; color: #bbb; font-size: 1rem;">{{ $member->designation }}</p>
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem;">
                            <div style="background: rgba(255,255,255,.03); padding: 1rem; border-radius: 18px;">
                                <strong>Email</strong>
                                <p style="margin: 0.5rem 0 0; color: #ddd;"><a style="color:#fff; text-decoration:underline;" href="mailto:{{ $member->email }}">{{ $member->email }}</a></p>
                            </div>
                            <div style="background: rgba(255,255,255,.03); padding: 1rem; border-radius: 18px;">
                                <strong>Phone</strong>
                                <p style="margin: 0.5rem 0 0; color: #ddd;"><a style="color:#fff; text-decoration:underline;" href="tel:{{ $member->phone }}">{{ $member->phone }}</a></p>
                            </div>
                            <div style="background: rgba(255,255,255,.03); padding: 1rem; border-radius: 18px;">
                                <strong>Member ID</strong>
                                <p style="margin: 0.5rem 0 0; color: #ddd;">{{ $member->memberid }}</p>
                            </div>
                            <div style="background: rgba(255,255,255,.03); padding: 1rem; border-radius: 18px;">
                                <strong>Blood Group</strong>
                                <p style="margin: 0.5rem 0 0; color: #ddd;">{{ $member->blood_group }}</p>
                            </div>
                        </div>
                    </div>

                    <div style="background: rgba(255,255,255,.02); border: 1px solid rgba(255,255,255,.08); border-radius: 24px; padding: 2rem;">
                        <h3 style="margin-top: 0; color: #fff;">More about {{ $member->name }}</h3>
                        <ul class="cb-list" style="margin: 1rem 0 0; color: #ddd;">
                            @if($member->dob)
                                <li><strong>Date of Birth:</strong> {{ \Carbon\Carbon::parse($member->dob)->format('M d, Y') }}</li>
                            @endif
                            @if($member->address)
                                <li><strong>Address:</strong> {{ $member->address }}</li>
                            @endif
                            @if($member->status)
                                <li><strong>Status:</strong> {{ ucfirst($member->status) }}</li>
                            @endif
                        </ul>
                    </div>

                    @if($member->cv)
                        <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: stretch;">
                            <button
                                class="cb-btn cb-btn_cta -md -inverse"
                                data-member-id="{{ $member->id }}"
                                onclick="requestCVDownload(this)"
                                type="button"
                                style="background: #fff; color: #000; border: none; padding: 1rem 1.5rem; border-radius: 14px; font-weight: 700;"
                            >Request CV Download</button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function requestCVDownload(button) {
    const memberId = button.getAttribute('data-member-id');
    const memberName = '{{ $member->name }}';
    
    // Create a form and submit it
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("member.cv-request") }}';
    
    const tokenInput = document.createElement('input');
    tokenInput.type = 'hidden';
    tokenInput.name = '_token';
    tokenInput.value = '{{ csrf_token() }}';
    
    const memberIdInput = document.createElement('input');
    memberIdInput.type = 'hidden';
    memberIdInput.name = 'member_id';
    memberIdInput.value = memberId;
    
    form.appendChild(tokenInput);
    form.appendChild(memberIdInput);
    document.body.appendChild(form);
    form.submit();
    
    // Show feedback
    button.textContent = 'Request Sent!';
    button.disabled = true;
    setTimeout(() => {
        button.textContent = 'Request CV Download';
        button.disabled = false;
    }, 3000);
}
</script>

@endsection
