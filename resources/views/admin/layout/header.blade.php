<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta name="csrf-token" content="{{ csrf_token() }}" />

  <meta http-equiv="cache-control" content="private, max-age=0, no-cache">

  <meta http-equiv="pragma" content="no-cache">

  <meta http-equiv="expires" content="0">

  <title>{{$title ?? ''}} </title>



  <!-- Google Font: Source Sans Pro -->

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:400,400i,600,700&display=fallback">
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

<!-- select 2 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<!-- select 2 -->
<script src="{{url('/')}}/assets/plugins/jquery/jquery.min.js"></script>
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">


<link rel="stylesheet" href="{{url('/html/css/flaticon.css')}}">

<style>
  .center{
    display: block;
    margin: 10%;
    padding: 0;
    align-self: center;
    min-height: 300px;
}
 #map {
  height: 350px;
  width: 470px;
  background-color: grey;
}
.loader {
  /* margin: auto;
  vertical-align: middle;
  width: 50px;
  aspect-ratio: 1;
  border-radius: 50%;
  background: radial-gradient(farthest-side,#03A9F4 94%,#0000) top/8px 8px no-repeat, conic-gradient(#0000 30%,#03A9F4);
  -webkit-mask: radial-gradient(farthest-side,#0000 calc(100% - 8px),#000 0);
  animation: l13 1s infinite linear;
  margin-top: 16%; */
}
@keyframes  l13{ 
  100%{transform: rotate(1turn)}
}

.toggle-group .toggle-on {
    background-color: #28a745 !important; /* Green color */
}

/* Customize inactive color to red */
.toggle-group .toggle-off {
    background-color: #dc3545 !important; /* Red color */
    color: #fff !important; /* Red color */
}
.toggle.btn-primary
{
  border-color: #28a745 !important; /* Red color */
}

.toggle.btn-default
{
  border-color: #dc3545 !important; /* Red color */
}

input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type="number"] {
    -moz-appearance: textfield; /* Firefox */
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