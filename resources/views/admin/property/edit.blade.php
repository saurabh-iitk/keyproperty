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

    <style>
        span.required {color:red}
        
        #result {
          border: 1px dotted #ccc;
          padding: 3px;
        }
        #result ul {
          list-style-type: none;
          padding: 0;
          margin: 0;
        }
        #result ul li {
          padding: 5px 0;
        }
        #result ul li:hover {
          background: #eee;
        }
        ul#suggestion  li {
            margin-left: 5px;
        }
        .control-map-group .g-control {
    position: absolute;
    right: -17px;
    top: 0;
    width: 214px;
    border: solid 1px #cccc;
    padding: 2px 15px 5px;
}
    </style>

   
   @php
        $user = Session::get('user');
        $role = Helper::fetch_role($user->role_id);
        $is_admin = $role->is_admin;
    @endphp

    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card card-info">
              <div class="card-header">
                  <h1 class="card-title">Upadte new property</h1>
              </div>

              @php
        
                $public_path = Helper::cdn_path('/uploads/media/');
                if($property_data->floor_plan)
                {
                  $floor_plan  = $public_path . Helper::fetch_photo($property_data->floor_plan);
                }
                else
                {
                  $floor_plan  = $public_path . '/no-image.png';
                }

                if($property_data->feature_img)
                {
                  $feature_img  = $public_path . Helper::fetch_photo($property_data->feature_img);
                }
                else
                {
                  $feature_img  = url('/uploads/media/') . '/no-image.png';
                }


                if($property_data->seo_image)
                {
                  $seo_image  = $public_path . Helper::fetch_photo($property_data->seo_image);
                }
                else
                {
                  $seo_image  = url('/uploads/media/') . '/no-image.png';
                }

                if($property_data->video_file)
                {
                  $video_file  = $public_path . Helper::fetch_photo($property_data->video_file);
                }
                else
                {
                  $video_file  = url('/uploads/media/') . '/no-image.png';
                }
              @endphp
              <form method="post" action="{{route('property.update',$property_data->id)}}" enctype="multipart/form-data">
              @method('PUT')
              {{ csrf_field()}}
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-9">
                      <div class="panel">
                        <div class="panel-title"><strong>Property Information</strong></div>
                          <div class="panel-body">

                            <div class="form-group"> 
                                <label>Type <span class="required">*</span></label>
                                <div>
                                    <label class="cursor-pointer">
                                    <input type="radio" name="property_type" id="property_type_buy" value="Sale" {{ $property_data->property_type === 'Sale' ? 'checked' : '' }}>

                                        For Sale 
                                    </label>
                                </div>
                                <div>
                                    <label class="cursor-pointer">
                                    <input type="radio" name="property_type" id="property_type_buy" value="Rent" {{ $property_data->property_type === 'Rent' ? 'checked' : '' }}>
                                        For Rent
                                    </label>
                                </div>
                            </div>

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
                                      <div class="search_option_two mb10">
                                          <div class="candidate_revew_select">
                                              <input type="text" name="locality" id="q" class="form-control" placeholder="Locality" onKeyUp="showResults(this.value)" autocomplete="off" value="{{!empty($property_data->locality)?$property_data->locality:''}}"/>
                                              <div id="result"></div>
                                          </div>
                                      </div>
                                  </div>

                                  
                            <div class="form-group">
                                <label>Property Name <span class="required">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" value="{{!empty($property_data->title)?$property_data->title:''}}">
                                <!-- <div id="title_result"></div> -->
                            </div>

                                  <div class="form-group">
                                    <label class="control-label">Pincode <span class="required">*</span></label>
                                      <input type="text" name="pincode" id="pincode" class="form-control" value="{{!empty($property_data->pincode)?$property_data->pincode:''}}">
                                  </div>
                                  <div class="form-group">
                                      <label class="control-label">Address <span class="required">*</span></label>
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


                            


                            @php
                            // Assume $property_data contains the property data
                            $category_ids = explode(',', $property_data->category_id);

                            // Initialize an array to store property types for each category ID
                            $property_types = [];

                            // Fetch the property type from the category table based on each category_id
                            foreach ($category_ids as $category_id) {
                                foreach ($category_data as $single_category) {
                                    if ($single_category->id == $category_id) {
                                        $property_types[] = $single_category->property_type;
                                        break;
                                    }
                                }
                            }

                            $main_category_id = $property_types[0];
                          @endphp


                            <div class="form-group">
                                <label>Property Type <span class="required">*</span></label>
                              <div class="search_option_two mb10">
                                <div class="candidate_revew_select">
                                  <select class="selectpicker w100 show-tick form-control" name="main_category_id" id="main_category_id" onchange="check_for_property_type(this.value)">
                                    <option value="">Choose Property Type</option>
                                    <option value="RESIDENTIAL" {{($main_category_id == 'RESIDENTIAL' )?'selected':''}}>Residential</option>
                                    <option value="COMMERCIAL" {{($main_category_id == 'COMMERCIAL' )?'selected':''}}>Commercial</option>
                                  </select>
                                </div>
                              </div>
                            </div>
                            
                            <!-- <div class="form-group">
                                <label>Category <span class="required">*</span></label>
                                <div class="terms-scrollable">
                                @php
                                $selectedCategoryIds = explode(',', $property_data->category_id);
                                $selectedCategoryIds = $selectedCategoryIds[0];
                                @endphp

                            @foreach($category_data as $single_category)
                                @if($selectedCategoryIds==$single_category->id)
                                    <label class="term-item {{$single_category->property_type}}">
                                        <input type="radio" name="category_id[]" value="{{$single_category->id}}" checked>
                                        <span class="term-name">{{$single_category->name}}</span>
                                    </label>
                                @endif
                            @endforeach

                            @foreach($category_data as $single_category)
                              @php
                                  $isChecked = is_array($selectedCategoryIds) && in_array($single_category->id, $selectedCategoryIds);
                              @endphp
                              @if(!$isChecked)
                                  <label class="term-item {{$single_category->property_type}}">
                                      <input type="checkbox" name="category_id[]" value="{{$single_category->id}}">
                                      <span class="term-name">{{$single_category->name}}</span>
                                  </label>
                              @endif
                            @endforeach
   
                                </div>
                            </div> -->

                         <div class="form-group">
                            <label>Category <span class="required">*</span></label>
                            
                            <div class="terms-scrollable">
                                      @php
                                      $selectedCategoryIds = explode(',', $property_data->category_id);
                                      $selectedCategoryIds = is_array($selectedCategoryIds) ? $selectedCategoryIds : [$selectedCategoryIds];
                                      @endphp


                                      @foreach($category_data as $single_category)
                                          @php
                                          $isChecked = in_array($single_category->id, $selectedCategoryIds);
                                          @endphp
                                          <label class="term-item {{$single_category->property_type}}">
                                              <input class="form-control" type="radio" name="category_id[]" value="{{$single_category->id}}" {{$isChecked ? 'checked' : ''}}>
                                              <span class="term-name">{{$single_category->name}}</span>
                                          </label>
                                      @endforeach
                              </div>

                          </div>

                          
                            <div class="form-group">
                                <label>Property Code</label>
                                <input type="text" name="code" id="code" readonly value="{{!empty($property_data->id)?$property_data->id:''}}" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Short Description</label>
                                <textarea class="form-control" placeholder="Short Description" name="short_content" id="short_content">{{!empty($property_data->short_content)?$property_data->short_content:''}}</textarea>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Description</label>
                                <textarea class="form-control" placeholder="Itroduce Yourself" name="content" id="content">{{!empty($property_data->content)?$property_data->content:''}}</textarea>
                            </div>
                            <div class="form-group form-group-image" id="floor_plan_box">
                                <label class="control-label">Floor Plan </label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="floor_plan" data-field3="floormedia" data-field4="{{$property_data->floor_plan}}">
                                    <span id="floormedia"><img src="{{$floor_plan}}" class="image-responsive"></span>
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
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="video_file" data-field3="videomedia" data-field4="{{$property_data->video_file}}">
                                    <span id="videomedia"><img src="{{$video_file}}" class="image-responsive"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="video_file" id="video_file" value="{{!empty($property_data->video_file)?$property_data->video_file:''}}">
                                  </div>
                                </div>
                            </div>
                            
                            <div class="panel">
                                <div class="panel-title"><strong>Gallery</strong></div>
                                <div class="panel-body" >
                                  <div class="dungdt-upload-multiple active" >
                                    <div  id="gallerymedia" data-field="multiple" style="display: ruby-text;">
                                    @php 
                                   $gallery_array = array();
                                    if(!empty($property_data->gallery))
                                    {
                                      $arr=json_decode($property_data->gallery);
                                      foreach($arr as $imgV)
                                      {
                                          $gallery_array [] = $imgV;
                                        $img=Helper::fetch_photo($imgV);
                                        $image  = $public_path.$img;
                                        echo '<div class="image-item"><div class="inner"><img src="'.$image.'" style="width:150px;height:150px;"></div></div>';
                                      }
                                    }
                                    @endphp
                                    </div>
                                  </div>

                                  <div class="upload-box" v-show="!value">
                                    <input type="hidden" name="gallery[]" id="gallery" value="{{implode(',', $gallery_array)}}">
                                    <div class="text-left">
                                      <span class="btn btn-info btn-sm btn-field-upload attach-demo"  data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="multiple" data-upload="{{route('media.getmultiplemedia')}}" id="multiinput" data-field2="gallery" data-field3="gallerymedia" data-field4="{{implode(',', $gallery_array)}}"><i class="fa fa-plus-circle"></i> Select images</span>
                                    </div>
                                  </div>
                                </div>
                            </div>

                          </div>
                      </div>
                      
                      <div class="panel bhk_pricing">
                        <div class="panel-title"><strong>Pricing <span class="required">*</span></strong></div>
                          <div class="panel-body">
                              <div class="row">
                                <div class="col-lg-3">
                                  
                                    <select class="form-control" id="bhk" name="bhk" >
                                      @foreach($bhk_data as $bhk)
                                        <option value="{{$bhk->id}}">{{$bhk->name}}</option>
                                      @endforeach
                                  </select>
                                </div>
                                <div class="col-lg-9">
                                  <input type="number" class="form-control" name="def_price" value="{{$property_data->def_price}}" step="any" min="0"  class="term-name" placeholder="Price">
                                </div>
                              </div>
                          </div>
                      </div>

                      <div class="panel" id="unit_pricing_box">
                          <div class="panel-title"><strong>Pricing <span class="required">*</span></strong></div>
                          <div class="panel-body">
                            <div class="row">
                              <div class="col-lg-9">
                                <input type="number" class="form-control" name="unit_price" step="any" min="0"  class="term-name" placeholder="Price">
                              </div>
                            </div>
                          </div>
                      </div>
                      <div class="panel datahide">
                          <div class="panel-title"><strong>Extra Info</strong></div>
                          <div class="panel-body">
                              <div class="row">
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>No. of Beds</label>
                                          <input type="number" placeholder="Example: 3" name="no_bed" id="no_bed" class="form-control" min="0" value="{{$property_data->no_bed}}">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>No. Of Bathrooms</label>
                                          <input type="number" placeholder="Example: 5" name="no_bathroom" id="no_bathroom" class="form-control" min="0" value="{{$property_data->no_bathroom}}">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Total Floors</label>
                                          <input type="number" placeholder="Example: 1" name="total_floor" id="total_floor" class="form-control" min="0" value="{{$property_data->total_floor}}">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>On which Floor</label>
                                          <input type="number" placeholder="Example: 1" name="which_floor" id="which_floor" class="form-control" min="0" value="{{$property_data->which_floor}}">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Total Parking</label>
                                          <input type="number" placeholder="Example:1" name="total_parking" id="total_parking" class="form-control" min="0" value="{{$property_data->total_parking}}">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Year built</label>
                                          <input type="number" placeholder="Example:2015" name="year_built" id="year_built" class="form-control" min="0" value="{{$property_data->year_built}}">
                                      </div>
                                  </div>

                                  <div class="col-md-4">
                                      <div class="form-group">
                                      <label>Facing </label>
                                          <select name="facing" id="facing" class="form-control" min="0" value="{{$property_data->facing}}">
                                            <option value="East">East</option>
                                            <option value="West">West</option>
                                            <option value="North">North</option>
                                            <option value="South">South</option>
                                          </select>
                                      </div>
                                  </div>

                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Area</label>
                                          <input type="number" placeholder="Example: 100" name="area" id="area" class="form-control" min="0" value="{{$property_data->area}}">
                                      </div>
                                  </div>

                                  <div class="col-md-4">
                                      <div class="form-group">
                                      <label>Area Unit </label>
                                          <!-- <input type="text" placeholder="Facing: East, North" name="facing" id="facing" class="form-control" > -->
                                          <select name="area_unit" id="area_unit" class="form-control" min="0" value="{{$property_data->area_unit}}">
                                            <option value="sqft">Sq. Ft.</option>
                                            <option value="bigha">Bigha</option>
                                            <option value="acre">Acre</option>
                                            <option value="gunta">Gunta</option>
                                          </select>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>

                    <!-- @if($is_admin)
                        <div class="panel">
                            <div class="panel-title"><strong>SEO  Manager</strong></div>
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
                                              <label class="control-label">SEO Tag</label>
                                              <input type="text" name="seo_tag" id="seo_tag" class="form-control" placeholder="Leave blank to use seo tag">
                                          </div>
                                            <div class="form-group">
                                              <label class="control-label">SEO Meta Information</label>
                                              <input type="text" name="seo_meta" id="seo_meta" class="form-control" placeholder="Leave blank to use seo meta">
                                          </div>
                                          <div class="form-group">
                                              <label class="control-label">SEO Description</label>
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
                            
                        @endif -->
                    
                    <div class="col-md-3">
                        <div class="panel furnishing_box">
                            <div class="panel-title"><strong>Furnishing </strong></div>
                            <div class="panel-body">
                              <div class="terms-scrollable">
                              @php
                              $checkedFurnishing = [];
                              $uncheckedFurnishing = [];

                              foreach ($furnishing_data as $fur) {
                                  $arr = json_decode($property_data->furnishing);
                                  $chk = '';

                                  if (is_array($arr)) {
                                      if (in_array($fur->id, $arr)) {
                                          $chk = 'checked';
                                      }
                                  } else {
                                      if ($fur->id == $arr) {
                                          $chk = 'checked';
                                      }
                                  }

                                  $checkbox = '<label class="term-item">';
                                  $checkbox .= '<input type="checkbox" name="furnishing[]" value="' . $fur->id . '" ' . $chk . '>';
                                  $checkbox .= '<span class="term-name">' . $fur->name . '</span>';
                                  $checkbox .= '</label>';

                                  if ($chk == 'checked') {
                                      $checkedFurnishing[] = $checkbox;
                                  } else {
                                      $uncheckedFurnishing[] = $checkbox;
                                  }
                              }

                              // Output checked checkboxes first
                              foreach ($checkedFurnishing as $checkbox) {
                                  echo $checkbox;
                              }

                              // Then output unchecked checkboxes
                              foreach ($uncheckedFurnishing as $checkbox) {
                                  echo $checkbox;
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
                        <div class="panel possession_box">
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
                        <div class="panel mb-3 amenities_box">
                          <div class="panel-title"><strong>Amenities</strong></div>
                          <div class="panel-body">
                            <div class="terms-scrollable">
                            @php
                            $checkedCheckboxes = [];
                            $uncheckedCheckboxes = [];

                            foreach ($amenities_data as $amen) {
                                $arr = json_decode($property_data->amenties);
                                $chk = '';

                                if (is_array($arr)) {
                                    if (in_array($amen->id, $arr)) {
                                        $chk = 'checked';
                                    }
                                } else {
                                    if ($amen->id == $arr) {
                                        $chk = 'checked';
                                    }
                                }

                                $checkbox = '<label class="term-item">';
                                $checkbox .= '<input type="checkbox" name="amenties[]" value="' . $amen->id . '" ' . $chk . '>';
                                $checkbox .= '<span class="term-name">' . $amen->name . '</span>';
                                $checkbox .= '</label>';

                                if ($chk == 'checked') {
                                    $checkedCheckboxes[] = $checkbox;
                                } else {
                                    $uncheckedCheckboxes[] = $checkbox;
                                }
                            }

                            // Output checked checkboxes first
                            foreach ($checkedCheckboxes as $checkbox) {
                                echo $checkbox;
                            }

                            // Then output unchecked checkboxes
                            foreach ($uncheckedCheckboxes as $checkbox) {
                                echo $checkbox;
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
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="feature_img" data-field3="featuremedia" data-field4="{{$property_data->feature_img}}">
                                    <span id="featuremedia"><img src="{{$feature_img}}" class="image-responsive"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="feature_img" id="feature_img" value="{{!empty($property_data->feature_img)?$property_data->feature_img:''}}">
                                     
                                  </div>
                                </div>
                            </div>
                            </div>
                        </div>

                    </div>
                  </div>
                 
                </div>

                <div class="panel">
                  <div class="card-footer d-flex justify-content-center">
                    <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Update Property">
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
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
      
  <script>
    $('#unit_pricing_box').hide();
    document.addEventListener("DOMContentLoaded", function () {
        var categoryInputs = document.querySelectorAll('input[name="category_id[]"]');
        
        function handleCategoryChange() {
            var categoryIds = Array.from(categoryInputs)
                .filter(function (input) {
                    return input.checked;
                })
                .map(function (input) {
                    return parseInt(input.value);
                });


                $('.bhk_pricing').hide();
                $('#no_bed').parent().parent().hide();
                $('#no_bathroom').parent().parent().hide();
                $('#total_floor').parent().parent().hide();
                $('#which_floor').parent().parent().hide();
                $('#no_garage').parent().parent().hide();
                $('#year_built').parent().parent().hide();
                $('#area').parent().parent().hide();
                $('#area_unit').parent().parent().hide();
                $('.amenities_box').hide();
                $('.furnishing_box').hide();
                $('.possession_box').hide();
                $('#floor_plan_box').hide();
                $('#unit_pricing_box').hide();
                
                

                if(categoryIds.length>0  && (categoryIds[0]==3 || categoryIds[0]==4 || categoryIds[0]==7))
                {
                  $('.bhk_pricing').show();
                  $('#unit_pricing_box').hide();
                  $('#no_bed').parent().parent().show();
                  $('#no_bathroom').parent().parent().show();
                  $('#total_floor').parent().parent().show();
                  $('#total_parking').parent().parent().show();
                  $('#which_floor').parent().parent().show();
                  $('#no_garage').parent().parent().show();
                  $('#year_built').parent().parent().show();
                  $('#area').parent().parent().show();
                  $('#area_unit').parent().parent().show();
                  $('.amenities_box').show();
                  $('.furnishing_box').show();
                  $('.possession_box').show();
                  $('#floor_plan_box').show();
                }



                if(categoryIds.length>0  && (categoryIds[0]==1 || categoryIds[0]==5 || categoryIds[0]==6))
                {
                  $('.bhk_pricing').show();
                  $('#unit_pricing_box').hide();
                  $('#no_bed').parent().parent().show();
                  $('#no_bathroom').parent().parent().show();
                  $('#total_floor').parent().parent().hide();
                  $('#which_floor').parent().parent().hide();
                  $('#total_parking').parent().parent().hide();
                  $('#no_garage').parent().parent().show();
                  $('#year_built').parent().parent().show();
                  $('#area').parent().parent().show();
                  $('#area_unit').parent().parent().show();
                  $('.amenities_box').show();
                  $('.furnishing_box').show();
                  $('.possession_box').show();
                  $('#floor_plan_box').show();
                }

                if(categoryIds.length>0  && (categoryIds[0]==8 || categoryIds[0]==12 || categoryIds[0]==14 || categoryIds[0]==15 || categoryIds[0]==16 || categoryIds[0]==17))
                {
                  $('.bhk_pricing').hide();
                  $('#unit_pricing_box').show();
                  $('#no_bed').parent().parent().hide();
                  $('#no_bathroom').parent().parent().hide();
                  $('#total_floor').parent().parent().hide();
                  $('#which_floor').parent().parent().hide();
                  $('#no_garage').parent().parent().hide();
                
                  $('.amenities_box').hide();
                  $('.furnishing_box').hide();
                  $('.possession_box').hide();
                  $('#floor_plan_box').hide();
                  $('#total_parking').parent().parent().hide();

                  $('#area').parent().parent().show();
                  $('#area_unit').parent().parent().show();
                }


                if(categoryIds.length>0  && (categoryIds[0]==9 || categoryIds[0]==10 || categoryIds[0]==11 || categoryIds[0]==13 ))
                {
                  $('.bhk_pricing').hide();
                  $('#unit_pricing_box').show();
                  $('#no_bed').parent().parent().hide();
                  $('#no_bathroom').parent().parent().hide();
                  $('#no_garage').parent().parent().hide();
                  $('.furnishing_box').hide();
                  $('#floor_plan_box').hide();
                  
                  $('#total_parking').parent().parent().show();
                  $('#total_floor').parent().parent().show();
                  $('#which_floor').parent().parent().show();
                  $('#year_built').parent().parent().show();
                  $('#area').parent().parent().show();
                  $('#area_unit').parent().parent().show();
                  $('.amenities_box').show();
                  $('.possession_box').show();
                  $('#floor_plan_box').show();
                }
        }

        categoryInputs.forEach(function (input) {
            input.addEventListener('change', handleCategoryChange);
        });
    });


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

function handleEvent(event) {
   $('.map_lat').val(event.latLng.lat());
    $('.map_lng').val( event.latLng.lng());
}

function initMap() {
    var map = new google.maps.Map(document.getElementById('map'), {
      center: { lat: 26.42306741985594, lng: 80.31967692573448 },
      zoom: 13
    });
    var input = document.getElementById('searchInput');
    //map.controls[google.maps.ControlPosition.TOP_LEFT].push(input);

    var autocomplete = new google.maps.places.Autocomplete(input);
    autocomplete.bindTo('bounds', map);

    var infowindow = new google.maps.InfoWindow();
    var marker = new google.maps.Marker({
        map: map,
        draggable:true,
        anchorPoint: new google.maps.Point(0, -2)
    });
    marker.addListener('drag', handleEvent);
    marker.addListener('dragend', handleEvent);

    autocomplete.addListener('place_changed', function() {
        infowindow.close();
        marker.setVisible(false);
        var place = autocomplete.getPlace();
        if (!place.geometry) {
            window.alert("Invalid Address");
            return;
        }
  
        // If the place has a geometry, then present it on a map.
        if (place.geometry.viewport) {
            map.fitBounds(place.geometry.viewport);
        } else {
            map.setCenter(place.geometry.location);
            map.setZoom(17);
        }
        marker.setIcon(({
            url: place.icon,
            size: new google.maps.Size(71, 71),
            origin: new google.maps.Point(0, 0),
            anchor: new google.maps.Point(17, 34),
            scaledSize: new google.maps.Size(35, 35)
        }));
        marker.setPosition(place.geometry.location);
        marker.setVisible(true);
    
        var address = '';
        if (place.address_components) {
            address = [
              (place.address_components[0] && place.address_components[0].short_name || ''),
              (place.address_components[1] && place.address_components[1].short_name || ''),
              (place.address_components[2] && place.address_components[2].short_name || '')
            ].join(' ');
        }
    
        infowindow.setContent('<div><strong>' + place.name + '</strong><br>' + address);
        infowindow.open(map, marker);
      
        // Location details
        for (var i = 0; i < place.address_components.length; i++) {
            if(place.address_components[i].types[0] == 'postal_code'){
              console.log(place.address_components[i].long_name);
               document.getElementById('pincode').innerHTML = place.address_components[i].long_name;
            }
            if(place.address_components[i].types[0] == 'country'){
              //  document.getElementById('country').innerHTML = place.address_components[i].long_name;
            }
        }
       $('#location').val(place.formatted_address);
         $('.map_lat').val(place.geometry.location.lat());
         $('.map_lng').val(place.geometry.location.lng());
    });


}



$('.terms-scrollable .RESIDENTIAL').hide();
$('.terms-scrollable .COMMERCIAL').hide();
    
function check_for_property_type(type)
{
    if(type=='RESIDENTIAL')
    {
        $('.terms-scrollable .RESIDENTIAL').show();
        $('.terms-scrollable .COMMERCIAL').hide();
    }
    
    if(type=='COMMERCIAL')
    {
        $('.terms-scrollable .COMMERCIAL').show();
        $('.terms-scrollable .RESIDENTIAL').hide();
    }
    
}


$('#result').hide();
$('#title_result').hide();


function convertToProperCase(input) {
  return input.toLowerCase().replace(/\b\w/g, function (char) {
    return char.toUpperCase();
  });
}




function autocompleteMatch(input) {
  return new Promise(function (resolve, reject) {
    var city_name = $("select#city_id option:selected").text().trim();
    var response = [];
    if (input === '') {
      resolve(response);
    }

    $.ajax({
      type: 'post',
      url: '{{route("getLocalityFromCity")}}',
      data: { key: city_name },
      cache: false,
      async: true,
      success: function (search_terms) {
        input = convertToProperCase(input);
        var reg = new RegExp(input);
        resolve(search_terms.filter(function (term) {
          if (term.match(reg)) {
            return term;
          }
        }));
      },
    });
  });
}

 
var terms;
var all_terms;

$(document).ready(function() {
  $('select#city_id').on('change', function() {
    var selectedValue = $(this).val();
    console.log('Selected value:', selectedValue);
     fetchData(); 
  });
});


function getLocalityData() {
  return new Promise(function (resolve, reject) {
    var city_name = $('select#city_id option:selected').text();
    $.ajax({
      type: 'post',
      url: '{{route("getLocalityFromCity")}}',
      data: { key: city_name },
      cache: false,
      async: true,
      success: function (search_terms) {
        resolve(search_terms);
      },
      error: function (error) {
        reject(error);
      },
    });
  });
}

async function fetchData() {
  all_terms = await getLocalityData();
  console.log(all_terms);
}

function showResults(input) {
    $('#result').show();
    $('#suggestion').show();
    res = document.getElementById("result");
    res.innerHTML = '';
    let list = '';
    terms = all_terms;
    
    if (input.length > 1)
    {
        input = convertToProperCase(input);
        var reg = new RegExp(input)
        terms =  all_terms.filter(function(term) {
          if (term.match(reg)) {
            return term;
          }
        });
     
        for (i=0; i<terms.length; i++)
        {
            list += '<li onclick=\'choose_locality("'+terms[i]+'")\'>' + terms[i] + '</li>';
        }
        res.innerHTML = '<ul id="suggestion">' + list + '</ul>';
    }
}

function choose_locality(value)
{
    $('#suggestion').hide();
    $('#result').hide();
    $('#q').val(value);
}

function showTitleResults(project_title)
{
    $('#title_result').show();
    $('#title_suggestion').show();
    res = document.getElementById("title_result");
    res.innerHTML = '';
    var state_id = $('select#state_id option:selected').val();
    var city_id = $('select#city_id option:selected').val();
    var locality = $('#locality').val();
    project_title = convertToProperCase(project_title);

    if (project_title.length > 1)
    {
      $.ajax({
        type: 'post',
        url: '{{route("getProjectFromCity")}}',
        data: { state_id: state_id, city_id: city_id, locality: locality, project_title: project_title },
        cache: false,
        async: true,
        success: function (response) {
            var list_new='';
            for (var key in response) {
                if (response.hasOwnProperty(key)) {
                    list_new += `<li onclick="choose_title_locality('${response[key]}', '${key}')">${response[key]}</li>`;
                }
            }
            res.innerHTML = '<ul id="title_suggestion">' + list_new + '</ul>';
        },
      });  
    }  
}

function choose_title_locality(value, property_id)
{
  $('#title_suggestion').hide();
  $('#title_result').hide();
  $('#title').val(value);

  $.ajax({
      type: 'post',
      url: '{{route("getPropertyData")}}',
      data: { property_id: property_id },
      cache: false,
      async: true,
      success: function (response) {

        response= JSON.parse(response);
        console.log(response);
        console.log();
        $('.map_lat').val(response['map_lat']);
        $('.map_lng').val(response['map_lng']);


        var customLatlng = { lat: parseFloat(response['map_lat']), lng: parseFloat(response['map_lng']) };
        var map = new google.maps.Map(document.getElementById("map"), {
            zoom: 17,
            center: customLatlng 
        });
        var marker = new google.maps.Marker({
            position: customLatlng, 
            map: map
        });

        marker.setPosition(customLatlng);
        marker.setVisible(true);


        $('#short_content').val(response['short_content']);
        $('#brochure_link').val(response['brochure_link']);
        $('#youtube_link').val(response['youtube_link']);
        $('#searchInput').val(response['address']);
        $('#pincode').val(response['pincode']);
        $('#main_category_id').val(response['category_type']);
        check_for_property_type(response['category_type']);

        var categoryIdsString =  response['category_id'];
        var categoryIdsArray = categoryIdsString.split(',');
        
        $('input[name="category_id[]"]').each(function() {
            var checkboxValue = $(this).val();
            
            if (categoryIdsArray.includes(checkboxValue)) {
                
                $(this).prop('checked', true);
            }
        });

        var amenties =  response['amenties'];
        $('input[name="amenties[]"]').each(function() {
            var checkboxValue = $(this).val();
            
            if (amenties.includes(checkboxValue)) {
                
                $(this).prop('checked', true);
            }
        });

        initMap();
        
      },
    });  
}

function getCityData(value) {
    $.ajax({
        type: 'post',
        url: '{{route('fetchCityData')}}',
        data: { state_id: value },
        cache: false,
        async: true,
        success: function (response) {
            $("#city_id").find('option').remove();

            $("#city_id").append('<option value="">-- Please Choose City --</option>');

            $(response).each(function (index, value) {
                $("#city_id").append('<option value="' + value.district_id + '">' + value.districts + '</option>');
            });
            $('#city_id').selectpicker('refresh');
        }
    });
}



    document.getElementById('property_form').addEventListener('submit', function(event) {
        const textarea = document.getElementById('content');
        const wordCountMessage = document.getElementById('wordCountMessage');
        textarea.parentElement.style.display = 'block';

        const content = textarea.value.trim();
        const wordCount = content.split(/\s+/).length;

        if (wordCount < 20) {
           event.preventDefault(); 
            alert('Please enter at least 20 words in Property Description');
            $('#content').focus();
            return false;
        } else {
            wordCountMessage.textContent = '';
            textarea.setCustomValidity('');
        }
        textarea.parentElement.style.display = 'none';
    });


   
    
</script>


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
   check_for_property_type('{{$main_category_id}}');
    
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
       ['{{$property_data->title}}', {{!empty($property_data->map_lat)?$property_data->map_lat:''}}, {{!empty($property_data->map_lng)?$property_data->map_lng:''}}]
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

$('.terms-scrollable .RESIDENTIAL').hide();
$('.terms-scrollable .COMMERCIAL').hide();
    
function check_for_property_type(type)
{
    if(type=='RESIDENTIAL')
    {
        $('.terms-scrollable .RESIDENTIAL').show();
        $('.terms-scrollable .COMMERCIAL').hide();
    }
    
    if(type=='COMMERCIAL')
    {
        $('.terms-scrollable .COMMERCIAL').show();
        $('.terms-scrollable .RESIDENTIAL').hide();
    }
    
}


  function initMap() {
    var map = new google.maps.Map(document.getElementById('map'), {
      center: { lat: 26.42306741985594, lng: 80.31967692573448 },
      zoom: 13
    });
    var input = document.getElementById('searchInput');
    //map.controls[google.maps.ControlPosition.TOP_LEFT].push(input);

    var autocomplete = new google.maps.places.Autocomplete(input);
    autocomplete.bindTo('bounds', map);

    var infowindow = new google.maps.InfoWindow();
    var marker = new google.maps.Marker({
        map: map,
        draggable:true,
        anchorPoint: new google.maps.Point(0, -2)
    });
    // marker.addListener('drag', handleEvent);
    // marker.addListener('dragend', handleEvent);

    autocomplete.addListener('place_changed', function() {
        infowindow.close();
        marker.setVisible(false);
        var place = autocomplete.getPlace();
        if (!place.geometry) {
            window.alert("Invalid Address");
            return;
        }
  
        // If the place has a geometry, then present it on a map.
        if (place.geometry.viewport) {
            map.fitBounds(place.geometry.viewport);
        } else {
            map.setCenter(place.geometry.location);
            map.setZoom(17);
        }
        marker.setIcon(({
            url: place.icon,
            size: new google.maps.Size(71, 71),
            origin: new google.maps.Point(0, 0),
            anchor: new google.maps.Point(17, 34),
            scaledSize: new google.maps.Size(35, 35)
        }));
        marker.setPosition(place.geometry.location);
        marker.setVisible(true);
    
        var address = '';
        if (place.address_components) {
            address = [
              (place.address_components[0] && place.address_components[0].short_name || ''),
              (place.address_components[1] && place.address_components[1].short_name || ''),
              (place.address_components[2] && place.address_components[2].short_name || '')
            ].join(' ');
        }
    
        infowindow.setContent('<div><strong>' + place.name + '</strong><br>' + address);
        infowindow.open(map, marker);
      
        // Location details
        for (var i = 0; i < place.address_components.length; i++) {
            if(place.address_components[i].types[0] == 'postal_code'){
               // document.getElementById('postal_code').innerHTML = place.address_components[i].long_name;
            }
            if(place.address_components[i].types[0] == 'country'){
              //  document.getElementById('country').innerHTML = place.address_components[i].long_name;
            }
        }
       $('#location').val(place.formatted_address);
         $('#map_lat').val(place.geometry.location.lat());
         $('#map_lng').val(place.geometry.location.lng());
    });
}


$('#result').hide();


function convertToProperCase(input) {
  return input.toLowerCase().replace(/\b\w/g, function (char) {
    return char.toUpperCase();
  });
}




function autocompleteMatch(input) {
  return new Promise(function (resolve, reject) {
    var city_name = $("select#city_id option:selected").text().trim();
    var response = [];
    if (input === '') {
      resolve(response);
    }

    $.ajax({
      type: 'post',
      url: '{{route("getLocalityFromCity")}}',
      data: { key: city_name },
      cache: false,
      async: true,
      success: function (search_terms) {
        input = convertToProperCase(input);
        var reg = new RegExp(input);
        resolve(search_terms.filter(function (term) {
          if (term.match(reg)) {
            return term;
          }
        }));
      },
    });
  });
}

 
var terms;
var all_terms;

$(document).ready(function() {
  $('select#city_id').on('change', function() {
    var selectedValue = $(this).val();
    console.log('Selected value:', selectedValue);
     fetchData(); 
  });
});


function getLocalityData() {
  return new Promise(function (resolve, reject) {
    var city_name = $('select#city_id option:selected').text();
    $.ajax({
      type: 'post',
      url: '{{route("getLocalityFromCity")}}',
      data: { key: city_name },
      cache: false,
      async: true,
      success: function (search_terms) {
        resolve(search_terms);
      },
      error: function (error) {
        reject(error);
      },
    });
  });
}


async function fetchData() {
  all_terms = await getLocalityData();
  console.log(all_terms);
}




function showResults(input) {
    $('#result').show();
    $('#suggestion').show();
    res = document.getElementById("result");
    res.innerHTML = '';
    let list = '';
    terms = all_terms;
    
    if (input.length > 1)
    {
        input = convertToProperCase(input);
        var reg = new RegExp(input)
        terms =  all_terms.filter(function(term) {
          if (term.match(reg)) {
            return term;
          }
        });
     
        for (i=0; i<terms.length; i++)
        {
            list += '<li onclick=\'choose_locality("'+terms[i]+'")\'>' + terms[i] + '</li>';
        }
        res.innerHTML = '<ul id="suggestion">' + list + '</ul>';
    }
}

function choose_locality(value)
{
    $('#suggestion').hide();
    $('#result').hide();
    $('#q').val(value);
}


function getCityData(value) {
    $.ajax({
        type: 'post',
        url: '{{route('fetchCityData')}}',
        data: { state_id: value },
        cache: false,
        async: true,
        success: function (response) {
            $("#city_id").find('option').remove();

            $("#city_id").append('<option value="">-- Please Choose City --</option>');

            $(response).each(function (index, value) {
                $("#city_id").append('<option value="' + value.district_id + '">' + value.districts + '</option>');
            });
            $('#city_id').selectpicker('refresh');
        }
    });
}

</script> 
@include('admin.layout.footer')