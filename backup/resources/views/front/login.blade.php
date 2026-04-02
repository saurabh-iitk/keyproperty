@include('front.layout.header')
@include('front.layout.navbar')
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
                          <a class="nav-link" id="home-tab" data-toggle="tab" href="{{route('home')}}" role="tab" aria-controls="home" aria-selected="true">Keyproperty.in</a>
                        </li>
                        
                    </ul>
                      </div>
                    </div>
                    <form action="{{route('logincheck')}}" method="POST">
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
                              <h4>Login to Get Started</h4>
                            </div>
                            <hr>
                            <div class="input-group mb-2 mr-sm-2">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email ID" required>
                                <div class="input-group-prepend">
                                  <div class="input-group-text"><i class="flaticon-user"></i></div>
                                </div>
                            </div>
                            <div class="input-group form-group">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required autocomplete="off">
                                <div class="input-group-prepend">
                                  <div class="input-group-text"><i class="flaticon-password"></i></div>
                                </div>
                            </div>
                            <div class="form-group custom-control custom-checkbox">
                              <a class="btn-fpswd float-left" href="{{route('register')}}">Register New User?</a>
                              <a class="btn-fpswd float-right" href="#">Lost your password?</a>
                            </div>
                            <button type="submit" class="btn btn-log btn-block btn-thm">Log In</button>
                          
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

@include('front.layout.footer')