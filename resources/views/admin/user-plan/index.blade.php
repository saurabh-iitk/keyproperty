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
                        <li class="breadcrumb-item active"><a href="{{route('user-plan.index')}}">User Plan</a></li>
                        <li class="breadcrumb-item active">View User Plan</li>
                    </ol>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <h1 class="float-sm-right m-0">View User Plan</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
   
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                User Plan Information
                            </h3>
                            <a href="{{route('user-plan.create')}}">
                                <button class="btn btn-block btn-default btn-sm float-sm-right col-sm-2"><i class="fa fa-plus"></i> Add </button>
                            </a> 
                        </div>
                        
                        <div class="card-body">
                            <table id="promoCodesTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>User Name</th>
                                        <th>Plan</th>
                                        <th>Start Date</th>
                                        <th>Expiry Date</th>
                                        <!-- @if (in_array('user_plan_edit', Session::get('permissions')->toArray()))
                                        <th>Edit</th>
                                        @endif -->
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($plan_data as $row)
                                        <tr>
                                            <td>{{ $row->uname }}</td>
                                            <td>{{ $row->pname }}</td>
                                            <td>{{ $row->start_date }}</td>
                                            <td>{{ $row->expiry_date }}</td>
                                            <!-- @if (in_array('user_plan_edit', Session::get('permissions')->toArray()))
                                            <td><a href="" >Edit </a></td>
                                            @endif -->
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
@include('admin.layout.footer')

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#promoCodesTable').DataTable();
    });
</script>
