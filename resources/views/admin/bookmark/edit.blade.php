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
              <li class="breadcrumb-item active"><a href="{{route('bookmark-link.index')}}">Bookmark Link</a></li>
              <li class="breadcrumb-item active">Update Bookmark Link</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Update Bookmark Link</h1>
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
                <form method="post" action="{{route('bookmark-link.update',$bookmark->id)}}" enctype="multipart/form-data">
                  @method('PUT')
                    {{ csrf_field()}}
                    <div class="row">
                        <div class="col-md-4 col-sm-4 col-lg-4">
                        
                        <div class="form-group">
                            <label>Name</label>
                            <div class="form-controls">
                                <input type="text" name="name" id="name" class="form-control" value="{{$bookmark->name}}" required />
                            </div>
                          </div> 

                          <div class="form-group">
                            <label>Link </label>
                            <div class="form-controls">
                                <input type="text" name="link" id="link" class="form-control" value="{{$bookmark->link}}" required />
                            </div>
                          </div> 

                          <div class="form-group">
                            <label>City</label>
                            <div class="form-controls">
                                <input type="text" name="city_id" id="city_id" class="form-control" value="{{$bookmark->city_id}}" required />
                            </div>
                          </div> 
                          @php
                            $bookmark_category_id =  $bookmark->bookmark_category_id;
                          @endphp

                          <div class="form-group">
                                <label>Category</label>
                                <div class="form-controls">
                                    <select  class="form-control" name="bookmark_category_id" id="bookmark_category_id" required>
                                        <option value="">Choose Category</option>
                                        @foreach($bookmark_category as $single)
                                        <option value="{{$single->id}}"  @if($single->id==$bookmark_category_id){{'selected'}}@endif>{{$single->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> 
                            
                                          
                          <div class="card-footer">
                            <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Update Bookmark">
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