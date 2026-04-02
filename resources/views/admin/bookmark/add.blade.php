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
              <li class="breadcrumb-item active"><a href="{{route('bookmark-link.index')}}">All Bookmark Link</a></li>
              <li class="breadcrumb-item active">Add Bookmark Link</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Add Bookmark Link</h1>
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
                <h3 class="card-title">Bookmark Link Information</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" action="{{route('bookmark-link.store')}}" enctype="multipart/form-data">
                    {{ csrf_field()}}
                    <div class="row">
                        <div class="col-md-4 col-sm-4 col-lg-4">
                        
                        <div class="form-group">
                            <label>Name</label>
                            <div class="form-controls">
                                <input type="text" name="name" id="name" class="form-control" required />
                            </div>
                          </div> 

                          <div class="form-group">
                            <label>Link </label>
                            <div class="form-controls">
                                <input type="text" name="link" id="link" class="form-control" required />
                            </div>
                          </div> 

                          <div class="form-group">
                                <label>Category</label>
                                <div class="form-controls">
                                    <select  class="form-control" name="bookmark_category_id" id="bookmark_category_id" required>
                                        <option value="">Choose Category</option>
                                        @foreach($bookmark_category as $single)
                                        <option value="{{$single->id}}">{{$single->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                          </div>

                          <div class="form-group">
                            <label>State</label>
                                <select name="state_id" class="form-control" required="true" onchange="getCityData(this.value)">
                                    <option value="">-- Please Choose State --</option>
                                    @foreach($state_data as $state)
                                    <option value="{{$state->state_id}}">{{$state->state}}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group" id="city">
                            <label>City</label>
                                <select name="city_id" id="city_id"  class="form-control selectpicker w100 show-tick" required="true">
                                    <option value="">-- Please Choose City --</option>
                                </select>
                            </div>

                          <div class="card-footer">
                            <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Add Bookmark">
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

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
  <script>
    function getCityData(value) {
    $.ajax({
        type: 'post',
        url: '{{route('fetchCityData')}}',
        data: { state_id: value },
        cache: false,
        async: true,
        success: function (response) {
            $("#city_id").find('option').remove();
            $("#city_id").append('<option value="">-- Please Choose City --</option>');

            $(response).each(function (index, value) {
                $("#city_id").append('<option value="' + value.district_id + '">' + value.districts + '</option>');
            });
            $('#city_id').selectpicker('refresh');
        }
    });
  }
  </script>
@include('admin.layout.footer')