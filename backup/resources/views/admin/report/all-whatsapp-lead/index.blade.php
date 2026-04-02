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
              <li class="breadcrumb-item active">All WhatsappLead View</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">All WhatsappLead View</h1>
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
                <h3 class="card-title">All WhatsappLead Information</h3>
               
                  {{-- <a href="{{route('whatsappLead.create')}}">
                  <button class="btn btn-block btn-default btn-sm float-sm-right col-sm-2"><i class="fa fa-plus"></i> Add WhatsappLead</button>
                  </a>  --}}
      
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-lg-12">    
                          <table id="example1" class="table table-bordered table-striped">
                              <thead class="thead-dark">
                                <tr>
                                  <th>#</th>
                                  <th>Name</th>
                                  <th>WhatsApp Number</th>
                                  <th>Action Type</th>
                                  <th>For</th>
                                  <th>Type</th>
                                  <th>Property Status</th>
                                  <th>Budget</th>
                                  <th>Size</th>
                                  <th>City</th>
                                  <th>Locality</th>
                                  <th>whatsappLead Name</th>
                                  <th>Sq Ft Plot</th>
                                  <th>Sq Ft Construction</th>
                                  <th>Demand Price</th>
                                  <th>Status</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                              @php
                              $i=1;
                              foreach ($allwhatsappLeads as $whatsappLead) {
                              @endphp
                              <tr id="msg{{$i}}" style="{{($whatsappLead->status==0)?'background:#fe7a7a':''}}">
                                  <td>{{ $i }}</td>
                                  <td>{{ $whatsappLead->name }}</td>
                                  <td>{{ $whatsappLead->whatsapp_no }}</td>
                                  <td>{{ $whatsappLead->action_type }}</td>
                                  <td>{{ $whatsappLead->property_for }}</td>
                                  <td>{{ $whatsappLead->type }}</td>
                                  <td>{{ $whatsappLead->property_status }}</td>
                                  <td>{{ $whatsappLead->budget }}</td>
                                  <td>{{ $whatsappLead->size }}</td>
                                  <td>{{ $whatsappLead->city }}</td>
                                  <td>{{ $whatsappLead->locality }}</td>
                                  <td>{{ $whatsappLead->project_name }}</td>
                                  <td>{{ $whatsappLead->sq_ft_plot }}</td>
                                  <td>{{ $whatsappLead->sq_ft_construction }}</td>
                                  <td>{{ $whatsappLead->demand_price }}</td>
                                  <td id="ustatus{{$i}}">{{($whatsappLead->status==0)?'Disabled':'Active'}}</td>
                                  <td>
                                    @if (in_array('all_whatsappLead_status', Session::get('permissions')->toArray()))
                                    <a onclick="getMessage('{{$whatsappLead->id}}','{{$i}}');" title="Active/Non Active"><span id="famsg{{$i}}"><i class="fa {{($whatsappLead->status==0)?'fa-close':'fa-check'}}"></i></span></a>
                                    @endif
                                  </td>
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
    console.log(id,val);
        $.ajax({
             type:'POST',
             url:"{{ route('all-whatsapp-lead.status') }}",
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