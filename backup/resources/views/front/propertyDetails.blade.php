@include('front.layout.header')
@include('front.layout.navbar')
<!-- Listing Single Property -->
	<section class="listing-title-area">
		<div class="container">
			@include('front.layout.mobileSearch')
			@php
					   
						    
						if(!empty($price1=$property->min_price)){
							$priceShortMin=Helper::getPriceShort($property->min_price);
						}else{
							$priceShortMin="N.A";
						}
						if(!empty($price2=$property->def_price)){
							$priceShortMax=Helper::getPriceShort($property->def_price);
						}else{
							$priceShortMax="N.A";
						}
						
                        $public_url=Helper::cdn_path("/uploads/media");
						$placeholder=$public_url.'/no-image.png';
						
						if($property->feature_img)
						{

                            $feature_img=Helper::fetch_photo($property->feature_img);
                        	if(Helper::url_exists($public_url.'/'.$feature_img))
                        	{
                        	    $feature_image=$public_url.'/'.$feature_img;
                            }
	                        else
	                        {
	                        	$feature_image=$placeholder;
	                        }
	                    }
	                    else
	                    {
	                    	$feature_image=$placeholder;
	                    }
	                    $user_icon=$property->user_icon;
	                    if($user_icon){
	                    
	                        if(Helper::url_exists($public_url.'/'.$user_icon))
							{
								$userPhoto=$public_url.'/'.$user_icon;
							}else{
								$userPhoto=$placeholder;
							}
                        }else{
                        	$userPhoto=$placeholder;
                        }

	                    if($property->video_file){
                        $video_file=Helper::fetch_photo($property->video_file);
                        
                            
                            if(Helper::url_exists($public_url.'/'.$feature_image))
                            {
	                        	$video_image=$public_url.'/'.$video_file;
	                        }else{
	                        	$video_image=$placeholder;
	                        }
	                    }else{
	                    	$video_image=$placeholder;
	                    }
	                    if($property->floor_plan){
                        $floor_plan=Helper::fetch_photo($property->floor_plan);
                        
                            
                            if(Helper::url_exists($public_url.'/'.$feature_image))
                            {
	                        	$floor_image=$public_url.'/'.$floor_plan;
	                        }else{
	                        	$floor_image=$placeholder;
	                        }
	                    }else{
	                    	$floor_image=$placeholder;
	                    }

						
						if($property->possession==1){
						$possession="New";
						}elseif($property->possession==2){
						$possession="New Launch";
						}elseif($property->possession==3){
						$possession="Early Stage Construction";
						}elseif($property->possession==4){
						$possession="Near Possession";
						}elseif($property->possession==5){
						$possession="Mid Stage Construction";
						}elseif($property->possession==6){
						$possession="Ready to Move";
						}else{
						$possession="New";
						}

			@endphp
			<div class="row">
				<div class="col-lg-12">
					<div class="breadcrumb_content style2 mb0-991">
						<ol class="breadcrumb">
						    <li class="breadcrumb-item"><a href="#">Home</a></li>
						    <li class="breadcrumb-item active text-thm" aria-current="page">{{$property->property_type}}</li>
						    
						</ol>
					</div>
				</div>	
			</div>
			<div class="row mb30">
				<div class="col-lg-9 col-xl-9">
					<div class="single_property_title mt30-767">
						<h1>{{$property->title}}</h1>
						<h2>{{$property->address}}, {{Helper::fetchCityName($property->city_id)}},( <strong>{{$possession}}</strong> )</h2>
					</div>
				</div>
				<div class="col-lg-3 col-xl-3">
					<div class="single_property_social_share">
						<div class="price float-left fn-400">
							<h2>₹ {{$priceShortMin}} to ₹ {{$priceShortMax}}</h2>
						</div>
						
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-7 col-lg-8">
					<div class="row">
						<div class="col-lg-12">
							<div class="spls_style_two mb30-520">
								<a class="popup-img" href="{{$feature_image}}"><img class="img-fluid w100" src="{{$feature_image}}" alt="1.jpg" style="height:450px;"></a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-5 col-lg-4">
					<div class="row">
					@php
	                    if(!empty($gal=json_decode($property->gallery))){
							$cnt=1;
	                    foreach($gal as $g){
							
								$img=Helper::fetch_photo($g);
								
								
								if(Helper::url_exists($public_url.'/'.$img))
								{
									$gallery=$public_url.'/'.$img;
								}else{
									$gallery=$placeholder;
								}

								if($cnt < 6){
									echo '
									<div class="col-sm-6 col-lg-6">
										<div class="spls_style_two mb30">
											<a class="popup-img" href="'.$gallery.'"><img class="img-fluid w100" src="'.$gallery.'" alt="'.$img.'" style="height: 140px;"></a>
										</div>
									</div>';
								}else{
									echo '
									<div class="col-sm-6 col-lg-6">
										<div class="spls_style_two end_style mb30">
											<img class="img-fluid w100" src="'.$gallery.'" alt="'.$gallery.'" style="height:140px;">
											<h3 class="title"><a class="popup-img" href="'.$gallery.'">+'.$cnt.'</a></h3>
										</div>
									</div>';
								}
								
								
								$cnt++;
							}
						}
                       	
					@endphp
						
					
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Agent Single Grid View -->
	<section class="our-agent-single bgc-f7 pb30-991">
		<div class="container">
			<div class="row flex-row">
				<nav class="tabbable" id="property-menu">
					<div class="nav nav-tabs" id="nav-tab" role="tablist">
					<a class="nav-item nav-link active scroll" id="nav-overviewbtn" href="#nav-overview">Overview</a>
					@if(!empty($property->furnishing))<a class="nav-link"  href="#nav-furnishing">Furnishing</a>@endif
					@if(!empty($property->video_file))<a class="nav-link" href="#nav-video">Video</a>@endif
					@if(!empty($property->amenties))<a class="nav-link"  href="#nav-amenities">Amenities</a>@endif
					@if(!empty($property->unit_section))<a class="nav-link"  href="#nav-unit">Unit Section</a>@endif
					@if(!empty($property->price_list))<a class="nav-link"  href="#nav-price">PriceL ist</a>@endif
					@if(!empty($property->specification))<a class="nav-link"  href="#nav-specification" >Specifications</a>@endif
					@if(!empty($property->map_lat))<a class="nav-link"  href="#nav-landmark">Location & Landmarks</a>@endif
					@if(!empty($property->connect_road))<a class="nav-link"  href="#nav-roads">Connecting Roads</a>@endif
					@if(!empty($property->floor_plan))<a class="nav-link"  href="#nav-roads">Floor Plan</a>@endif
					</div>
				</nav>
			
			</div>
		</div>
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-lg-8">
					<div class="row">
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-overview">
							@if(!empty($property->rera_reg))
							<div class="reraBox">
								<ul>
									<li><strong>Project RERA Reg.</strong><br>
										{{$property->rera_reg}}	
									</li>
								</ul>
							</div>
							@endif
							<div class="listing_single_description">
								<div class="lsd_list">
									<ul class="mb0">
										@if($property->category_id)<li class="list-inline-item"><h2>{{Helper::fetchCategoryData($property->category_id)}}</h2></li>@endif
										@if($property->no_bed)<li class="list-inline-item"><h2>Beds: {{$property->no_bed}}</h2></li>@endif
										@if($property->no_bathroom)<li class="list-inline-item"><h2>Baths: {{$property->no_bathroom}}</h2></li>@endif
										@if($property->square)<li class="list-inline-item"><h3>Project Size: {{$property->project_size}} flat from {{$property->square}} to {{$property->area}}</h3></li>@endif

									</ul>
								</div>
								<h4 class="mb30"><h2>Description</h2></h4>
						    	<p class="gpara second_para white_goverlay mt10 mb10">{{($property->short_content)?$property->short_content:''}}</p>
								<div class="collapse" id="collapseExample">
								  	<div class="card card-body">
								    	<p class="mt10 mb10">{!! $property->content !!}</p>
								  	</div>
								</div>
								<p class="overlay_close">
									<a class="text-thm fz14" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
								   	 Show More <span class="flaticon-download-1 fz12"></span>
								  	</a>
								</p>
							</div>
							<div class="additional_details">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15">Property Information</h2>
									</div>
									<div class="col-md-6 col-lg-6 col-xl-6">
										<ul class="list-inline-item">
											@if(!empty($property->project_size))<li><p><span>Property Size:</span> {{$property->project_size}}</p></li>@endif
											@if(!empty($property->low_cost))<li><p><span>Low Cost :</span> {{$property->low_cost}}</p></li>@endif
											@if(!empty($property->high_cost))<li><p><span>High Cost :</span> {{$property->high_cost}}</p></li>@endif
											@if(!empty($property->project_area))<li><p><span>Project Area :</span> {{$property->project_area}}</p></li>@endif
											
										</ul>
									</div>
									<div class="col-md-6 col-lg-6 col-xl-6">
										<ul class="list-inline-item">
										@if(!empty($property->no_bed))<li><p><span>Bedrooms :</span> {{$property->no_bed}}</p></li>@endif
										@if(!empty($property->no_bathroom))<li><p><span>Bathrooms :</span> {{$property->no_bathroom}}</p></li>@endif
										@if(!empty($property->no_garage))<li><p><span>Garage :</span> {{$property->no_garage}}</p></li>@endif
										@if(!empty($property->square))<li><p><span>Area of Land (Sqft.) :</span> {{$property->square}}</p></li>@endif
										@if(!empty($property->area))<li><p><span>Area (Sqft.):</span> {{$property->area}}</p></li>@endif
										@if(!empty($property->total_unit))<li><p><span>Total Unit:</span> {{$property->total_unit}}</p></li>@endif
										@if(!empty($property->property_type))<li><p><span>Property Type :</span> {{$property->property_type}}</p></li>@endif
										</ul>
										
									</div>
									@if(!empty($property->promoter_name))
									<div class="col-md-12 col-lg-12 col-xl-12">
										<h2 class="mb15">Promoters</h2>
										<ul class="list-inline-item">
											<li><p><a href="#"><strong>Promoter Name:</strong>{{$property->promoter_name}}</a></p></li>
											<li><p><a href="#"><strong>Promoter Email:</strong> {{$property->promoter_email}}</a></p></li>
											<!-- <li><p><a href="#"><strong>Promoter Mobile:</strong> {{$property->promoter_mobile}}</a></p></li> -->
											<li><p><i class="fa fa-download bg-red"></i> <a href="{{$property->brochure_link}}" target="_blank"><strong>Download Brochure</strong></a></p></li>
										</ul>
									</div>
									@endif
								</div>
							</div>
						</div>
						@php
						if(!empty($property->furnishing)){
						@endphp
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-furnishing">
							<div class="application_statics mt30">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15">Furnishing Details</h2>
									</div>
									<div class="col-sm-12 col-md-12 col-lg-12">
									@php
									$furnishing=json_decode($property->furnishing);
									$lists  = array_chunk($furnishing, 4);
									$number = 1;
									foreach($lists as $fur){
										
										echo '<ul class="order_list list-inline-item row'.$number++.'">';
										foreach ($fur as $item) {
											$adata=Helper::fetchFurnishingData($item);
											if(!empty($adata->icon)){
												$icon=url('/').'/uploads/icon/'.$adata->icon;
											}else{
												$icon='no-image.png';
											}
											echo '<li style="display:inline;border-bottom: solid 1px #000;padding: 14px;"><a href="#"><img src="'.$icon.'" style="width:27px;height:27px;padding-right: 6px;"/>'.$adata->name.'</a></li>';
										}
										
											echo '</ul>';
										
									}
									@endphp
									
										</ul>
									</div>
								
								</div>
							</div>
						</div>
						@php } @endphp
						@php
						if(!empty($property->video_file)){
						@endphp
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-video">
							<div class="application_statics mt30">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15">Video</h2>
									</div>
									<div class="col-md-6 col-lg-6 col-xl-6">
									<video controls="false"  style="width: 709px;"><source src="#" type="video/mp4"></video>
									</div>
								</div>
							</div>
						</div>
						@php } @endphp
						@php
						if(!empty($property->amenties)){
						@endphp
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-amenities">
							<div class="application_statics mt30">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15">Amenities Details</h2>
									</div>
									<div class="col-sm-12 col-md-12 col-lg-12">
									    <div class="row">
                                        <?php
                                            $amenities=json_decode($property->amenties);
                                            foreach($amenities as $amenity_id)
                                            {
                                                $amentiesData=Helper::fetchAmentiesData($amenity_id);
                                                $icon='no-image.png';
                                                if(!empty($amentiesData->icon))
                                                {
                                                    $icon=$amentiesData->icon;
                                                }
                                        ?>
                                                <div class="col-sm-4 pt-2" style="border-bottom:1px solid #dee2e6; padding:12px;">
                                                    <img class="img-fluid rounded-lg" src="{{ asset('uploads/icon/'.$icon) }}" alt="{!!$amentiesData->name!!}" title="{!!$amentiesData->name!!}" style="width:30px;height:30px; padding-right:5px">
                                                    {!!$amentiesData->name!!}
                                                </div>
                                                
                                        <?php } ?>
                                          </div>
                                        
									</div>
								</div>
							</div>
						</div>
						@php } @endphp
						@php
						if(!empty($property->unit_section)){
						@endphp
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-unit">
							<div class="application_statics mt30">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15">Unit Section</h2>
									</div>
									@php
										$unitData=json_decode($property->unit_section);	
									@endphp
									<div class="col-md-12 col-lg-12 col-xl-12">
										<table class="table">
											<tr>
												<th class="col-4">Unit Type</th>
												<th class="col-2">Area</th>
												<th class="col-4">Price</th>
											</tr>
										@php
											foreach($unitData as $unit)	{
										@endphp
											
											<tr>
												<td>{{$unit->title}}</td>
												<td>{{$unit->rooms}}</td>
												<td>₹ {{substr($unit->carpet_area,6)}}</td>
											</tr>
										@php
											}
										@endphp
										</table>
									</div>
								</div>
							</div>
						</div>
						@php } @endphp
						@php
						if(!empty($property->price_list)){
						@endphp
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-price">
							<div class="application_statics mt30">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15">Price List</h2>
									</div>
									@php
										$priceList=json_decode($property->price_list);	
									@endphp
									<div class="col-md-12 col-lg-12 col-xl-12">
										<table class="table table-striped">
											<tr>
												<th class="col-4">Unit</th>
												<th class="col-2">Area</th>
												<th class="col-4">Price</th>
											</tr>
										@php
											foreach($priceList as $pr)	{
										@endphp
											
											<tr>
												<td>{{$pr->unit_type}}</td>
												<td>{{$pr->area}}</td>
												<td>₹ {{$pr->price}}</td>
											</tr>
										@php
											}
										@endphp
										</table>
									</div>
								</div>
							</div>
						</div>
						@php } @endphp
						@php
						if(!empty($property->specification)){
						@endphp
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-specification">
							<div class="application_statics mt30">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15">Specification</h2>
									</div>
									@php
										 $specification=json_decode($property->specification);	
									@endphp
									<div class="col-sm-12 col-md-12 col-lg-12">
                                        <div class="row col-12 p-0 m-0">
                                        @foreach($specification as $speci)
                                            <div class="row col-12 m-0" style="border-bottom:1px solid #dee2e6; padding:12px;">
                                                <div class="col-sm-6 m-0 p-0">
                                                    <span class="flaticon-tick" style="padding-right:12px;color:#ed420f;"></span><strong style="padding-right:30px;"> {{$speci->heading}}</strong>
                                                </div>
                                                
                                                <div class="col-sm-6 ">
                                                    {{$speci->value}}
                                                </div>
                                                
                                                 
                                            </div>
                                       @endforeach
                                       </div>
									</div>
								</div>
							</div>
						</div>
						@php } @endphp
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-landmark">
							<div class="application_statics mt30">
								<h2 class="mb30">Location <small class="float-right">{{$property->address}}</small></h2>
								<div class="property_video p0">
									<div class="thumb">
										<div id="map"></div>
										<div class="overlay_icon">
											<a href="https://maps.google.com/?q={{$property->map_lat}},{{$property->map_lng}}" target="_blank"><img class="map_img_icon" src="{{url('/')}}/html/images/header-logo.png" alt="header-logo.png"></a>
										</div>
									</div>
								</div>
							</div>
						</div>
						@php
						if(!empty($property->connect_road)){
						@endphp
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-roads">
							<div class="application_statics mt30">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15"><strong>Connecting Roads</strong></h2>
									</div>
									@php
										 $connect_road=json_decode($property->connect_road);	
									@endphp
									
									<div class="col-sm-12 col-md-12 col-lg-12">
                                        <div class="row col-12 p-0 m-0">
                                        @foreach($connect_road as $connect)
                                            <div class="col-12 pt-2" style="border-bottom:1px solid #dee2e6; padding:12px;">
                                                 <span class="flaticon-tick" style="padding-right:12px;color:#ed420f;"></span><strong style="padding-right:30px;"> {{$connect}}</strong>
                                            </div>
                                       @endforeach
                                       </div>
									</div>
								</div>
							</div>
						</div>
						@php } @endphp
						@if($property->floor_plan)
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-floor">
							<div class="application_statics mt30">
								<h2 class="mb30">Floor plans</h2>
								<div class="faq_according style2">
									<div class="accordion" id="accordionExample">
									    <div class="card floor_plan">
									    	<div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordionExample">
									      		<div class="card-body text-center">
											    	<img class="img-fluid" src="{{$floor_image}}" alt="floor_plan.png">
									        	
									     		 </div>
									    	</div>
									    </div>
									</div>
								</div>
							</div>
						</div>
						@endif
					</div>
				</div>
				<div class="col-md-4 col-lg-4">
					<div class="sidebar_listing_list">
						<div class="sidebar_advanced_search_widget">
							<div class="sl_creator">
								<h2 class="mb25">Listed By</h2>
								<div class="media">
									<img class="mr-3" src="{{$userPhoto}}" alt="lc1.png" style="width:95px;height:95px;">
									<div class="media-body">
								    	<h5 class="mt-0 mb0">{{$property->name}}</h5>
								    	<a class="text-thm" href="#">View My Listing</a>
								  	</div>
								</div>
							</div>
							<ul class="sasw_list mb0 text-center">
								
								<li class="search_area"><a href="#"><button class="btn btn-outline-primary btn-lg"><i class="fa fa-phone"></i> Call Agent</button></a></li>
								<li class="search_area"><a href="#"><button class="btn btn-outline-danger btn-lg"><i class="fa fa-envelope-o"></i> Send an Email</button></a></li>
								<li class="search_area"><a href="#"><button class="btn btn-outline-success btn-lg"><i class="fa fa-whatsapp"></i> WhatsApp Agent</button></a></li>
							</ul>
						</div>
					</div>
					<div class="terms_condition_widget">
						<h2 class="title">All Properties by Categories</h2>
						<div class="widget_list">
							<ul class="list_details">
								@php
								foreach($category_data as $catval){
								$catCount=Helper::getCountCateProperty($catval->id);
								if($catCount > 0){
								@endphp
								<li><a href="#"><i class="fa fa-caret-right mr10"></i>{{$catval->name}} <span class="float-right">{{$catCount}} properties</span></a>
								</li>
								@php
									}
								}
								@endphp

							</ul>
						</div>
					</div>
					<div class="terms_condition_widget">
						<h2 class="title">All Running Projects</h2>
						<div class="widget_list">
							<ul class="list_details">
								@php
								foreach($state_data as $stateval){
									$stateval->state_id;
							    $stateCount=Helper::getCountStateProperty($stateval->state_id);
								if($stateCount > 0){
								@endphp
								<li><a href="#"><i class="fa fa-caret-right mr10"></i>{{$stateval->state}} <span class="float-right">{{$stateCount}} properties</span></a>
								</li>
								@php
									}
								}
								@endphp
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@include('front.layout.footer')
<script>
  function initMap() {
  var center = {lat: {{!empty($property->map_lat)?$property->map_lat:''}}, lng: {{!empty($property->map_lng)?$property->map_lng:''}}};
  var map = new google.maps.Map(document.getElementById('map'), {
    zoom: 15,
    center: center,
  });
    var locations = [
       ['<strong>{{$property->title}}</strong><br>{{$property->address}}', {{!empty($property_data->map_lat)?$property_data->map_lat:''}}]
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
window.initMap = initMap;
</script>
<script>
	$(document).ready(function() {

$("button.scroll").on('click', function() {
  let id = $(this).prop('id');
  let payment = $("#payment");
  let shipping = $("#shipping");
  let secure = $("#secure");

  switch (id) {
	case 'paymentBtn':
	  myAnimate(payment);
	  break;
	case 'shippingBtn':
	  myAnimate(shipping);
	  break;
	case 'securedBtn':
	  myAnimate(secure);
	  break;
  }
});

function myAnimate(elem) {
  let offset = elem.offset();
  $('body, html').delay(600).animate({
	scrollTop: offset.top - 30
  }, 1000);
}
});
</script>
@php
	if($property->property_type=="Sale"){
		$str="sale/property-details";
	$urlDetail=url('sale/property-details')."/".$property->slug;
	}else{
		$str="rent/property-details";
	$urlDetail=url('rent/property-details')."/".$property->slug;
	}   
@endphp
<script type="application/ld+json">
{
  "@context": "https://schema.org/", 
  "@type": "{{$property->property_type}} Property", 
  "name": "{{$property->title}}",
  "image": "{{$feature_image}}",
  "description": "{!! $property->content !!}",
  "brand": {
    "@type": "Brand",
    "name": "{{$property->title}}"
  },
  "offers": {
    "@type": "Offer",
    "url": "{{$urlDetail}}",
    "priceCurrency": "INR",
    "price": "{{$priceShortMin}}"
  }
}
</script>

