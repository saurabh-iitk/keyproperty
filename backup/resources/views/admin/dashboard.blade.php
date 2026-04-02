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
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
          
          
          
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Dashboard</h1>
            
           
              
              
              
              



              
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
              
              <!-- /.card-header -->
              <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-lg-12">
                            
                             @if($user->role_id==1)
                              <h1>Total Property:  {{$property_count}}</h1> &nbsp;&nbsp;
                              <h1>Image Downloaded :  {{$image_downloaded}}</h1>&nbsp;&nbsp;
                              <h1>Image Pending :  {{$image_pending}}</h1>
                         <table class="table table-hover table-bordered" id="userTable">
                            <thead>
                                <tr>
                                    <th>District</th>
                                    <th>Property Count</th>
                                </tr>
                            </thead>
                            <tbody>
                              <?php 

                              $total=0;
                              ?>
                                @foreach($property_summary as $property)
                                    @if($property->property_count>0)
                                    <tr>
                                        <td>{{Helper::fetchCityName($property->city_id)}}</td>
                                        <td><?php 
                                        $total=$total+$property->property_count; 
                                        echo $property->property_count;
                                      ?></td>
                                    </tr>
                                    @endif
                                @endforeach

                                  <tr>
                                        <td>Total</td>
                                        <td>{{$total}}</td>
                                    </tr>
                            </tbody>
                        </table>
                        
                         @endif
                        </div>
                    </div>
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