@include('front.layout.header')
@include('front.layout.navbar')
	<!-- Home Design -->
<!-- MAP Search View -->
<style type="text/css">
    .dropdown-menu{
        min-width: 0px !important;
    }
</style>
	<section class="our-listing bgc-f7 pb30-991">
		<div class="container">
			@include('front.layout.mobileSearch')
			@php  
				$city_data_allow=Helper::getAllowedCity();
				$city_data_not=Helper::getNotAllowedCity();
				$city_data=Helper::getLocation();
			@endphp
			<div class="row">
				<div class="col-lg-6">
					<div class="breadcrumb_content style2 mb0-991">
						<ol class="breadcrumb">
						    <li class="breadcrumb-item"><a href="#">Home Page / {{$city->districts}}</a></li>
						</ol>
						<h2 class="breadcrumb_title">Search Property</h2>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="listing_list_style mb20-xsd tal-991">
						<a href="{{route('plans')}}"><button class="btn btn-danger"> + Our Plan</button></a>
					</div>
					<div class="dn db-991 mt30 mb0">
						<div id="main2">
							<span id="open2" class="flaticon-filter-results-button filter_open_btn style2"> Show Filter</span>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-4 col-xl-4">
					<div class="sidebar_listing_grid1 dn-991">
						<div class="sidebar_listing_list">
							<div class="sidebar_advanced_search_widget">
								<form name="main_search" id="main_search" method="POST" action="{{route('fetchData')}}">
									{{csrf_field()}}
									<ul class="sasw_list mb0">
										<li class="search_area">
										<div class="input-group"  style="width:98%;">
											<div class="input-group-prepend">
												<div class="input-group-text"><i class="flaticon-maps-and-flags"></i></div>
											</div>
											<input type="text" class="form-control" id="search_city_front" name="search_city" placeholder="Search Your Favorite City" required="" style="font-size:14px;" data-url="{{route('getFrontCity')}}" autocomplette="Off">

										</div>
										<p id="citysearchfront"></p>
										</li>
										<li>
										<li>
											<div class="search_option_two">
												<div class="candidate_revew_select">
													<select class="selectpicker w100 show-tick" name="category_id" id="category_id">
														<option>Property Type</option>
														@php
														foreach($category_data as $cat){
														@endphp

														<option value="{{$cat->id}}">{{$cat->name}}</option>

														@php
														}
														@endphp
													</select>
												</div>
											</div>
										</li>
										<h4>Price</h4>
										<li class="list-inline-item col-sm-5">
											    <div class="form-group">
											    	<input type="number" class="form-control" id="min_amt" name="min_amt" placeholder="Min Price">
											    </div>
										</li>
										<li class="list-inline-item col-sm-5">
											    <div class="form-group">
											    	<input type="number" class="form-control" id="max_amt" name="max_amt" placeholder="Max Price">
											    </div>
										</li>
										<li>
											<div class="form-group text-center">
												<label class="cursor-pointer">
												<input type="radio" name="property_type" id="property_type_buy" value="Sale" required>
												Sale 
												</label>
												<label class="cursor-pointer">
												<input type="radio" name="property_type" id="property_type_rent" value="Rent" required> 
												Rent
												</label>
											</div>

										</li>
										<li>
											<div class="search_option_button">
												<button type="submit" class="btn btn-block btn-thm">Search</button>
											</div>
										</li>
									</ul>
								</form>
							</div>
						</div>
						
					</div>
				</div>
				<div class="col-lg-8 col-xl-8">
						
					<div class="half_map_area">
						<div class="home_two_map style2">
						<div id="map"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- New Project -->
	@php
	if(count($project_data)> 0){
	@endphp
	<section id="feature-property" class="feature-property bgc-f7">
		<div class="container ovh">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center mb40">
						<h2>Projects in {{$city->districts}}</h2>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="feature_property_slider">
						@php
						
						    $public_url=Helper::cdn_path("/uploads/media");
						    $placeholder=$public_url.'/no-image.png';
						
							foreach($project_data as $pro)
							{
								if($pro->user_icon)
								{
									$user_icon=$pro->mediaFiles;
									// $user_icon=Helper::fetch_photo($pro->user_icon);
									
									//Helper::url_exists
								     $final_file=$public_url.'/'.$user_icon;
								    if(Helper::url_exists($final_file))
									{
										$userPhoto=$final_file;
									}
									else
									{
										$userPhoto=$placeholder;
									}
								}
								else
								{
									$userPhoto=$placeholder;
								}

								if($pro->banner){
									 $banner=Helper::fetch_photo($pro->banner);
									if(Helper::url_exists($public_url.'/'.$banner))
									{
										$userBanner=$public_url.'/'.$banner;
									}
									else
									{
										$userBanner=$placeholder;
									}
								}else{
									$userBanner=$placeholder;
								}
						@endphp

						<div class="item">
							<div class="feat_property">
								<div class="thumb">
									
										<img class="img-whp lazy-load" src="{{$userBanner}}" alt="fp1.jpg" style="height: 229px;">
									
										<div class="thmb_cntnt">
											@if($pro->is_assured==1)
											<ul class="tag mb0">
												<li class="list-inline-item"><a href="#">Keyproperty Assured</a></li>
											</ul>
											@endif
											<a class="fp_price" href="#"><small class="price-text">₹ {{$pro->min_price}} to {{$pro->max_price}}</small></a>
										</div>
								</div>
									
								<div class="details">
									<a href="{{url('project/project-details')}}/{{$pro->slug}}">
									<div class="tc_content">
										<p class="text-thm">{{$pro->project_size}}</p>
										<h4>{{$pro->title}}</h4>
										<p><span class="flaticon-placeholder"></span>{{$pro->address}} , {{$pro->districts}} , {{$pro->state}}</p>
										
									</div>
									</a>
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											
											<li class="list-inline-item"><a href="#">Listed By:</a></li>
											<li class="list-inline-item"><a href="#">{{$pro->name}}</a></li>
										</ul>
										<div class="fp_pdate float-right"><img class="lazy-load" src="{{$userPhoto}}" alt="pposter1.png" style="width: 34px;"></div>
									</div>
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-danger btn-sm"><i class="fa fa-envelope-o"></i> Email</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
											<li class="list-inline-item"><a href="{{url('project/project-details')}}/{{$pro->slug}}"><button class="btn btn-outline-info btn-sm"><i class="fa fa-edit"></i> Details</button></a></li>
										</ul>	
									</div>
								</div>
							</div>
						</div>
						@php } @endphp
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	@php } @endphp
	@php
	if(count($property_data)> 0){
	@endphp
	<section id="feature-property" class="feature-property bgc-f7">
		<div class="container ovh">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center mb40">
						<h2>Feature Properties {{$city->districts}}</h2>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="feature_property_slider">
						@php 
						
						    $public_url=Helper::cdn_path("/uploads/media");
						    $placeholder=$public_url.'/no-image.png';
						    
						    
							foreach($property_data as $property)
							{
						    	$bhk=json_decode($property->bhk_id);
							    $cat=json_decode($property->category_id);
							    
								if(!empty($price1=$property->min_price))
								{
									$priceShortMin=Helper::getPriceShort($price1);
								}
								if(!empty($price2=$property->def_price))
								{
									$priceShortMax=Helper::getPriceShort($price2);
								}
								
							    $user_icon=$property->user_icon;
							
							    if($property->user_icon)
							    {
									$uphoto=Helper::fetch_photo($property->user_icon);
									$final_file=$public_url.'/'.$uphoto;
									if(Helper::url_exists($final_file))
									{
									    $userPhoto=$final_file;
									}
									else
									{
										$userPhoto=$placeholder;
									}
								}
								else
								{
									$userPhoto=$placeholder;
								}
								
    							if($property->feature_img)
    							{
    								$fphoto=Helper::fetch_photo($property->feature_img);
    								
    								$final_file=$public_url.'/'.$fphoto;
    								
									if(Helper::url_exists($final_file))
    								{
    									$feature_img=$final_file;
    								}
    								else
    								{
    									$feature_img=$placeholder;
    								}
    							}
    							else
    							{
    								$feature_img=$placeholder;
    							}
							
							
							$property_type=$property->property_type;
							if($property_type=="Sale")
							{
								$str="sale/property-details";
								$urlDetail=url('sale/property-details')."/".$property->slug;
							}
							else
							{
								$str="rent/property-details";
								$urlDetail=url('rent/property-details')."/".$property->slug;
							}              
						@endphp
						<div class="item">
							<div class="feat_property">
								<div class="thumb">
									
									<img class="img-whp " src="{{$feature_img}}" alt="fp1.jpg" style="height: 229px;">
									<div class="thmb_cntnt">
										
										<ul class="tag">
											@if($property->assurity)
											<li class="list-inline-item"><a href="#"><strong>{{($property->assurity==1)?'Keyproperty Assured':'NA'}}</strong></a></li>
											@endif
											@if(!empty($property->property_type))
											<li class="list-inline-item"><a href="#"><strong>{{$property->property_type}}</strong></a></li>
											@endif
										</ul>
										
										<a class="fp_price" href="#"><small class="price-text">₹ {{$priceShortMin}} to ₹ {{$priceShortMax}}</small></a>
									</div>
								</div>
								<div class="details">
									<div class="tc_content">
										<a href="{{$urlDetail}}"><h4>{{$property->title}}</h4></a>
										<p><span class="flaticon-placeholder"></span> {{$property->address}},{{$city->districts}}</p>
										<ul class="prop_details mb0">
											@if(!empty($property->no_bed))<li class="list-inline-item">Beds: <strong>{{$property->no_bed}}</strong></li>@endif
											@if(!empty($property->no_bathroom))<li class="list-inline-item">Baths: <strong>{{$property->no_bathroom}}</strong></li>@endif
											@if(!empty($property->project_size))<li class="list-inline-item"> <strong>{{$property->project_size}}</strong></li><br>@endif
											@if(!empty($property->square))<li class="list-inline-item"><strong>{{$property->square}}</strong> to <strong>{{$property->area}}</strong></li>@endif
											@if(!empty($property->possession))<li class="list-inline-item">Possession Status: <strong>{{($property->possession == 1)?'New':'Ongoing'}}</strong></li><br>@endif
											@if(!empty($property->promoter_name))<li><strong>Promoter Name:</strong> {{$property->promoter_name}}</li>@endif
											@if(!empty($property->brochure_link))<li><i class="fa fa-download bg-red"></i> <a href="{{$property->brochure_link}}" target="_blank"><strong>Download Brochure</strong></a></li>@endif
										</ul>
										
									</div>
									
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											
											<li class="list-inline-item"><a href="#">Listed By:</a></li>
											<li class="list-inline-item"><a href="#">{{$property->name}}</a></li>
										</ul>
										<div class="fp_pdate float-right"><img src="{{$userPhoto}}" alt="pposter1.png" style="width: 34px;"></div>
									</div>
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-danger btn-sm"><i class="fa fa-envelope-o"></i> Email</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
											<li class="list-inline-item"><a href="{{$urlDetail}}"><button class="btn btn-outline-info btn-sm"><i class="fa fa-edit"></i> Details</button></a></li>
										</ul>	
									</div>
								</div>
							</div>
						</div>
						@php
							}
						@endphp
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	@php } @endphp
	@php
	if(count($property_data)> 0){
	@endphp
	<section id="feature-property" class="feature-property bgc-f7">
		<div class="container ovh">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center mb40">
						<h2>Recent Properties {{$city->districts}}</h2>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="feature_property_slider">
						@php 
							$public_url=Helper::cdn_path("/uploads/media");
						    $placeholder=$public_url.'/no-image.png';
						    
							foreach($property_data as $property){
							$bhk=json_decode($property->bhk_id);
							$cat=json_decode($property->category_id);
							$price=$property->def_price;
							$priceShort=Helper::getPriceShort($price);
							//$type=Helper::fetchCategoryData($cat);

							$user_icon=$property->user_icon;

							if($property->user_icon)
								{
									$user_icon=Helper::fetch_photo($property->user_icon);
									
								     $final_file=$public_url.'/'.$user_icon;
								    if(Helper::url_exists($final_file))
									{
										$userPhoto=$final_file;
									}
									else
									{
										$userPhoto=$placeholder;
									}
								}
								else
								{
									$userPhoto=$placeholder;
								}

								if($property->feature_img)
								{
									$user_icon=Helper::fetch_photo($property->feature_img);
									
								     $final_file=$public_url.'/'.$feature_img;
								    if(Helper::url_exists($final_file))
									{
										$userPhoto=$final_file;
									}
									else
									{
										$userPhoto=$placeholder;
									}
								}
								else
								{
									$userPhoto=$placeholder;
								}
							// if($property->user_icon){
							// 		$uphoto=Helper::fetch_photo($property->user_icon);
							// 		if(file_exists($public_url.'/'.$uphoto)){
							// 			$userPhoto=$url.'/'.$uphoto;
							// 		}else{
							// 			$userPhoto=$url.'/no-image.png';
							// 		}
							// 	}else{
							// 		$userPhoto=$url.'/no-image.png';
							// 	}
							// if($property->feature_img){
							// 	$fphoto=Helper::fetch_photo($property->feature_img);
							// 	if(file_exists($public_url.'/'.$fphoto)){
							// 		$feature_img=$url.'/'.$fphoto;
							// 	}else{
							// 		$feature_img=$url.'/no-image.png';
							// 	}
							// }else{
							// 	$feature_img=$url.'/no-image.png';
							// }    
							$property_type=$property->property_type;
							if($property_type=="Sale"){
								$str="sale/property-details";
								$urlDetail=url('sale/property-details')."/".$property->slug;
							}else{
								$str="rent/property-details";
								$urlDetail=url('rent/property-details')."/".$property->slug;
							}              
						@endphp
						<div class="item">
							<div class="feat_property">
								<div class="thumb">
									
									<img class="img-whp " src="{{$feature_img}}" alt="fp1.jpg" style="height: 229px;">
									<div class="thmb_cntnt">
										
										<ul class="tag">
											@if($property->assurity)
											<li class="list-inline-item"><a href="#"><strong>{{($property->assurity==1)?'Keyproperty Assured':'NA'}}</strong></a></li>
											@endif
											@if(!empty($property->property_type))
											<li class="list-inline-item"><a href="#"><strong>{{$property->property_type}}</strong></a></li>
											@endif
										</ul>
										
										<a class="fp_price" href="#"><small class="price-text">₹ {{$priceShort}}</small></a>
									</div>
								</div>
								<div class="details">
									<div class="tc_content">
										<a href="{{$urlDetail}}"><h4>{{$property->title}}</h4></a>
										<p><span class="flaticon-placeholder"></span> {{$property->address}},{{$city->districts}}</p>
										<ul class="prop_details mb0">
											@if(!empty($property->no_bed))<li class="list-inline-item">Beds: <strong>{{$property->no_bed}}</strong></li>@endif
											@if(!empty($property->no_bathroom))<li class="list-inline-item">Baths: <strong>{{$property->no_bathroom}}</strong></li>@endif
											@if(!empty($property->project_size))<li class="list-inline-item"> <strong>{{$property->project_size}}</strong></li><br>@endif
											@if(!empty($property->square))<li class="list-inline-item"><strong>{{$property->square}}</strong> to <strong>{{$property->area}}</strong></li>@endif
											@if(!empty($property->possession))<li class="list-inline-item">Possession Status: <strong>{{($property->possession == 1)?'New':'Ongoing'}}</strong></li><br>@endif
											@if(!empty($property->promoter_name))<li><strong>Promoter Name:</strong> {{$property->promoter_name}}</li>@endif
											@if(!empty($property->brochure_link))<li><i class="fa fa-download bg-red"></i> <a href="{{$property->brochure_link}}" target="_blank"><strong>Download Brochure</strong></a></li>@endif
										</ul>
										
									</div>
									
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											
											<li class="list-inline-item"><a href="#">Listed By:</a></li>
											<li class="list-inline-item"><a href="#">{{$property->name}}</a></li>
										</ul>
										<div class="fp_pdate float-right"><img src="{{$userPhoto}}" alt="pposter1.png" style="width: 34px;"></div>
									</div>
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-danger btn-sm"><i class="fa fa-envelope-o"></i> Email</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
											<li class="list-inline-item"><a href="{{$urlDetail}}"><button class="btn btn-outline-info btn-sm"><i class="fa fa-edit"></i> Details</button></a></li>
										</ul>	
									</div>
								</div>
							</div>
						</div>
						@php
							}
						@endphp
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	@php } @endphp
	@php
	if(count($property_data)> 0){
	@endphp
	<section id="feature-property" class="feature-property bgc-f7">
		<div class="container ovh">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center mb40">
						<h2>Popular Properties {{$city->districts}}</h2>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="feature_property_slider">
						@php 
						
						    $public_url=Helper::cdn_path("/uploads/media");
						    $placeholder=$public_url.'/no-image.png';
						    
						    
							foreach($property_data as $property)
							{
						    	$bhk=json_decode($property->bhk_id);
							    $cat=json_decode($property->category_id);
							    
								if(!empty($price1=$property->min_price))
								{
									$priceShortMin=Helper::getPriceShort($price1);
								}
								if(!empty($price2=$property->def_price))
								{
									$priceShortMax=Helper::getPriceShort($price2);
								}
								
							    $user_icon=$property->user_icon;
							
							    if($property->user_icon)
							    {
									$uphoto=Helper::fetch_photo($property->user_icon);
									$final_file=$public_url.'/'.$uphoto;
									if(Helper::url_exists($final_file))
									{
									    $userPhoto=$final_file;
									}
									else
									{
										$userPhoto=$placeholder;
									}
								}
								else
								{
									$userPhoto=$placeholder;
								}
								
    							if($property->feature_img)
    							{
    								$fphoto=Helper::fetch_photo($property->feature_img);
    								
    								$final_file=$public_url.'/'.$fphoto;
    								
									if(Helper::url_exists($final_file))
    								{
    									$feature_img=$final_file;
    								}
    								else
    								{
    									$feature_img=$placeholder;
    								}
    							}
    							else
    							{
    								$feature_img=$placeholder;
    							}
							
							
							$property_type=$property->property_type;
							if($property_type=="Sale")
							{
								$str="sale/property-details";
								$urlDetail=url('sale/property-details')."/".$property->slug;
							}
							else
							{
								$str="rent/property-details";
								$urlDetail=url('rent/property-details')."/".$property->slug;
							}              
						@endphp
						<div class="item">
							<div class="feat_property">
								<div class="thumb">
									
									<img class="img-whp " src="{{$feature_img}}" alt="fp1.jpg" style="height: 229px;">
									<div class="thmb_cntnt">
										
										<ul class="tag">
											@if($property->assurity)
											<li class="list-inline-item"><a href="#"><strong>{{($property->assurity==1)?'Keyproperty Assured':'NA'}}</strong></a></li>
											@endif
											@if(!empty($property->property_type))
											<li class="list-inline-item"><a href="#"><strong>{{$property->property_type}}</strong></a></li>
											@endif
										</ul>
										
										<a class="fp_price" href="#"><small class="price-text">₹ {{$priceShort}}</small></a>
									</div>
								</div>
								<div class="details">
									<div class="tc_content">
										<a href="{{$urlDetail}}"><h4>{{$property->title}}</h4></a>
										<p><span class="flaticon-placeholder"></span> {{$property->address}},{{$city->districts}}</p>
										<ul class="prop_details mb0">
											@if(!empty($property->no_bed))<li class="list-inline-item">Beds: <strong>{{$property->no_bed}}</strong></li>@endif
											@if(!empty($property->no_bathroom))<li class="list-inline-item">Baths: <strong>{{$property->no_bathroom}}</strong></li>@endif
											@if(!empty($property->project_size))<li class="list-inline-item"> <strong>{{$property->project_size}}</strong></li><br>@endif
											@if(!empty($property->square))<li class="list-inline-item"><strong>{{$property->square}}</strong> to <strong>{{$property->area}}</strong></li>@endif
											@if(!empty($property->possession))<li class="list-inline-item">Possession Status: <strong>{{($property->possession == 1)?'New':'Ongoing'}}</strong></li><br>@endif
											@if(!empty($property->promoter_name))<li><strong>Promoter Name:</strong> {{$property->promoter_name}}</li>@endif
											@if(!empty($property->brochure_link))<li><i class="fa fa-download bg-red"></i> <a href="{{$property->brochure_link}}" target="_blank"><strong>Download Brochure</strong></a></li>@endif
										</ul>
										
									</div>
									
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											
											<li class="list-inline-item"><a href="#">Listed By:</a></li>
											<li class="list-inline-item"><a href="#">{{$property->name}}</a></li>
										</ul>
										<div class="fp_pdate float-right"><img src="{{$userPhoto}}" alt="pposter1.png" style="width: 34px;"></div>
									</div>
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-danger btn-sm"><i class="fa fa-envelope-o"></i> Email</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
											<li class="list-inline-item"><a href="{{$urlDetail}}"><button class="btn btn-outline-info btn-sm"><i class="fa fa-edit"></i> Details</button></a></li>
										</ul>	
									</div>
								</div>
							</div>
						</div>
						@php
							}
						@endphp
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	@php } @endphp
	<!-- Property Cities -->
	<section id="why-chose" class="whychose_us bgc-f7 pb30">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center">
						<h2>Find Property in Your Preferred City</h2>
					</div>
				</div>
			</div>
			<div class="row">
				@php
					foreach($city_data_allow as $allow){
					
					
					
					
				@endphp
				<div class="col-md-2 col-lg-2 col-xl-2">
					<a href="{{url('/sale')}}/{{$allow->slug}}">
					<div class="why_chose_us">
						<div class="icon">
						    
						    
							<img src="{{url('/')}}/uploads/icon/{{(!empty($allow->icon)?$city->icon:'no-image.png')}}"/>
						</div>
						<div class="details">
							<p>{{$allow->districts}} {{$allow->icon}}</p>
						</div>
					</div>
					</a>
				</div>
				@php
					}
				@endphp
			
			
			</div>
	</section>
	<!-- Our Partners -->
	<section id="our-partners" class="our-partners">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center">
						<h2>Our Partners</h2>
						<p>We only work with the best companies around the globe</p>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-6 col-md-4 col-lg">
					<div class="our_partner">
						<img class="img-fluid" src="{{url('/')}}/html/images/partners/1.png" alt="1.png">
					</div>
				</div>
				<div class="col-sm-6 col-md-4 col-lg">
					<div class="our_partner">
						<img class="img-fluid" src="{{url('/')}}/html/images/partners/2.png" alt="2.png">
					</div>
				</div>
				<div class="col-sm-6 col-md-4 col-lg">
					<div class="our_partner">
						<img class="img-fluid" src="{{url('/')}}/html/images/partners/3.png" alt="3.png">
					</div>
				</div>
				<div class="col-sm-6 col-md-4 col-lg">
					<div class="our_partner">
						<img class="img-fluid" src="{{url('/')}}/html/images/partners/4.png" alt="4.png">
					</div>
				</div>
				<div class="col-sm-6 col-md-4 col-lg">
					<div class="our_partner">
						<img class="img-fluid" src="{{url('/')}}/html/images/partners/5.png" alt="5.png">
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Become Agent -->
	<section class="start-partners bgc-thm pt50 pb50">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					<div class="start_partner tac-smd">
						<h2>Become a Real Estate Agent</h2>
						<p>We only work with the best companies around the globe</p>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="parner_reg_btn text-right tac-smd">
						<a class="btn btn-thm2" href="{{route('register')}}">Register Now</a>
					</div>
				</div>
			</div>
		</div>
	</section>
