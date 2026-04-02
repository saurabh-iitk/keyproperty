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
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" target="_blank"> <i class="fa fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="{{ route('promo-codes.index') }}">Promo Codes</a></li>
                        <li class="breadcrumb-item active">Edit Promo Code</li>
                    </ol>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <h1 class="float-sm-right m-0">Edit Promo Code</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Edit Promo Code</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <!-- Form for editing promo code -->
                            <form method="POST" action="{{ route('promo-codes.update', $promoCode->id) }}">
                                @csrf
                                @method('PUT')
                                <!-- Promo code input -->
                                <div class="form-group">
                                    <label for="code">Promo Code</label>
                                    <input type="text" class="form-control" id="code" name="code" value="{{ $promoCode->code }}" required>
                                </div>
                                <!-- Type input -->
                                <div class="form-group">
                                    <label for="type">Type</label>
                                    <select class="form-control" id="type" name="type" required>
                                        <option value="flat" {{ $promoCode->type === 'flat' ? 'selected' : '' }}>Flat</option>
                                        <option value="percentage" {{ $promoCode->type === 'percentage' ? 'selected' : '' }}>Percentage</option>
                                    </select>
                                </div>
                                <!-- Amount input -->
                                <div class="form-group">
                                    <label for="amount">Amount</label>
                                    <input type="number" class="form-control" id="amount" name="amount" value="{{ $promoCode->amount }}" required>
                                </div>
                                <!-- Max uses input -->
                                <div class="form-group">
                                    <label for="max_uses">Max Uses</label>
                                    <input type="number" class="form-control" id="max_uses" name="max_uses" value="{{ $promoCode->max_uses }}" >
                                </div>
                                <!-- Expiry date input -->
                                <div class="form-group">
                                    <label for="expiry_date">Expiry Date</label>
                                    <input type="date" class="form-control" id="expiry_date" name="expiry_date" value="{{ $promoCode->expiry_date }}" >
                                </div>
                                <!-- Submit button -->
                                <button type="submit" class="btn btn-primary">Update Promo Code</button>
                            </form>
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
