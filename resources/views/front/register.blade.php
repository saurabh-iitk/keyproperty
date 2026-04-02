@include('front.layout.header')
@include('front.layout.navbar')


<style>
     #mobileError {
      font-size: 14px;
      font-weight: bold;
      color: red;
      padding-top: -34px
      }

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
    .cursor_icon 
    {
        cursor: pointer;
    }
</style>

<script type="text/javascript">
  function toggle_password(id, iconParentId) {
      var input = $('#' + id).attr('type');
      console.log(input);
      if (input == "password") {
          $('#' + id).attr("type", "text");
          $('#' + iconParentId + ' i').removeClass('flaticon-view').addClass('flaticon-close');
      } else {
          $('#' + id).attr("type", "password");
          $('#' + iconParentId + ' i').removeClass('flaticon-close').addClass('flaticon-view');
      }
  }
</script>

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


#result {
		padding: 3px;
	}
	#result ul {
		list-style-type: none;
		padding: 0;
		margin: 0;
		max-height: 100px;
		overflow: scroll;
		position: absolute;
		left: 0px;
		background: white;
		border: 1px dotted #ccc;
		width: 99%;
		top: 46px;
		z-index: +99999;
	}

	#result ul li {
		padding: 5px 0;
		display: block !important;
		line-height: 20px !important;
		margin-right: 0 !important;
	}

	#result ul li:hover {
		background: #eee;
	}
	ul#suggestion  li {
		padding-left: 5px !important;
	}
</style>
  <!-- Home Design -->
