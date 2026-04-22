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
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Edit Team Member</h6>
                </div>
                <div class="card-body">
                  <form method="post" enctype="multipart/form-data" action="{{ route('member.update', $members->id) }}" autocomplete="off">
                    @csrf
                    
                    <!-- Name -->
                    <div class="form-group">
                      <label for="name">Member Name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="name" name="name" placeholder="Enter Member Name" value="{{ $members->name }}" required>
                    </div>

                    <!-- Designation -->
                    <div class="form-group">
                      <label for="designation">Designation</label>
                      <input type="text" class="form-control" id="designation" name="designation" placeholder="Enter Designation" value="{{ $members->designation }}">
                    </div>

                    <!-- Row for Blood Group and DOB -->
                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="blood_group">Blood Group</label>
                        <select class="form-control" id="blood_group" name="blood_group">
                          <option value="">Select Blood Group</option>
                          <option value="A+" {{ $members->blood_group === 'A+' ? 'selected' : '' }}>A+</option>
                          <option value="A-" {{ $members->blood_group === 'A-' ? 'selected' : '' }}>A-</option>
                          <option value="B+" {{ $members->blood_group === 'B+' ? 'selected' : '' }}>B+</option>
                          <option value="B-" {{ $members->blood_group === 'B-' ? 'selected' : '' }}>B-</option>
                          <option value="O+" {{ $members->blood_group === 'O+' ? 'selected' : '' }}>O+</option>
                          <option value="O-" {{ $members->blood_group === 'O-' ? 'selected' : '' }}>O-</option>
                          <option value="AB+" {{ $members->blood_group === 'AB+' ? 'selected' : '' }}>AB+</option>
                          <option value="AB-" {{ $members->blood_group === 'AB-' ? 'selected' : '' }}>AB-</option>
                        </select>
                      </div>
                      <div class="form-group col-6">
                        <label for="dob">Date of Birth</label>
                        <input type="date" class="form-control" id="dob" name="dob" value="{{ $members->dob }}">
                      </div>
                    </div>

                    <!-- Member ID -->
                    <div class="form-group">
                      <label for="memberid">Member ID</label>
                      <input type="text" class="form-control" id="memberid" name="memberid" placeholder="Enter Member ID" value="{{ $members->memberid }}">
                    </div>

                    <!-- Row for Photo and CV -->
                    <div class="form-group row">
                      <div class="custom-file col-6">
                        <input type="file" class="custom-file-input" id="photo" name="photo" accept="image/*">
                        <label class="custom-file-label" for="photo">Choose Member Photo</label>
                        <small class="form-text text-muted">Upload a profile photo (.jpg, .png, .gif)</small>
                        @if($members->photo)
                          <div class="mt-2">
                            <small>Current: <img src="{{ asset('uploads/members/' . $members->photo) }}" width="60" height="60" alt="{{ $members->name }}" style="border-radius: 50%;"></small>
                          </div>
                        @endif
                      </div>
                      <div class="custom-file col-6">
                        <input type="file" class="custom-file-input" id="cv" name="cv" accept=".pdf,.doc,.docx">
                        <label class="custom-file-label" for="cv">Choose CV/Resume</label>
                        <small class="form-text text-muted">Upload CV (.pdf, .doc, .docx)</small>
                        @if($members->cv)
                          <div class="mt-2">
                            <small>Current: <a href="{{ asset('uploads/members/' . $members->cv) }}" target="_blank">View CV</a></small>
                          </div>
                        @endif
                      </div>
                    </div>

                    <!-- Address -->
                    <div class="form-group">
                      <label for="address">Address</label>
                      <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter Address">{{ $members->address }}</textarea>
                    </div>

                    <!-- Row for Phone and Email -->
                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="phone">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter Phone Number" value="{{ $members->phone }}">
                      </div>
                      <div class="form-group col-6">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" value="{{ $members->email }}">
                      </div>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                      <label for="status">Status</label>
                      <select class="form-control" id="status" name="status">
                        <option value="active" {{ $members->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $members->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                      </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('member.list') }}" class="btn btn-secondary">Cancel</a>
                  </form>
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