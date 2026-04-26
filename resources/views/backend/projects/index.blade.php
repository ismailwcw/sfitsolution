@extends('backend.tamplate.tamplate')

@section('backend_contant')
    
    <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Project List</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active" aria-current="page">Projects</li>
            </ol>
          </div>


{{-- start from here without fluid container --}}

        <!-- Simple Tables -->
              <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">All Projects</h6>
                  <a href="{{ route('project.create') }}" class="btn btn-sm btn-primary">+ Add Project</a>
                </div>
                <div class="table-responsive">
                  <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
                        <th>Sl no</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Client</th>
                        <th>Thumbnail</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($projects as $key => $project)
                      <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $project->title }}</td>
                        <td>{{ $project->category ?? 'N/A' }}</td>
                        <td>{{ $project->client_name ?? 'N/A' }}</td>
                        <td>
                          @if($project->thumbnail)
                            <img src="{{ asset('uploads/projects/' . $project->thumbnail) }}" width="60" height="40" style="object-fit: cover;">
                          @else
                            <span class="badge badge-secondary">No Image</span>
                          @endif
                        </td>
                        <td>
                          @if($project->status === 'active')
                            <span class="badge badge-success">Active</span>
                          @else
                            <span class="badge badge-danger">Inactive</span>
                          @endif
                        </td>
                        <td>{{ $project->display_order ?? '-' }}</td>
                        <td>
                          <a href="{{ route('project.edit', $project->id) }}" class="btn btn-sm btn-info">Edit</a>
                          <a href="{{ route('project.delete', $project->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Delete project?')">Delete</a>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="8" class="text-center py-4"><em>No projects yet. <a href="{{ route('project.create') }}">Create one</a></em></td>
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