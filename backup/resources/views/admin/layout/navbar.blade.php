<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">



  <!-- Preloader -->

  <!-- <div class="preloader flex-column justify-content-center align-items-center">

  <img class="animation__shake" src="{{url('/')}}/assets/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">

  </div> -->



  <!-- Navbar -->

  <nav class="main-header navbar navbar-expand navbar-dark">

    <!-- Left navbar links -->

    <ul class="navbar-nav">

      <li class="nav-item">

      <a class="nav-link" data-widget="pushmenu" href="#" role="button" title="Short Navigation"><i class="fas fa-bars"></i></a>

      </li>

    </ul>



    <!-- Right navbar links -->

    <ul class="navbar-nav ml-auto">
      @php 
      if(Auth::user()->id!=1){
        $pkg=Helper::getUserPackage(Auth::user()->id);
        $pname=$pkg->name;
      }else{
        $pname="Super Admin";
      }
      @endphp
    <!-- Messages Dropdown Menu -->
    <li class="nav-item">
      <a class="nav-link" href="#" role="button" title="Upgrade Paln">
      <button class="btn btn-sm btn-success">{{$pname}}</button>
      </a>
    </li>
    @if(Auth::user()->id!=1)
    <li class="nav-item">
      <a class="nav-link" href="{{route('plans')}}" role="button" title="Upgrade Paln">
      <button class="btn btn-sm btn-danger">Upgrade Plan</button>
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

  <!-- /.navbar -->