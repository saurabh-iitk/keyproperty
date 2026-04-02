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
              <li class="breadcrumb-item active"><a href="{{route('property.index')}}">Property List</a></li>
              <li class="breadcrumb-item active">Import/Export Property DB Data</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Import/Export DB Data</h1>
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
                <h3 class="card-title">Import/Export</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
               <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field()}}
                    <input type="file" name="file" class="form-control" required>
                    <br>
                    <button class="btn btn-success" name="import" value="gujrat_rera"> Import Gujrat RERA Property Data  </button>
                    <button class="btn btn-success" name="import" value="mp_rera"> Import MP RERA Property Data  </button>
                    <button class="btn btn-success" name="import" value="mh_rera"> Import MH RERA Property Data  </button>
                    <button class="btn btn-success" name="import" value="square"> Import SY Property Data  </button>
                    <a class="btn btn-warning" href="{{ route('export') }}"> Export Property Data </a>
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