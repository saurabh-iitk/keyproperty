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
              <li class="breadcrumb-item active">Package View</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Package View</h1>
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
                <h3 class="card-title">Package Information</h3>
                  <a href="{{route('package.create')}}">
                  <button class="btn btn-block btn-default btn-sm float-sm-right col-sm-2"><i class="fa fa-plus"></i> Add package</button>
                  </a> 
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" action="" enctype="multipart/form-data">
                    {{ csrf_field()}}
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-lg-12">    
                          <table id="example1" class="table table-bordered table-striped">
                              <thead class="thead-dark">
                                <tr>
                                  <th class="col-md-1">#</th>
                                  <th class="col-md-1">Photo</th>
                                  <th class="col-md-2">Name</th>
                                  <th class="col-md-1">Mode</th>
                                  <th class="col-md-1">Posting</th>
                                  <th class="col-md-1">Using Staff</th>
                                  <th class="col-md-1">Amount</th>
                                  <th class="col-md-1">Status</th>
                                  <th class="col-md-3">Action</th>
                                </tr>
                              </thead>
                              <tbody>
                              @php
                              $i=1;
                              foreach ($pkg_data as $key => $pkg) {
                                if($pkg->is_paid==0){
                                  $type="FREE";
                                }else{
                                  $type="PAID";
                                }
                                if(!empty($pkg->pkg_image)){
                                  $image=Helper::fetch_photo($pkg->pkg_image);
                                }else{
                                  $image="no-image.png";
                                }
                                
                              @endphp
                                <tr id="msg{{$i}}" style="{{($pkg->status==0)?'background:#fe7a7a':''}}">
                                  <td>{{ $i }}</td>
                                  <td><img src="{{url('/')}}/uploads/media/{{ !empty($image)?$image:'no-image.png' }}" style="width:100%" class="fa-xs, fa-sm, fa-lg" /></td>
                                  <td>{{ $pkg->name }}</td>
                                  <td>{{ $type }}</td>
                                  <td>{{ $pkg->posting_count }}</td>
                                  <td>{{ $pkg->user_count }}</td>
                                  <td>{{ $pkg->amount }}</td>
                                  <td id="ustatus{{$i}}" class="col-2">{{($pkg->status==0)?'Disabled':'Active'}}</td>
                                  <td>
                                    
                                    <a href="{{route('package.edit',$pkg->id)}}" title="Edit package"><i class="fa fa-edit"></i></a>
                                    <a onclick="getMessage('{{$pkg->id}}','{{$i}}');" title="Active/Non Active"><span id="famsg{{$i}}"><i class="fa {{($pkg->status==0)?'fa-close':'fa-check'}}"></i></span></a>
                                    <a href="{{route('plan.edit',$pkg->id)}}" title="Upgrade Plan"><button type="button" class="btn btn-sm btn-success">Upgrade Plan</button></a>
                                    
                                   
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
           url:"{{route('package.status') }}",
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


</script>
  <!-- /.content-wrapper -->
@include('admin.layout.footer')