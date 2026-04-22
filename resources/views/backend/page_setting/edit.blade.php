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
      <h6 class="m-0 font-weight-bold text-primary">Form Basic</h6>
    </div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data" action="{{ route('pageSetting.update', $pageSettings->id) }}" autocomplete="off">
        @csrf
        <div class="form-group">
          <label for="exampleInputPassword1">Titile</label>
          <input type="text" class="form-control" name="title" value="{{$pageSettings->title}}" placeholder="Enter Title">
        </div>
        <div class="form-group row">
          <div class="form-group col-6">

            <label for="exampleInputNumber1">Phone number</label>
            <input type="text" class="form-control" name="phone_number" value="{{$pageSettings->phone_number}}"
              placeholder="Enter Phone number">
            <small id="numberHelp" class="form-text text-muted">This number will use in every where in this website.</small>
          </div>
          <div class="form-group col-6">

            <label for="exampleInputEmail1">Email address</label>
            <input type="email" class="form-control" name="email" value="{{$pageSettings->email}}"
              placeholder="Enter email">
            <small id="emailHelp" class="form-text text-muted">We'll never share your
              email with anyone else.</small>
          </div>

        </div>
        <div class="form-group row">
          <div class="custom-file  col-6">
            <input type="file" class="custom-file-input" id="logo_file" name="logo_file" value="{{$pageSettings->logo_file}}">
            <label class="custom-file-label" for="logo_file" >Choose file</label>
            <small id="numberHelp" class="form-text text-muted">Choose a Logo file in .png .jpg .jpeg .svg image files only.</small>
          </div>
          <div class="custom-file  col-6">
            <input type="file" class="custom-file-input" id="favicon_file" name="favicon_file" value="{{$pageSettings->favicon_file}}">
            <label class="custom-file-label" for="favicon_file">Choose file</label>
            <small id="numberHelp" class="form-text text-muted">Choose a favicon in .png or .svg image files only</small>
          </div>
        </div>

        
        <div class="form-group row">
          <div class="form-group col-6">

            <label for="exampleInputNumber1">Phone Instagram link</label>
            <input type="text" class="form-control" name="instagram_link" value="{{$pageSettings->instagram_link}}"
              placeholder="Enter Phone Instagram link">
            <small id="numberHelp" class="form-text text-muted">This Instagram link will use in every where in this website.</small>
          </div>
          <div class="form-group col-6">

            <label for="exampleInputNumber1">Phone Facebook link</label>
            <input type="text" class="form-control" name="facebook_link" value="{{$pageSettings->facebook_link}}"
              placeholder="Enter Phone Facebook link">
            <small id="numberHelp" class="form-text text-muted">This Facebook link will use in every where in this website.</small>
          </div>
          

        </div>
        <div class="form-group row">
          <div class="form-group col-6">

            <label for="exampleInputNumber1">Phone Linkedin link</label>
            <input type="text" class="form-control" name="linkedin_link" value="{{$pageSettings->linkedin_link}}"
              placeholder="Enter Phone Linkedin link">
            <small id="numberHelp" class="form-text text-muted">This Linkedin link will use in every where in this website.</small>
          </div>
          <div class="form-group col-6">

            <label for="exampleInputNumber1">Phone X(twitter) link</label>
            <input type="text" class="form-control" name="x_link" value="{{$pageSettings->x_link}}"
              placeholder="Enter X(twitter) link">
            <small id="numberHelp" class="form-text text-muted">This X(twitter) link will use in every where in this website.</small>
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