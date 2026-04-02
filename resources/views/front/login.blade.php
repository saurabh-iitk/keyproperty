@include('front.layout.header')
@include('front.layout.navbar')

<style>
    @media (min-width: 430px) {
        .media_res {
            padding-top: 14px;
            text-align: center;
        }
    }

    .eye-password {
        padding-left: 324px;
        transform: translateY(-306%);
        font-size: 18px;
    }


    @media (max-width: 326px) {

        .eye-password {
            padding-left: 236px;
            transform: translateY(-326%);
            font-size: 17px
        }
    }

    .cursor_icon {
        cursor: pointer;
    }
</style>

<script type="text/javascript">
    function toggle_password(id) {
        var input = $('#' + id).attr('type');
        console.log(input);
        if (input == "password") {
            $('#' + id).attr("type", "text");
            $('#icon_parent i').removeClass('flaticon-view').addClass('flaticon-close');
        } else {
            $('#' + id).attr("type", "password");
            $('#icon_parent i').removeClass('flaticon-close').addClass('flaticon-view')
        }
    }
</script>

<!-- Home Design -->
<!-- MAP Search View -->
<section class="our-listing bgc-f7 pb30-991">
    <div class="container">
        @include('front.layout.mobileSearch')
        <div class="sign_up_modal bd-example-modal-xl">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-body container pb20">
                        <!-- <div class="row">
                            <div class="col-lg-12">
                                <ul class="sign_up_tab nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item active">
                                        <a class="nav-link" id="home-tab" data-toggle="tab" href="{{ route('home') }}"
                                            role="tab" aria-controls="home" aria-selected="true">Keyproperty.in</a>
                                    </li>

                                </ul>
                            </div>
                        </div> -->
                        <form id="myForm" action="{{ route('logincheck') }}" method="POST">
                            {{ csrf_field() }}
                            <div class="tab-content container" id="myTabContent">
                                <div class="row mt25 tab-pane fade show active" id="home" role="tabpanel"
                                    aria-labelledby="home-tab">
                                    <div class="col-lg-6 col-xl-6">
                                        <div class="login_thumb">
                                            <img class="img-fluid w100"
                                                src="{{ url('/') }}/html/images/resource/login.jpg"
                                                alt="login.jpg">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-xl-6">
                                        <div class="login_form">

                                            <div class="heading">
                                                <h1 style="text-align:center">Login</h1>
                                            </div>
                                            <hr>
                                            @if($ref=='call')   
                                                <div class="alert alert-danger" role="alert">Please Login to View Mobile No.</div> 
                                            @endif

                                            @if($ref=='whatsapp')   
                                                <div class="alert alert-danger" role="alert">Please Login to View Whatsapp No.</div> 
                                            @endif
                                            <div class="input-group mb-2 mr-sm-2">
                                                <input type="number" class="form-control" id="phone" name="phone"
                                                    placeholder="Mobile No." style=" border-radius:1px" required>
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text"><i class="flaticon-user"></i></div>
                                                </div>
                                            </div>

                                            
                                            <div class="input-group mb-2 mr-sm-2">
                                                <input type="password" class="form-control" id="password-field"
                                                    name="password" placeholder="Password" style=" border-radius:1px"
                                                    required>
                                                <div class="input-group-prepend cursor_icon"
                                                    onclick="toggle_password('password-field')">
                                                    <div class="input-group-text" id="icon_parent"><i
                                                            class="flaticon-view"></i></div>
                                                </div>
                                            </div>

                                            <div class="form-group custom-control custom-checkbox">
                                                <a class="btn-fpswd float-left" style="margin-left: -20px; font-weight: bold;" href="{{ route('register') }}">Register New User?</a>

                                                <a class="btn-fpswd float-right" style=" font-weight: bold;"
                                                    href="{{ route('forgot_password') }}">Lost your password?</a>
                                            </div>
                                            <button type="submit" class="btn btn-log btn-block text-light bg-success pt-3">Log In</button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
    $(document).ready(function () {
        $('#myForm').submit(function (e) {
            e.preventDefault();
            var phoneNumber = $('#phone').val();
            if (phoneNumber.length === 10) {
                this.submit();
            } else {
                alert('Please enter a 10-digit mobile number.');
            }
        });
    });
</script>
{{-- <script>
    function mark_favourite(property_id) {
        var user_id =
            '@if (Auth::user()){{ Auth::user()->id }}@endif';

        if (user_id.length !== 0) {
            $.ajax({
                type: 'post',
                url: '{{ route('markFavourite') }}',
                data: {
                    property_id: property_id
                },
                cache: false,
                success: function(response) {
                    if (response.ACTION == 'MARKED') {
                        $('#fav_' + property_id).addClass('active');
                    } else if (response.ACTION == 'UNMARKED') {
                        $('#fav_' + property_id).removeClass('active');
                    } else {
                        console.log(response);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        } else {
            $('.step1').show();
            $('.step2').hide();
            $('.message_login').hide();
            $('.top_message_login').hide();

            $('#property_id_login').val(property_id);
            $('#mark_favourite').modal('show');
        }
    }

    function send_login_otp() 
    {
        $('.step1').fadeIn();
        $('.step2').fadeOut();
        $('.message').fadeOut();
        $('.top_message_login').hide();

        var mobile = $('#mobile_login').val();
        var property_id = $('#property_id_login').val();
        $.ajax({
            type: 'post',
            url: '{{ route('sendLoginOtp') }}',
            data: {
                property_id: property_id,
                mobile: mobile
            },
            cache: false,
            success: function(response) {
                if (response.action == 'OTP_SENT') {
                    $('.step2').show();
                    $('.top_message_login').show().html('We have sent 4 digit OTP on the given Mobile No.');
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    function verify_register_otp() {
        var property_id = $('#property_id_login').val();
        var otp = $('#otp_login').val();
        $('.top_message_login').hide();
        $.ajax({
            type: 'post',
            url: '{{ route('verifyRegisterOtp') }}',
            data: {
                otp: otp
            },
            cache: false,
            success: function(response) {
                if (response.action == 'OTP_MATCHED') {
                    $('#otp_login').val('');
                    $('#mobile_login').val('');
                    $('#mark_favourite').modal('hide');
                    window.location.href = 'register';
                } else {
                    $('.top_message_login').show().css('color', 'red').html('Entered OTP does not match');
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    
    function resend_login_otp() {
    	var mobile = $('#mobile_login').val();
    	$.ajax({
    		type: 'post',
    		url: '{{ route('resendLoginOtp') }}',
    		data: {
    			mobile: mobile
    		},
    		cache: false,
    		success: function(response) {
    			if (response.action == 'OTP_RESENT') {
    				$('.top_message').css('color', 'green');
    				$('.top_message').show().html('We have resent the OTP on given Mobile No.');
    			}
    		},
    	});
    }
</script> --}}
@include('front.layout.footer')
