@extends('backend.tamplate.tamplate')

@section('backend_contant')
    
    <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Service list</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>


{{-- start from here without fluid container --}}

        <!-- Simple Tables -->
              @if(session('massage'))
                  <div class="alert alert-success" role="alert">
                    {{session('massage')}}</div>
                @endif
              <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-3 font-weight-bold text-primary">Simple Tables</h6>
                </div>
                <div class="table-responsive">
                  <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
                        <th>Sl no</th>
                        <th>Title</th>
                        <th>Email</th>
                        <th>Phone number</th>
                        <th>Logo</th>
                        <th>Favicon</th>
                        <th>Fb Link</th>
                        <th>Instagram Link</th>
                        <th>Linkedin Link</th>
                        <th>X(Twitter) Link</th>
                        <th>Action</th>

                      </tr>
                    </thead>
                    <tfoot class="thead-light">
                      <tr>
                        <th>Sl no</th>
                        <th>Title</th>
                        <th>Email</th>
                        <th>Phone number</th>
                        <th>Logo</th>
                        <th>Favicon </th>
                        <th>Fb Link</th>
                        <th>Instagram Link</th>
                        <th>Linkedin Link</th>
                        <th>X(Twitter) Link</th>
                        <th>Action</th>

                      </tr>
                    </tfoot>
                    <tbody>
                      @foreach($pageSettings as $key => $pageSetting)
                      <tr>
                        <td>{{$key+1}}</td>
                        <td>{{ $pageSetting->title}}</td>
                        <td>{{ $pageSetting->email}}</td>
                        <td>{{ $pageSetting->phone_number}}</td>
                        <td>
                            @if($pageSetting->favicon)
                                <img src="{{ asset('uploads/favicon/' . $pageSetting->favicon) }}" width="80">
                            @else
                                No Image
                            @endif
                        </td>                        
                        <td>
                            @if($pageSetting->logo)
                                <img src="{{ asset('uploads/logo/' . $pageSetting->logo) }}" width="80">
                            @else
                                No Image
                            @endif
                        </td>                        
                        <td>{{ $pageSetting->facebook_link}}</td>
                        <td>{{ $pageSetting->instagram_link}}</td>
                        <td>{{ $pageSetting->linkedin_link}}</td>
                        <td>{{ $pageSetting->x_link}}</td>
                        <td>
                          <a href="{{route('pageSetting.edit',$pageSetting->id)}}" class="btn btn-sm btn-info">edit</a>
                          <a href="{{route('pageSetting.delete',$pageSetting->id)}}" class="btn btn-sm btn-danger">delete</a>
                        </td>

                      </tr>
                        @endforeach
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