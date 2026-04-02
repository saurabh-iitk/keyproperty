@include('sweetalert::alert')

  <!-- Control Sidebar -->

  <aside class="control-sidebar control-sidebar-dark">

    <!-- Control sidebar content goes here -->

    <div class="p-3 control-sidebar-content">

     <h5><i class="fas fa-users mr-2"></i>{{$title}}</h5><hr class="mb-2"/>

       <div class="mb-4" style="left: inherit; right: 0px;">

          <div class="dropdown-divider"></div>

          <a href="{{route('user.editProfile')}}" class="dropdown-item">

            <i class="fas fa-edit mr-2"></i> Edit Profile

          </a>

          <a href="{{route('user.getpasswordPage')}}" class="dropdown-item">

            <i class="fas fa-user mr-2"></i> Change Password

      

          </a>

          <a href="{{route('user.logout')}}" class="dropdown-item">

            <i class="fas fa-lock mr-2"></i> Logout

          </a>

          <div class="dropdown-divider"></div>

    </div>

  </aside>

  <!-- /.control-sidebar -->

  <div id="cdn-browser-modal" class="modal fade" role="dialog">

  <div class="modal-dialog modal-xl modal-lg">

    <!-- Modal content-->

    <div class="modal-content">
        <div class="cdn-browser d-flex flex-column" id="cdn-browser">

          <div class="files-nav flex-shrink-0">

            <div class="d-flex justify-content-between">

              <div class="col-left d-flex align-items-center">

                <div class="filter-item">

                  <input type="text" placeholder="Search file name...." class="form-control">

                </div> 

                <div class="filter-item">

                  <button class="btn btn-default"><i class="fa fa-search"></i> Search</button>

                </div>

                <div class="filter-item">

                  <small><i id="countData"></i></small>

                </div>

              </div> 

              <div class="col-right">
                  <span id="mmsg"></span>
                  <i class="fa-spin fa fa-spinner icon-loading active" id="iconshow" style="display: none;"></i>

                   <button class="btn btn-success btn-pick-files" onchange="uploadFile('{{route('media.store')}}');">

                    <span><i class="fa fa-upload"></i> Upload</span>

                   <input multiple="multiple" type="file" name="files[]" id="files"></button>

              </div>

            </div>

          </div>
           <span id="imgloader" class="center"><img src="{{url('/')}}/html/imgloader.gif" /></span>
          <div class="files-list" id="showmedia"></div>
         
          <div class="browser-actions d-flex justify-content-between flex-shrink-0">

            <div class="col-left">

              <div class="control-remove">

                <button class="btn btn-danger" id="removeMedia" data-url="{{route('media.removeMedia')}}">Delete file</button>

              </div> 

              <div class="control-info">
                <div class="count-selected"></div>
              </div>

            </div>

            <div class="col-right">
              <input type="hidden" name="field_name" id="field_name">
              <input type="hidden" name="file_field" id="file_field">
              <input type="hidden" name="show_field" id="show_field">
              
              <button class="btn btn-primary" id="use_btn">Use file</button>

            </div>

          </div>

        </div>

    </div>



  </div>

</div>

  <!-- Main Footer -->

  <footer class="main-footer">

    <strong>Copyright &copy; 2024<a href="{{url('/')}}" target="_blank" class="heading_txt">Keyproperty.in</a>.</strong>

    All rights reserved.


  </footer>

</div>
@php
$settings=Helper::getMapKey();
@endphp

<!-- ./wrapper -->

<!-- jQuery UI 1.11.4 -->


<script src="{{url('/')}}/assets/plugins/jquery-ui/jquery-ui.min.js"></script>

<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->

<script>

  $.widget.bridge('uibutton', $.ui.button)

</script>

<script>
  $(document).ready(function () {
      $('#removeMedia').on('click', function () {
          $('.count-selected').html('File deleted successfully!');
      });
  });
</script>

<!-- Bootstrap 4 -->

<script src="{{url('/')}}/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- ChartJS -->

<script src="{{url('/')}}/assets/plugins/chart.js/Chart.min.js"></script>

<!-- Sparkline -->

<script src="{{url('/')}}/assets/plugins/sparklines/sparkline.js"></script>

<!-- jQuery Knob Chart -->

<script src="{{url('/')}}/assets/plugins/jquery-knob/jquery.knob.min.js"></script>

<!-- daterangepicker -->

<script src="{{url('/')}}/assets/plugins/moment/moment.min.js"></script>

<script src="{{url('/')}}/assets/plugins/daterangepicker/daterangepicker.js"></script>

<script src="{{url('/')}}/assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>

<!-- Summernote -->

<script src="{{url('/')}}/assets/plugins/summernote/summernote-bs4.min.js"></script>

<!-- overlayScrollbars -->

<script src="{{url('/')}}/assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<script src="{{url('/')}}/assets/dist/js/adminlte.js"></script>

<script src="{{url('/')}}/assets/dist/js/pages/dashboard.js"></script>

<script>

  $('body').removeClass('dark-mode')

</script>

<!-- DataTables  & Plugins -->

<script src="{{url('/')}}/assets/plugins/datatables/jquery.dataTables.min.js"></script>

<script src="{{url('/')}}/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script src="{{url('/')}}/assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>

<script src="{{url('/')}}/assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<script src="{{url('/')}}/assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>

<script src="{{url('/')}}/assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>

<script src="{{url('/')}}/assets/plugins/jszip/jszip.min.js"></script>

<script src="{{url('/')}}/assets/plugins/pdfmake/pdfmake.min.js"></script>

<script src="{{url('/')}}/assets/plugins/pdfmake/vfs_fonts.js"></script>

<script src="{{url('/')}}/assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>

<script src="{{url('/')}}/assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>

<script src="{{url('/')}}/assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="{{url('/')}}/assets/modalShow.js"></script>
<!-- Toastr -->
<script src="{{url('/')}}/assets/plugins/toastr/toastr.min.js"></script>

<script type="text/javascript" src="{{url('/')}}/assets/admin.js"></script>

<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{$settings->map_key}}&loading=async&callback=initMap&v=weekly&v=3.exp&libraries=places" defer></script>
</body>
</html>