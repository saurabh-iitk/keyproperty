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
              <li class="breadcrumb-item active">Bookmark Link View</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Bookmark Link View</h1>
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
                @if (in_array('category_store', Session::get('permissions')->toArray()))
                  <a href="{{route('bookmark-link.create')}}">
                  <button class="btn btn-block btn-default btn-sm float-sm-right col-sm-2"><i class="fa fa-plus"></i> Add Bookmark Link</button>
                  </a> 
                @endif
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" action="{{route('category.store')}}" enctype="multipart/form-data">
                    {{ csrf_field()}}
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-lg-12">    
                          <table id="example1" class="table table-bordered table-striped">
                              <thead class="thead-dark">
                                <tr>
                                  <th>#</th>
                                  <th>Name</th>
                                  <th>Link</th>
                                  <th>City</th>
                                  <th>Category</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                              @php
                              $i=1;
                              foreach ($bookmarks as $bookmark) {
                              @endphp
                                <tr id="msg{{$i}}">
                                  <td class="col-1">{{ $i }}</td>
                                  <td class="col-3">{{ $bookmark->name }}</td>
                                  <td class="col-3">{{ $bookmark->link }}</td>
                                  <td class="col-2">{{ $bookmark->districts }}, <Br>{{ $bookmark->state }}</td>
                                  <td class="col-2">{{ $bookmark->category_name }}</td>
                                  <td class="col-2">
                                    @if (in_array('bookmark_link_update', Session::get('permissions')->toArray()))
                                    <a href="{{route('bookmark-link.edit',$bookmark->id)}}" title="Edit Bookmark" class="m10"><i class="fa fa-2x fa-edit"></i></a>
                                    @endif
                                    @if (in_array('bookmark_link_delete', Session::get('permissions')->toArray()))
                                    <a href="{{route('bookmark-link.destroy',$bookmark->id)}}" title="Delete Bookmark" class="m10"><i class="fa fa-2x  fa-trash"></i> </a>
                                    @endif
                                  </td>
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
           url:"{{route('category.status') }}",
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