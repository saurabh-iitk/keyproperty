@include('front.layout.header')
@include('front.layout.navbar')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<style>
.table, .table_border {
    border: 1px solid #f3eaea !important;
}
.list-inline-item h2
{
	margin: 0 auto;
}
.listing_single_description h3{
	font-size: 16px;
	margin: 0 auto;
}

.listing_single_description .list-inline-item
{
padding: 10px 12px !important;
}

.lsd_list li {
    border-radius: 8px;
    border: 1px solid #d8e3f1;
    background-color: rgb(247, 247, 247);
    height: auto !important;;
    padding: 16px 25px !important;
    text-align: center;
}
.sl_creator{
		text-align: center;
	}
	
.service-wishlist {
    font-family: "Nunito";
    color: #ffffff;
    font-weight: bold;
    line-height: 1.2;
    margin-top:-34px;
     margin-left:-40px;
     cursor:pointer;
}

a:not([href]):not([tabindex]) {
    color: inherit;
    text-decoration: none;
    float: left;
    margin-top: 4px;
    margin-left: -155px;
    font-size: 21px;
}

.service-wishlist.active {
    color: #f60808 !important;
}

	@media only screen and (max-width: 767px) {
		.price {
			margin-left: 12%;
		}
		
}

	
</style>
<!-- Listing Single Property -->
	<section class="listing-title-area">
		<div class="container">
			@include('front.layout.mobileSearch')
			@php
			                $city_id =  $property->city_id;
					   
						    $city_name= Helper::fetchCityName($city_id);
						    
						    
						    
                            $site_mobile = Helper::getSiteContact('mobile');
                            $site_whatsapp = Helper::getSiteContact('whatsapp');
                            $site_email = Helper::getSiteContact('email');
			
                        	if($property->property_type=="Sale"){
                        		$str="sale/property-details";
                        	$urlDetail=url('sale/property-details')."/".$property->slug;
                        	}else{
                        		$str="rent/property-details";
                        	$urlDetail=url('rent/property-details')."/".$property->slug;
                        	}   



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
                        	if($feature_img)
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
						$user_icon = Helper::fetch_photo($user_icon);
	                    if($user_icon)
						{
	                        $userPhoto=$public_url.'/'.$user_icon;
                        }
						else
						{
                        	$userPhoto=$placeholder;
                        }

	                    if($property->video_file)
						{
                        	$video_file=$property->video_file;
                            $video_image='';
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
						    <li class="breadcrumb-item"><a href="https://keyproperty.in/">Home</a></li>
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
						<div class="price float-left fn-400 btn btn-sm btn-primary">
							@if($priceShortMin and 0)
								<h4>₹ {{$priceShortMin}} to ₹ {{$priceShortMax}}</h4>
							@else
							<h4 class="askforprice pt-1" onclick="save_lead('{{$property->title}}', '{{$property->id}}')" style="cursor:pointer;color:white">Ask for Price</h4>
							@endif
						</div>
						<style>
							/* .btn.share-btn 
							{
								margin-top: -60px !Important;
								padding-left: 30px !Important;
							} */


							@media only screen and (max-width: 767px) {
								.btn.share-btn {
										margin-left: -96px !Important;
										font-size: 19px !Important;
									}
								}
						</style>
						<x-share-link :urlDetail="$urlDetail"/>
						
						 <a class="service-wishlist {{Helper::is_marked_favourite($property->id)}}" id="fav_{{$property->id}}" onclick="mark_favourite('{{$property->id}}')"><i class="fa fa-heart"></i></a>
						 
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
					<div class="row" id="imageGallery">
				
						@php
							$gal = isset($property->gallery) ? json_decode($property->gallery) : [];
							$totalImages = count($gal);
							$visibleImages = min(6, $totalImages); // Display only 6 images initially
							$cnt = 1;
				
							foreach ($gal as $g) {
								$img = Helper::fetch_photo($g);
				
								$gallery = Helper::url_exists($public_url.'/'.$img) ? $public_url.'/'.$img : $placeholder;
				
								$galleryClass = ($cnt < 6) ? 'spls_style_two mb30' : 'spls_style_two end_style mb30';
						@endphp
				
						<div class="col-sm-6 col-lg-6 image-item" style="{{ $cnt > 6 ? 'display: none;' : '' }}">
							<div class="{{ $galleryClass }}">
								<a class="popup-img" href="{{ $gallery }}">
									<img class="img-fluid w100" src="{{ $gallery }}" alt="{{ $img }}" style="height: 140px;">
								</a>
								@if($cnt > 6)
									<h3 class="title"><a class="popup-img" href="{{ $gallery }}">+{{ $cnt }}</a></h3>
								@endif
							</div>
						</div>
				
						@php
								$cnt++;
							}
						@endphp
				
					</div>
					
					@if($totalImages > 6)
						<button id="showMoreBtn" class="btn btn-light btn-sm btn-outline-success">Show More</button>
						<button id="showLessBtn" class="btn btn-light btn-sm btn-outline-danger" style="display: none;">Show Less</button>
					@endif
				</div>

			</div>
		</div>
	</section>

	<!-- Agent Single Grid View -->
	<section class="our-agent-single bgc-f7 pb30-991">
		<div class="container">
			<div class="row flex-row ">
				<nav class="tabbable" id="property-menu">
					<div class="nav nav-tabs" id="nav-tab" role="tablist">
					<a class="nav-item nav-link active scroll" id="nav-overviewbtn" href="#nav-overview">Overview</a>
					@if(!empty($property->furnishing))<a class="nav-link"  href="#nav-furnishing">Furnishing</a>@endif
					@if(!empty($property->video_file))<a class="nav-link" href="#nav-video">Video</a>@endif
					@if(!empty($property->amenties))<a class="nav-link"  href="#nav-amenities">Amenities</a>@endif
					@if(!empty($property->unit_section))<a class="nav-link"  href="#nav-unit">Unit Section</a>@endif
					@if(!empty($property->price_list))<a class="nav-link"  href="#nav-price">Price List</a>@endif
					@if(!empty($property->specification))<a class="nav-link"  href="#nav-specification" >Specifications</a>@endif
					@if(!empty($property->map_lat))<a class="nav-link"  href="#nav-landmark">Location & Landmarks</a>@endif
					@if(!empty($property->connect_road))<a class="nav-link"  href="#nav-roads">Connecting Roads</a>@endif
					@if(!empty($property->floor_plan))<a class="nav-link"  href="#nav-floor">Floor Plan</a>@endif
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
									<li><strong>Property ID</strong><br>
										KP{{$property->id}}	
									</li>
									
									<li><strong>Project RERA Reg.</strong><br>
										{{$property->rera_reg}}	
									</li>
								</ul>
							</div>
							@endif
							<div class="listing_single_description">
								<div class="lsd_list">
									<ul class="mb0">
										@if($property->category_id)<li class="list-inline-item"><h3>{{Helper::fetchCategoryData($property->category_id)}}</h3></li>@endif
										@if($property->no_bed)<li class="list-inline-item"><h3>Beds: {{$property->no_bed}}</h3></li>@endif
										@if($property->no_bathroom)<li class="list-inline-item"><h3>Baths: {{$property->no_bathroom}}</h3></li>@endif
										@if($property->square)<li class="list-inline-item"><h3>Project Size: {{$property->project_size}} flat from {{$property->square}} to {{$property->area}}</h3></li>@endif

									</ul>
								</div>
								<h4 class="mb30"><h2>Short Description</h2></h4>
						    	<p class="mt10 mb10">{!!($property->short_content)?$property->short_content:''!!}</p>
								

								<h4 class="mb30"><h2>Description</h2></h4>
						    	<p class="mt10 mb10">{!!($property->content)?$property->content:''!!}</p>
							</div>
							<div class="additional_details">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15">Property Information: </h2>
									</div>
									<div class="col-md-6 col-lg-6 col-xl-6 table_border">
										<ul class="list-inline-item">
											@if(!empty($property->project_size))
													<li><p><span>Property Size:</span> {{$property->project_size}}</p></li>
												@else
													<li><p><span>Property Size:</span> No Data</p></li>
												@endif
											
												@if(!empty($property->low_cost))
													<li><p><span>Low Cost :</span> {{$property->low_cost}}</p></li>
												@else
													<li><p><span>Low Cost :</span> No Data</p></li>
												@endif
											
												@if(!empty($property->high_cost))
													<li><p><span>High Cost :</span> {{$property->high_cost}}</p></li>
												@else
													<li><p><span>High Cost :</span> No Data</p></li>
												@endif
											
												@if(!empty($property->project_area))
													<li><p><span>Project Area :</span> {{$property->project_area}}</p></li>
												@else
													<li><p><span>Project Area :</span> No Data</p></li>
												@endif
											
										</ul>
									</div>
									<div class="col-md-6 col-lg-6 col-xl-6 table_border">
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
										<h2 class="mb15">Furnishing Details: </h2>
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
											echo '<li style="display:inline;padding: 14px;"><img src="'.$icon.'" style="width:27px;height:27px;padding-right: 6px;"/>'.$adata->name.'</li>';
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
						<!-- <div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-video">
							<div class="application_statics mt30">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15">Video: </h2>
									</div>
									<div class="col-md-6 col-lg-6 col-xl-6">
									<video controls="false"  style="width: 709px;"><source src="{{$video_file}}" type="video/mp4"></video>
									</div>
								</div>
							</div>
						</div> -->
						@php } @endphp
						@php
						if(!empty($property->amenties)){
						@endphp
						<div class="col-lg-12" data-bs-spy="scroll" data-bs-target="#property-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0" id="nav-amenities">
							<div class="application_statics mt30">
								<div class="row">
									<div class="col-lg-12">
										<h2 class="mb15">Amenities Details: </h2>
									</div>
									<div class="col-sm-12 col-md-12 col-lg-12">
									    <div class="row table_border">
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
										<h2 class="mb15">Unit Section: </h2>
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
										<h2 class="mb15">Price List: </h2>
									</div>
									@php
										$priceList=json_decode($property->price_list);	
									@endphp
									<div class="col-md-12 col-lg-12 col-xl-12">
										<table class="table table-striped">
											<tr>
												<th class="col-4"  style="text-align:center">Unit</th>
												<th class="col-2"  style="text-align:center">Area</th>
												<th class="col-4 " style="text-align:center">Price</th>
											</tr>
										@php
											foreach($priceList as $pr)	{
										@endphp
											<tr>
												<td style="text-align:center">{{$pr->unit_type}}</td>
												<td style="text-align:center">{{$pr->area}}</td>
												<td style="text-align:center">
												@if($pr->price > 0 &&  $pr->price !='Price on Request')
													<h2>₹ {{$pr->price}}</h2>
												@else
												<div class="pricefn-400  btn btn-sm btn-primary">
													<h2 data-toggle="modal" class="askforprice color-white m0" data-target="#askforprice" style="cursor:pointer;color:white">Ask for Price</h2>
												</div>
												@endif
											</td>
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
										<h2 class="mb15">Specifications: </h2>
									</div>
									@php
										 $specification=json_decode($property->specification);	
									@endphp
									<div class="col-sm-12 col-md-12 col-lg-12">
                                        <div class="row col-12 p-0 m-0 table_border">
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
								<h2 class="mb30">Location: <small class="float-right">{{$property->address}}</small></h2>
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
										<h2 class="mb15"><strong>Connecting Roads: </strong></h2>
									</div>
									@php
										 $connect_road=json_decode($property->connect_road);	
									@endphp
									
									<div class="col-sm-12 col-md-12 col-lg-12">
                                        <div class="row col-12 p-0 m-0 table_border">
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
								<div class="media" style="margin-bottom: 12px;display:block">
									<img class="mr-3" src="{{$userPhoto}}" alt="lc1.png" style="width:95px;height:95px;border-radius:50%">
									<div class="media-body" style=" margin-top: 24px; margin-bottom: -20px; ">
								    	<h5 class="mt-0 mb0">{{$property->name}}</h5>
								    	<a class="text-thm" target="_blank" href="{{route('public_profile', $property->user_slug)}}">View My Listing</a>
								  	</div>
								</div>
							</div>
							<ul class="sasw_list mb0 text-center">
							
								@if(Auth::check())
										<li class="list-inline-item"><a href="tel:{{$property->contact}}"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
										<li class="list-inline-item"><a href="https://wa.me/{{$property->whatsapp}}?text=Hi+I+found+you+on+KeyProperty,+I+have+a+query"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
										@else
										<li class="list-inline-item"><a href="{{route('login')}}?ref=call&redirect={{url()->current()}}"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
										<li class="list-inline-item"><a href="{{route('login')}}?ref=whatsapp&redirect={{url()->current()}}"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
									@endif

									<li class="list-inline-item" style="width: 30px;">
										<style>
											.networks-5
											{
												width: 100% !important;
												float: right !important;
												margin-right: -35px !important;
											}
										</style>
									<x-share-link :urlDetail="URL::current()" />



								{{-- <li class="search_area"><a href="tel:{{$site_mobile}}" target="_balnk"><button class="btn btn-outline-primary btn-lg"><i class="fa fa-phone"></i> Call </button></a></li> --}}
								{{-- <li class="search_area"><a href="https://wa.me/{{$site_whatsapp}}?text=Hey%20KeyProperty%2C%0AI%27m%20interested%20in%20this%20property%20{{$urlDetail}}%0APrice%3A%20INR%20{{urlencode($property->def_price)}}%0ALocation%3A%20India%20%3E%20{{urlencode($city_name)}}%0APID%3A%20{{urlencode($property->id)}}%0APlease%20send%20me%20more%20information%0A" target="_balnk"><button class="btn btn-outline-success btn-lg"><i class="fa fa-whatsapp"></i> WhatsApp </button></a></li> --}}
								<!--<x-share-link :urlDetail="route('public_profile', $property->user_slug)" />-->
							</ul>
						</div>
					</div>
					<div class="terms_condition_widget">
						<h4 class="title">Properties by Categories</h4>
						<div class="widget_list">
							<ul class="list_details">
								<?php
								foreach ($property_data_summary as $property_data) { ?>
									<li><a href="{{route('fetchData', ['property_type' => 'Sale', 'search_city' => $city_name, 'category_id' =>  $property_data->category_id , 'main_category_id' =>  $property_data->category_type ])}}"><i class="fa fa-caret-right mr10"></i>{{$property_data->category_name}} <span class="float-right">{{$property_data->property_count}} properties</span></a>
									</li>
								<?php
								}
								?>
							</ul>
						</div>
					</div>
					<div class="terms_condition_widget">
						<h4 class="title">Properties Listed in nearby Localities</h4>
						<div class="widget_list" style="overflow-y: scroll;height: 350px;">
							<ul class="list_details">
								<?php
								foreach ($locality_data_summary as $locality) {
									$property_address = $locality->property_address;
									$address = str_replace(' ', '+', html_entity_decode($property_address));
									$link = route('fetchData', ['property_type' => 'Sale', 'search_city' => $city_name, 'address' =>  $address]);
									$link = urldecode($link);

									$property_count = $locality->property_count;
								?>
									<li><a href="{{$link}}"><i class="fa fa-caret-right mr10"></i>{{$property_address}} <span class="float-right">{{$property_count}} properties</span></a>
									</li>
								<?php
								}
								?>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	@php
    $propertyTitle = "Your Property Title Here";
@endphp
<x-ask-for-price :propertyTitle="$propertyTitle" />
<!-- Modal -->
<div class="modal fade" id="mark_favourite" tabindex="-1" role="dialog" aria-labelledby="mark_favourite" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width:400px">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="mark_favourite">Login with Mobile No</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="top_message_login">
				</div>

				<div class="form-group step1">
					<label for="mobile">Mobile No.</label>
					<input type="number" class="form-control" id="mobile_login" pattern="[0-9]{10}" placeholder="Enter your 10-digit Mobile Number" required>
				</div>

				<input type="hidden" id="property_id_login" value="">

				<div class="form-group step2">
					<label for="">OTP</label>
					<input type="number" maxlength="6" class="form-control" id="otp_login">
					<a href="javascript:void(0);" id="resend_login_otp" onclick="resend_login_otp()">Resend OTP</a>
				</div>
				<div class="message_login">
				</div>
			</div>

			<div class="modal-footer float-left">
				<input type="button" name="submit" value="Send OTP" class="btn-md btn btn-primary step1" onclick="send_login_otp()">
				<input type="button" name="submit" value="Verify" class="btn-md btn btn-primary step2" onclick="verify_login_otp()">
			</div>

		</div>
	</div>
</div>

 <script>
     function validNumber(){
    $("#mobile").on("keyup", function (){
      var num = $(this).val();
      if(num.length > 10){
        alert("Mobile number should not exceed 10 digits");
      }
    });
  }
  validNumber();
</script>



@include('front.layout.footer')

<script>
    var mobileInput = document.getElementById("mobile");
    mobileInput.addEventListener("input", function() {
    
        var inputValue = mobileInput.value.trim();
        if (inputValue.length > 10) {
            
            mobileInput.value = inputValue.slice(0, 10);
        }
    });
</script>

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

$('.step1').fadeIn();
$('.step2').fadeOut();
$('.message').fadeOut();
$('.top_message').hide();
$('.top_message').css('color', 'green');
$('.top_message').css('margin-bottom', '10px');
$('#resend_otp').css('color', '#007bff');

$('.askforprice').on('click', function () {
	$('.step1').fadeIn();
	$('.step2').fadeOut();
	$('.message').fadeOut();
	$('.top_message').hide();
});


    $(document).ready(function() {
    // Retrieve wishlist count from local storage on page load
    var wishlistCount = localStorage.getItem('wishlistCount');
    	if (wishlistCount !== null) {
    		$('#wishlist_count').text(wishlistCount);
    	}
    });
	
	
	function mark_favourite(property_id, login = false) {
		var user_id = '@if(Auth::user()){{Auth::user()->id}}@endif';
    	if (user_id.length !== 0 || login ===true) {
			$.ajax({
				type: 'post',
				url: '{{route('markFavourite')}}',
				data: {
					property_id: property_id
				},
				cache: false,
				success: function(response) {
					if (response.ACTION == 'MARKED') {
						$('#fav_' + property_id).addClass('active');
						$('.favnumber').html(response.COUNT);
					} else if (response.ACTION == 'UNMARKED') {
						$('#fav_' + property_id).removeClass('active');
						$('.favnumber').html(response.COUNT);
					} else if (response.ACTION == 'NOT_LOGIN') {
						$('.service-wishlist').removeClass('active');
						$('.step1').show();
						$('.step2').hide();
						$('.message_login').hide();
						$('.top_message_login').hide();
						$('#property_id_login').val(property_id);
						$('#mark_favourite').modal('show');
					} else {
					}
					if(login === true)
					{
					    window.location= window.location.href;
					}
				},
			});
		} else {
			$('.step1').show();
			$('.step2').hide();
			$('.message_login').hide();
			$('.top_message_login').hide();

			$('#property_id_login').val(property_id);
			$('#mark_favourite').modal('show');
		}
	}
	
	function send_login_otp() {
		$('.step1').fadeIn();
		$('.step2').fadeOut();
		$('.message').fadeOut();
		$('.top_message_login').hide();

		var mobile = $('#mobile_login').val();
		var property_id = $('#property_id_login').val();
		$.ajax({
			type: 'post',
			url: '{{route('sendLoginOtp')}}',
			data: {
				property_id: property_id,
				mobile: mobile
			},
			cache: false,
			success: function(response) {
				if (response.action == 'ALREADY_LOGGEDIN') {
					$('.step1').hide();
					$('.step2').hide();
					$('.top_message_login').show().html('You are already Logged in, Please Reload Page');
				}

				if (response.action == 'OTP_SENT') {
					$('.step1').hide();
					$('.step2').show();
					$('.top_message_login').show().html('We have sent 4 digit OPT on given Mobile No.');
				}
				// if (response.action == 'MOBILE_NOT_EXIST') {
				// 	$('.top_message_login').show().css('color', 'red').html('Mobile No. does not exist, Redirecting to Signup Page...');
				// 	window.location =  '{{route("register")}}';
				// }

				// Check Mobile No. does not exist Redirect Register Page Start
				if (response.action == 'MOBILE_NOT_EXIST') {
					Swal.fire({
						icon: 'error',
						title: 'Mobile No. does not exist',
						text: 'Redirecting to Signup Page...',
						showConfirmButton: false,
						timer: 3000 
					}).then(() => {
						window.location = '{{ route("register") }}';
					});
				}
				// Check Mobile No. does not exist Redirect Register Page End
			},
		});
	}
	function resend_login_otp() {
		var mobile = $('#mobile_login').val();
		$.ajax({
			type: 'post',
			url: '{{route("resendLoginOtp")}}',
			data: {
				mobile: mobile
			},
			cache: false,
			success: function(response) {
				if (response.action == 'OTP_RESENT') {
					$('.top_message').css('color', 'green');
					$('.top_message').show().html('We have resent the OTP on given Mobile No.');
				}
			},
		});
	}
	function verify_login_otp() {
		var property_id = $('#property_id_login').val();
		var otp = $('#otp_login').val();
		$('.top_message_login').hide();
		$.ajax({
			type: 'post',
			url: '{{route('verifyLoginOtp')}}',
			data: {
				otp: otp
			},
			cache: false,
			success: function(response) {
				if (response.action == 'OTP_MATCHED') {
					$('.step2').hide();
					$('.step1').hide();
					$('#otp_login').val('');
					$('#mobile_login').val('');
					$('#mark_favourite').modal('hide');
					mark_favourite(property_id, true);
				}
				else {
					$('.top_message_login').show().css('color', 'red').html('Entered OTP does not match');
				}
			},
		});
	}

    document.addEventListener('DOMContentLoaded', function () {
        var totalImages = {{ $totalImages }}; 
    
        document.querySelectorAll('.image-item').forEach(function (item, index) {
            if (index >= 6) {
                item.style.display = 'none';
            }
        });
    });
</script>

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

@php
$settings=Helper::getMapKey();
@endphp
<script src="https://maps.googleapis.com/maps/api/js?key={{$settings->map_key}}&callback=initMap&v=weekly&v=3.exp&libraries=places" defer></script>