@include('front.layout.header')
@include('front.layout.navbar')
<section class="inner_page_breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <div class="breadcrumb_content">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
                        </ol>
                        <h1 class="breadcrumb_title">{{$title}}</h1>
                    </div>
                </div>
            </div>
        </div>
</section>
<section class="our-service pb-pd-20">
        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-3 col-md-offset-6">
                    <div class="card card-default">
                        <div class="card-header">
                            <h3 class="text_red">{{$orderData->plan_name}} <a href="{{route('plans')}}"><span style="float:right;padding: 5px;"><input type="button" class="btn btn-sm btn-success" value="Choose another Pakage"/></span></a></h3>
                        </div>
                        <div class="card-body text-center">
                            <div class="card">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Your Order  Number: {{$orderData->order_id}}</li>
                                    <li class="list-group-item">Name : {{$orderData->name}}</li>
                                    <li class="list-group-item">Email : {{$orderData->email}}</li>
                                    <li class="list-group-item">Amount : <i class="fa fa-inr"></i> {{$orderData->amount/100}}</li>
                                </ul>

                            </div>
                            <div class="pb-pd-20">
                                <table class="table table-striped">
                                    <tr>
                                        <td colspan="2">
                                           <button id="rzp-button1" class="btn btn-sm btn-primary">Checkout</button>
                                        </td>
                                        <div id="msg" class="alert alert-danger" role="alert" style="display:none;"></div>
                                    </tr>
                                </table>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    $('.preloader').hide();
</script>
<script>
    $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }

  });
</script>
<script>
var options = {
    "key": "{{ env('RAZORPAY_KEY') }}", // Enter the Key ID generated from the Dashboard
    "amount": "{{$orderData->amount}}", // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
    "currency": "INR",
    "name": "Keyproperty - {{$orderData->plan_name}}",
    "description": "{!! $orderData->short_description !!}",
    "image": "{{url('/')}}/html/images/header-logo2.png",
    "order_id": "{{$orderData->order_id}}", //This is a sample Order ID. Pass the `id` obtained in the response of Step 1
    "handler": function (response){
        $("#rzp-button1").prepend('<i class="fa fa-spinner fa-spin"></i>');
        $("#rzp-button1").attr("disabled", 'disabled');
        $.ajax({
            type:'post',
            url: '{{route("payment")}}',
            data: {
                razorpay_payment_id:response.razorpay_payment_id,
                razorpay_order_id:response.razorpay_order_id,
                razorpay_signature:response.razorpay_signature,
                "_token": "{{ csrf_token() }}",
            },
            cache:false,
            success: (res) => {
                $('#msg').show();
                $('#msg').html(res);
                $("#rzp-button1").find(".fa-spinner").remove();         
            },

        });
        
    },
    "prefill": {
        "name": "{{$orderData->name}}",
        "email": "{{$orderData->email}}",
    },
    "theme": {
    "color": "#3399cc"
    },
};
var rzp1 = new Razorpay(options);
rzp1.on('payment.failed', function (response){
    $('#msg').show();
    $('#msg').html('<u><li>'+response.error.code+'<li><li>'+response.error.description+'<li><li>'+response.error.source+'<li><li>'+response.error.step+'<li><li>'+response.error.reason+'<li><li>'+response.error.metadata.order_id+'<li><li>'+response.error.metadata.payment_id+'<li></ul>');
});
document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
</script>
@include('front.layout.footer')
