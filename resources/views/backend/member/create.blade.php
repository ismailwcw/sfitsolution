@extends('backend.tamplate.tamplate')

@section('backend_contant')
    
    <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Create Member</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('member.list') }}">Members</a></li>
              <li class="breadcrumb-item active" aria-current="page">Create</li>
            </ol>
          </div>


{{-- start from here without fluid container --}}

        <!-- Form Basic -->
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Create New Team Member</h6>
                </div>
                <div class="card-body">
                  <form method="post" enctype="multipart/form-data" action="{{ route('member.store') }}" autocomplete="off">
                        @csrf
                    
                    <!-- Name -->
                    <div class="form-group">
                      <label for="name">Member Name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="name" name="name" placeholder="Enter Member Name" required>
                    </div>

                    <!-- Designation -->
                    <div class="form-group">
                      <label for="designation">Designation</label>
                      <input type="text" class="form-control" id="designation" name="designation" placeholder="Enter Designation">
                    </div>

                    <!-- Row for Blood Group and DOB -->
                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="blood_group">Blood Group</label>
                        <select class="form-control" id="blood_group" name="blood_group">
                          <option value="">Select Blood Group</option>
                          <option value="A+">A+</option>
                          <option value="A-">A-</option>
                          <option value="B+">B+</option>
                          <option value="B-">B-</option>
                          <option value="O+">O+</option>
                          <option value="O-">O-</option>
                          <option value="AB+">AB+</option>
                          <option value="AB-">AB-</option>
                        </select>
                      </div>
                      <div class="form-group col-6">
                        <label for="dob">Date of Birth</label>
                        <input type="date" class="form-control" id="dob" name="dob">
                      </div>
                    </div>

                    <!-- Member ID -->
                    <div class="form-group">
                      <label for="memberid">Member ID</label>
                      <input type="text" class="form-control" id="memberid" name="memberid" placeholder="Enter Member ID">
                    </div>

                    <!-- Row for Photo and CV -->
                    <div class="form-group row">
                      <div class="custom-file col-6">
                        <input type="file" class="custom-file-input" id="photo" name="photo" accept="image/*">
                        <label class="custom-file-label" for="photo">Choose Member Photo</label>
                        <small class="form-text text-muted">Upload a profile photo (.jpg, .png, .gif)</small>
                      </div>
                      <div class="custom-file col-6">
                        <input type="file" class="custom-file-input" id="cv" name="cv" accept=".pdf,.doc,.docx">
                        <label class="custom-file-label" for="cv">Choose CV/Resume</label>
                        <small class="form-text text-muted">Upload CV (.pdf, .doc, .docx)</small>
                      </div>
                    </div>

                    <!-- Address -->
                    <div class="form-group">
                      <label for="address">Address</label>
                      <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter Address"></textarea>
                    </div>

                    <!-- Row for Phone and Email -->
                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="phone">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter Phone Number">
                      </div>
                      <div class="form-group col-6">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email">
                      </div>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                      <label for="status">Status</label>
                      <select class="form-control" id="status" name="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                      </select>
                    </div>

                    <!-- Hidden Fields for Created By -->
                    <input type="hidden" name="created_by" value="{{ auth()->user()->id ?? 1 }}">

                    <button type="submit" class="btn btn-primary">Submit</button>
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