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
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" target="_blank"> <i
                                    class="fa fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="{{ route('user-plan.index') }}">Plan List</a></li>
                        <li class="breadcrumb-item active">Add Plan</li>
                    </ol>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <h1 class="float-sm-right m-0">Add Plan</h1>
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
                            <h3 class="card-title">Plan Information</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form method="post" action="{{ route('userplan.store') }}">
                                {{ csrf_field() }}
                                <div class="row">
                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group">
                                            <label><strong>Name</strong></label>
                                            <select name="user_id" id="userSelect" class="form-control" required="true">
                                                <option value="">-- Select User --</option>
                                                @foreach ($user_data as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                       

                                        <div class="form-group">
                                            <label><strong>Activated Plan</strong></label>
                                            <input id="activatedPlan" type="text" class="form-control" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group">
                                            <label><strong>Package</strong></label>
                                            <select name="pkg_id" id="packageSelect" class="form-control" required="true">
                                                <option value="">-- Select Package --</option>
                                                @foreach ($package_data as $pkg)
                                                    <option value="{{ $pkg->id }}">{{ $pkg->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label><strong>Start Date</strong></label>
                                            <div class="form-controls">
                                                <input type="date" name="start_date" class="form-control"
                                                    placeholder="Enter Date" required />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-footer">
                                        <input type="submit" name="submit" id="submit"
                                            class="btn btn-primary float-sm-right" value="Add Package">
                                    </div>

                                </div>

                            </form>
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
    </section>
  
</div>

{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
   $(document).ready(function() {
    $('#userSelect, #packageSelect').change(function() {
        var userId = $('#userSelect').val();
        var packageId = $('#packageSelect').val();

        $.ajax({
            url: '/getActivatedPlan',
            method: 'POST',
            data: {
                user_id: userId,
                pkg_id: packageId
            },
            success: function(response) {
                $('#activatedPlan').val(response.activatedPlan);
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    });
});
</script> --}}
@include('admin.layout.footer')
