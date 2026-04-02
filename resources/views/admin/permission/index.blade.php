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
               <li class="breadcrumb-item active"><a href="{{route('role.index')}}">Users Role</a></li>
              <li class="breadcrumb-item active">Permission View</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Permission View</h1>
         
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
                <h3 class="card-title">Permission Information</h3>
                    <a href="{{route('role.index')}}">
                        <button class="btn btn-block btn-default btn-sm float-sm-right col-sm-1"><i class="fa fa-arrow-left"></i> Back</button>
                   </a>
              </div>
              <!-- /.card-header -->
                <div class="card-body">
                    <form method="post" action="{{route('permission.update',$role->id)}}" enctype="multipart/form-data">
                        @method('PUT')
                        {{ csrf_field()}}
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" value="{{ $role->name }}" name="name" placeholder="Name" autofocus="true" readonly/>
                                </div>
                            </div>
                        </div>
                                <div class="row">
                                    @if($modulesWithPermissions)
                                        @foreach($modulesWithPermissions as $module)
                                            <div class="col-md-4">
                                                <strong>{{ $module->display_name }}</strong>
                                                <ul class="list-group mt-2">
                                                    @foreach($module->permissions as $permission)
                                                    <li class="list-group-item">
                                                        @if(in_array($module->id.'_'.$permission->id,$role->permissions))
                                                            <input type="checkbox" name="modules_permissions[]" value="{{$module->id}}_{{$permission->id}}" checked="true">
                                                            {{$permission->display_name}}
                                                        @else
                                                            <input type="checkbox" name="modules_permissions[]" value="{{$module->id}}_{{$permission->id}}">
                                                            {{$permission->display_name}}
                                                        @endif
                                                    </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="row">
                                            <div class="col-md-4">
                                                <h4 class="mb-4"><strong>No Records</strong></h4>
                                            </div>

                                        </div>
                                    @endif
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <div class="card-footer">
                                            <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Update Permission">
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

  </div>
  <!-- /.content-wrapper -->
@include('admin.layout.footer')