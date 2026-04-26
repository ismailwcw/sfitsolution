@extends('backend.tamplate.tamplate')

@section('backend_contant')
    
    <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Member</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('member.list') }}">Members</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
          </div>


{{-- start from here without fluid container --}}

        <!-- Form Basic -->
              <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Member Profile</h3>
                    <a href="{{ route('member.list') }}" class="btn btn-secondary float-right">Back to List</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card shadow-sm" style="border-radius:18px; overflow:hidden;">
                                @if($member->photo)
                                    <img src="{{ asset('uploads/members/' . $member->photo) }}" class="img-fluid" alt="Member Photo" style="height: 360px; object-fit: cover; width: 100%;">
                                @else
                                    <img src="{{ asset('backend/assets/images/default-avatar.png') }}" class="img-fluid" alt="Default Avatar" style="height: 360px; object-fit: cover; width: 100%;">
                                @endif
                                <div class="p-4" style="background: #f8f9fa;">
                                    <h5 class="mb-3">Profile QR Code</h5>
                                    <div style="background: white; padding: 10px; border-radius: 12px; display: inline-block;">
                                        <img 
                                            src="https://api.qrserver.com/v1/create-qr-code/?size=260x260&format=png&data={{ urlencode(route('member.detail', $member->memberid)) }}"
                                            alt="QR Code"
                                            style="width: 260px; height: 260px; display:block;"
                                        >
                                    </div>
                                    <a href="{{ route('member.qr.download', $member->id) }}" class="btn btn-primary btn-block mt-3">Download QR PNG</a>
                                    <p class="text-muted mt-2" style="font-size:0.85rem;">Scan to open the public profile page.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card shadow-sm" style="border-radius:18px; border:1px solid #e6e6e6;">
                                <div class="card-body">
                                    <h4 class="mb-3">{{ $member->name }}</h4>
                                    <p class="text-muted mb-4">{{ $member->designation }}</p>
                                    <div class="row">
                                        <div class="col-sm-6 mb-3">
                                            <strong>Member ID</strong>
                                            <p class="mb-0">{{ $member->memberid }}</p>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <strong>Status</strong>
                                            <p class="mb-0">{{ ucfirst($member->status) }}</p>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <strong>Email</strong>
                                            <p class="mb-0"><a href="mailto:{{ $member->email }}">{{ $member->email }}</a></p>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <strong>Phone</strong>
                                            <p class="mb-0"><a href="tel:{{ $member->phone }}">{{ $member->phone }}</a></p>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <strong>Blood Group</strong>
                                            <p class="mb-0">{{ $member->blood_group }}</p>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <strong>DOB</strong>
                                            <p class="mb-0">{{ $member->dob ? \Carbon\Carbon::parse($member->dob)->format('M d, Y') : 'N/A' }}</p>
                                        </div>
                                    </div>
                                    @if($member->address)
                                        <div class="mt-4">
                                            <strong>Address</strong>
                                            <p>{{ $member->address }}</p>
                                        </div>
                                    @endif
                                    @if($member->cv)
                                        <div class="mt-4">
                                            <strong>CV</strong>
                                            <p><a href="{{ asset('uploads/members/' . $member->cv) }}" target="_blank">Open uploaded CV</a></p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



{{-- ends here  here without fluid container --}}

          <!-- Modal Logout -->
          <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabelLogout">Ohh No!</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <p>Are you sure you want to logout?</p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancel</button>
                  <a href="login.html" class="btn btn-primary">Logout</a>
                </div>
              </div>
            </div>
          </div>

    </div>



@endsection