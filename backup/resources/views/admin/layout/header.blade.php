<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta name="csrf-token" content="{{ csrf_token() }}" />

  <meta http-equiv="cache-control" content="private, max-age=0, no-cache">

  <meta http-equiv="pragma" content="no-cache">

  <meta http-equiv="expires" content="0">

  <title>{{$title}} </title>



  <!-- Google Font: Source Sans Pro -->

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome Icons -->

  <link rel="stylesheet" href="{{url('/')}}/assets/plugins/fontawesome-free/css/all.min.css">

  <!-- overlayScrollbars -->

  <link rel="stylesheet" href="{{url('/')}}/assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

  <!-- Theme style -->

  <link rel="stylesheet" href="{{url('/')}}/assets/dist/css/app.css">

  <link rel="stylesheet" href="{{url('/')}}/assets/dist/css/adminlte.min.css">

  <link rel="stylesheet" href="{{url('/')}}/assets/style.css">

    <!-- summernote -->

  <link rel="stylesheet" href="{{url('/')}}/assets/plugins/summernote/summernote-bs4.min.css">

  <!-- DataTables -->

  <link rel="stylesheet" href="{{url('/')}}/assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

  <link rel="stylesheet" href="{{url('/')}}/assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

  <link rel="stylesheet" href="{{url('/')}}/assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <!-- SweetAlert2 -->

  <link rel="stylesheet" href="{{url('/')}}/assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">

  <!-- Toastr -->

  <link rel="stylesheet" href="{{url('/')}}/assets/plugins/toastr/toastr.min.css">

  <!-- jQuery -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- jQuery -->

<script src="{{url('/')}}/assets/plugins/jquery/jquery.min.js"></script>

<style>
  .center{
    display: block;
    margin-left: 45%;
    margin-top: 14%;
    width: 50%;
}
 #map {
  height: 350px;
  width: 470px;
  background-color: grey;
}
</style>

<script>
$(document).ready(function (e) {
$.ajaxSetup({
headers: {
'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
}
});
});
</script>
</head>