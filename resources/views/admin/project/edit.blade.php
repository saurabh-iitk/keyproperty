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
              <li class="breadcrumb-item active"><a href="{{route('project.index')}}">Project List</a></li>
              <li class="breadcrumb-item active">Update Project</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Update Project</h1>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card card-info">
              <div class="card-header">
                  <h1 class="card-title">Update Project Information</h1>
              </div>
              <form method="post" action="{{route('project.update',$project_data->id)}}" enctype="multipart/form-data">
                @method('PUT')
              {{ csrf_field()}}
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="panel">
                        <div class="panel-title"><strong>Project Content</strong></div>
                          <div class="panel-body">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" id="title" value="{{!empty($project_data->title)?$project_data->title:''}}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="control-label">Content</label>
                                <textarea class="form-controls" placeholder="Itroduce Yourself" name="content" id="content">{{!empty($project_data->content)?$project_data->content:''}}</textarea>
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Project Banner</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="banner" data-field3="bannermedia">
                                    <span id="bannermedia"><img src="{{url('/')}}/uploads/media/{{!empty($project_data->banner)?Helper::fetch_photo($project_data->banner):'no-image.png'}}" class="image-responsive"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="banner" id="banner" value="{{!empty($project_data->banner)?$project_data->banner:''}}">
                                     
                                  </div>
                                </div>
                            </div>
                          </div>
                      </div>
                      <div class="panel">
                          <div class="panel-title"><strong>Pricing</strong></div>
                          <div class="panel-body">
                            <div class="row">
                              <div class="col-lg-12">
                                  <lable>Min. Budget</lable>
                                    <input type="text" name="min_price" id="min_price" class="form-control" value="{{!empty($project_data->min_price)?$project_data->min_price:''}}">
                                    <lable>Max. Budget</lable>
                                    <input type="text" name="max_price" id="max_price" class="form-control" value="{{!empty($project_data->max_price)?$project_data->max_price:''}}">
                            
                          </div>
                            </div>
                          </div>
                      </div>
                      <div class="panel">
                          <div class="panel-title"><strong>Project Size</strong></div>
                          <div class="panel-body">
                            <div class="row">
                              <div class="col-lg-12">

                                    <input type="text" name="project_size" id="project_size" class="form-control" value="{{!empty($project_data->project_size)?$project_data->project_size:''}}">

                              </div>
                            </div>
                          </div>
                      </div>
                      <div class="panel">
                            <div class="panel-title"><strong>Locations</strong></div>
                              <div class="panel-body">
                                  <div class="form-group">
                                    <select name="state_id" id="state_id" class="form-control" required data-url="{{route('fetchCity')}}">
                                        <option>-- Please Choose State --</option>
                                        @php
                                          foreach($state_data as $state){
                                        @endphp
                                        <option value="{{$state->state_id}}" {{($project_data->state_id==$state->state_id)?'selected':''}}>{{$state->state}}</option>
                                        @php
                                          }
                                        @endphp
                                    </select>
                                  </div>
                                  <div class="form-group" id="city">
                                    <select name="city_id" id="city_id" class="form-control" required>
                                        <option value="{{!empty($project_data->city_id)?$project_data->district_id:''}}">{{!empty($project_data->city_id)?$project_data->districts:''}}</option>
                                    </select>
                                  </div>
                                  <div class="form-group">
                                      <label class="control-label">Real address</label>
                                      <input type="text" name="address" id="address" class="form-control" value="{{!empty($project_data->address)?$project_data->address:''}}">
                                  </div>
                                   <div class="form-group">
                                    <label class="control-label">The Geographic coordinate</label>
                                    <div class="control-map-group">
                                       <div id="map"></div>
                                    </div>
                                    <div class="g-control">
                                        <div class="form-group">
                                          <label>Latitude:</label>
                                          <input type="text" name="map_lat" class="form-control" value="{{!empty($project_data->map_lat)?$project_data->map_lat:''}}">
                                        </div>
                                        <div class="form-group">
                                          <label>Map Longitude:</label>
                                          <input type="text" name="map_lng" class="form-control" value="{{!empty($project_data->map_lng)?$project_data->map_lng:''}}">
                                        </div>
                                      </div>
                                  </div>
                                
                              </div>
                      </div>
                         
                    </div>
                      <div class="col-md-6">
                        <div class="panel">
                            <div class="panel-title"><strong>Keyproperty Assurity</strong></div>
                            <div class="panel-body">
                                <div class="form-switch">
                                    <label>
                                        <input type="checkbox" name="is_assured" value="1"{{!empty($project_data->is_assured==1)?'checked':''}}> Assured Project
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="panel">
                        <div class="panel-title"><strong>Seo Manager</strong></div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group  ">
                                        <label class="control-label">
                                            Allow search engines to show this service in search results?
                                        </label>
                                        <select name="seo_index" id="seo_index" class="form-control">
                                            <option value="1" {{($project_data->seo_index==1)?'selected':''}}>Yes</option>
                                            <option value="0" {{($project_data->seo_index==0)?'selected':''}}>No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <ul class="nav nav-tabs" data-condition="seo_index:is(1)">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#seo_1">General Options</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#seo_2">Share Facebook</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#seo_3">Share Twitter</a>
                                </li>
                            </ul>
                            <div class="tab-content" data-condition="seo_index:is(1)">
                                <div class="tab-pane active" id="seo_1">
                                      <div class="form-group">
                                        <label class="control-label">Seo Tag</label>
                                        <input type="text" name="seo_tag" id="seo_tag" class="form-control" value="{{$project_data->seo_tag}}">
                                    </div>
                                      <div class="form-group">
                                        <label class="control-label">Seo Meta Information</label>
                                        <input type="text" name="seo_meta" id="seo_meta" class="form-control" value="{{$project_data->seo_meta}}">
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Seo Description</label>
                                        <textarea name="seo_desc" id="seo_desc" rows="3" class="form-control">{{$project_data->seo_desc}}</textarea>
                                    </div>
                                <div class="form-group form-group-image">
                                <label class="control-label">SEO Image</label>
                                  <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">

                                    <div class="attach-demo" title="Change file"
                                    data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="seo_file" data-field3="seomedia">
                                    <span id="seomedia"><img src="{{url('/')}}/uploads/media/{{!empty($project_data->seo_image)?Helper::fetch_photo($project_data->seo_image):'no-image.png'}}" class="image-responsive"></span>
                                    </div>
                                    <div class="upload-actions justify-content-between" v-show="value">
                                    <input type="hidden" name="seo_file" id="seo_file" value="{{!empty($project_data->seo_image)?$project_data->seo_image:''}}">

                                    </div>
                                  </div>
                                </div>
                                </div>
                                @php
                                $share=json_decode($project_data->seo_share);
                                print_r($share);
                                @endphp
                                <div class="tab-pane" id="seo_2">
                                  <div class="form-group">
                                      <label class="control-label">Facebook Title</label>
                                      <input type="text" name="facebook_title" class="form-control" value="{{$project_data->facebook_title}}">
                                  </div>
                                  <div class="form-group">
                                      <label class="control-label">Facebook Description</label>
                                      <textarea name="facebook_desc" rows="3" class="form-control" >{{$project_data->facebook_desc}}</textarea>
                                  </div>
                                 
                                </div>
                                <div class="tab-pane" id="seo_3">
                                  <div class="form-group">
                                    <label class="control-label">Twitter Title</label>
                                    <input type="text" name="twitter_title" class="form-control" value="{{$project_data->twitter_title}}">
                                  </div>
                                  <div class="form-group">
                                    <label class="control-label">Twitter Description</label>
                                    <textarea name="twitter_desc" rows="3" class="form-control">{{$project_data->twitter_desc}}</textarea>
                                  </div>
                                  
                                </div>
                            </div>
                        </div>
                        </div>    
                        <div class="panel">
                          <div class="card-footer">
                            <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Update Project">
                          </div>
                        </div>
                      </div>
                  </div>
                 
                </div>
              </form>
            </div>
        </div>    
    </section>
    <!-- /.content -->
    
    <!-- /.content -->
  </div>
  <script>
   $(document).ready(function() {
    $('#content').summernote({
          toolbar: [
        // [groupName, [list of button]]
            ['style', ['fontname','bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['paragraph']],
            ['height', ['height']],
            ['view', ['fullscreen', 'codeview', 'help']],
            ['height', ['height']],
            ['table']
        ]    
   });

    
  });
</script>
<script>
  function initMap() {
  var center = {lat: {{!empty($project_data->map_lat)?$project_data->map_lat:''}}, lng: {{!empty($project_data->map_lng)?$project_data->map_lng:''}}};
  var map = new google.maps.Map(document.getElementById('map'), {
    zoom: 15,
    center: center,
  });
    var locations = [
       ['<strong>Fasttrack</strong><br>Bhopal,West Bengal (WB)', {{!empty($project_data->map_lat)?$project_data->map_lat:''}}, {{!empty($project_data->map_lng)?$project_data->map_lng:''}}]
    ];
  var infowindow =  new google.maps.InfoWindow({});
  var marker, count;
  for (count = 0; count < locations.length; count++) {
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[count][1], locations[count][2]),
        map: map,
        title: locations[count][0]
      });
    google.maps.event.addListener(marker, 'click', (function (marker, count) {
          return function () {
            infowindow.setContent(locations[count][0]);
            infowindow.open(map, marker);
          }
        })(marker, count));
    }
}
</script>

@include('admin.layout.footer')