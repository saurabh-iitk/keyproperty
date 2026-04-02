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
              <li class="breadcrumb-item active">Favourite Properties</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Property Leads</h1>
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
                <h3 class="card-title">Favourite Properties</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-lg-12">    
                          <table id="example1" class="table table-bordered table-striped">
                              <thead class="thead-dark">
                                <tr>
                                  <th>#</th>
                                  <th>Property</th>
                                  <th>Entrytime</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                              @php
                              $i=1;
                              foreach ($properties as $property) {
                              @endphp
                              <tr id="msg{{$i}}">
                                  <td>{{ $i }}</td>
                                  <td>
                                      <a href="{{ route('propertyDetails', ['slug' => $property->slug]) }}" target="_blank">{{$property->title}}</a>
                                      <p style="font-size:12px">PID: {{ $property->id }}</td></p>
                                  <td>{{ date('d-m-Y h:i:s A', strtotime($property->created_at)) }}</td>
                                  <td><a href="{{route('delete_favourite')}}?id={{Helper::simple_crypt($property->fav_id)}}" onclick="return confirm('Do you want to Remove?')"><i class="fa fa-trash fa-2x" style="color:red"></i></a></td>
                                </tr>
                              @php
                                $i++;
                                }
                              @endphp
                              </tbody> 
                          </table>                     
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
    
    <!-- /.content -->
  </div>
  <script>
    $(function () {
      $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["excel", "pdf","print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });
  
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  function getMessage(id,val){
        $.ajax({
             type:'POST',
             url:"{{route('whatsapp-lead.status') }}",
             data:{
                    id:id,
                    "_token": "{{ csrf_token() }}",
                  },
             success:function(res) {
              // console.log(res);
              if(res==1){
                $("#msg"+val).removeAttr('style');
                $('#famsg'+val).html('<span id="famsg{{$i}}"><i class="fa fa-check"></i></span');
                $('#ustatus'+val).text('Active');
              }else{
               $("#msg"+val).css('background','#fe7a7a');
               $('#famsg'+val).html('<span id="famsg{{$i}}"><i class="fa fa-close"></i></span');
               $('#ustatus'+val).text('Disabled');
              }
              
             }
          });
             
  }
  </script>
  <!-- /.content-wrapper -->
@include('admin.layout.footer')