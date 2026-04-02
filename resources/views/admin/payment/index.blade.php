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
              <li class="breadcrumb-item active">Payment Transactions View</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Payment Transactions View</h1>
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
                <h3 class="card-title">transactions Information</h3>
               
                  {{-- <a href="{{route('transactions.create')}}">
                  <button class="btn btn-block btn-default btn-sm float-sm-right col-sm-2"><i class="fa fa-plus"></i> Add transactions</button>
                  </a>  --}}
      
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-lg-12">    
                          <table id="example1" class="table table-bordered table-striped">
                              <thead class="thead-dark">
                                <tr>
                                  <th>#</th>
                                  <th>User Id</th>
                                  <th>Name</th>
                                  <th>Email</th>
                                  <th>Mobile</th>
                                  <th>Amount</th>
                                  <th>Txnid</th>
                                  <th>Pg-txn</th>
                                  <th>Hash Code</th>
                                  <th>Status</th>
                                </tr>
                              </thead>
                              <tbody>
                              @php
                              $i=1;
                              foreach ($transactions as $transaction) {
                              @endphp

                                  <td>{{ $i }}</td>
                                  <td>{{ $transaction->user_id }}</td>
                                  <td>{{ $transaction->name }}</td>
                                  <td>{{ $transaction->email }}</td>
                                  <td>{{ $transaction->mobile }}</td>
                                  <td>{{ $transaction->amount }}</td>
                                  <td>{{ $transaction->txnid }}</td>
                                  <td>{{ $transaction->pg_txn }}</td>
                                  <td>{{ $transaction->hash }}</td>
                                  <td>{{ $transaction->status }}</td>
                                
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
//   
  </script>
  <!-- /.content-wrapper -->
@include('admin.layout.footer')