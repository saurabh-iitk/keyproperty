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
              <li class="breadcrumb-item active">Property View</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Property View</h1>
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
                <h3 class="card-title">Property Information</h3>
               
                  <a href="{{route('property.create')}}">
                  <button class="btn btn-block btn-default btn-sm float-sm-right col-sm-2"><i class="fa fa-plus"></i> Add Property</button>
                  </a> 
      
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-lg-12">    
                              @php
                              $i=1; 
                              @endphp
                            <table id="example1" class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>State</th>
                                        <th>City</th>
                                        <th>Posted On</th>
                                        <th>Status</th>
                                        @if (in_array('superadmin', Session::get('permissions')->toArray()))
                                            <th>Featured</th>
                                        @endif
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
              </div>   
            </div>
          </div>
        </div>
      </div>
    </section>
    
  </div>
  <script>

    $(document).ready(function() {
      $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });
        $('#example1').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("getProperties") }}',
            data: function(d) {
                d.per_page = d.length; 
                d.page = Math.ceil(d.start / d.length) + 1; 
                d.search = {
                    value: $('#example1_filter input').val()
                };
            }
        },
        columns: [
            { data: 'id' },
            { data: 'title' },
            { data: 'state' },
            { data: 'districts' },
            { data: 'name' },
            { 
                data: 'property_status',
                render: function(data, type, row) {
                    return data === 1 ? 'Active' : 'Inactive';
                }
            },
            @if (in_array('superadmin', Session::get('permissions')->toArray()))
            { 
                data: null,
                render: function(data, type, row) {
                  return '<input type="checkbox" class="feature-toggle" data-toggle="toggle" id="featured_'+row.property_id+'" onchange="featured_change('+row.property_id + ')" data-property-id="' + row.property_id + '"' + (row.is_featured ? ' checked' : '') + '>';
                }
            },
            @endif
            { 
                data: 'action',
                render: function(data, type, row) {
                    var editLink = '';
                 
                    @if (in_array('property_update', Session::get('permissions')->toArray()))
                        editLink = '<a href="{{ route("property.edit", ":id") }}" title="Edit property"><i class="fa fa-edit  fa-2x"></i></a>'.replace(':id', row.property_id);
                    @endif
                    return editLink;
                }
            },
        ],
        language: {
            loadingRecords: "Loading...",
            zeroRecords: "No matching records found"
        },
        createdRow: function(row, data, dataIndex) {
            if (data.property_status == 0) {
                $(row).addClass('bg-dark'); 
            }
        },
        drawCallback: function(settings) {
            $('.feature-toggle').bootstrapToggle({ on: 'YES', off: 'NO'});
        }
    });
    
    
        // $('#example1').DataTable({
        //     processing: true,
        //     serverSide: true,
        //     // ajax: {
        //     //     url: '{{ route("getProperties") }}',
        //     //     data: function(d) {
        //     //         d.per_page = d.length; 
        //     //         d.page = Math.ceil(d.start / d.length) + 1; 
        //     //         d.search = {
        //     //             value: $('#example1_filter input').val()
        //     //         };
        //     //     }
        //     // },
            
        //     // fixed sort list alert
        //         ajax: {
        //         url: '{{ route("getProperties") }}',
        //         data: function(d) {
        //             // Data configuration...
        //         },
        //         error: function(xhr, status, error) {
        //             console.error("Ajax error:", error); // Log the error to the console
        //             // You can also show an alert or handle the error in some other way
        //             // For example:
        //             // alert("Error fetching data. Please try again later.");
        //         }
        //     },
        //     // fixed sort list alert
        //     columns: [
        //         { data: 'id' },
        //         { data: 'title' },
        //         { data: 'state' },
        //         { data: 'districts' },
        //         { data: 'name' },
        //         { 
        //             data: 'property_status',
        //             render: function(data, type, row) {
        //                 return data === 1 ? 'Active' : 'Inactive';
        //             }
        //         },
        //         @if (in_array('superadmin', Session::get('permissions')->toArray()))
        //         { 
        //             data: null,
        //             render: function(data, type, row) {
        //               return '<input type="checkbox" class="feature-toggle" data-toggle="toggle" id="featured_'+row.property_id+'" onchange="featured_change('+row.property_id + ')" data-property-id="' + row.property_id + '"' + (row.is_featured ? ' checked' : '') + '>';
        //             }
        //         },
        //         @endif
        //         { 
        //             data: 'action',
        //             render: function(data, type, row) {
        //                 var editLink = '';
        //                 // Ensure that this condition is met correctly
        //                 @if (in_array('property_update', Session::get('permissions')->toArray()))
        //                     editLink = '<a href="{{ route("property.edit", ":id") }}" title="Edit property"><i class="fa fa-edit  fa-2x"></i></a>'.replace(':id', row.property_id);
        //                 @endif
        //                 return editLink;
        //             }
        //         },
        //     ],
        //     language: {
        //         loadingRecords: "Loading...",
        //         zeroRecords: "No matching records found"
        //     },
        //     // Optional: Define createdRow to apply custom formatting to rows
        //     createdRow: function(row, data, dataIndex) {
        //         if (data.property_status == 0) {
        //             $(row).addClass('bg-dark'); // Add red background color if status is 0
        //         }
        //     },
        //     // Call the toggle plugin initialization after the table has been drawn
        //     drawCallback: function(settings) {
        //         $('.feature-toggle').bootstrapToggle({ on: 'YES', off: 'NO'});
        //     }
        // });
        
    });
    
    function featured_change(id)
    {
      if ($('#featured_'+id).is(':checked'))
      {
        var is_featured = 1;
      }
      else
      {
        var is_featured = 0;
      }
    
      $.ajax({
        type:'POST',
        url:"{{route('property.featured') }}",
        data:
        {
          id:id,
          is_featured: is_featured,
          "_token": "{{ csrf_token() }}",
        },
        success:function(res)
        {
          
        }
      });
    }
    
    function getMessage(id)
    {
      $.ajax({
            type:'POST',
            url:"{{route('property.status') }}",
            data:{
                  id:id,
                  "_token": "{{ csrf_token() }}",
                },
            success:function(res) {
            res = res.trim();
            if(res==1)
            {
              $("#msg"+id).removeAttr('style');
              $('#famsg'+id).html('<span id="famsg{{$i}}"><i class="fa fa-check"></i></span');
              $('#ustatus'+id).text('Active');
            }else{
              $("#msg"+id).css('background','#fe7a7a');
              $('#famsg'+id).html('<span id="famsg{{$i}}"><i class="fa fa-close"></i></span');
              $('#ustatus'+id).text('Disabled');
            }
            
            }
        });
               
    }
    
    
    $('#example1').DataTable({
        "ajax": {
            "url": "your_ajax_url",
            "dataSrc": function (json) {
                // Your data processing logic here
                return json.data; // Assuming your data is nested under 'data' key
            },
            "error": function(jqXHR, textStatus, errorThrown) {
                // Suppress the warning message
                console.error('Ajax error occurred:', textStatus, errorThrown);
            }
        },
        // Other DataTables options...
    });
    </script>
  <!-- /.content-wrapper -->
@include('admin.layout.footer')