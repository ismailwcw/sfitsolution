@extends('backend.tamplate.tamplate')

@section('backend_contant')
    
    <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Service</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>


{{-- start from here without fluid container --}}

  <!-- Form Basic -->
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary">Edit Page Setting</h6>
    </div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data" action="{{ route('pageSetting.update', $pageSettings->id) }}" autocomplete="off">
        @csrf
        <h5 class="mb-4">Site Settings</h5>
        <div class="form-group">
          <label>Site Title</label>
          <input type="text" class="form-control" name="title" value="{{$pageSettings->title}}" placeholder="Enter Site Title">
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Phone number</label>
            <input type="text" class="form-control" name="phone_number" value="{{$pageSettings->phone_number}}" placeholder="Enter Phone number">
          </div>
          <div class="form-group col-md-6">
            <label>Email address</label>
            <input type="email" class="form-control" name="email" value="{{$pageSettings->email}}" placeholder="Enter email">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Logo file</label>
            <input type="file" class="form-control" name="logo_file">
            @if($pageSettings->logo)
              <small class="form-text text-muted">Current logo: {{ $pageSettings->logo }}</small>
            @endif
          </div>
          <div class="form-group col-md-6">
            <label>Favicon file</label>
            <input type="file" class="form-control" name="favicon_file">
            @if($pageSettings->favicon)
              <small class="form-text text-muted">Current favicon: {{ $pageSettings->favicon }}</small>
            @endif
          </div>
        </div>

        <h5 class="mt-4 mb-3">About Page</h5>
        <div class="form-group">
          <label>About Title</label>
          <input type="text" class="form-control" name="about_title" value="{{$pageSettings->about_title}}" placeholder="Enter About Title">
        </div>
        <div class="form-group">
          <label>About Description</label>
          <textarea class="form-control" name="about_description" rows="3" placeholder="Enter About Description">{{$pageSettings->about_description}}</textarea>
        </div>
        <div class="form-group">
          <label>About Image</label>
          <input type="file" class="form-control" name="about_image">
          @if($pageSettings->about_image)
            <small class="form-text text-muted">Current image: {{ $pageSettings->about_image }}</small>
          @endif
        </div>

        <h5 class="mt-4 mb-3">Contact Page</h5>
        <div class="form-group">
          <label>Contact Title</label>
          <input type="text" class="form-control" name="contact_title" value="{{$pageSettings->contact_title}}" placeholder="Enter Contact Title">
        </div>
        <div class="form-group">
          <label>Contact Description</label>
          <textarea class="form-control" name="contact_description" rows="3" placeholder="Enter Contact Description">{{$pageSettings->contact_description}}</textarea>
        </div>

        <h5 class="mt-4 mb-3">Services Page</h5>
        <div class="form-group">
          <label>Services Title</label>
          <input type="text" class="form-control" name="services_title" value="{{$pageSettings->services_title}}" placeholder="Enter Services Title">
        </div>
        <div class="form-group">
          <label>Services Description</label>
          <textarea class="form-control" name="services_description" rows="3" placeholder="Enter Services Description">{{$pageSettings->services_description}}</textarea>
        </div>

        <h5 class="mt-4 mb-3">Blog Page</h5>
        <div class="form-group">
          <label>Blog Title</label>
          <input type="text" class="form-control" name="blog_title" value="{{$pageSettings->blog_title}}" placeholder="Enter Blog Title">
        </div>
        <div class="form-group">
          <label>Blog Description</label>
          <textarea class="form-control" name="blog_description" rows="3" placeholder="Enter Blog Description">{{$pageSettings->blog_description}}</textarea>
        </div>

        <h5 class="mt-4 mb-3">Social Links</h5>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Instagram URL</label>
            <input type="text" class="form-control" name="instagram_link" value="{{$pageSettings->instagram_link}}" placeholder="Enter Instagram URL">
          </div>
          <div class="form-group col-md-6">
            <label>Facebook URL</label>
            <input type="text" class="form-control" name="facebook_link" value="{{$pageSettings->facebook_link}}" placeholder="Enter Facebook URL">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>LinkedIn URL</label>
            <input type="text" class="form-control" name="linkedin_link" value="{{$pageSettings->linkedin_link}}" placeholder="Enter LinkedIn URL">
          </div>
          <div class="form-group col-md-6">
            <label>X / Twitter URL</label>
            <input type="text" class="form-control" name="x_link" value="{{$pageSettings->x_link}}" placeholder="Enter X / Twitter URL">
          </div>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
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