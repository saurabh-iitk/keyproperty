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
              <li class="breadcrumb-item active">General Settings</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">General Settings</h1>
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
                <h3 class="card-title">Detail Information</h3>
              </div>
              <!-- /.card-header -->
              @php
              if(!empty($profile->icon)){
                $icon=Helper::fetch_photo($profile->icon);
              }else{
                $icon='no-image.png';
              }
              if(!empty($profile->logo)){
                $logo=Helper::fetch_photo($profile->logo);
              }else{
                $logo='no-image.png';
              }
              if(!empty($profile->logo_tranparent)){
                $logo_tranparent=Helper::fetch_photo($profile->logo_tranparent);
              }else{
                $logo_tranparent='no-image.png';
              }
              if(!empty($profile->contact_banner)){
                $contact_banner=Helper::fetch_photo($profile->contact_banner);
              }else{
                $contact_banner='no-image.png';
              }

              @endphp
              <div class="card-body">
                <form method="post" action="{{route('user.update',$profile->id)}}">
                  @method('PUT')
                  {{ csrf_field()}}
                  @php $id=Auth::user()->id; @endphp
                  @if($id==1)
                    <div class="row">
                    <div class="col-md-5 col-sm-5 col-lg-5">
                    <h3 class="form-group-title">Site Information</h3>
                    <p class="form-group-desc">Information of your website for customer</p>
                    </div>
                    <div class="col-md-7 col-sm-7 col-lg-7">
                    <div class="panel">
                    <div class="panel-body">
                      <div class="form-group">
                        <label class="">Site title</label>
                        <div class="form-controls">
                            <input type="text" class="form-control" name="site_title" id="site_title" value="{{!empty($profile)? $profile->site_title : ''}}">
                        </div>
                      </div>
                      <div class="form-group">
                        <label>Site Desc</label>
                        <div class="form-controls">
                            <textarea name="site_desc" id="site_desc" class="form-control" cols="30" rows="7">{{!empty($profile)? $profile->site_desc : ''}}</textarea>
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="">Favicon</label>
                          <div class="form-group form-group-image">
                                    <label class="control-label">Website Fevicon</label>
                                    <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">

                                      <div class="attach-demo" title="Change file"
                                      data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="icon" data-field3="feviconmedia">
                                        <span id="feviconmedia"><img src="{{url('/')}}/uploads/media/{{$icon}}" class="image-responsive" style="width:40%;"></span>
                                      </div>
                                      <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="icon" id="icon" v-model="value" value="{{!empty($profile->icon)? $profile->icon : ''}}">

                                      </div>
                                    </div>
                          </div>
                      </div>
                     
                    </div>
                    </div>
                    </div>
                    </div>
                  @endif
                    <hr>
                    <div class="row">
                    <div class="col-md-5 col-sm-5 col-lg-5">
                    <h3 class="form-group-title">Social Information</h3>
                    <p class="form-group-desc">How your customer can connect with you</p>
                    </div>
                    <div class="col-md-7 col-sm-7 col-lg-7">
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
                        </div>
                    </div>
                    </div>
                    </div>
                  @php $id=Auth::user()->id; @endphp
                  @if($id==1)
                    <hr>
                    <div class="row">
                    <div class="col-md-5 col-sm-5 col-lg-5">
                    <h3 class="form-group-title">Header & Footer Settings</h3>
                    <p class="form-group-desc">Change your options</p>
                    </div>
                    <div class="col-md-7 col-sm-7 col-lg-7">
                    <div class="panel">
                    <div class="panel-body">
                      <div class="form-group">
                        <label>Logo</label>
                        <div class="form-group form-group-image">
                                    <label class="control-label">Website Logo</label>
                                    <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">

                                      <div class="attach-demo" title="Change file"
                                      data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="logo" data-field3="logomedia">
                                        <span id="logomedia"><img src="{{url('/')}}/uploads/media/{{$logo}}" class="image-responsive" style="width:40%;"></span>
                                      </div>
                                      <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="logo" id="logo" v-model="value" value="{{!empty($profile->logo)? $profile->logo : ''}}">

                                      </div>
                                    </div>
                          </div>
                      </div>
                      <div class="form-group">
                        <label>Logo Transparent</label>
                          <div class="form-group form-group-image">
                                    <label class="control-label">Website Logo Transparent</label>
                                    <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">

                                      <div class="attach-demo" title="Change file"
                                      data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="logo_tranparent" data-field3="logo_tranparentmedia">
                                        <span id="logo_tranparentmedia"><img src="{{url('/')}}/uploads/media/{{$logo_tranparent}}" class="image-responsive" style="width:40%;"></span>
                                      </div>
                                      <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="logo_tranparent" id="logo_tranparent" v-model="value" value="{{!empty($profile->logo_tranparent)? $profile->logo_tranparent : ''}}">

                                      </div>
                                    </div>
                          </div>
                      </div>
                      
                    </div>
                    </div>
                    </div>
                    </div>
                  @endif
                    <hr>
                    <div class="row">
                    <div class="col-md-5 col-sm-5 col-lg-5">
                    <h3 class="form-group-title">Contact Information</h3>
                    <p class="form-group-desc">How your customer can contact to you</p>
                    </div>
                    <div class="col-md-7 col-sm-7 col-lg-7">
                    <div class="panel">
                    <div class="panel-body">
                       <div class="form-group-item">
                          <div class="g-items">
                                <div class="form-group form-group-image">
                                    <label class="control-label">Contact Banner</label>
                                    <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">

                                      <div class="attach-demo" title="Change file"
                                      data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="contact_banner" data-field3="contactmedia">
                                        <span id="contactmedia"><img src="{{url('/')}}/uploads/media/{{$contact_banner}}" class="image-responsive" style="width:40%;"></span>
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
                    </div>
                    <hr>
                   <div class="row">
                    <div class="col-md-6 col-sm-6 col-lg-6">
                      <div class="panel">
                          <div class="panel-body">
                            
                              <div class="form-group">
                                <label>Whatsapp Number</label>
                                <div class="form-controls">
                                  <input type="number" class="form-control" name="whatsapp" id="whatsapp" value="{{!empty($profile)? $profile->whatsapp : ''}}" required />
                                </div>
                              </div>
                            
                            
                              <div class="form-group">
                                <label>Contact Number</label>
                                <div class="form-controls">
                                  <input type="number" class="form-control" name="contact" id="contact" value="{{!empty($profile)? $profile->contact : ''}}" required />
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
                                  <input type="text" class="form-control" name="contact_name" id="contact_name" value="{{!empty($profile)? $profile->contact_name : ''}}"/>
                                </div>
                              </div>
                          </div>
                        </div>
                    </div>
                  </div>
                    <hr>
                    <div class="row">
                    <div class="col-md-12 col-sm-12 col-lg-12">
                      <div class="panel">
                          <div class="panel-body">
                            @php $settings=Helper::getMapKey(); @endphp
                              <div class="form-group">
                                <label>Google Map Key</label>
                                <div class="form-controls">
                                  <input type="text" class="form-control" name="map_key" id="map_key" value="{{$settings->map_key}}" required />
                                </div>
                              </div>
                            
                          </div>
                      </div>
                    </div>
                  </div>
                    <hr>
                    <div class="card-footer">
                      <input type="hidden" name="page" id="page" value="detail" />
                    <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Update Setting">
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
    $('#site_desc').summernote({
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