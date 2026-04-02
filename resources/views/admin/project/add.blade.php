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
              <li class="breadcrumb-item active">Add Project</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Add Project</h1>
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
                  <h1 class="card-title">Add new Project</h1>
              </div>
              <form method="post" action="{{route('project.store')}}" enctype="multipart/form-data">
              {{ csrf_field()}}
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="panel">
                        <div class="panel-title"><strong>Project Content</strong></div>
                          <div class="panel-body">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" id="title" placeholder="Name of the project" class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="control-label">Content</label>
                                <textarea class="form-controls" placeholder="Itroduce Yourself" name="content" id="content"></textarea>
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Project Banner</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="banner" data-field3="bannermedia">
                                    <span id="bannermedia"><img src="{{url('/')}}/uploads/media/no-image.png" class="image-responsive" style="width:40%;"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="banner" id="banner" v-model="value">
                                     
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
                                    <input type="text" name="min_price" id="min_price" class="form-control" placeholder="Minimum Budget Price (Example 44.25 Lac)">
                                    <lable>Max. Budget</lable>
                                    <input type="text" name="max_price" id="max_price" class="form-control" placeholder="Maximum Budget Price (Example 1.27 Cr)">
                            
                          </div>
                            </div>
                          </div>
                      </div>
                      <div class="panel">
                          <div class="panel-title"><strong>Project Size</strong></div>
                          <div class="panel-body">
                            <div class="row">
                              <div class="col-lg-12">

                                    <input type="text" name="project_size" id="project_size" class="form-control" placeholder="Define Project size">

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
                                        <option value="{{$state->state_id}}">{{$state->state}}</option>
                                        @php
                                          }
                                        @endphp
                                    </select>
                                  </div>
                                  <div class="form-group" id="city">
                                    <select name="city_id" id="city_id" class="form-control" required>
                                        <option>-- Please Choose City --</option>
                                    </select>
                                  </div>
                                  <div class="form-group">
                                      <label class="control-label">Real address</label>
                                      <input type="text" name="address" id="address" class="form-control" placeholder="Real address">
                                  </div>
                                  <div class="form-group">
                                    <label class="control-label">The Geographic coordinate</label>
                                    <div class="control-map-group">
                                       <div id="map"></div>
                                      <div class="g-control">
                                        <div class="form-group">
                                          <label>Latitude:</label>
                                          <input type="text" name="map_lat" id="map_lat" class="form-control">
                                        </div>
                                        <div class="form-group">
                                          <label>Map Longitude:</label>
                                          <input type="text" name="map_lng" id="map_lng" class="form-control">
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                
                              </div>
                      </div>
                         
                    </div>
                      <div class="col-md-6">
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
                                              <option value="1">Yes</option>
                                              <option value="0">No</option>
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
                                          <label class="control-label">Seo Title</label>
                                          <input type="text" name="seo_title" id="seo_title" class="form-control" placeholder="Leave blank to use seo title">
                                      </div>
                                        <div class="form-group">
                                          <label class="control-label">Seo Tag</label>
                                          <input type="text" name="seo_tag" id="seo_tag" class="form-control" placeholder="Leave blank to use seo tag">
                                      </div>
                                        <div class="form-group">
                                          <label class="control-label">Seo Meta Information</label>
                                          <input type="text" name="seo_meta" id="seo_meta" class="form-control" placeholder="Leave blank to use seo meta">
                                      </div>
                                      <div class="form-group">
                                          <label class="control-label">Seo Description</label>
                                          <textarea name="seo_desc" id="seo_desc" rows="3" class="form-control" placeholder="Enter description..."></textarea>
                                      </div>
                                  <div class="form-group form-group-image">
                                  <label class="control-label">SEO Image</label>
                                    <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">

                                      <div class="attach-demo" title="Change file"
                                      data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="seo_file" data-field3="seomedia">
                                      <span id="seomedia"><img src="{{url('/')}}/uploads/media/no-image.png" class="image-responsive" style="width:40%;"></span>
                                      </div>
                                      <div class="upload-actions justify-content-between" v-show="value">
                                      <input type="hidden" name="seo_file" id="seo_file" v-model="value">

                                      </div>
                                    </div>
                                  </div>
                                  </div>
                                  <div class="tab-pane" id="seo_2">
                                    <div class="form-group">
                                        <label class="control-label">Facebook Title</label>
                                        <input type="text" name="facebook_title" class="form-control" placeholder="Enter title...">
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Facebook Description</label>
                                        <textarea name="facebook_desc" rows="3" class="form-control" placeholder="Enter description..."></textarea>
                                    </div>
                                   
                                  </div>
                                  <div class="tab-pane" id="seo_3">
                                    <div class="form-group">
                                      <label class="control-label">Twitter Title</label>
                                      <input type="text" name="twitter_title" class="form-control" placeholder="Enter title...">
                                    </div>
                                    <div class="form-group">
                                      <label class="control-label">Twitter Description</label>
                                      <textarea name="twitter_desc" rows="3" class="form-control" placeholder="Enter description..."></textarea>
                                    </div>
                                    
                                  </div>
                              </div>
                          </div>
                      </div> 
                        <div class="panel">
                          <div class="card-footer">
                            <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Add Project">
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

@include('admin.layout.footer')