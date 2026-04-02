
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
		          <li class="breadcrumb-item active">Registered User</li>
		        </ol>
		      </div><!-- /.col -->
		      <div class="col-sm-6">
		        <h1 class="float-sm-right m-0">Registered User</h1>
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
		        <h3 class="card-title">Users Information</h3>
		      </div>
		      <!-- /.card-header -->
		      <div class="card-body">
		      	<div class="row">
		      		<div class="col-lg-12 col-md-12 col-sm-12">
		      			 <table id="example1" class="table table-bordered table-striped table-responsive" style="display: inline-table">
		                      <thead class="thead-dark">
		                        <tr>
		                          <th class="col-md-1">#</th>
		                          <th class="col-md-2">Name</th>
		                          <th class="col-md-3">Plan</th>
		                          <th class="col-md-2">Email</th>
								  <th class="col-md-2">Mobile No.</th>
		                          <th class="col-md-2">Role</th>
		                          <th class="col-md-2">Date Time</th>
		                          <th class="col-md-1">Status</th>
		                          <th class="col-md-2">Action</th>
		                        </tr>
		                      </thead>
		                      <tbody>
		                      @php
		                      
		                      $i=1;
		                      foreach ($user_data as $key => $user) {
		                       
		                      @endphp
		                        <tr id="msg{{$i}}" style="{{($user->status==0)?'background:#fe7a7a':''}}">
		                          <td>{{ $i }}</td>
		                           <td>{{ $user->name }}</td>
		                          <td>{{ $user->pname }}</td>
		                          <td>{{ $user->email }}</td>
		                          <td>{{ $user->phone }}</td>
		                          <td>{{ $user->rname }}</td>
								  <td>{{ $user->created_at }}</td>
		                          <td id="ustatus{{$i}}">{{($user->status==0)?'Disabled':'Active'}}</td>
		                          <td>
		                            <a onclick="getBlockUser('{{$user->id}}','{{$i}}');" title="Active/Non Active"><span id="famsg{{$i}}"><i class="fa {{($user->status==0)?'fa-close':'fa-check'}}"></i></span></a>
		                          
									@if($login_user_data->role_id === 1)
										<form action="{{ route('user.destroy', $user->id) }}" method="post" onsubmit="return confirm('Are you sure you want to delete this user?')">
											@csrf
											@method('DELETE')
											<button type="submit" class="btn btn-danger btn-sm">
												<span><i class="fa fa-trash"></i></span>
											</button>
										</form>
									@endif

		                            @if($login_user_data->role_id === 1) 
		                            <a class="btn btn-primary btn-sm pt-1" href="{{ route('user.edit',$user->id) }}">Edit</a>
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
  </div>
  <!-- /.Wrapper -->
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

 function getBlockUser(id,val){
      $.ajax({
           type:'POST',
           url:'{{route("user.getBlockUser")}}',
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
@include('admin.layout.footer')