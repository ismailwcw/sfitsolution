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
                  <h6 class="m-0 font-weight-bold text-primary">Edit Service</h6>
                </div>
                <div class="card-body">
                  <form method="post" enctype="multipart/form-data" action="{{ route('service.update', $service->id) }}" autocomplete="off">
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
                      <label for="title">Service Title</label>
                      <input type="text" class="form-control" id="title" name="title" value="{{ $service->title }}" placeholder="Enter service title" required>
                    </div>

                    <div class="form-group">
                      <label for="category">Category</label>
                      <input type="text" class="form-control" id="category" name="category" value="{{ $service->category }}" placeholder="Enter service category">
                    </div>

                    <div class="form-group">
                      <label for="short_description">Short Description</label>
                      <textarea class="form-control" id="short_description" name="short_description" rows="3" placeholder="Enter a short description">{{ $service->short_description }}</textarea>
                    </div>

                    <div class="form-group">
                      <label for="long_description">Long Description</label>
                      <textarea class="form-control" id="long_description" name="long_description" rows="5" placeholder="Enter a long description">{{ $service->long_description }}</textarea>
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="icon">Icon</label>
                        <input type="text" class="form-control" id="icon" name="icon" value="{{ $service->icon }}" placeholder="Enter icon class or name">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="price">Price</label>
                        <input type="text" class="form-control" id="price" name="price" value="{{ $service->price }}" placeholder="Enter price">
                      </div>
                    </div>

                    <div class="form-group">
                      <label for="image">Service Image</label>
                      <input type="file" class="form-control" id="image" name="image" accept="image/*">
                      @if($service->image)
                        <small class="form-text text-muted">Current image: {{ $service->image }}</small>
                      @endif
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="display_order">Display Order</label>
                        <input type="number" class="form-control" id="display_order" name="display_order" value="{{ $service->display_order }}" placeholder="Enter display order">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                          <option value="active" {{ $service->status === 'active' ? 'selected' : '' }}>Active</option>
                          <option value="inactive" {{ $service->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                      </div>
                    </div>

                    <input type="hidden" name="updated_by" value="{{ auth()->user()->id ?? 1 }}">

                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('service.list') }}" class="btn btn-secondary">Cancel</a>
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