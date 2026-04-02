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
              <li class="breadcrumb-item active">Add Property</li>
            </ol>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <h1 class="float-sm-right m-0">Add Property</h1>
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
                  <h1 class="card-title">Add new property</h1>
              </div>
              <form method="post" name="property_form" id="property_form" action="{{route('property.store')}}" enctype="multipart/form-data">
              {{ csrf_field()}}
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-9">
                      <div class="panel">
                        <div class="panel-title"><strong>Property Content</strong></div>
                          <div class="panel-body">
                            
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" id="title" placeholder="Name of the property" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Property Code</label>
                                <input type="text" name="code" id="code" placeholder="Unique Identification code for property" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Short Description</label>
                                <textarea class="form-control" placeholder="Short Description" name="short_content" id="short_content" required></textarea>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Description</label>
                                <textarea class="form-controls" placeholder="Description" name="content" id="content" required>
                                </textarea>
                                  <span class="danger" id="content_msg"></span>
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Floor Plan </label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="floor_plan" data-field3="floormedia">
                                    <span id="floormedia"><img src="{{url('/')}}/uploads/media/no-image.png" class="image-responsive"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="floor_plan" id="floor_plan">
                                     
                                  </div>
                                </div>
                            </div>
                            <div class="form-group">
                              <label class="control-label">Brochure link</label>
                              <input type="text" name="brochure_link" id="brochure_link" class="form-control" placeholder="Brochure link">
                            </div>
                            <div class="form-group">
                              <label class="control-label">Youtube Video</label>
                              <input type="text" name="youtube_link" id="youtube_link" class="form-control" placeholder="Youtube link video">
                            </div>
                            <div class="form-group form-group-image">
                                <label class="control-label">Video Background</label>
                                <div class="dungdt-upload-box dungdt-upload-box-normal active" data-toggle="modal" data-target="#cdn-browser-modal">
                              
                                  <div class="attach-demo" title="Change file"
                                   data-url="{{route('media.getMedia')}}" data-urlcnt="{{route('media.getMediaCount')}}" data-field="normal" data-upload="{{route('media.getSinglemedia')}}" id="singleinput" data-field2="video_file" data-field3="videomedia">
                                    <span id="videomedia"><img src="{{url('/')}}/uploads/media/no-image.png" class="image-responsive" style="width:40%;"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="video_file" id="video_file" v-model="value">
                                     
                                  </div>
                                </div>
                            </div>
                            <div class="panel">
                                <div class="panel-title"><strong>Gallery</strong></div>
                                <div class="panel-body">
                                  <div class="dungdt-upload-multiple active">
                                    <div class="attach-demo d-flex" id="gallerymedia" data-field="multiple"></div>
                                  </div>
                                  <div class="upload-box" v-show="!value">
                                    <input type="hidden" name="gallery[]" id="gallery" value="0">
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
                                @endphp
                                  <label class="term-item">
                                    <input type="checkbox" name="bhk[]" value="{{$bhk->id}}">
                                    <span class="term-name">{{$bhk->name}}</span>
                                    &nbsp;
                                    <input type="number" step="any" min="0" name="price{{$bhk->id}}" class="term-name" placeholder="{{$bhk->name}} Price">
                                    &nbsp;
                                    <input type="radio" name="default" class="term-name" value="{{$bhk->id}}" required> Tick <i class="fa fa-check-circle-o"></i> Default for listing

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
                                          <input type="number" placeholder="Example: 3" name="no_bed" id="no_bed" class="form-control" min="0">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>No. Bathroom</label>
                                          <input type="number" placeholder="Example: 5" name="no_bathroom" id="no_bathroom" class="form-control" min="0">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Square</label>
                                          <input type="number" placeholder="Example: 100" name="square" id="square" class="form-control" min="0">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Garages</label>
                                          <input type="number" placeholder="Example: 100" name="no_garage" id="no_garage" class="form-control" min="0">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Year built</label>
                                          <input type="number" placeholder="Example: 2020" name="year_built" id="year_built" class="form-control" min="0">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>Area</label>
                                          <input type="number" placeholder="Example: 100" name="area" id="area" class="form-control" min="0">
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="panel">
                            <div class="panel-title"><strong>Locations</strong></div>
                              <div class="panel-body">
                                  <div class="form-group">
                                    <select name="state_id" id="state_id" class="form-control" required="true" data-url="{{route('fetchCity')}}">
                                        <option value="">-- Please Choose State --</option>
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
                                    <select name="city_id" id="city_id" class="form-control" required="true">
                                        <option value="">-- Please Choose City --</option>
                                    </select>
                                  </div>
                                  <div class="form-group">
                                      <label class="control-label">Pincode</label>
                                      <input type="text" name="pincode" id="pincode" class="form-control" placeholder="Pincode" >
                                  </div>
                                  <div class="form-group">
                                      <label class="control-label">Real address</label>
                                      <input type="text" name="address" id="searchInput" class="form-control" placeholder="Real address" required>
                                  </div>
                                  <div class="form-group">
                                    <label class="control-label">The Geographic coordinate</label>
                                    <div class="control-map-group">
                                       <div id="map"></div>
                                      <div class="g-control">
                                        <div class="form-group">
                                          <label>Latitude:</label>
                                          <input type="text" name="map_lat" id="map_lat" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                          <label>Map Longitude:</label>
                                          <input type="text" name="map_lng" id="map_lng" class="form-control" required>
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
                    </div>
                    <div class="col-md-3">
                        <div class="panel">
                            <div class="panel-title"><strong>Category</strong></div>
                            <div class="panel-body">
                              <div class="terms-scrollable">
                                @php
                                  foreach($category_data as $cat){
                                @endphp
                                  <label class="term-item">
                                    <input type="checkbox" name="category_id[]" value="{{$cat->id}}">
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
                                            <input type="radio" name="property_type" id="property_type_buy" value="Sale" required>
                                            For Sale 
                                        </label>
                                    </div>
                                    <div>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="property_type" id="property_type_rent" value="Rent" required> 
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
                                @endphp
                                  <label class="term-item">
                                    <input type="checkbox" name="furnishing[]" value="{{$fur->id}}">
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
                                        <input type="checkbox" name="is_sold" value="1"> Sold Out
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-title"><strong>Possession Status</strong></div>
                            <div class="panel-body">
                                <div class="form-switch">
                                    <label>
                                        <input type="checkbox" name="possession" value="1" /> Ready To Move
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-title"><strong>Keyproperty Assurity</strong></div>
                            <div class="panel-body">
                                <div class="form-switch">
                                    <label>
                                        <input type="checkbox" name="assurity" value="1"> Assured Property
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
                                @endphp
                                  <label class="term-item">
                                    <input type="checkbox" name="amenties[]" value="{{$amen->id}}">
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
                                    <span id="featuremedia"><img src="{{url('/')}}/uploads/media/no-image.png" class="image-responsive" style="width:40%;"></span>
                                  </div>
                                  <div class="upload-actions justify-content-between" v-show="value">
                                       <input type="hidden" name="feature_img" id="feature_img" v-model="value">
                                     
                                  </div>
                                </div>
                            </div>
                            </div>
                        </div>
                         
                        <div class="panel">
                          <div class="card-footer">
                            <input type="submit" name="submit" id="submit" class="btn btn-primary float-sm-right" value="Add Property">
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
        anchorPoint: new google.maps.Point(0, -29)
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

function handleEvent(event) {
  $('#map_lat').val(event.latLng.lat());
         $('#map_lng').val( event.latLng.lng());
     
}


</script>

@include('admin.layout.footer')