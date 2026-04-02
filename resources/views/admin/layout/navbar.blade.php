<style>
  .button_tag {
    display: block; 
  }

  .fa-icon {
    display: none; 
  }
  @media (max-width: 767px) {
    .button_tag {
      display: none;
    }

    .fa-icon {
      display: inline-block; 
    }
  }
</style>


<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-dark">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button" title="Short Navigation"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto" style="overflow:hidden">

      {{-- this code comment only for testing --}}


      {{-- @php 
      if(Auth::user()->id!=1){
        $pkg=Helper::getUserPackage(Auth::user()->id);
        $pname=$pkg->name;
      }else{
        $pname="";
      }
      @endphp --}}

      {{-- this code comment only for testing --}}
      
    <!-- Messages Dropdown Menu -->
    <li class="nav-item">
      <a class="nav-link button_tag" href="#" role="button" data-toggle="tooltip" data-placement="top" title="Free Listing Star Packege">
        <button class="btn btn-sm btn-success">{{$title}}</button>
      </a>
    </li>
    
    <li class="nav-item">
      <a class="nav-link fa-icon tooltip-text" href="#" role="button" data-toggle="tooltip" data-placement="top" title="Free Listing Star Packege">
          <i class="fa fa-edit" style="font-size:18px; color:green"></i>
      </a>
  </li>
    
    @if(Auth::user()->id!=1)
      <li class="nav-item">
        <a class="nav-link button_tag" href="{{route('plans')}}" role="button" data-toggle="tooltip" data-placement="top" title="Upgrade Plan">
          <button class="btn btn-sm btn-danger">Upgrade Plan</button>
        </a>
      </li>
    
      <li class="nav-item">
        <a class="nav-link fa-icon" href="{{route('plans')}}" role="button" data-toggle="tooltip" data-placement="top" title="Upgrade Plan">
          <i class="fa fa-refresh" style="font-size:18px; color:red"></i>
        </a>
      </li>
    @endif
    <li class="nav-item">

    <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Full Screen">

    <i class="fas fa-expand-arrows-alt"></i>

    </a>

    </li>

    <li class="nav-item">

    <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button" title="Account Settings">

    <i class="fas fa-cogs"></i>

    </a>

    </li>

    </ul>

  </nav>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
  <!-- /.navbar -->