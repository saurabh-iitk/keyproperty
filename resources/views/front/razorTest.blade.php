@include('front.layout.header')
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
            <div class="col-md-7 offset-md-3">
                <div class="card card-default">
                    <div class="card-header">
                        <h1 class="text-red">{{$orderData->plan_name}}</h1>
                        <a href="{{route('plans')}}" class="back-link"><< Back to Plans</a>
                    </div>
                    <div class="card-body">
                        <table class="table order-table">
                            <tbody>
                                <tr>
                                    <td class="details-label">Your Order Number:</td>
                                    <td class="details-value">{{$orderData->order_id}}</td>
                                </tr>
                                <tr>
                                    <td class="details-label">Name:</td>
                                    <td class="details-value">{{$orderData->name}}</td>
                                </tr>
                                <tr>
                                    <td class="details-label">Email:</td>
                                    
                                    <td class="details-value">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Email ID" value="{{$orderData->email}}" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="details-label">Plan Fees:</td>
                                    <td class="details-value"><i class="fa fa-inr" id="plan_fee">{{$orderData->amount/100}}</i></td>
                                </tr>
                                <tr>
                                    <td class="details-label">Discount:</td>
                                    <td class="details-value">
                                        <i class="fa fa-inr" id="discount">0</i>
                                    </td>
                                </tr>
                                <tr id="promo_box">
                                    <td class="details-label">Promo Code:</td>
                                    <td class="details-value">
                                        <div class="input-group">
                                            <input type="text" class="form-control short-input" id="promo_code" name="promo_code" placeholder="Promo Code">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="button" id="apply_button">Apply</button>
                                                <button class="btn btn-danger" type="button" id="remove_button" style="display: none;">Remove</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="details-label">GST (18%):</td>
                                    <td class="details-value"><i class="fa fa-inr" id="tax">{{$orderData->amount/100*0.18}}</i></td>
                                </tr>
                                <tr>
                                    <td class="details-label">Total Payable:</td>
                                    <td class="details-value"><i class="fa fa-inr" id="total_payable">{{$orderData->amount/100 + ($orderData->amount/100*0.18)}}</i></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="text-center mt-4">
                            <button id="rzp-button1" class="btn btn-md btn-success">Pay Now</button>
                            <div id="msg" class="alert" role="alert" style="display:none;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .order-table {
        border: 1px solid #ccc;
        border-collapse: collapse;
        width: 100%;
    }

    .order-table td {
        border: 1px solid #ccc;
        padding: 8px;
        color:black;
    }

    .promo-link {
        display: none; /* Hide the promo link */
    }

    .input-group {
        width: 300px;
    }

    .details-label
    {
        width: 250px;
    }

    .short-input {
        width: 100px; /* Adjust the width as needed */
    }

    .input-group-append {
        white-space: nowrap;
    }

    .input-group-append button {
        margin-left: -1px;
    }
    .table {
        font-size:16px
    }
</style>

<div class="custom-loader-container">
    <div class="custom-loader"></div>
</div>

<style>
.custom-loader-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.5); /* Semi-transparent background */
    display: flex;
    justify-content: center;
    align-items: center;
    visibility:hidden;
    z-index: +999;
}

.custom-loader {
    border: 16px solid #f3f3f3;
    border-top: 16px solid #3498db;
    border-radius: 50%;
    width: 120px;
    height: 120px;
    animation: spin 2s linear infinite;
    z-index: +999;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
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
                $("#rzp-button1").hide();    
                $('#msg').addClass('alert-success');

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
    $('#msg').addClass('alert-danger');   
    $('#msg').show();
    $('#msg').html('<u><li>'+response.error.code+'<li><li>'+response.error.description+'<li><li>'+response.error.source+'<li><li>'+response.error.step+'<li><li>'+response.error.reason+'<li><li>'+response.error.metadata.order_id+'<li><li>'+response.error.metadata.payment_id+'<li></ul>');
});
document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
function showLoader() {
    $('.custom-loader-container').css('visibility', 'visible');
}

// Function to hide loader
function hideLoader() {
    $('.custom-loader-container').css('visibility', 'hidden');
}
// Function to recalculate GST and total payable
function recalculate() {
    var planFee = parseFloat($('#plan_fee').text());
    var discount = parseFloat($('#discount').text());
    var gst = (planFee - discount) * 0.18;
    var totalPayable = planFee - discount + gst;
    
    $('#tax').text(gst.toFixed(2));
    console.log(gst.toFixed(2));
    $('#total_payable').text(totalPayable.toFixed(0));
}

