@extends('backend.tamplate.tamplate')

@section('backend_contant')
    
    <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Project</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('project.list') }}">Projects</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
          </div>


{{-- start from here without fluid container --}}

        <!-- Form Basic -->
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Edit Project</h6>
                </div>
                <div class="card-body">
                  <form method="post" enctype="multipart/form-data" action="{{ route('project.update', $project->id) }}" autocomplete="off">
                    @csrf
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group">
                      <label for="title">Project Title</label>
                      <input type="text" class="form-control" id="title" name="title" placeholder="Enter project title" value="{{ $project->title }}" required>
                    </div>

                    <div class="form-group">
                      <label for="subtitle">Project Subtitle</label>
                      <input type="text" class="form-control" id="subtitle" name="subtitle" placeholder="Enter project subtitle" value="{{ $project->subtitle }}">
                    </div>

                    <div class="form-group">
                      <label for="slug">Project Slug</label>
                      <input type="text" class="form-control" id="slug" name="slug" placeholder="project-slug" value="{{ $project->slug }}">
                    </div>

                    <div class="form-group">
                      <label for="category">Category</label>
                      <select class="form-control" id="category" name="category">
                        <option value="">Select category</option>
                        <option value="web" {{ $project->category === 'web' ? 'selected' : '' }}>Web</option>
                        <option value="app" {{ $project->category === 'app' ? 'selected' : '' }}>App</option>
                        <option value="branding" {{ $project->category === 'branding' ? 'selected' : '' }}>Branding</option>
                      </select>
                    </div>

                    <div class="form-group">
                      <label for="short_description">Short Description</label>
                      <textarea class="form-control" id="short_description" name="short_description" rows="3" placeholder="Enter short description">{{ $project->short_description }}</textarea>
                    </div>

                    <div class="form-group">
                      <label for="long_description">Long Description</label>
                      <textarea class="form-control" id="long_description" name="long_description" rows="6" placeholder="Enter long description">{{ $project->long_description }}</textarea>
                    </div>

                    <div class="form-group row">
                      <div class="custom-file col-6">
                        <input type="file" class="custom-file-input" id="thumbnail" name="thumbnail" accept="image/*">
                        <label class="custom-file-label" for="thumbnail">Choose Cover Image</label>
                        @if($project->thumbnail)
                            <div class="mt-2"><small>Current: <img src="{{ asset('uploads/projects/' . $project->thumbnail) }}" width="80" style="object-fit: cover;"></small></div>
                        @endif
                      </div>
                      <div class="custom-file col-6">
                        <input type="file" class="custom-file-input" id="featured_image" name="featured_image" accept="image/*">
                        <label class="custom-file-label" for="featured_image">Choose Featured Image</label>
                        @if($project->featured_image)
                            <div class="mt-2"><small>Current: <img src="{{ asset('uploads/projects/' . $project->featured_image) }}" width="80" style="object-fit: cover;"></small></div>
                        @endif
                      </div>
                    </div>

                    <div class="form-group">
                      <label for="video_url">Video URL</label>
                      <input type="url" class="form-control" id="video_url" name="video_url" placeholder="https://example.com/video.mp4" value="{{ $project->video_url }}">
                    </div>

                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="client_name">Client Name</label>
                        <input type="text" class="form-control" id="client_name" name="client_name" placeholder="Enter client name" value="{{ $project->client_name }}">
                      </div>
                      <div class="form-group col-6">
                        <label for="project_url">Project URL</label>
                        <input type="url" class="form-control" id="project_url" name="project_url" placeholder="https://example.com" value="{{ $project->project_url }}">
                      </div>
                    </div>

                    <div class="form-group">
                      <label for="technologies">Technologies</label>
                      <textarea class="form-control" id="technologies" name="technologies" rows="2" placeholder="Enter technologies used">{{ $project->technologies }}</textarea>
                    </div>

                    <div class="form-group row">
                      <div class="form-group col-6">
                        <label for="display_order">Display Order</label>
                        <input type="number" class="form-control" id="display_order" name="display_order" placeholder="Enter display order" value="{{ $project->display_order }}">
                      </div>
                      <div class="form-group col-6">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                          <option value="active" {{ $project->status === 'active' ? 'selected' : '' }}>Active</option>
                          <option value="inactive" {{ $project->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                      </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('project.list') }}" class="btn btn-secondary">Cancel</a>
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