<!-- MAP Search View -->
  <section class="our-listing bgc-f7 pb30-991">
      <div class="container">
        @include('front.layout.mobileSearch')
        <div class="sign_up_modal bd-example-modal-lg">
          <div class="modal-dialog modal-xl" role="document">
              <div class="modal-content">
                  <div class="modal-body container pb20">
                      <!-- <div class="row">
                        <div class="col-lg-12">
                          <ul class="sign_up_tab nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item active">
                              <a class="nav-link" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Keyproperty.in</a>
                            </li>
                          
                          </ul>
                        </div>
                      </div> -->
                      <form id="myForm" action="{{route('registerUser')}}" method="POST" id="employy_form">
                          {{ csrf_field() }}
                        <div class="tab-content container" id="myTabContent">
                            <div class="row mt25 tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                              <div class="col-lg-6 col-xl-6">
                                <div class="login_thumb">
                                  <img class="img-fluid w100" src="{{url('/')}}/html/images/resource/login.jpg" alt="login.jpg">
                                </div>
                              </div>
                              <div class="col-lg-6 col-xl-6">
                                <div class="login_form">
                                    <div class="heading">
                                      <h1 style="text-align:center">Registration</h1>
                                    </div>
                                    <hr>
                                    <div class="top_message_login" style="display: none;"></div>
                                    <div class="form-group input-group step1">
                                      <input type="text" class="form-control" id="name" name="name" style="border-radius: 1px" placeholder="User Name *" required>
                                      <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="fa fa-user" style="font-size: 18px"></i></div>
                                      </div>
                                    </div>

                                    <div class="form-group input-group step1">
                                      <input type="number" class="form-control" id="phone" name="phone" style="border-radius: 1px" placeholder="Mobile Number *" pattern="[0-9]{10}" maxlength="10" minlength="10" required>
                                      <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="fa fa-mobile-phone" style="font-size: 27px"></i></div>
                                      </div>
                                    </div>

                                    <div class="form-group input-group step1">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Email (Optional)" style=" border-radius:1px"  >
                                        <div class="input-group-prepend">
                                          <div class="input-group-text"><i class="fa fa-envelope-o"></i></div>
                                        </div>
                                    </div>

                                    <div class="form-group input-group step1">
                                      <input type="text" class="form-control" name="city" id="city" style="border-radius: 1px" placeholder="Your City *"  onKeyUp="showResults(this.value)"  autocomplete="off">
                                      <!-- <div id="result"></div> -->
                                      <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="fa fa-building" style="font-size: 18px"></i></div>
                                      </div>
                                    </div>
                                            
                                    <div class="input-group mb-2 mr-sm-2 step1">
                                      <input type="password" class="form-control" id="password-field1" name="password"
                                          placeholder="Password *" style="border-radius:1px" required>
                                      <div class="input-group-prepend cursor_icon" onclick="toggle_password('password-field1', 'icon_parent1')">
                                          <div class="input-group-text" id="icon_parent1"><i class="flaticon-view"></i></div>
                                      </div>
                                  </div>
                                            
                                  <div class="input-group mb-2 mr-sm-2 step1">
                                      <input type="password" class="form-control" id="password-field2" name="password_confirmation"
                                          placeholder="Confirm Password *" style="border-radius:1px" required>
                                          <div class="input-group-prepend cursor_icon" onclick="toggle_password('password-field2', 'icon_parent2')">
                                              <div class="input-group-text" id="icon_parent2"><i class="flaticon-view"></i></div>
                                          </div>
                                  </div>
                                    
                                           
                                              
                              <div class="form-group ui_kit_select_search mb0 step1">
                                <select class="selectpicker" data-live-search="true" style=" border-radius:1px" data-width="100%" required name="role_id" id="role_id">
                                <option value="" disabled selected>Choose Your Role</option>
                                @php
                                foreach($role_data as $key=>$role){
                                @endphp
                                  <option data-tokens="{{$role->id}}" value="{{$role->id}}">{{$role->name}}</option>
                                @php
                                }
                                @endphp
                      
                                </select>
                              </div>
                             
                              <div class="form-group step2" style="display: none;">
                                  <label for="">OTP</label>
                                  <input type="number" maxlength="6" class="form-control" id="otp_login"  style="margin-bottom: 0px;">
                                  <a href="javascript:void(0);" id="resend_login_otp" style="float:right" onclick="resend_login_otp()">Resend OTP</a>
                              </div>


                                  <div class="form-group input-group m15">
                                    <input type="checkbox" id="tnc" name="tnc" required >
                                    <div class="input-group-prepend"> &nbsp;&nbsp;&nbsp;I Accept all the&nbsp;<a href="{{url('page/terms-and-condition')}}">Terms & Condition</a>&nbsp;of KeyProperty.</div>
                                </div>
                                            
                                


                              <div class="form-group custom-control custom-checkbox step1">
                                <a class="btn-fpswd float-left" href="{{route('login')}}">Login here?</a>
                                <a class="btn-fpswd float-right" href="{{ route('forgot_password') }}">Lost your password?</a>
                              </div>

                                <a class="btn btn-log btn-block text-light bg-success pt-3 step1" id="proceed_button" onclick="send_login_otp()" >Proceed Now</a>
                                 <a class="btn btn-log btn-block text-light bg-success pt-3 step2" style="display: none;" id="register" onclick="verify_register_otp()" >Register</a>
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

      function validateEmail(email) {
          var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          return emailPattern.test(email);
      }

      function validateMobileNumber(mobileNumber) {
          var mobileNumberPattern = /^\d{10}$/;
          return mobileNumberPattern.test(mobileNumber);
      }

      function validateFullName(fullName)
      {
        var fullNamePattern = /^[A-Za-z\s]+$/;
        return fullNamePattern.test(fullName);
      }

      function send_login_otp() 
      {
          var name = $('#name').val();
          var phone = $('#phone').val();
          var email = $('#email').val();
          var city = $('#city').val();
          var password = $('#password-field1').val();
          var cpassword = $('#password-field2').val();
          var role_id = $('select#role_id option:selected').val();
          var tnc = $('#tnc').prop('checked');
          var divToHide = $('.top_message_login');
          if (!validateFullName(name))
          {
            $("html, body").animate({ scrollTop: 0 }, "slow");
            $('#name').focus();
            setTimeout(function() { divToHide.hide();}, 4000);
            $('.top_message_login').show().css('color', 'red').html('Invalid Name, Please Fill Correct Name');
            return false;
          }
          else if (!validateMobileNumber(phone))
          {
            $("html, body").animate({ scrollTop: 0 }, "slow");
            $('#phone').focus();
            setTimeout(function() { divToHide.hide();}, 4000);
            $('.top_message_login').show().css('color', 'red').html('Invalid Mobile No., Please Fill Correct Mobile No.');
            return false;
          }
          else if (email.length >1  && !validateEmail(email))
          {
            $('#email').focus();
            setTimeout(function() { divToHide.hide();}, 4000);
            $("html, body").animate({ scrollTop: 0 }, "slow");
            $('.top_message_login').show().css('color', 'red').html('Invalid Email ID, Please Fill Correct Email ID');
            return false;
          }
          else if (!validateFullName(city))
          {
            $('#city').focus();
            setTimeout(function() { divToHide.hide();}, 4000);
            $("html, body").animate({ scrollTop: 0 }, "slow");
            $('.top_message_login').show().css('color', 'red').html('Invalid City, Please Fill Correct City');
            return false;
          }
          else if (password.length < 6)
          {
            $('#password-field1').focus();
            setTimeout(function() { divToHide.hide();}, 4000);
            $("html, body").animate({ scrollTop: 0 }, "slow");
            $('.top_message_login').show().css('color', 'red').html('Please Enter Min. 6 Digit Password');
            return false;
          }
          else if (password != cpassword)
          {
            $('#password-field1').focus();
            setTimeout(function() { divToHide.hide();}, 4000);
            $("html, body").animate({ scrollTop: 0 }, "slow");
            $('.top_message_login').show().css('color', 'red').html('Password and Confirm Password are not Same');
            return false;
          }
          else if (role_id =='')
          {
            $('#role').focus();
            setTimeout(function() { divToHide.hide();}, 4000);
            $("html, body").animate({ scrollTop: 0 }, "slow");
            $('.top_message_login').show().css('color', 'red').html('Please Choose Role');
            return false;
          }
          else if (tnc === false)
          {
            setTimeout(function() { divToHide.hide();}, 4000);
            $("html, body").animate({ scrollTop: 0 }, "slow");
            $('.top_message_login').show().css('color', 'red').html('Please Accept Terms & Condition');
            return false;
          }
          else
          {
            
          }

          
          showLoader();
          $.ajax({
              type: 'post',
              url: '{{ route('sendRegisterOtp') }}',
              data: {
                  name: name,
                  phone: phone,
                  email: email,
                  city: city,
                  password: password,
                  role_id: role_id
              },
              cache: false,
              success: function(response) {
                  if (response.action == 'OTP_SENT')
                  {
                    hideLoader();  
                    $('.step1').hide();
                    $('.step2').show();
                    $('#otp_login').focus();
                    $('.top_message_login').show().css('color', 'green').html('We have sent a 4 digit OTP on the given Mobile No.');
                  }
                  
                  if (response.action == 'MOBILE_EXIST') {
                    hideLoader();  
                    $('.step1').show();
                    $('.step2').hide();
                    $('#phone').focus();
                    $('.top_message_login').show().css('color', 'red').html('Mobile No. Already Exist, Please use Fresh Mobile No.');
                  }
                  $("html, body").animate({ scrollTop: 0 }, "slow");

              },
              error: function(xhr, status, error) {
                hideLoader();
                console.error(xhr.responseText);
              }
          });
      }

    function verify_register_otp() 
    {
      
        var otp = $('#otp_login').val();
        $('.top_message_login').hide();
        showLoader();
        $.ajax({
            type: 'post',
            url: '{{ route('verifyRegisterOtp') }}',
            data: {
                otp: otp
            },
            cache: false,
            success: function(response)
            {
                hideLoader();
                console.log(response);
                if (response.action == 'OTP_MATCHED') {
                    console.log("OTP Matched");
                    $('#myForm').submit();
                    $('#otp_login').val('');
                    $('#proceed_button').hide(); // Hide the Proceed button
                    $('#register_button').show(); // Show the Register button
                } else {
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