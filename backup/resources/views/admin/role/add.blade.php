@include('admin.layout.header')
@include('admin.layout.navbar')
@include('admin.layout.mainsidebar')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-left">
             <li class="breadcrumb-item"><a href="{{route('home')}}" target="_blank"> <i class="fa fa-home"></i> Home</a></li>
              <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active"><a href="{{route('role.index')}}">Role List</a></li>
              <li class="breadcrumb-item active">Add Role</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Add Role</h1>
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
                <h3 class="card-title">Role Information</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                 <form method="post" action="{{route('role.store')}}">
                    {{ csrf_field()}}
                  <div class="row">
                      <div class="col-md-6 col-sm-6 col-lg-6">
                          <div class="form-group">
                            <label>Role Name</label>
                            <div class="form-controls">
                                <input type="text" name="name" id="name" class="form-control" value="{{!empty($roles->name)?$roles->name:''}}" required />
                            </div>
                          </div>                       
                          <div class="card-footer">
                            <input type="hidden" name="id" id="id" value="{{!empty($roles->id)?$roles->id:''}}">
                            <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Add Role">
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