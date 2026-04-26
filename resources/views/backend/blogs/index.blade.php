@extends('backend.tamplate.tamplate')

@section('backend_contant')
    
    <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Blog Posts</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active" aria-current="page">Blog Posts</li>
            </ol>
          </div>


{{-- start from here without fluid container --}}

        <!-- Simple Tables -->
              <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-3 font-weight-bold text-primary">All Blog Posts</h6>
                  <a href="{{ route('blog.create') }}" class="btn btn-sm btn-primary">+ Create Blog</a>
                </div>
                <div class="table-responsive">
                  <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
                        <th>Sl no</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Author</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($blogs as $key => $blog)
                      <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><strong>{{ $blog->title }}</strong></td>
                        <td>{{ $blog->category ? $blog->category->name : 'N/A' }}</td>
                        <td>
                          @if($blog->image)
                            <img src="{{ asset('uploads/blogs/' . $blog->image) }}" width="50" height="35" style="object-fit: cover;">
                          @else
                            <span class="badge badge-secondary">No Image</span>
                          @endif
                        </td>
                        <td>{{ $blog->formatted_publish_date ?? ($blog->publish_date ? date('M d, Y', strtotime($blog->publish_date)) : 'Not set') }}</td>
                        <td>
                          @if($blog->status === 'published')
                            <span class="badge badge-success">Published</span>
                          @elseif($blog->status === 'draft')
                            <span class="badge badge-warning">Draft</span>
                          @else
                            <span class="badge badge-danger">{{ $blog->status }}</span>
                          @endif
                        </td>
                        <td>{{ $blog->user ? $blog->user->name : ($blog->create_by ?? 'System') }}</td>
                        <td>
                          <a href="{{ route('blog.edit', $blog->id) }}" class="btn btn-sm btn-info">Edit</a>
                          <a href="{{ route('blog.delete', $blog->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="8" class="text-center py-4"><em>No blogs. <a href="{{ route('blog.create') }}">Create one</a></em></td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
                <div class="card-footer"></div>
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