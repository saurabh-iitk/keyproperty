@include('front.layout.header')
@include('front.layout.navbar')
<style>
    @media (min-width: 430px) {
        .media_res {
            padding-top: 14px;
            text-align: center;
        }
    }


    @media (min-width: 768px) {
        .password {
            width: 214%;
        }

        .eye-password {
            padding-left: 196%;
            transform: translateY(-369%);
        }
    }


    @media (max-width: 767px) {
        .password {
            width: 108%;
        }

        .eye-password {
            padding-left: 92%;
            transform: translateY(-390%);
        }
    }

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
    .step2, .step3
    {
        display: none;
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
      #password, #password_confirmation
      {
        width: 100% !important;
      }
</style>


<div class="custom-loader-container">
    <div class="custom-loader"></div>
</div>

<!-- Home Design -->
<!-- MAP Search View -->
<section class="our-listing bgc-f7 pb30-991">
    <div class="container">
        @include('front.layout.mobileSearch')
        <div class="sign_up_modal bd-example-modal-lg">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body container pb20">
                        <div class="row">
                            <div class="col-lg-12">
                                <ul class="sign_up_tab nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item active">
                                        <a class="nav-link" id="home-tab" data-toggle="tab" href="{{ route('home') }}"
                                            role="tab" aria-controls="home" aria-selected="true">Keyproperty.in</a>
                                    </li>

                                </ul>
                            </div>
                        </div>

                        <form action="{{ route('reset_password_submit') }}" method="POST" id="forgot_password_submit" name="forgot_password_submit">
                            {{ csrf_field() }}
                            <div class="tab-content container" id="myTabContent">
                                <div class="row mt25 tab-pane fade show active" id="home" role="tabpanel"
                                    aria-labelledby="home-tab">
                                    <div class="col-lg-6 col-xl-6">
                                        <div class="login_thumb">
                                            <img class="img-fluid w100"
                                                src="{{ url('/') }}/html/images/resource/forgot_password.png"
                                                alt="login.jpg">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-xl-6">
                                        <div class="login_form">

                                            <div class="heading">
                                                <h4 class="media_res">Forgot Password ?</h4>
                                            </div>
                                            <hr>
                                            <div class="top_message_login" style="display: none;"></div>

                                            <div class="input-group mb-2 mr-sm-2 step1">
                                                <input type="text" class="form-control " id="phone" name="phone"
                                                    placeholder="Enter your Registered Mobile No" required minlength="10" maxlength="10">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text"><i class="flaticon-user"></i></div>
                                                </div>
                                            </div>
                                            <input type="button" class="btn btn-log btn-block btn-thm step1" value="Submit" onclick="send_reset_otp()">
                                            
                                            
                                            <div class="mb-2 mr-sm-2 step2">
                                                <input type="number" class="form-control" id="otp" name="otp" placeholder="Enter 4 digit OTP" required minlength="4" maxlength="4">
                                            </div>
                                            <input type="button" class="btn btn-log btn-block btn-thm step2" value="Verify" onclick="verify_reset_otp()">


                                            <div class="input-group mb-2 mr-sm-2 step3">
                                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your New Password" required minlength="6"maxlength="20">
                                                <div class="input-group-prepend cursor_icon" onclick="toggle_password('password', 'icon_parent')">
                                                    <div class="input-group-text" id="icon_parent"><i class="flaticon-view"></i></div>
                                                </div>
                                            </div>

                                            <div class="input-group mb-2 mr-sm-2 step3">
                                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm your New Password" required minlength="6" maxlength="20">

                                                <div class="input-group-prepend cursor_icon" onclick="toggle_password('password_confirmation', 'icon_parent2')">
                                                    <div class="input-group-text" id="icon_parent2"><i class="flaticon-view"></i></div>
                                                </div>

                                            </div>
                                            <input type="button" class="btn btn-log btn-block btn-thm step3" value="Change Password" onclick="submit_data()">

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
    <script type="text/javascript">

        function toggle_password(id, iconParentId) {
            var input = $('#' + id).attr('type');
            if (input == "password") {
                $('#' + id).attr("type", "text");
                $('#' + iconParentId + ' i').removeClass('flaticon-view').addClass('flaticon-close');
            } else {
                $('#' + id).attr("type", "password");
                $('#' + iconParentId + ' i').removeClass('flaticon-close').addClass('flaticon-view');
            }
        }

        function send_reset_otp() 
        {
            $('.step1').fadeOut();
            $('.step2').fadeIn();
            $('.top_message_login').html('').show();
            var phone = $('#phone').val();
            showLoader();
            $.ajax({
                type: 'post',
                url: '{{ route('sendResetOtp') }}',
                data: {
                    phone: phone
                },
                cache: false,
                success: function(response) {
                    if (response.action == 'OTP_SENT')
                    {
                        hideLoader();  
                        $('.step2').show();
                        $('.step1').hide();
                        $('#otp').focus();
                        $('.top_message_login').show().css('color', 'green').html('We have sent a 4 digit OTP on the given Mobile No.');
                    }

                    if (response.action == 'MOBILE_NOT_EXIST')
                    {
                        hideLoader();  
                        $('.step2').hide();
                        $('.step1').show();
                        $('#phone').focus();
                        $('.top_message_login').show().css('color', 'red').html('Mobile No. doesn\'t Exist');
                    }
                },
                error: function(xhr, status, error) {
                    hideLoader();
                    console.error(xhr.responseText);
                }
            });
      }

    function verify_reset_otp() 
    {
        var otp = $('#otp').val();
        $('.top_message_login').hide();
        showLoader();
        $.ajax({
            type: 'post',
            url: '{{ route('verifyResetOtp') }}',
            data: {
                otp: otp
            },
            cache: false,
            success: function(response)
            {
                hideLoader();
                if (response.action == 'OTP_MATCHED')
                {
                    console.log("OTP Matched");
                    $('.step1').hide(); // Hide the Proceed button
                    $('.step2').hide(); // Hide the Proceed button
                    $('.step3').show(); // Hide the Proceed button
                }
                else
                {
                    console.log("OTP Not Matched");
                    $('.top_message_login').show().css('color', 'red').html('Entered OTP does not match');
                }
            },
            error: function(xhr, status, error) {
                hideLoader();
                console.error(xhr.responseText);
            }
        });
    }


    function showLoader() {
      $('.custom-loader-container').css('visibility', 'visible');
    }

    // Function to hide loader
    function hideLoader() {
        $('.custom-loader-container').css('visibility', 'hidden');
    }

    function resend_login_otp() {
      var phone = $('#phone').val();
      $.ajax({
        type: 'post',
        url: '{{ route('resendRegisterOtp') }}',
        data: {
          mobile: phone
        },
        cache: false,
        success: function(response) {
          if (response.action == 'OTP_RESENT') {
            $('.top_message_login').css('color', 'green');
            $('.top_message_login').show().html('We have resent the OTP on given Mobile No.');
          }
        },
      });
    }
    function submit_data()
    {
        showLoader();
        $('#forgot_password_submit').submit();
    }

  $(document).ready(function () {
      $('#phone').blur(function () {
          var phoneNumber = $(this).val();
          if (phoneNumber.length === 10) {
          } else {
              alert('Please enter a 10-digit mobile number.');
              setTimeout(function () {
                  $('#phone').focus();
              }, 100);
          }
      });
  });



  function showResults(input)
	{
		$('#result').show();
		$('#suggestion').show();
		res = document.getElementById("result");
		res.innerHTML = '';
		let list = '';
		
		if (input.length > 1)
		{
			input = convertToProperCase(input);
			$.ajax({
				type: 'post',
				url: '{{route('getFrontCityData')}}',
				data: { key: input },
				cache: false,
				async: true,
				success: function (terms) {
					for (i=0; i<terms.length; i++)
					{
						list += '<li onclick=\'choose_locality("'+terms[i]+'")\'>' + terms[i] + '</li>';
					}
					res.innerHTML = '<ul id="suggestion">' + list + '</ul>';
				},
			});
		}
	}

	function convertToProperCase(input) {
    return input.toLowerCase().replace(/\b\w/g, function (char) {
      return char.toUpperCase();
    });
	}


	function choose_locality(value)
	{
		$('#suggestion').hide();
		$('#result').hide();
		$('#city').val(value);
	}
</script>

@include('front.layout.footer')
