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
              <li class="breadcrumb-item active">Add Promo Code</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Add Promo Code</h1>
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
                <h3 class="card-title">Promo Code Information</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method="post" action="{{ route('promo-codes.store') }}">
                  @csrf
                  <div class="row">
                    <div class="col-md-4 col-sm-4 col-lg-4">
                      <div class="form-group">
                        <label>Promo Code</label>
                        <div class="form-controls">
                          <input type="text" name="code" id="code" class="form-control" placeholder="Enter Promo Code" required />
                        </div>
                      </div> 
                      <input type="hidden" name="promo_id" id="promo_id" value="PROMO-CODE HERE" />

                      <div class="form-group">
                        <label>Type</label>
                        <div class="form-controls">
                          <select name="type" id="type" class="form-control" required>
                            <option value="flat">Flat</option>
                            <option value="percentage">Percentage</option>
                          </select>
                        </div>
                      </div> 

                      <div class="form-group">
                        <label>Amount</label>
                        <div class="form-controls">
                          <input type="number" name="amount" id="amount" class="form-control" placeholder="Enter Amount" required />
                        </div>
                      </div> 

                      <div class="form-group">
                        <label>Max Uses</label>
                        <div class="form-controls">
                          <input type="number" name="max_uses" id="max_uses" class="form-control" placeholder="Enter Max Uses" />
                        </div>
                      </div> 

                      <div class="form-group">
                        <label>Expiry Date</label>
                        <div class="form-controls">
                          <input type="date" name="expiry_date" id="expiry_date" class="form-control" />
                        </div>
                      </div> 
                    </div>
                  </div>

                  <div class="card-footer">
                    <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Add Promo Code">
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
    $(document).ready(function() {
    // Add event listener for keydown event
    $('#code').on('keydown', function(event) {
        // Prevent typing of space
        if (event.key === ' ') {
            event.preventDefault();
        }

        // Prevent typing of symbols
        if (event.key.match(/[^a-zA-Z0-9]/)) {
            event.preventDefault();
        }
    });

    // Add event listener for input event
    $('#code').on('input', function(event) {
        // Convert the input value to uppercase
        $(this).val($(this).val().toUpperCase());
    });
});
</script>
@include('admin.layout.footer')
