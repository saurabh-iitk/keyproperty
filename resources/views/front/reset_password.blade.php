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

    .cursor_icon 
    {
        cursor: pointer;
    }
</style>



<!-- Home Design -->
<!-- MAP Search View -->
<section class="our-listing bgc-f7 pb30-991">
    <div class="container">
        @include('front.layout.mobileSearch')
        <div class="sign_up_modal bd-example-modal-lg">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body container pb20">
                        <form action="{{ route('user.reset_password_submit') }}" method="POST">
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
                                                <h4 class="media_res">Reset Your Account Password</h4>
                                            </div>
                                            <hr>

                                            <div class="message">

                                            </div>
                                            <input type="hidden" name="reset_token" value="{{$user->reset_token}}">

                                            <div class="input-group mb-2 mr-sm-2">
                                                <input type="password" class="form-control" id="password-field1" name="password"
                                                    placeholder="New Password" style=" border-radius:1px" required>
                                                <div class="input-group-prepend cursor_icon" onclick="toggle_password('password-field1', 'icon_parent1')">
                                                    <div class="input-group-text" id="icon_parent1"><i class="flaticon-view"></i></div>
                                                </div>
                                            </div>

                                            <div class="input-group mb-2 mr-sm-2">
                                                <input type="password" class="form-control" id="password-field2" name="password_confirmation"
                                                    placeholder="Confirm Password" style=" border-radius:1px" required>
                                                <div class="input-group-prepend cursor_icon" onclick="toggle_password('password-field2', 'icon_parent2')">
                                                    <div class="input-group-text" id="icon_parent2"><i class="flaticon-view"></i></div>
                                                </div>
                                            </div>

                                            <input type="submit" onclick="return check_password()" class="btn btn-log btn-block btn-thm" value="Change Password">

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

<script type="text/javascript">
    function toggle_password(id, id_div)
    {
        var input = $('#'+id).attr('type');
        if(input == "password")
        {
            $('#'+id).attr("type", "text");
            $('#'+id_div+' i').removeClass('flaticon-view').addClass('flaticon-close');
        } else {
            $('#'+id).attr("type", "password");
            $('#'+id_div+' i').removeClass('flaticon-close').addClass('flaticon-view')
        }
    }


    function check_password()
    {
        if($('#password-field1').val() !=  $('#password-field2').val())
        {
            $('.message').html('New Password and Confirm Password are not Matching').css('color', 'red').show();
            return false;
        }else
        {
            $('.message').hide();
            return true;
        }
    }
 </script>
@include('front.layout.footer')
