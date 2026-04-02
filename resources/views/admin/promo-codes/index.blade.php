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
                        <li class="breadcrumb-item active"><a href="{{route('promo-codes.index')}}">Promo Codes</a></li>
                        <li class="breadcrumb-item active">View Promo Code</li>
                    </ol>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <h1 class="float-sm-right m-0">View Promo Code</h1>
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
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                Promo Code Information
                            </h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="promoCodesTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Promo Code</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Max Uses</th>
                                        <th>Expiry Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($promoCodes as $promoCode)
                                    <tr>
                                        <td>{{ $promoCode->code }}</td>
                                        <td>{{ $promoCode->type }}</td>
                                        <td>{{ $promoCode->amount }}</td>
                                        <td>{{ $promoCode->max_uses }}</td>
                                        <td>{{ $promoCode->expiry_date }}</td>
                                        <td>
                                            <a href="{{ route('promo-codes.edit', $promoCode->id) }}" class="btn btn-primary">Edit</a>
                                            <form action="{{ route('promo-codes.destroy', $promoCode->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this promo code?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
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