// Recalculate total amount after applying or removing promo code
function recalculateTotal() {
    var totalFees = parseFloat("{{$orderData->amount}}") / 100;
    var discount = parseFloat($('#discount').text());
    var gst = (totalFees - discount) * 0.18;
    
    // Adjust total payable based on whether promo code is applied
    var totalPayable = promoCodeApplied ? (totalFees - discount) + gst : totalFees + gst;

    // Update tax and total payable values
    $('#tax').text(gst.toFixed(2));
    $('#total_payable').text(totalPayable.toFixed(2));
}

// Function to apply promo code
$('#apply_button').click(function() {
    // Show loader
    showLoader();

    // Fetch promo code value
    var promoCode = $('#promo_code').val();

    // Make AJAX request to apply promo code
    $.ajax({
        url: "{{ route('apply-promo-code') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            promo_code: promoCode,
            amount: parseFloat("{{$orderData->amount}}") / 100
        },
        success: function(response) {
            // Hide loader
            hideLoader();

            // Update discount value
            $('#discount').text(response.discount);

            // Update UI and recalculate total
            $('#apply_button').hide();
            $('#remove_button').show();
            $('#promo_code').prop('disabled', true);
            promoCodeApplied = true;
            recalculateTotal();
        },
        error: function() {
            // Hide loader
            hideLoader();
            alert("Failed to apply promo code. Please try again.");
        }
    });
});

// Function to remove promo code
$(document).on('click', '#remove_button', function() {
    // Clear discount value
    $('#discount').text('0');

    // Update UI and recalculate total
    $('#apply_button').show();
    $('#remove_button').hide();
    $('#promo_code').val('');
    $('#promo_code').prop('disabled', false);
    promoCodeApplied = false;
    recalculateTotal();
});

// Call recalculateTotal() initially to ensure correct initial values
recalculateTotal();

// var promoCodeApplied = false;

// $(document).ready(function() {
//     $('#apply_button').click(function() {
//         // Show loader
//         showLoader();

//         // Fetch promo code value
//         var promoCode = $('#promo_code').val();

//         // Make AJAX request to apply promo code
//         $.ajax({
//             url: "{{ route('apply-promo-code') }}",
//             type: "POST",
//             data: {
//                 _token: "{{ csrf_token() }}",
//                 promo_code: promoCode
//             },
//             success: function(response) {
//                 // Hide loader
//                 hideLoader();

//                 // Update discount value
//                 $('#discount').text(response.discount);

//                 // Recalculate tax and total amount
//                 var totalFees = parseFloat("{{$orderData->amount}}") / 100;
//                 var discount = parseFloat(response.discount);
//                 var gst = totalFees * 0.18;
//                 var totalPayable = totalFees - discount + gst;

//                 // Update tax and total payable values
//                 $('#tax').text(gst.toFixed(2));
//                 $('#total_payable').text(totalPayable.toFixed(2));

//                 // Change button to "Remove" and disable input
//                 $('#apply_button').hide();
//                 $('#remove_button').show();
//                 $('#promo_code').prop('disabled', true);

//                 // Set promoCodeApplied flag to true
//                 promoCodeApplied = true;
//                 recalculate();
//             },
//             error: function() {
//                 // Hide loader
//                 hideLoader();
//                 recalculate();
//                 alert("Failed to apply promo code. Please try again.");
//             }
//         });
//     });

//     // Remove promo code and recalculate total amount
//     $(document).on('click', '#remove_button', function() {
//         // Clear discount value
//         $('#discount').text('0');

//         // Recalculate tax and total amount without discount
//         var totalFees = parseFloat("{{$orderData->amount}}") / 100;
//         var gst = totalFees * 0.18;
//         var totalPayable = totalFees + gst;

//         // Update tax and total payable values
//         $('#tax').text(gst.toFixed(2));
//         $('#total_payable').text(totalPayable.toFixed(2));

//         // Change button back to "Apply" and enable input
//         $('#apply_button').show();
//         $('#remove_button').hide();
//         $('#promo_code').prop('disabled', false);

//         // Set promoCodeApplied flag to false
//         promoCodeApplied = false;
//     });
// });

</script>
@include('front.layout.footer')
