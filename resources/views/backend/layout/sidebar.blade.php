<!-- Sidebar -->
    <ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon">
          
          <img src="{{ asset('backend/assets/img/logo/logo2.png') }}">
        </div>
        <div class="sidebar-brand-text mx-3">RuangAdmin</div>
      </a>
      <hr class="sidebar-divider my-0">
      <li class="nav-item active">
        <a class="nav-link" href="{{ route('dashboard') }}">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span></a>
      </li>
      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        Features
      </div>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePageSetting"
          aria-expanded="true" aria-controls="collapsePageSetting">
          <i class="fa-solid fa-briefcase"></i>
          <span>PageSettings</span>
        </a>
        <div id="collapsePageSetting" class="collapse" aria-labelledby="headingService" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Manage Page Settings</h6>
            <a class="collapse-item" href="{{ route('pageSetting.create') }}">Add Page Setting</a> 
            <a class="collapse-item" href="{{ route('pageSetting.list') }}">Page Setting List</a>
          </div>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMember"
          aria-expanded="true" aria-controls="collapseMember">
          <i class="fa-solid fa-briefcase"></i>
          <span>Members</span>
        </a>
        <div id="collapseMember" class="collapse" aria-labelledby="headingService" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Manage Members</h6>
            <a class="collapse-item" href="{{ route('member.list') }}">Member List</a>
            <a class="collapse-item" href="{{ route('member.create') }}">Member Create</a>
          </div>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseService"
          aria-expanded="true" aria-controls="collapseService">
          <i class="fa-solid fa-briefcase"></i>
          <span>Services</span>
        </a>
        <div id="collapseService" class="collapse" aria-labelledby="headingService" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Manage Services</h6>
            <a class="collapse-item" href="{{ route('service.list') }}">Service List</a>
            <a class="collapse-item" href="{{ route('service.create') }}">Service Create</a>
          </div>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProject"
          aria-expanded="true" aria-controls="collapseProject">
          <i class="fa-solid fa-clipboard-list"></i>
          <span>projects</span>
        </a>
        <div id="collapseProject" class="collapse" aria-labelledby="headingProject" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Manage projects</h6>
            <a class="collapse-item" href="{{ route('project.create') }}">Add project</a>
            <a class="collapse-item" href="{{ route('project.list') }}">project List</a> 
          </div>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBlog"
          aria-expanded="true" aria-controls="collapseBlog">
          <i class="fa-brands fa-leanpub"></i>
          <span>Blogs</span>
        </a>
        <div id="collapseBlog" class="collapse" aria-labelledby="headingBlog" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Manage Blogs</h6>
            {{-- <a class="collapse-item" href="{{ route('create-blog') }}">Create Blog</a>
            <a class="collapse-item" href="{{ route('blog-list') }}">Blog List</a> --}}
          </div>
        </div>
      </li>
      
      <hr class="sidebar-divider">
      <div class="version" id="version-ruangadmin"></div>
    </ul>
    <!-- Sidebar -->