@include('admin.layout.header')
@include('admin.layout.navbar')
@include('admin.layout.mainsidebar')
  <!-- Content Wrapper. Contains page content -->
  <style>
    .ul_list{
      list-style-type: none;
      overflow:hidden;
      overflow-y:scroll;
      height: 200px;
    }
    .user_brd{
    border: solid 1px #e6e3e3;
    border-radius: 3%;
    padding: 4px;
    cursor: pointer;
    width: 98%;
    word-wrap: break-word;
    line-height: 2em;
    font-size: 14px;
    font-weight: bold;
    color: #111212;
    display: inline-block;
    background: #fdf8f1;
    list-style-type: none !important;
}
li .user_brd:hover{
  background: #fbfbfa;
}
  </style>
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-left">
             <li class="breadcrumb-item"><a href="{{route('home')}}" target="_blank"> <i class="fa fa-home"></i> Home</a></li>
              <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active"><a href="{{route('user.index')}}">User List</a></li>
              <li class="breadcrumb-item active">Upgrade Plan</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Upgrade Plan</h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Package Information</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" action="{{route('plan.store')}}" enctype="multipart/form-data">
                    {{ csrf_field()}}
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-lg-6">

                          
                            <div class="input-group"  style="width:98%;">
                                <div class="input-group-prepend">
                                  <div class="input-group-text"><i class="fa fa-user"></i></div>
                                </div>
                                <input type="text" class="form-control" id="user_search" name="user_search" data-url="{{route('getUser')}}" placeholder="Search User" style="font-size:14px;" required autocomplete="off" />   
                            </div> 
                            <span id="userSearch"></span>                             
                          <div class="card-footer">
                            <input type="hidden" name="user_search_id" id="user_search_id" />
                            <input type="hidden" name="pkg_id" id="pkg_id" value="{{$pid}}" />
                              <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Upgrade Plan">
                          </div>
                        </div>
                    </div>
                  
                </form>
              </div>   
              <!-- /.card-body -->
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /.content -->
    
    <!-- /.content -->
  </div>

@include('admin.layout.footer')