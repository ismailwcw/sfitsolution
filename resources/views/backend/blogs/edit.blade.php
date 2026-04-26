@extends('backend.tamplate.tamplate')

@section('backend_contant')
    
    <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Blog Post</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('blog.list') }}">Blogs</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
          </div>


{{-- start from here without fluid container --}}

        <!-- Form Basic -->
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Edit Blog Post Form</h6>
                </div>
                <div class="card-body">
                  <form method="post" enctype="multipart/form-data" action="{{ route('blog.update', $pageSettings->id) }}" autocomplete="off">
                    @csrf
                    
                    <!-- Title -->
                    <div class="form-group">
                      <label for="title">Blog Title <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="title" name="title" placeholder="Enter Blog Title" value="{{ $pageSettings->title }}" required>
                    </div>

                    <!-- Short Description -->
                    <div class="form-group">
                      <label for="short_description">Short Description</label>
                      <textarea class="form-control" id="short_description" name="short_description" rows="3" placeholder="Enter Short Description">{{ $pageSettings->short_description }}</textarea>
                    </div>

                    <!-- Long Description -->
                    <div class="form-group">
                      <label for="long_description">Long Description</label>
                      <textarea class="form-control" id="long_description" name="long_description" rows="6" placeholder="Enter Long Description">{{ $pageSettings->long_description }}</textarea>
                    </div>

                    <!-- Row for Email and Category -->
                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" value="{{ $pageSettings->email }}">
                      </div>
                      <div class="form-group col-6">
                        <label for="category_id">Category</label>
                        <select class="form-control" id="category_id" name="category_id">
                          <option value="">Select Category</option>
                          @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $pageSettings->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>

                    <!-- Row for Image and Video -->
                    <div class="form-group row">
                      <div class="custom-file col-6">
                        <input type="file" class="custom-file-input" id="image" name="image" accept="image/*">
                        <label class="custom-file-label" for="image">Choose Blog Image</label>
                        <small class="form-text text-muted">Upload a featured image (.jpg, .png, .gif)</small>
                        @if($pageSettings->image)
                          <div class="mt-2">
                            <small>Current: <img src="{{ asset('uploads/blogs/' . $pageSettings->image) }}" width="80" alt="{{ $pageSettings->title }}"></small>
                          </div>
                        @endif
                      </div>
                      <div class="custom-file col-6">
                        <input type="file" class="custom-file-input" id="video" name="video" accept="video/*">
                        <label class="custom-file-label" for="video">Choose Blog Video</label>
                        <small class="form-text text-muted">Upload a video file (optional)</small>
                      </div>
                    </div>

                    <!-- Row for Publish Date and Status -->
                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="publish_date">Publish Date</label>
                        <input type="date" class="form-control" id="publish_date" name="publish_date" value="{{ $pageSettings->publish_date }}">
                      </div>
                      <div class="form-group col-6">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                          <option value="draft" {{ $pageSettings->status === 'draft' ? 'selected' : '' }}>Draft</option>
                          <option value="published" {{ $pageSettings->status === 'published' ? 'selected' : '' }}>Published</option>
                          <option value="archived" {{ $pageSettings->status === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                      </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('blog.list') }}" class="btn btn-secondary">Cancel</a>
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