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
              <li class="breadcrumb-item active">Role View</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Role View</h1>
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
                <h3 class="card-title">Role Information</h3>
                 @if (in_array('role_store', Session::get('permissions')->toArray()))
                <a href="{{route('role.create')}}">
                <button class="btn btn-block btn-default btn-sm float-sm-right col-sm-1"><i class="fa fa-plus"></i> Add Role</button>
               </a> 
               @endif
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" action="{{route('role.store')}}" enctype="multipart/form-data">
                    {{ csrf_field()}}
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-lg-12">    
                          <table id="example1" class="table table-bordered table-striped">
                              <thead class="thead-dark">
                                <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Action</th>
                              </tr>
                              </thead>
                              <tbody>
                              @php
                              $i=1;
                              foreach ($role_data as $key => $role) {
                              @endphp
                                <tr id="msg{{$i}}" style="{{($role->status==0)?'background:#fe7a7a':''}}">
                                  <td class="col-1">{{ $i }}</td>
                                  <td class="col-8">{{ $role->name }}</td>
                                  <td class="col-3">
                                    <a href="{{route('role.edit',$role->id)}}" title="Edit role"><i class="fa fa-edit"></i></a>
                                    <a onclick="getMessage('{{$role->id}}','{{$i}}');" title="Active/Non Active"><span id="famsg{{$i}}"><i class="fa {{($role->status==0)?'fa-close':'fa-check'}}"></i></span></a>
                                    <a href="{{route('permission.edit',$role->id)}}" title="Manage Permission"><input type="button" name="permissions" id="permissions" class="btn btn-outline-success btn-sm float-sm-right" value="Manage Permission"></a>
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
           url:'{{route("role.status")}}',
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