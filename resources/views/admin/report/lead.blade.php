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
              <li class="breadcrumb-item active">Property Leads</li>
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
                <h3 class="card-title">Leads Information</h3>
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
                                  <th>Lead Name</th>
                                  <th>Email ID</th>
                                  <th>Mobile No</th>
                                  <th>Lead Type</th>
                                  <th>Lead Status</th>
                                  <th>Entrytime</th>
                                </tr>
                              </thead>
                              <tbody>
                              @php
                              $i=1;
                              foreach ($leads as $lead) {
                              @endphp
                              <tr id="msg{{$i}}">
                                  <td>{{ $i }}</td>
                                  <td>
                                      <a href="{{ route('propertyDetails', ['slug' => $lead->slug]) }}" target="_blank">{{$lead->title}}</a>
                                     
                                      <p style="font-size:12px">PID: {{ $lead->property_id }}</td></p>
                                  <td>{{ $lead->name }}</td>
                                  <td>{{ $lead->email }}</td>
                                  <td>{{ $lead->mobile }}</td>
                                  <td>{{ $lead->lead_type }}</td>
                                  <td id="ustatus{{$i}}" style="{{($lead->is_otp_verified==0)?'background:#fe7a7a':'background:#9aeb9a'}}">{{($lead->is_otp_verified==0)?'Not Verified':'Verified'}}</td>
                                  <td>{{ date('d-m-Y h:i:s A', strtotime($lead->created_at)) }}</td>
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