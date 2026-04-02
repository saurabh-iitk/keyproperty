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
              <li class="breadcrumb-item active"><a href="{{route('city.index')}}">City List</a></li>
              <li class="breadcrumb-item active">Add City</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Add City</h1>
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
                <h3 class="card-title">City Information</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" action="{{route('city.store')}}" enctype="multipart/form-data">
                    {{ csrf_field()}}
                    <div class="row">
                        <div class="col-md-4 col-sm-4 col-lg-4">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Chooose State </label>
                            <select name="state_id" id="state_id" class="form-control" required>
                            <option value="{{!empty($city->state_id)?$city->state_id:''}}">{{!empty($city->state_id)?$city->state:'--Select State--'}}</option>
                            @php
                              foreach($state_data as $state){
                              @endphp
                                <option value="{{$state->state_id}}">{{$state->state}}</option>
                              @php
                              }
                            @endphp
                            </select>
                          </div>
                          <div class="form-group">
                            <label>City Name</label>
                            <div class="form-controls">
                                <input type="text" name="districts" id="districts" class="form-control" value="{{!empty($city->districts)?$city->districts:''}}" required />
                            </div>
                          </div> 
                          <div class="form-group">
                            <label>Upload Icon</label>
                            <div class="form-controls">
                                <input type="file" name="icon" id="icon" class="form-control"  />
                                <hr>
                                <span>
                                  <img src="{{url('/')}}/uploads/icon/{{ !empty($city->icon)?$city->icon:'no-image.png' }}" style="width:20%;">
                                </span>
                            </div>
                          </div>                      
                          <div class="card-footer">
                            <input type="hidden" name="id" id="id" value="{{!empty($city->district_id)?$city->district_id:''}}">
                            <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Add City">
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