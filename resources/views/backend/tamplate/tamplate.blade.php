<!DOCTYPE html>
<html lang="en">

@include('backend.layout.head')

<body id="page-top">
  <div id="wrapper">

    <!-- Sidebar -->
    @include('backend.layout.sidebar')
    <!-- Sidebar -->

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <!-- TopBar -->
        @include('backend.layout.topbar')
        <!-- Topbar -->

        <!-- Container Fluid-->
          
          @yield('backend_contant')

        
        <!---Container Fluid-->
      </div>
      <!-- Footer -->
      @include('backend.layout.footer')
      <!-- Footer -->
    </div>
  </div>

@include('backend.layout.script')
</body>

</html>