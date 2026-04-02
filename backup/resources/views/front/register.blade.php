@include('front.layout.header')
@include('front.layout.navbar')
  <!-- Home Design -->
<!-- MAP Search View -->
  <section class="our-listing bgc-f7 pb30-991">
      <div class="container">
        @include('front.layout.mobileSearch')
        <div class="sign_up_modal bd-example-modal-lg">
          <div class="modal-dialog modal-xl" role="document">
              <div class="modal-content">
                  <div class="modal-body container pb20">
                      <div class="row">
                        <div class="col-lg-12">
                          <ul class="sign_up_tab nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item active">
                              <a class="nav-link" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Keyproperty.in</a>
                            </li>
                          
                          </ul>
                        </div>
                      </div>
                      <form action="{{route('registerUser')}}" method="POST">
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
                                      <h4>Registration to Get Started</h4>
                                    </div>
                                    <hr>
                                     <div class="form-group input-group">
                                                  <input type="text" class="form-control" id="name" name="name" placeholder="User Name" required>
                                                  <div class="input-group-prepend">
                                                    <div class="input-group-text"><i class="flaticon-user"></i></div>
                                                  </div>
                                              </div>
                                              <div class="form-group input-group">
                                                  <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                                  <div class="input-group-prepend">
                                                    <div class="input-group-text"><i class="fa fa-envelope-o"></i></div>
                                                  </div>
                                              </div>
                                              <div class="form-group input-group">
                                                  <input type="password" class="form-control" id="password" name="password" placeholder="Password" pattern=".{6,}" required title="Password length should be (minimum 6 chars)" autocomplete="off">
                                                  <div class="input-group-prepend">
                                                    <div class="input-group-text"><i class="flaticon-password"></i></div>
                                                  </div>
                                              </div>
                                              <div class="form-group input-group">
                                                  <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" min="6" required>
                                                  <div class="input-group-prepend">
                                                    <div class="input-group-text"><i class="flaticon-password"></i></div>
                                                  </div>
                                              </div>
                                              <div class="form-group ui_kit_select_search mb0">
                                                <select class="selectpicker" data-live-search="true" data-width="100%" required name="role_id" id="role_id">
                                                <option value="">---Select User--</option>
                                                @php
                                                foreach($role_data as $key=>$role){
                                                @endphp
                                                  <option data-tokens="{{$role->id}}" value="{{$role->id}}">{{$role->name}}</option>
                                                @php
                                                }
                                                @endphp
                                                </select>
                                              </div>
                                              <hr>
                                        <div class="form-group custom-control custom-checkbox">
                                          <a class="btn-fpswd float-left" href="{{route('login')}}">Login here?</a>
                                          <a class="btn-fpswd float-right" href="#">Lost your password?</a>
                                        </div>
                                      <button type="submit" class="btn btn-log btn-block btn-thm">Register</button>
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