<script type="text/javascript">

var latitude;
var longitude;
function initMap()
{
	var geocoder = new google.maps.Geocoder();
	var address = "{{$name}}";
	var loc=new Array();
	geocoder.geocode({'address':address},function(results, status){
		if (status == google.maps.GeocoderStatus.OK) {   
				
			latitude=parseFloat(results[0].geometry.location.lat());
			longitude=parseFloat(results[0].geometry.location.lng());
			locateMap(latitude, longitude);
		}else {
		alert("Geocode was not successful for the following reason: " + status);
		}
	});
}

function locateMap(latitude, longitude)
{
	const myLatLng = { lat: latitude, lng: longitude };
	const map = new google.maps.Map(document.getElementById("map"), {
		zoom: 9,
		center: myLatLng,
	});

	var locations = {{ Js::from($locations) }};
	var infowindow = new google.maps.InfoWindow();
	var marker, i;
		  
	for (i = 0; i < locations.length; i++) {
		const location = locations[i];
		var url="{{url('/sale/property-details/')}}/"+location[8];
		const price=location[9];
		 if((price>=500) && (price< 100000)){
		   pr=price;
		}else if((price>=100000) && (price< 10000000)){
		   pr=(price/100000).toFixed(2)+" Lac";
		}else if((price>=10000000) && (price< 1000000000)){
			pr=(price/10000000).toFixed(2)+" Cr";
		}else{
			pr="N.A.";
		}
		const contentString =
		'<div id="content" style="width:70%">'+'<div id="siteNotice">'+"</div>"+'<h2 id="firstHeading" class="firstHeading">'+location[0]+'</h2>'+'<div id="bodyContent" class="bodycontent">'+'<p><b>Address</b>:'+location[3]+','+location[4]+', India</b></p>'+'<p><b>Price</b>: <i class="fa fa-inr"></i>'+pr+'<p><b><b>Posted By : </b>'+location[5]+'</b><br/><br/><a href="'+url+'" target="_blank" class="a_tag"> View Details</a></p>'+"</div>"+"</div>";
		  marker = new google.maps.Marker({
			position: new google.maps.LatLng(location[1], location[2]),
			map: map,
			title: location[5],
			zIndex: location[3],
		  });

		google.maps.event.addListener(marker, 'click', (function(marker, i) {
			return function() {
			  infowindow.setContent(contentString);
			  infowindow.open(map, marker);
			}
		})(marker, i));
	}
}	
	window.initMap = initMap;
	
</script>
@include('front.layout.footer')