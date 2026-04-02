@include('front.layout.header')
@include('front.layout.navbar')

<div class="container mt-5 mb-5">
    <h1 class="text-center p-2">Find Nearby</h1>
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <form>
                @csrf
                <input type="hidden" class="form-control" name="id" id="id" value="{{ $propertyRequest->id }}"
                    disabled />
                <input type="hidden" class="form-control" name="phone" id="phone"
                    value="{{ $propertyRequest->phone }}" disabled />
                <input type="hidden" class="form-control" name="name" id="name"
                    value="{{ $propertyRequest->name }}" disabled />
                <input type="hidden" class="form-control" name="email" id="email"
                    value="{{ $propertyRequest->email }}" disabled />
                <div class="form-group">
                    <label for="amount">Refrence Id</label>
                    <input type="text" class="form-control" name="reference_id" id="reference_id"
                        value="{{ $propertyRequest->reference_id }}" disabled />
                </div>
                <div class="form-group">
                    <label for="amount">Amount to Pay</label>
                    <input type="text" class="form-control" name="amount" id="amounts" value="₹ 500.00"
                        disabled />
                </div>
                <div class="form-group">
                    <label for="amount">Payment Status</label>
                    <input type="text" class="form-control text-danger" name="payment_status" id="payment_status"
                        value="Pending" disabled />
                </div>
                <button type="button" id="razpaybtn" onclick="RAZP_Payment()"
                    class="btn btn-primary btn-lg btn-block">Make Payment</button>
            </form>
        </div>
    </div>
</div>

@include('front.layout.footer')


<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>function RAZP_Payment() {
    var PayFrm = new FormData();
    PayFrm.append("id", $('#id').val());
    PayFrm.append("name", $('#name').val());
    PayFrm.append("email", $('#email').val());
    PayFrm.append("phone", $('#phone').val());
    PayFrm.append("reference_id", $('#reference_id').val());
    PayFrm.append("_token", '{{ csrf_token() }}');

    $.ajax({
        url: "{{ route('raz_customer_payment') }}",
        type: "POST",
        contentType: false,
        processData: false,
        data: PayFrm,
        dataType: "json",
        success: function (response) {
            if (response.Success) {
                var txnid = response.txnid;
                var amount = response.amount;
                var key = response.RAZPAY_KEY;
                var description = "Find nearby Lead Payment";
                var options = {
                    "key": key,
                    "amount": amount,
                    "currency": "INR",
                    "name": 'Keyproperty',
                    "description": description,
                    "image": "{{ asset('home/logo/logo.png') }}",
                    "order_id": response.rz_order_id,
                    "handler": function (rzResponse) {
                        var frm = new FormData();
                        frm.append("reference_id", $('#reference_id').val());
                        frm.append("name", $('#name').val());
                        frm.append("email", $('#email').val());
                        frm.append("payment_id", rzResponse.razorpay_payment_id);
                        frm.append("order_id", rzResponse.razorpay_order_id);
                        frm.append("signature", rzResponse.razorpay_signature);
                        frm.append("_token", '{{ csrf_token() }}');

                        $.ajax({
                            url: "{{ route('raz_customer_payment_success') }}",
                            type: "POST",
                            contentType: false,
                            processData: false,
                            data: frm,
                            dataType: "json",
                            success: function (successResponse) {
                                console.log(successResponse);
                                if (successResponse.Success) {
                                    console.log("after success response when payment successfully....!!!!");
                                    $("#msg").html(
                                        '<p class="text-center alert alert-success mb-0">Payment successful.</p>'
                                    );
                                    window.location.href = successResponse.print_url;
                                } else {
                                    console.log("errorrrrrrrr....!!!!");
                                    $("#error_msg_rz").html(
                                        '<p class="text-center alert alert-danger mb-0">' +
                                        successResponse.message + '</p>'
                                    );
                                }
                            },
                            error: function (err) {
                                console.log(err);
                                $('#razpaybtn').html(
                                    '<span class="btn-title">Make Payment</span>'
                                ).attr('disabled', false);
                                $("#error_msg_rz").html(
                                    '<p class="text-center alert alert-danger mb-0">' +
                                    err.statusText + '</p>'
                                );
                            }
                        });
                    },
                    "modal": {
                        "ondismiss": function () {
                            console.log('Razorpay payment failed.......!!!!!');
                            var cfrm = new FormData();
                            cfrm.append("txnid", response.rz_order_id);
                            cfrm.append("note", "Checkout form closed");
                            cfrm.append("_token", '{{ csrf_token() }}');
                            $.ajax({
                                url: '{{ route('payment_fail_rz') }}',
                                type: "POST",
                                contentType: false,
                                processData: false,
                                data: cfrm,
                                dataType: "json",
                                success: function (failResponse) {
                                    console.log(failResponse);
                                    if (failResponse.Failed) {
                                        window.location.href = failResponse.url;
                                    }
                                }
                            });
                        }
                    },
                    "prefill": {
                        "contact": $('#phone').val(),
                        "email": $('#email').val()
                    },
                    "notes": {},
                    "theme": {
                        "color": "#3399cc"
                    }
                };

                var rzp1 = new Razorpay(options);
                rzp1.on('payment.failed', function(response) {
                    console.log(response);
                        var cfrm = new FormData();
                        cfrm.append("txnid", response.error.metadata.order_id);
                        cfrm.append("note", response.error.reason);
                        cfrm.append("_token", '{{ csrf_token() }}');
                        $.ajax({
                            url: '{{ route('payment_fail_rz') }}',
                            type: "POST",
                            contentType: false,
                            processData: false,
                            data: cfrm,
                            dataType: "json",
                            success: function(Response) {
                                console.log(Response);
                                if (Response.Failed) {
                                    window.location.href = Response.url;
                                }
                            }
                        });
                    });
                rzp1.open();
            } else {
                // Handle other cases
            }
        },
        error: function (err) {
            // Handle AJAX error here
            console.log(err);
        }
    });
}

</script>
