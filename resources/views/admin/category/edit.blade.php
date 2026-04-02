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
              <li class="breadcrumb-item active"><a href="{{route('category.index')}}">Category List</a></li>
              <li class="breadcrumb-item active">Update Category</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Update Category</h1>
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
                <h3 class="card-title">Category Information</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" action="{{route('category.update',$attr_data->id)}}" enctype="multipart/form-data">
                  @method('PUT')
                    {{ csrf_field()}}
                    <div class="row">
                        <div class="col-md-4 col-sm-4 col-lg-4">
                        
                          <div class="form-group">
                            <label>category Name</label>
                            <div class="form-controls">
                                <input type="text" name="name" id="name" class="form-control" value="{{$attr_data->name}}" required />
                            </div>
                          </div> 
                          
                            <div class="form-group">
                                <label>Property Type</label>
                                <div class="form-controls">
                                    <select  class="form-control" name="property_type" id="property_type" required>
                                        <option value="">Choose Property Type</option>
                                        <option value="RESIDENTIAL" @if($attr_data->property_type=='RESIDENTIAL'){{'selected'}} @endif >Residential</option>
                                        <option value="COMMERCIAL"  @if($attr_data->property_type=='COMMERCIAL'){{'selected'}} @endif >Commercial</option>
                                    </select>
                                </div>
                            </div> 
                            
                           <div class="form-group">
                            <label>Upload Icon</label>
                            <div class="form-controls">
                                <input type="file" name="icon" id="icon" class="form-control"  />
                                <hr>
                                <span>
                                  <img src="{{url('/')}}/uploads/icon/{{ !empty($attr_data->icon)?$attr_data->icon:'no-image.png' }}" style="width:20%;">
                                </span>
                            </div>
                          </div>                 
                          <div class="card-footer">
                            <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Update Category">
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