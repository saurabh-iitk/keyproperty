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
              <li class="breadcrumb-item active">City View</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">City View</h1>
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
                @if (in_array('city_store', Session::get('permissions')->toArray()))
                  <a href="{{route('city.create')}}">
                  <button class="btn btn-block btn-default btn-sm float-sm-right col-sm-1"><i class="fa fa-plus"></i> Add City</button>
                  </a> 
                @endif
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" action="{{route('city.store')}}" enctype="multipart/form-data">
                    {{ csrf_field()}}
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-lg-12">    
                          <table id="example1" class="table table-bordered table-striped">
                              <thead class="thead-dark">
                                <tr>
                                  <th class="col-md-1">#</th>
                                  <th class="col-md-4">State</th>
                                  <th class="col-md-4">Name</th>
                                  <th class="col-md-2">Icon</th>
                                  <th class="col-md-2">Top Cities</th>
                                  <th class="col-md-2">Status</th>
                                  <th class="col-md-1">Action</th>
                                </tr>
                              </thead>
                              <tbody>
                              @php
                              $i=1;
                              foreach ($city_data as $key => $city) {
                              @endphp
                                <tr id="msg{{$i}}" style="{{($city->status==0)?'background:#fe7a7a':''}}">
                                  <td>{{ $i }}</td>
                                  <td>{{ $city->state }}</td>
                                  <td>{{ $city->districts }}</td>
                                  <td><img src="{{url('/')}}/uploads/icon/{{ !empty($city->icon)?$city->icon:'no-image.png' }}" style="width:70%" class="fa-xs, fa-sm, fa-lg" />
                                  </td>
                                  <td>
                                    <input type="checkbox" name="is_allowed" id="is_allowed" value="{{($city->is_allowed=='NOT_ALLOWED')?'NOT_ALLOWED':'ALLOWED'}}" {{($city->is_allowed=='NOT_ALLOWED')?'':'checked'}} onclick="changeStatus('{{$city->district_id}}','{{$i}}');">
                                  </td>
                                  <td id="ustatus{{$i}}">{{($city->status==0)?'Disabled':'Active'}}</td>
                                  <td>
                                    @if (in_array('city_update', Session::get('permissions')->toArray()))
                                    <a href="{{route('city.edit',$city->district_id)}}" title="Edit City"><i class="fa fa-edit"></i></a>
                                    @endif
                                    @if (in_array('city_status', Session::get('permissions')->toArray()))
                                    <a onclick="getMessage('{{$city->district_id}}','{{$i}}');" title="Active/Non Active"><span id="famsg{{$i}}"><i class="fa {{($city->status==0)?'fa-close':'fa-check'}}"></i></span></a>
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
           url:"{{route('city.status') }}",
           data:{
                  id:id,
                  "_token": "{{ csrf_token() }}",
                },
           success:function(res) {
            //console.log(res);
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
function changeStatus(id,val){
      $.ajax({
           type:'POST',
           url:"{{route('city.callow') }}",
           data:{
                  id:id,
                  "_token": "{{ csrf_token() }}",
                },
           success:function(res) {
            //console.log(res);
            if(res==1){

               $("#is_allowed").prop("checked", true);

            }else{

              $("#is_allowed").prop("checked", false);

            }
            
           }
        });
           
}
</script>
  <!-- /.content-wrapper -->
@include('admin.layout.footer')