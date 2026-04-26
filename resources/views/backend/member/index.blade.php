@extends('backend.tamplate.tamplate')

@section('backend_contant')
    
    <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Team Members</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active" aria-current="page">Members</li>
            </ol>
          </div>


{{-- start from here without fluid container --}}

        <!-- Simple Tables -->
              <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-3 font-weight-bold text-primary">All Team Members</h6>
                  <a href="{{ route('member.create') }}" class="btn btn-sm btn-primary">+ Create Member</a>
                </div>
                <div class="table-responsive">
                  <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
                        <th>Sl no</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Photo</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($members as $key => $member)
                      <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><strong>{{ $member->name }}</strong></td>
                        <td>{{ $member->designation ?? 'N/A' }}</td>
                        <td>
                          @if($member->photo)
                            <img src="{{ asset('uploads/members/' . $member->photo) }}" width="50" height="50" style="object-fit: cover; border-radius: 50%;">
                          @else
                            <span class="badge badge-secondary">No Photo</span>
                          @endif
                        </td>
                        <td>{{ $member->phone ?? 'N/A' }}</td>
                        <td>{{ $member->email ?? 'N/A' }}</td>
                        <td>
                          @if($member->status === 'active')
                            <span class="badge badge-success">Active</span>
                          @else
                            <span class="badge badge-danger">Inactive</span>
                          @endif
                        </td>
                        <td>
                          <a href="{{ route('member.show', $member->id) }}" class="btn btn-sm btn-primary">View</a>
                          <a href="{{ route('member.edit', $member->id) }}" class="btn btn-sm btn-info">Edit</a>
                          <a href="{{ route('member.delete', $member->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="8" class="text-center py-4"><em>No members. <a href="{{ route('member.create') }}">Create one</a></em></td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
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