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
              <li class="breadcrumb-item active">{{$data->title}}</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">{{$data->title}}</h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card card-info">
              <div class="card-header">
                  <h1 class="card-title">Update {{$data->title}} Information</h1>
              </div>
              <form method="post" action="{{route('page.update',$data->id)}}" enctype="multipart/form-data">
              {{ csrf_field()}}
                @method('PUT')
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="panel">
                        <div class="panel-title"><strong>{{$data->title}} Content</strong></div>
                          <div class="panel-body">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" id="title" class="form-control" value="{{($data->title)?$data->title:''}}">
                            </div>
                            <div class="form-group">
                                <label class="control-label">Description</label>
                                <textarea class="form-controls" placeholder="About Company" name="description" id="description">{{($data->description)?$data->description:''}}</textarea>
                            </div>
                          </div>
                          <div class="panel">
                            <div class="card-footer">
                              <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Update Page">
                            </div>
                        </div>
                      </div>   
                    </div>
                    
                  </div>
                 
                </div>
              </form>
            </div>
        </div>    
    </section>
    <!-- /.content -->
    
    <!-- /.content -->
  </div>
  <script>
   $(document).ready(function() {
    $('#description').summernote({
         toolbar: [
        // [groupName, [list of button]]
            ['style', ['fontname','bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['paragraph']],
            ['height', ['height']],
            ['view', ['fullscreen', 'codeview', 'help']],
            ['height', ['height']],
            ['table']
        ]      
   });

    
  });
</script>
@include('admin.layout.footer')