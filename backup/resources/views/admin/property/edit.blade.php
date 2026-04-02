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
              <li class="breadcrumb-item active"><a href="{{route('property.index')}}">Property List</a></li>
              <li class="breadcrumb-item active">Update Property</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Update Property</h1>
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
                  <h1 class="card-title">Upadte new property</h1>
              </div>
              <form method="post" action="{{route('property.update',$property_data->id)}}" enctype="multipart/form-data">
              @method('PUT')
              {{ csrf_field()}}
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-9">
                      <div class="panel">
                        <div class="panel-title"><strong>Property Content</strong></div>
                          <div class="panel-body">
                                
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" id="title" value="{{!empty($property_data->title)?$property_data->title:''}}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Property Code</label>
                                <input type="text" name="code" id="code" value="{{!empty($property_data->code)?$property_data->code:''}}" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Short Description</label>
                                <textarea class="form-control" placeholder="Short Description" name="short_content" id="short_content">{{!empty($property_data->short_content)?$property_data->short_content:''}}</textarea>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Description</label>
                                <textarea class="form-controls" placeholder="Itroduce Yourself" name="content" id="content">{{!empty($property_data->content)?$property_data->content:''}}</textarea>
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Floor Plan </label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="floor_plan" data-field3="floormedia">
                                    <span id="floormedia"><img src="{{url('/')}}/uploads/media/{{!empty($property_data->floor_plan)?Helper::fetch_photo($property_data->floor_plan):'no-image.png'}}" class="image-responsive"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="floor_plan" id="floor_plan" value="{{!empty($property_data->floor_plan)?$property_data->floor_plan:''}}">
                                     
                                  </div>
                                </div>
                            </div>
                            <div class="form-group">
                              <label class="control-label">Brochure link</label>
                              <input type="text" name="brochure_link" id="brochure_link" class="form-control" value="{{!empty($property_data->brochure_link)?$property_data->brochure_link:''}}">
                            </div>
                            <div class="form-group">
                              <label class="control-label">Youtube Video</label>
                              <input type="text" name="youtube_link" id="youtube_link" class="form-control" value="{{!empty($property_data->youtube_link)?$property_data->youtube_link:''}}">
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Video Background</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="video_file" data-field3="videomedia">
                                    <span id="videomedia"><img src="{{url('/')}}/uploads/media/{{!empty($property_data->video_file)?Helper::fetch_photo($property_data->video_file):'no-image.png'}}" class="image-responsive"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="video_file" id="video_file" value="{{!empty($property_data->video_file)?$property_data->video_file:''}}">
                                     
                                  </div>
                                </div>
                            </div>
                            <div class="panel">
                                <div class="panel-title"><strong>Gallery</strong></div>
                                <div class="panel-body">
                                  <div class="dungdt-upload-multiple active">
                                    <div class="attach-demo d-flex" id="gallerymedia" data-field="multiple">
                                    @php if(!empty($property_data->gallery)){
                                     $arr=json_decode($property_data->gallery);
                                     //$str_arr = explode (",", $property_data->gallery);
                                     foreach($arr as $imgV){
                                        $img=Helper::fetch_photo($imgV);
                                    
                                      echo '<div class="image-item"><div class="inner"><img src="http://localhost:8000/uploads/media/'.$img.'" style="width:300px;height:200px;"></div></div>';
                                     }
                                     
                                 
                                    }
                                    @endphp
                                    </div>
                                  </div>
                                  <div class="upload-box" v-show="!value">
                                    <input type="hidden" name="gallery[]" id="gallery" value="{{substr(json_encode($property_data->gallery), 2, -2)}}">
                                    <div class="text-left">
                                      <span class="btn btn-info btn-sm btn-field-upload attach-demo"  data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="multiple" data-upload="{{route('media.getmultiplemedia')}}" id="multiinput" data-field2="gallery" data-field3="gallerymedia"><i class="fa fa-plus-circle"></i> Select images</span>
                                    </div>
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
                               <div class="terms-scrollable">
                                @php
                                  foreach($bhk_data as $bhk){
                                   $arr=json_decode($property_data->bhk_id);
                                   if(!empty($arr)){
                                         if(in_array($bhk->id, $arr)){
                                            $chk="checked"; 
                                            $price_data=Helper::fetchbhkPrice($bhk->id,$property_data->id,$property_data->user_id);
                                            $price=$price_data->amount;
                                             if($price_data->price_status==$price_data->bhk_id){
                                                $def="checked";
                                              }else{
                                                $def="";
                                              }
                                          }else{
                                            $chk="";
                                            $price="";
                                            $def="";
                                          }
                                      }else{
                                        $chk="";
                                        $price="";
                                        $def="";
                                      }
                                      
                                @endphp
                                  <label class="term-item">
                                    <input type="checkbox" name="bhk[]" value="{{$bhk->id}}" {{$chk}}>
                                    <span class="term-name">{{$bhk->name}}</span>
                                    &nbsp;
                                    <input type="number" step="any" min="0" name="price{{$bhk->id}}" class="term-name" placeholder="{{$bhk->name}} Price" value="{{$price}}">
                                    &nbsp;
                                    <input type="radio" name="default" class="term-name" value="{{$bhk->id}}" required {{$def}}> Tick <i class="fa fa-check-circle-o"></i> Default for listing
                                  </label>
                                
                                @php
                                  }
                                @endphp
                              </div>
                               
                              </div>
                            </div>
                          </div>
                      </div>
                      <div class="panel">
                          <div class="panel-title"><strong>Extra Info</strong></div>
                          <div class="panel-body">
                              <div class="row">
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>No. Bed</label>
                                          <input type="number" placeholder="Example: 3" name="no_bed" id="no_bed" class="form-control" min="0" value="{{$property_data->no_bed}}">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>No. Bathroom</label>
                                          <input type="number" placeholder="Example: 5" name="no_bathroom" id="no_bathroom" class="form-control" min="0" value="{{$property_data->no_bathroom}}">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Square</label>
                                          <input type="number" placeholder="Example: 100" name="square" id="square" class="form-control" min="0" value="{{$property_data->square}}">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Garages</label>
                                          <input type="number" placeholder="Example: 100" name="no_garage" id="no_garage" class="form-control" min="0" value="{{$property_data->no_garage}}">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Year built</label>
                                          <input type="number" placeholder="Example: 2020" name="year_built" id="year_built" class="form-control" min="0" value="{{$property_data->year_built}}">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Area</label>
                                          <input type="number" placeholder="Example: 100" name="area" id="area" class="form-control" min="0" value="{{$property_data->area}}">
                                      </div>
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
                                        <option value="{{$state->state_id}}" {{($property_data->state_id==$state->state_id)?'selected':''}}>{{$state->state}}</option>
                                        @php
                                          }
                                        @endphp
                                    </select>
                                  </div>
                                  <div class="form-group" id="city">
                                    <select name="city_id" id="city_id" class="form-control" required>
                                        <option value="{{!empty($property_data->city_id)?$property_data->district_id:''}}">{{!empty($property_data->city_id)?$property_data->districts:''}}</option>
                                    </select>
                                  </div>
                                  <div class="form-group">
                                      <label class="control-label">Pincode</label>
                                      <input type="text" name="pincode" id="pincode" class="form-control" value="{{!empty($property_data->pincode)?$property_data->pincode:''}}">
                                  </div>
                                  <div class="form-group">
                                      <label class="control-label">Real address</label>
                                      <input type="text" name="address" id="address" class="form-control" value="{{!empty($property_data->address)?$property_data->address:''}}">
                                  </div>
                                  <div class="form-group">
                                    <label class="control-label">The Geographic coordinate</label>
                                    <div class="control-map-group">
                                       <div id="map"></div>
                                      <div class="g-control">
                                        <div class="form-group">
                                          <label>Latitude:</label>
                                          <input type="text" name="map_lat" class="form-control" value="{{!empty($property_data->map_lat)?$property_data->map_lat:''}}">
                                        </div>
                                        <div class="form-group">
                                          <label>Map Longitude:</label>
                                          <input type="text" name="map_lng" class="form-control" value="{{!empty($property_data->map_lng)?$property_data->map_lng:''}}">
                                        </div>
                                      </div>
                                    </div>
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
                                              <option value="1" {{($property_data->seo_index==1)?'selected':''}}>Yes</option>
                                              <option value="0" {{($property_data->seo_index==0)?'selected':''}}>No</option>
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
                                          <input type="text" name="seo_tag" id="seo_tag" class="form-control" value="{{$property_data->seo_tag}}">
                                      </div>
                                        <div class="form-group">
                                          <label class="control-label">Seo Meta Information</label>
                                          <input type="text" name="seo_meta" id="seo_meta" class="form-control" value="{{$property_data->seo_meta}}">
                                      </div>
                                      <div class="form-group">
                                          <label class="control-label">Seo Description</label>
                                          <textarea name="seo_desc" id="seo_desc" rows="3" class="form-control">{{$property_data->seo_desc}}</textarea>
                                      </div>
                                  <div class="form-group form-group-image">
                                  <label class="control-label">SEO Image</label>
                                    <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">

                                      <div class="attach-demo" title="Change file"
                                      data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="seo_file" data-field3="seomedia">
                                      <span id="seomedia"><img src="{{url('/')}}/uploads/media/{{!empty($property_data->seo_image)?Helper::fetch_photo($property_data->seo_image):'no-image.png'}}" class="image-responsive"></span>
                                      </div>
                                      <div class="upload-actions justify-content-between" v-show="value">
                                      <input type="hidden" name="seo_file" id="seo_file" value="{{!empty($property_data->seo_image)?$property_data->seo_image:''}}">

                                      </div>
                                    </div>
                                  </div>
                                  </div>
                                  @php
                                  $share=json_decode($property_data->seo_share);
                                  print_r($share);
                                  @endphp
                                  <div class="tab-pane" id="seo_2">
                                    <div class="form-group">
                                        <label class="control-label">Facebook Title</label>
                                        <input type="text" name="facebook_title" class="form-control" value="{{$property_data->facebook_title}}">
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Facebook Description</label>
                                        <textarea name="facebook_desc" rows="3" class="form-control" >{{$property_data->facebook_desc}}</textarea>
                                    </div>
                                   
                                  </div>
                                  <div class="tab-pane" id="seo_3">
                                    <div class="form-group">
                                      <label class="control-label">Twitter Title</label>
                                      <input type="text" name="twitter_title" class="form-control" value="{{$property_data->twitter_title}}">
                                    </div>
                                    <div class="form-group">
                                      <label class="control-label">Twitter Description</label>
                                      <textarea name="twitter_desc" rows="3" class="form-control">{{$property_data->twitter_desc}}</textarea>
                                    </div>
                                    
                                  </div>
                              </div>
                          </div>
                      </div>    
                    </div>
                    <div class="col-md-3">
                        <div class="panel">
                            <div class="panel-title"><strong>Category</strong></div>
                            <div class="panel-body">
                              <div class="terms-scrollable">
                                @php
                                  foreach($category_data as $cat){
                                    $arr=json_decode($property_data->category_id);
                                      if(is_array($arr)){
                                        if(in_array($cat->id, $arr)){
                                          $chk="checked";
                                        }else{
                                            $chk="";
                                        }
                                      }else{
                                        if($cat->id==$arr){
                                           $chk="checked"; 
                                          }else{
                                            $chk="";
                                          }
                                      }
                                 
                                @endphp
                                  <label class="term-item">
                                    <input type="checkbox" name="category_id[]" value="{{$cat->id}}" {{$chk}}>
                                    <span class="term-name">{{$cat->name}}</span>
                                  </label>
                                @php
                                  }
                                @endphp
                              </div>
                            </div>
                            
                        </div>
                        <div class="panel">
                            <div class="panel-title"><strong>Property type</strong></div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <div>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="property_type" id="property_type_buy" value="Sale" {{!empty($property_data->property_type=="Sale")?'checked':''}}>
                                            For Sale 
                                        </label>
                                    </div>
                                    <div>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="property_type" id="property_type_rent" value="Rent" {{!empty($property_data->property_type=="Rent")?'checked':''}}> 
                                            For Rent
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>                        
                        <div class="panel">
                            <div class="panel-title"><strong>Furnishing </strong></div>
                            <div class="panel-body">
                              <div class="terms-scrollable">
                                @php
                                  foreach($furnishing_data as $fur){
                                    $arr=json_decode($property_data->furnishing);

                                    if(is_array($arr)){
                                        if(in_array($fur->id, $arr)){
                                          $chk="checked";
                                        }else{
                                            $chk="";
                                        }
                                      }else{
                                        if($fur->id==$arr){
                                           $chk="checked"; 
                                          }else{
                                            $chk="";
                                          }
                                      }
                                      
                                @endphp
                                  <label class="term-item">
                                    <input type="checkbox" name="furnishing[]" value="{{$fur->id}}" {{$chk}}>
                                    <span class="term-name">{{$fur->name}}</span>
                                  </label>
                                @php
                                  }
                                @endphp
                              </div>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-title"><strong>Sold</strong></div>
                            <div class="panel-body">
                                <div class="form-switch">
                                    <label>
                                        <input type="checkbox" name="is_sold" value="1" {{!empty($property_data->is_sold)?'checked':''}} /> Sold Out
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-title"><strong>Possession Status</strong></div>
                            <div class="panel-body">
                                <div class="form-switch">
                                    <label>
                                        <input type="checkbox" name="possession" value="1"{{!empty($property_data->possession)?'checked':''}} /> Ready To Move
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-title"><strong>Keyproperty Assurity</strong></div>
                            <div class="panel-body">
                                <div class="form-switch">
                                    <label>
                                        <input type="checkbox" name="assurity" value="1"{{!empty($property_data->assurity==1)?'checked':''}}> Assured Property
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="panel mb-3">
                          <div class="panel-title"><strong>Amenities</strong></div>
                          <div class="panel-body">
                            <div class="terms-scrollable">
                                @php
                                  foreach($amenities_data as $amen){
                                    $arr=json_decode($property_data->amenties);
                                    if(is_array($arr)){
                                        if(in_array($amen->id, $arr)){
                                          $chk="checked";
                                        }else{
                                            $chk="";
                                        }
                                      }else{
                                        if($amen->id==$arr){
                                           $chk="checked"; 
                                          }else{
                                            $chk="";
                                          }
                                      }

                                @endphp
                                  <label class="term-item">
                                    <input type="checkbox" name="amenties[]" value="{{$amen->id}}" {{$chk}}>
                                    <span class="term-name">{{$amen->name}}</span>
                                  </label>
                                @php
                                  }
                                @endphp
                            </div> 
                          </div>
                        </div>
                        <div class="panel">
                            <div class="panel-title"><strong>List Property</strong></div>
                            <div class="panel-body">
                                <div class="form-group form-group-image">
                                <label class="control-label">Feature Image</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="feature_img" data-field3="featuremedia">
                                    <span id="featuremedia"><img src="{{url('/')}}/uploads/media/{{!empty($property_data->feature_img)?Helper::fetch_photo($property_data->feature_img):'no-image.png'}}" class="image-responsive"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="feature_img" id="feature_img" value="{{!empty($property_data->feature_img)?$property_data->feature_img:''}}">
                                     
                                  </div>
                                </div>
                            </div>
                            </div>
                        </div>
                         
                        <div class="panel">
                          <div class="card-footer">
                            <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Update Property">
                          </div>
                        </div>

                    </div>
                  </div>
                 
                </div>
              </form>
            </div>
        </div>    
    </section>
    @php
    $heading="Fasttrack";
    $text=$property_data->districts.",".$state->state;
    $marker_text=$heading."-".$text;
    @endphp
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
  var center = {lat: {{!empty($property_data->map_lat)?$property_data->map_lat:''}}, lng: {{!empty($property_data->map_lng)?$property_data->map_lng:''}}};
  var map = new google.maps.Map(document.getElementById('map'), {
    zoom: 15,
    center: center,
  });
    var locations = [
       [{{$property_data->title}}, {{!empty($property_data->map_lat)?$property_data->map_lat:''}}, {{!empty($property_data->map_lng)?$property_data->map_lng:''}}]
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