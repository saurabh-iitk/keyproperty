@include('admin.layout.header')
@include('admin.layout.navbar')
@include('admin.layout.mainsidebar')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-left">
             <li class="breadcrumb-item"><a href="{{route('home')}}" target="_blank"> <i class="fa fa-home"></i> Home</a></li>
              <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
              <li class="breadcrumb-item active">User Profile</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">User Profile</h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
       
        <div class="row">
          <div class="col-12">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Profile Information</h3>
              </div>
              <!-- /.card-header -->
              @php
              $public_path = Helper::cdn_path('/uploads/media/');

              

              if(!empty($profile->contact_banner))
              {
                $contact_banner=Helper::fetch_photo($profile->contact_banner);
                $contact_banner  = $public_path . $contact_banner;
              }
              else
              {
                $contact_banner  = url('/uploads/media').'/no-image.png';
              }

              if(!empty($profile->user_icon))
              {
                $user_icon = Helper::fetch_photo($profile->user_icon);
                $user_icon  = $public_path . $user_icon;
              }
              else
              {
                $user_icon  = url('/uploads/media').'/no-image.png';
              }

              if(!empty($profile->testPhoto1))
              {
                $testPhoto1=Helper::fetch_photo($profile->testPhoto1);
                $testPhoto1  = $public_path . $testPhoto1;
              }
              else
              {
                $testPhoto1  = url('/uploads/media').'/no-image.png';
              }

              if(!empty($profile->testPhoto2))
              {
                $testPhoto2=Helper::fetch_photo($profile->testPhoto2);
                $testPhoto2  = $public_path . $testPhoto2;
              }
              else
              {
                $testPhoto2  = url('/uploads/media').'/no-image.png';
              }

              if(!empty($profile->testPhoto3))
              {
                $testPhoto3=Helper::fetch_photo($profile->testPhoto3);
                $testPhoto3  = $public_path . $testPhoto3;
              }
              else
              {
                $testPhoto3  = url('/uploads/media').'/no-image.png';
              }


              if(!empty($profile->fact_photo1))
              {
                $fact_photo1=Helper::fetch_photo($profile->fact_photo1);
                $fact_photo1  = $public_path . $fact_photo1;
              }
              else
              {
                $fact_photo1  = url('/uploads/media').'/no-image.png';
              }

              if(!empty($profile->fact_photo2))
              {
                $fact_photo2=Helper::fetch_photo($profile->fact_photo2);
                $fact_photo2  = $public_path . $fact_photo2;
              }
              else
              {
                $fact_photo2  = url('/uploads/media').'/no-image.png';
              }

              if(!empty($profile->fact_photo3))
              {
                $fact_photo3=Helper::fetch_photo($profile->fact_photo3);
                $fact_photo3  = $public_path . $fact_photo3;
              }
              else
              {
                $fact_photo3  = url('/uploads/media').'/no-image.png';
              }
              $user_id_enc  = Helper::simple_crypt($profile->user_id);

              @endphp
              <div class="card-body">
                <form method="post" action="{{route('user.update',$user_id_enc)}}">
                  @method('PUT')
                    {{ csrf_field()}}

                   

                  <div class="row"> 
                    {{-- <div class="col-md-5 col-sm-5 col-lg-5">
                      <h3 class="form-group-title">User Information</h3>
                      <p class="form-group-desc">Information of your website for customer</p>
                    </div> --}}
                    <div class="col-md-6 col-sm-6 col-lg-6">
                      <h3 class="form-group-title">User Information</h3>
                      <p class="form-group-desc">Information of your website for customer</p>
                        <div class="panel">
                          <div class="panel-body">
                            <div class="form-group">
                              <label class="">Introduce Yourself</label>
                              <textarea class="form-controls" placeholder="Itroduce Yourself" name="user_info" id="user_info">{{($profile->user_info)?$profile->user_info:""}}</textarea>
                            </div>
                            <div class="form-group">
                              <label>Profile Name</label>
                                    <input type="text" class="form-control" name="slug" id="slug" value="{{!empty($profile->slug)? $profile->slug : ''}}">
                            </div>
                            <div class="form-group">
                              <label>Your Slogan</label>
                                    <input type="text" class="form-control" name="slogan" id="slogan" value="{{!empty($profile->slogan)? $profile->slogan : ''}}">
                            </div>
                            
                          </div>
                        </div>
                    </div>


                    <div class="col-md-6 col-sm-6 col-lg-6">
                      <h3 class="form-group-title">Social Information</h3>
                        <p class="form-group-desc">How your customer can connect with you</p>
                      <div class="panel">
                        <div class="panel-body">
                            <div class="form-group">
                                <label><i class="fa fa-facebook"></i> Facebook Link</label>
                                <div class="form-controls">
                                    <input type="text" class="form-control" name="facebook" id="facebook" value="{{!empty($profile)? $profile->facebook : ''}}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label><i class="fa fa-twitter"></i> Twitter Link</label>
                                <div class="form-controls">
                                    <input type="text" class="form-control" name="twitter" id="twitter" value="{{!empty($profile)? $profile->twitter : ''}}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label><i class="fa fa-instagram"></i> Instagram Link</label>
                                <div class="form-controls">
                                    <input type="text" class="form-control" name="instagram" id="instagram" value="{{!empty($profile)? $profile->instagram : ''}}">
                                </div>
                            </div>

                            <div class="form-group form-group-image">
                              <label class="control-label">Profile Picture</label>
                              <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                                <div class="attach-demo" title="Change file"
                                 data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="user_icon" data-field3="iconmedia">
                                  <span id="iconmedia"class="circular-image"><img src="{{$user_icon}}" class="image-responsive" style="width:95px; height:95px; border-radius:50%;"></span>
                                </div>
                                <div class="upload-actions justify-content-between" v-show="value">
                                     <input type="hidden" name="user_icon" id="user_icon" v-model="value" value="{{!empty($profile->user_icon)? $profile->user_icon : ''}}">
                                </div>
                              </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <hr>
                 
                  <div class="row"> 
                      <div class="col-md-6 col-sm-6 col-lg-6">
                        <div class="panel">
                          <div class="panel-body">
                             <div class="form-group-item">
                                <div class="g-items">
                                  <div class="form-group form-group-image">
                                    <label class="control-label">Contact Banner</label>
                                    <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal" style="background: #fafbfc00;">

                                      <div class="attach-demo" title="Change file"
                                      data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="contact_banner" data-field3="contactmedia" style="max-height:100%">
                                        <span id="contactmedia"><img src="{{$contact_banner}}" class="image-responsive" style="width:140px"></span>
                                      </div>
                                      <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="contact_banner" id="contact_banner" v-model="value" value="{{!empty($profile->contact_banner)? $profile->contact_banner : ''}}">

                                      </div>
                                    </div>
                                  </div>
                                </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6 col-sm-6 col-lg-6">

                        <div class="panel">
                          
                          <div class="panel-title"><strong>Image Gallery</strong></div>
                          <div class="panel-body">
                            <div class="dungdt-upload-multiple active">
                            <div class="attach-demo d-flex" id="gallerymedia" data-field="multiple"></div>

                              <!-- {{-- Remove attach-demo class by Ravi --}}
                              {{-- <div class="attach-demo d-flex" id="gallerymedia" data-field="multiple" > --}} -->

                                <div class="d-flex" style="overflow:scroll;"  id="gallerymedia" data-field="multiple" >
                              @php 
                             
                              if(!empty($profile->gallery))
                              {
                                $arr=json_decode($profile->gallery);
                                foreach($arr as $imgV)
                                {
                                  $img=Helper::fetch_photo($imgV);
                                    $image  = $public_path.$img;
                                    echo '<div class="image-item m-2">
                                            <div class="inner ">
                                              <img src="'.$image.'" style="width:170px;height:170px">
                                            </div>
                                        </div>';
                                }
                              }
                              @endphp
                              </div>
                            </div>

                            <div class="upload-box" v-show="!value">
                              <input type="hidden" name="gallery[]" id="gallery" value="{{substr(json_encode($profile->gallery), 2, -2)}}">
                              <div class="text-left">
                                <span class="btn btn-info btn-sm btn-field-upload attach-demo"  data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="multiple" data-upload="{{route('media.getmultiplemedia')}}" id="multiinput" data-field2="gallery" data-field3="gallerymedia"><i class="fa fa-plus-circle"></i> Select images</span>
                              </div>
                            </div>
                      </div>
                      
                    </div>
                    
                  </div>

                </div>
                  <hr>



                  <div class="row">
                    <div class="col-md-6 col-sm-6 col-lg-6">
                      <div class="panel">
                          <div class="panel-body">
                            
                              <div class="form-group">
                                <label>Whatsapp Number</label>
                                <div class="form-controls">
                                  <input type="number" class="form-control" name="phone" id="phone" value="{{!empty($profile)? $profile->phone : ''}}" required />
                                </div>
                              </div>
                            
                            
                              <div class="form-group">
                                <label>Contact Number</label>
                                <div class="form-controls">
                                  <input type="number" class="form-control" name="phone" id="phone" value="{{!empty($profile)? $profile->phone : ''}}" required />
                                </div>
                              </div>
                          </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-6">
                      <div class="panel">
                          <div class="panel-body">
                            
                              <div class="form-group">
                                <label>Email</label>
                                <div class="form-controls">
                                  <input type="email" class="form-control" name="email" id="email" value="{{!empty($profile)? $profile->email : ''}}" readonly />
                                </div>
                              </div>
                            
                            
                              <div class="form-group">
                                <label>Contact Name</label>
                                <div class="form-controls">
                                  <input type="text" class="form-control" name="name" id="name" value="{{!empty($profile)? $profile->name : ''}}"/>
                                </div>
                              </div>
                          </div>
                        </div>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-md-6 col-sm-6 col-lg-6">
                      <div class="panel">
                          <div class="panel-body">
                            
                            <div class="form-group">
                              <label>Fact Title 1</label>
                              <div class="form-controls">
                                <input type="text" class="form-control" name="fact_title1" id="fact_title1" value="{{!empty($profile->fact_title1)? $profile->fact_title1 : ''}}" />
                              </div>
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Fact Photo 1</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="fact_photo1" data-field3="factPhoto1">
                                    <span id="factPhoto1"><img src="{{$fact_photo1}}" class="image-responsive" style="width:40%;"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="fact_photo1" id="fact_photo1" v-model="value" value="{{!empty($profile->fact_photo1)? $profile->fact_photo1 : ''}}">
                                     
                                  </div>
                                </div>
                            </div>
                            <div class="form-group">
                              <label>Fact Title 2</label>
                              <div class="form-controls">
                                <input type="text" class="form-control" name="fact_title2" id="fact_title2" value="{{!empty($profile->fact_title2)? $profile->fact_title2 : ''}}" />
                              </div>
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Fact Photo 2</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="fact_photo2" data-field3="factPhoto2">
                                    <span id="factPhoto2"><img src="{{$fact_photo2}}" class="image-responsive" style="width:40%;"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="fact_photo2" id="fact_photo2" v-model="value" value="{{!empty($profile->fact_photo2)? $profile->fact_photo2 : ''}}">
                                     
                                  </div>
                                </div>
                            </div>
                            <div class="form-group">
                              <label>Fact Title 3</label>
                              <div class="form-controls">
                                <input type="text" class="form-control" name="fact_title3" id="fact_title3" value="{{!empty($profile->fact_title3)? $profile->fact_title3 : ''}}" />
                              </div>
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Fact Photo 3</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="fact_photo3" data-field3="factPhoto3">
                                    <span id="factPhoto3"><img src="{{$fact_photo3}}" class="image-responsive" style="width:40%;"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="fact_photo3" id="fact_photo3" v-model="value" value="{{!empty($profile->fact_photo3)? $profile->fact_photo3 : ''}}">
                                     
                                  </div>
                                </div>
                            </div>
                          </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-6">
                      <div class="panel">
                          <div class="panel-body">
                            <div class="form-group">
                              <label>Testimonial 1</label>
                              <div class="form-controls">
                                <input type="text" class="form-control" name="test_name1" id="test_name1" value="{{!empty($profile->test_name1)? $profile->test_name1 : ''}}" />
                              </div>
                            </div>
                            <div class="form-group">
                              <label>Description 1</label>
                              <div class="form-controls">
                                <textarea type="text" class="form-control" name="test_desc1" id="test_desc1" maxlength="300">{{!empty($profile->test_desc1)? $profile->test_desc1 : ''}}</textarea>
                              </div>
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Test Photo 1</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="testPhoto1" data-field3="tp1">
                                    <span id="tp1"><img src="{{$testPhoto1}}" class="image-responsive" style="width:40%;"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="testPhoto1" id="testPhoto1" v-model="value" value="{{!empty($profile->testPhoto1)? $profile->testPhoto1 : ''}}">
                                     
                                  </div>
                                </div>
                            </div>
                            <div class="form-group">
                              <label>Testimonial 2</label>
                              <div class="form-controls">
                                <input type="text" class="form-control" name="test_name2" id="test_name2" value="{{!empty($profile->test_name2)? $profile->test_name2 : ''}}" />
                              </div>
                            </div>
                            <div class="form-group">
                              <label>Description 2</label>
                              <div class="form-controls">
                                <textarea type="text" class="form-control" name="test_desc2" id="test_desc2" maxlength="300">{{!empty($profile->test_desc2)? $profile->test_desc2 : ''}}</textarea>
                              </div>
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Test Photo 2</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="testPhoto2" data-field3="tp2">
                                    <span id="tp2"><img src="{{$testPhoto2}}" class="image-responsive" style="width:40%;"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="testPhoto2" id="testPhoto2" v-model="value" value="{{!empty($profile->testPhoto2)? $profile->testPhoto2 : ''}}">
                                     
                                  </div>
                                </div>
                            </div>
                            <div class="form-group">
                              <label>Testimonial 3</label>
                              <div class="form-controls">
                                <input type="text" class="form-control" name="test_name3" id="test_name3" value="{{!empty($profile->test_name3)? $profile->test_name3 : ''}}" />
                              </div>
                            </div>
                            <div class="form-group">
                              <label>Description 3</label>
                              <div class="form-controls">
                                <textarea type="text" class="form-control" name="test_desc3" id="test_desc3" maxlength="300">{{!empty($profile->test_desc3)? $profile->test_desc3 : ''}}</textarea>
                              </div>
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Test Photo 3</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="testPhoto3" data-field3="tp3">
                                    <span id="tp3"><img src="{{$testPhoto3}}" class="image-responsive" style="width:40%;"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="testPhoto3" id="testPhoto3" v-model="value" value="{{!empty($profile->testPhoto3)? $profile->testPhoto3 : ''}}">
                                     
                                  </div>
                                </div>
                            </div>
                          </div>
                        </div>
                    </div>
                  </div>
                  <hr>
                  <div class="card-footer">
                     <input type="hidden" name="page" id="page" value="profile" />
                      <div class="d-flex justify-content-center">
                      <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Update Profile">
                    </div>
                  </div>
                </form>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
        <!-- /.row -->
      </div>
    </section>
    <!-- /.content -->

  </div>
<script>
   $(document).ready(function() {
    $('#user_info').summernote({
        toolbar: [
        // [groupName, [list of button]]
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']]
        ]     
   });

    
  });
</script>
  <!-- /.content-wrapper -->
@include('admin.layout.footer')