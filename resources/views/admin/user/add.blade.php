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
              <li class="breadcrumb-item active"><a href="{{route('user.index')}}">Users List</a></li>
              <li class="breadcrumb-item active">Add User</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Add User</h1>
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
                <h3 class="card-title">Add User Information</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                  <form method="post" action="{{route('user.store')}}">
                    {{ csrf_field()}}
                        <div class="row">
                            <div class="col-lg-6 col-xl-6">
                              
                              <div class="form-group">
                                  <div class="form-controls">
                                  <input type="text" class="form-control" id="name" name="name" placeholder="User Name" required>
                                  </div>
                              </div>
                              <div class="form-group">
                                  <div class="form-controls">
                                  <input type="number" class="form-control" id="phone" name="phone" placeholder="Mobile No." required>
                                  </div>
                              </div>
                              <div class="form-group">
                                  <div class="form-controls">
                                  <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                  </div>
                              </div>
                              <div class="form-group">
                                  <div class="form-controls">
                                  <input type="password" class="form-control" id="password" name="password" placeholder="password" required pattern=".{6,}" required title="Password length should be (minimum 6 chars)">
                                  </div>
                              </div>
                              <div class="form-group">
                                  <div class="form-controls">
                                  <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" min="6" required>
                                  </div>
                              </div>

                              <div class="form-group">
                                <select name="role_id" id="role_id" class="form-control" required>
                                <option value="">---Select User--</option>
                                @php
                                foreach($role_data as $key=>$role){
                                @endphp
                                <option data-tokens="{{$role->id}}" value="{{$role->id}}">{{$role->name}}</option>
                                @php
                                }
                                @endphp
                                </select>
                              </div>
                                    <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Add User">      
                                   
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