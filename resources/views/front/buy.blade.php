@include('front.layout.header')
@include('front.layout.navbar')
<!-- Listing Grid View -->
<style type="text/css">
	
	.modal-content{
		width: 75%;
	}
	.dd_content2 {
		right:7%;
		margin-top: 40px;
	}
	.dropdown-menu {
		min-width: 0px !important;
	}

	.feat_property .property-action .service-wishlist {
		bottom: 15px;
		position: absolute;
		right: 20px;
		font-family: "Nunito";
		color: #ffffff;
		font-weight: bold;
		line-height: 1.2;
		border-radius: 8px;
		background-color: rgb(15, 21, 31);
		height: 35px;
		margin-right: 5px;
		opacity: 0.502;
		text-align: center;
		width: 35px;
		display: flex;
		justify-content: center;
		align-items: center;
		z-index: +999;
	}

	.service-wishlist.active {
		color: #f60808 !important;
	}

	.mobile-only,
	.laptop-only {
		display: none;
	}

	/* Media query for mobile devices */
	@media (max-width: 768px) {
		.mobile-only {
			display: block;
		}
	}
	/* Media query for laptops and desktops */
	@media (min-width: 769px) {
		.laptop-only {
			display: block;
		}
	}

	.home1-advnc-search .search_option_two .dropdown-menu.show:before
	{
		z-index: -999 !important;
	}

	.home1-advnc-search .search_option_two .dropdown.bootstrap-select .dropdown-menu.show, .home1-advnc-search .dropdown.bootstrap-select .dropdown-menu.show
	{
		max-height: 200px !important;
	}

	#result {
		padding: 3px;
	}
	#result ul {
		list-style-type: none;
		padding: 0;
		margin: 0;
		max-height: 100px;
		overflow: scroll;
		position: absolute;
		top: 80px;
		background: white;
		border: 1px dotted #ccc;
		width: 175px;
	}

	#result ul li {
		padding: 5px 0;
		display: block !important;
		line-height: 20px !important;
		margin-right: 0 !important;
	}

	#result ul li:hover {
		background: #eee;
	}
	ul#suggestion  li {
		padding-left: 5px !important;
	}

	.home1_adsrchfrm {
		padding: 30px 10px !important;
	}
	@media (min-width: 430px) {
		.show {
			/* margin-top: 41px */
		}
	}
	
	.select2-container--default .select2-selection--single {
    border: 1px solid #efe9e900;
	}
	.select_two{
		height: 49px; 
		border: 1px solid #ebebeb; 
		border-radius: 4px;
	}
	li.list-inline-item {
		padding: 2px;
	}
</style>
<section class="our-listing bgc-f7 pb30-991">
	<div class="container">
		@include('front.layout.mobileSearch')
		@php
			$ptype =  $property_type;
			$property_type = str_replace("Sale", "Buy", $property_type);
		@endphp
		<div class="row">
			<div class="col-xs-12 col-lg-12">
				<div class="breadcrumb_content style2 mb0-991">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="#">Home</a></li>
						<li class="breadcrumb-item active text-thm" aria-current="page">{{ucfirst($property_type)}}</li>
						<li class="breadcrumb-item active text-thm" aria-current="page">{{$name}}</li>
					</ol>
					<h2 class="breadcrumb_title">Property for {{ucfirst($property_type)}} in {{$name}}</h2>
					<p class="text_green">Showing {{count($property_data)}} Properties for {{ucfirst($property_type)}} in {{$name}}</p>

					<div id="main2" class="mt20 mobile-only">
						<span id="open2" class="flaticon-filter-results-button filter_open_btn style2 show"> Show Filter</span>
					</div> 
				</div>
			</div>
		</div>
    
		<div class="row laptop-only">
            <div class="col-lg-12 mt20">
				<form method="GET" action="{{route('fetchData')}}">
					<input type="hidden" name="property_type" id="property_type" value="{{ucfirst($ptype)}}">
					<input type="hidden" name="main_category_id" id="main_category_id" value="RESIDENTIAL">
					<div class="home_adv_srch_opt home3 mt40 mb30" style="background:none; box-shadow : none; padding:0px; margin-left:0px; margin-right:0px">
						<ul class="nav nav-pills" id="pills-tab" role="tablist" style="float: left;    margin-right: 10%;">
							<li class="nav-item">
								<a class="nav-link active" id="pills-sale-tab" data-toggle="pill" href="#pills-sale" role="tab" aria-controls="pills-sale" aria-selected="true">Buy</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pills-rent-tab" data-toggle="pill" href="#pills-rent" role="tab" aria-controls="pills-rent" aria-selected="true">Rent</a>
							</li>
						</ul>
						<ul class="nav nav-pills" id="resi-tab" role="tablist">
							<li class="nav-item">
								<a class="nav-link active " id="resi-sale-tab" data-toggle="pill" href="#resi-sale" role="tab" aria-controls="resi-sale" aria-selected="true" onclick="check_for_property_type('RESIDENTIAL')">Residential</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="resi-rent-tab" data-toggle="pill" href="#resi-rent" role="tab" aria-controls="resi-rent" aria-selected="false" onclick="check_for_property_type('COMMERCIAL')">Commercial</a>
							</li>
						</ul>

						<div class="tab-content home1_adsrchfrm" id="pills-tabContent">
							<div class="tab-pane fade show active" id="pills-sale" role="tabpanel" aria-labelledby="pills-home-tab">
									<div class="home1-advnc-search home3">
										<ul class="h1ads_1st_list mb0">
											<li class="search_area">
												<div class="form-group">
													<input type="text" class="form-control" id="search_city_main" name="search_city" value="{{ucfirst($name)}}" placeholder="Search Your Favourite City" onKeyUp="showResults(this.value)"  autocomplete="off" style="width:180px">
													<div id="result"></div>
												</div>
											</li>
											<li>
												<div class="search_option_two">
													<div class="candidate_revew_select">
														<select class="selectpicker w100 show-tick with-ajax" name="address" id="address" data-live-search="true" onchange="update_map_by_filter()">
															<option value="" readonly selected >Choose Locality</option>
														</select>
													</div>
												</div>
											</li>
											<li>
												<div class="search_option_two">
													<div class="candidate_revew_select">
														<select class="selectpicker w100 show-tick" name="category_id" id="category_id" onchange="check_for_bhk(this.value)" data-live-search="true">
															<option value="" readonly selected >Choose Category</option>
														</select>
													</div>
												</div>
											</li>

											<li>
												<div class="input-group" >
													<input type="text" class="form-control" id="title" name="title" placeholder="Search Keyword..." style="font-size:14px" autocomplette="Off">
												</div>
											</li>

											<li>

											    <div class="input-group mb-3" style="width:200px">
													<select id="min_price" name="min_amt" class="price-filter form-control">
													<option selected disabled>Min.</option>
    												<option value="" disabled selected hidden>Min</option>
													</select>
													<span class="input-group-text" style=" width: 25px; padding: 0 5px; border-radius: 0; ">to</span>
													<select id="max_price" name="max_amt" class="price-filter form-control">
													<option selected disabled>Max</option>
														<option value="" disabled selected hidden>Max</option>
													</select>
												</div>
											</li>
										
											<li class="list-inline-item">
												<div class=" home3">
													<button type="submit" class="btn btn-thm btn-lg">Search</button>
												</div>
											</li>
										</ul>
									</div>
							</div>
						</div>
						
					</div>
				</form>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12 col-lg-8">
				@if(!empty($property_data))
				<div class="row">
					<div class="grid_list_search_result">
						<div class="col-sm-12 col-md-4 col-lg-4 col-xl-5">
							<div class="left_area tac-xsd">
								<?php
									if ($totalRecords > 0) {
										echo "<p>Total Properties: $totalRecords </p>";
									} else {
										echo "<p><b>No Properties Found There</b></p>";
									}
								?>
							</div>
						</div>

						@php
							$currentUrl = request()->fullUrl();
							$currentUrl = preg_replace('/([&?]sort=[^&]*)/', '', $currentUrl);
							$page_route = strtolower($page_type);
						@endphp

						<div class="col-sm-12 col-md-8 col-lg-12 col-xl-7">
							<div class="half_map_advsrch_navg  text-right tac-xsd">
								<ul>
									<li class="list-inline-item"><span class="shrtby">Sort by:</span>
										<select onchange="setFieldAndReload()" name="filter" id="filter" class="selectpicker property-select-filter show-tick">
											<option data-url="{{route($page_route, $slug)}}?sort=latest" value="latest" >Latest</option>
											<option data-url="{{route($page_route, $slug)}}?sort=oldest" value="oldest" >Oldest</option>
											<option data-url="{{route($page_route, $slug)}}?sort=price_high" value="price_high" >Rs.[high to low]</option>
											<option data-url="{{route($page_route, $slug)}}?sort=price_low" value="price_low" >Rs.[low to high]</option>
											<option data-url="{{route($page_route, $slug)}}?sort=name_high" value="name_high" >Name [a-z]</option>
											<option data-url="{{route($page_route, $slug)}}?sort=name_low" value="name_low" >Name [z-a]</option>
										</select>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					@php
					$site_mobile = Helper::getSiteContact('mobile');
					$site_whatsapp = Helper::getSiteContact('whatsapp');
					$site_email = Helper::getSiteContact('email');
					$path= base_path();
					$public_url=Helper::cdn_path("/uploads/media");
					// $url=url('/')."/uploads/media";

					$placeholder=$public_url.'/no-image.png';

					foreach($property_data as $property)
					{
					$bhk=json_decode($property->bhk_id);
					if(!empty($price1=$property->min_price))
					{
					$priceShortMin=Helper::getPriceShort($property->min_price);
					}
					else
					{
					$priceShortMin="N.A";
					}

					if(!empty($price2=$property->def_price))
					{
					$priceShortMax=Helper::getPriceShort($property->def_price);
					}
					else
					{
					$priceShortMax="N.A";
					}

					if($property->user_icon)
					{
					$uphoto=Helper::fetch_photo($property->user_icon);
					$userPhoto=$public_url.'/'.$uphoto;
					$userPhoto=$userPhoto;
					}
					else
					{
					$userPhoto=$placeholder;
					}

					if($property->feature_img)
					{
						$fphoto=Helper::fetch_photo($property->feature_img);

						$final_file=$public_url.'/'.$fphoto;

						if(@fopen($final_file, 'r'))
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

					
					<div class="col-lg-12">
						<div class="feat_property list">
							<div class="thumb">
								<img class="img-whp " src="{{$feature_img}}" alt="{{$property->title}} Featured Image" >
								<div class="property-action">
									<a class="service-wishlist {{Helper::is_marked_favourite($property->id)}}" id="fav_{{$property->id}}" onclick="mark_favourite('{{$property->id}}')"><i class="fa fa-heart"></i></a>
								</div>
								<div class="thmb_cntnt">
									<div style="float: right;margin-top: -8px;">
											@if($property->assurity)
										   <li class="list-inline-item"><a href="#"><strong class="text-light">{{($property->assurity==1)?'Keyproperty Assured':'NA'}}</strong></a></li>
										@endif
									</div>
									<ul class="tag">
										@if(!empty($property->property_type))
										<li class="list-inline-item"><a href="#"><strong>{{$property->property_type}}</strong></a></li>
										@endif
									</ul>

									@if($property->min_price>0)
									<a class="fp_price" href="#"><small class="price-text">₹ {{$priceShortMin}} to ₹ {{$priceShortMax}}</small></a>
									@else
									<a class="fp_price askforprice color-white" href="javascript:void(0);" onclick="save_lead('{{$property->title}}', '{{$property->id}}')"><small class="price-text">Ask for Price</small></a>
									@endif
								</div>

							</div>

							<div class="details">
								<div class="tc_content mt20">
									<a href="{{$urlDetail}}">
										<h4>{{$property->title}}</h4>
									</a>
									<p class="text_green">
										@if($property->category_id)
											@php
												$category_ids = explode(',', $property->category_id);
												$category_names = [];
												foreach ($category_ids as $category_id) {
													$category_names[] = Helper::fetchCategoryData($category_id);
												}
												$combined_categories = implode(', ', $category_names);
											@endphp
											{{ $combined_categories }}
										@endif
									</p>
									<p><span class="flaticon-placeholder"></span> {{$property->address}}, {{$city->districts}}</p>
									<ul class="prop_details mb0" >
										@if(!empty($property->no_bed))<li class="list-inline-item">Beds : <strong>{{$property->no_bed}}</strong></li><br>@endif
										@if(!empty($property->no_bathroom))<li class="list-inline-item">Baths : <strong>{{$property->no_bathroom}}</strong></li><br>@endif
										@if(!empty($property->project_size))<li class="list-inline-item"> <strong>{{$property->project_size}}</strong></li><br>@endif
										@if(!empty($property->square))<li class="list-inline-item">Area of Land (Sqft.) : <strong>{{$property->square}}</strong></li><br>@endif
										@if(!empty($property->area))<li class="list-inline-item">Carpet Area (Sqft.) : <strong>{{$property->area}}</strong></li><br>@endif
										@if(!empty($property->possession))<li class="list-inline-item">Possession Status: <strong>{{($property->possession == 1)?'New':'Ongoing'}}</strong></li><br>@endif
										<li class="list-inline-item" style="width:100%">Property ID : <strong>{{$property->id}}</strong></li>
									</ul>
								</div>

								<div class="fp_footer">
									<ul class="fp_meta float-left mb0">
										<li class="list-inline-item"><a target="_blank" href="{{route('public_profile', $property->user_slug)}}">Listed By : <strong>{{$property->name}}</strong></a></li>
									</ul>
									<div class="fp_pdate float-right"><img src="{{$userPhoto}}" alt="pposter1.png" style="width: 34px;"></div>
								</div>

								<div class="fp_footer">
									<ul class="fp_meta float-left mb0">
										<li class="list-inline-item"><a href="tel:{{$site_mobile}}"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
										<li class="list-inline-item"><a href="https://web.whatsapp.com/send?"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i>Whatsapp</button></a></li>
										<x-share-link :urlDetail="$urlDetail" />
                              		 </ul>
								</div>

								
							</div>
						</div>
					</div>
					@php
					}
					@endphp
				</div>
				{!! $property_data->links() !!}
				@endif
			</div>
			<div class="col-lg-4 col-xl-4">
				<div class="sidebar_listing_grid1 dn-991">
					<div class="sidebar_listing_list">
						<div class="sidebar_advanced_search_widget">
							<form name="main_search" id="main_search" method="POST" action="{{route('fetchData')}}">

							</form>
						</div>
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

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script type="text/javascript">
	$(document).ready(function() {
	    
	var priceOptions = {
        '1 Lakh': 100000,
        '5 Lakhs': 500000,
        '10 Lakhs': 1000000,
        '20 Lakhs': 2000000,
        '25 Lakhs': 2500000,
        '50 Lakhs': 5000000,
        '1 Crore': 10000000,
        '2 Crore': 20000000,
        '5 Crore': 50000000,
        '10 Crore': 100000000,
        '20 Crore': 200000000,
        '25 Crore': 250000000,
        '50 Crore': 500000000,
        '100 Crore': 1000000000,
    };

    var select = $('.price-filter');
    $.each(priceOptions, function(display, value) {
      var option = $('<option>', {
        value: value,
        text: display
      });
      select.append(option);
    });
    
    
    // Retrieve wishlist count from local storage on page load
    var wishlistCount = localStorage.getItem('wishlistCount');
		if (wishlistCount !== null) {
			$('#wishlist_count').text(wishlistCount);
		}
	});

	function mark_favourite(property_id) {
		var user_id = '@if(Auth::user()){{Auth::user()->id}}@endif';

    if (user_id.length !== 0) {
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
						// Increment wishlist count when item is added
						var count = parseInt($('#wishlist_count').text()) + 1;
						$('#wishlist_count').text(count);
						// Update local storage with the new count
						localStorage.setItem('wishlistCount', count);
					} else if (response.ACTION == 'UNMARKED') {
						$('#fav_' + property_id).removeClass('active');
						// Decrement wishlist count when item is removed
						var count = parseInt($('#wishlist_count').text()) - 1;
						$('#wishlist_count').text(count >= 0 ? count : 0);
						// Update local storage with the new count
						localStorage.setItem('wishlistCount', count >= 0 ? count : 0);
					} else if (response.ACTION == 'NOT_LOGIN') {
						$('.service-wishlist').removeClass('active');
						$('.step1').show();
						$('.step2').hide();
						$('.message_login').hide();
						$('.top_message_login').hide();
						$('#property_id_login').val(property_id);
						$('#mark_favourite').modal('show');
					} else {
						console.log(response);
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
			},
		});
	}

	

	function resend_login_otp() {
		var mobile = $('#mobile_login').val();
		$.ajax({
			type: 'post',
			url: '{{route('resendLoginOtp')}}',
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
					mark_favourite(property_id);
				} else {
					$('.top_message_login').show().css('color', 'red').html('Entered OTP does not match');
				}
			},
		});
	}


	$('.step1').fadeIn();
	$('.step2').fadeOut();
	$('.message_login').fadeOut();
	$('.top_message_login').hide();
	$('.top_message_login').css('color', 'green');
	$('.top_message_login').css('margin-bottom', '10px');
	$('#resend_login_otp').css('color', '#007bff');
	$('#resend_login_otp').css('margin-bottom', '5px');


	$('.step1').fadeIn();
	$('.step2').fadeOut();
	$('.message').fadeOut();
	$('.top_message').hide();
	$('.top_message').css('color', 'green');
	$('.top_message').css('margin-bottom', '10px');
	$('#resend_otp').css('color', '#007bff');
	$('#resend_otp').css('margin-bottom', '5px');

	$('.askforprice').on('click', function() {
		$('.step1').fadeIn();
		$('.step2').fadeOut();
		$('.message').fadeOut();
		$('.top_message').hide();
	});

	function save_lead(property_name, id) {
		$('#askforprice').modal('show');
		$('#property_title').html(property_name);
		$('#property_id').val(id);
	}

	var latitude;
	var longitude;

	function initMap(adr = null, zoomValue = 5) {
		var geocoder = new google.maps.Geocoder();
		if (adr == null) {
			adr = "India";
		}
		var address = adr;
		var loc = new Array();
		geocoder.geocode({
			'address': address
		}, function(results, status) {
			if (status == google.maps.GeocoderStatus.OK) {
				latitude = parseFloat(results[0].geometry.location.lat());
				longitude = parseFloat(results[0].geometry.location.lng());
				locateMap(latitude, longitude, address, zoomValue);
			}
		});
	}

	function locateMap(latitude, longitude, address, zoomValue) {
		const myLatLng = {
			lat: latitude,
			lng: longitude
		};
		const map = new google.maps.Map(document.getElementById("map"), {
			zoom: zoomValue,
			center: myLatLng,
		});

		var locations = [];

		$.ajax({
			type: 'post',
			url: '{{route('getFilterLocation')}}',
			data: {
				city: ''
			},
			dataType: "json",
			async: false,
			success: function(res) {
				locations = res;
			}
		});


		var infowindow = new google.maps.InfoWindow();
		var marker, i;

		var property_type = '';
		var main_category_type = '';
		var category_id = '';

		property_type = $('select#property_type_buy option:selected').val();
		main_category_type = $('select#main_category_id option:selected').val();
		if ($('select#category_id option:selected').val() != '') {
			category_id = $('select#category_id option:selected').text();
		}

		if (property_type != '') {
			var result1 = [];
			for (var i = 0; i < locations.length; i++) {
				if (locations[i][10] == property_type) {
					result1.push(locations[i]);
				}
			}
			locations = result1;
		}

		if (category_id != '') {
			var result3 = [];
			for (var i = 0; i < locations.length; i++) {
				if (locations[i][11] == category_id) {
					result3.push(locations[i]);
				}
			}
			locations = result3;
		}

		if (main_category_type != '') {
			var result2 = [];
			for (var i = 0; i < locations.length; i++) {
				if (locations[i][12] == main_category_type) {
					result2.push(locations[i]);
				}
			}
		}

		for (i = 0; i < locations.length; i++) {
			const location = locations[i];
			const price = location[9];
			var url = "{{url('/sale/property-details/')}}/" + location[8];

			if ((price >= 500) && (price < 100000)) {
				pr = '<i class="fa fa-inr"></i> ' + price;
			} else if ((price >= 100000) && (price < 10000000)) {
				pr = '<i class="fa fa-inr"></i> ' + (price / 100000).toFixed(2) + " Lac";
			} else if ((price >= 10000000) && (price < 1000000000)) {
				pr = '<i class="fa fa-inr"></i> ' + (price / 10000000).toFixed(2) + " Cr";
			} else {
				pr = "Ask for Price";
			}
			const contentString =
				'<div id="content" style="width:70%">' + '<div id="siteNotice">' + "</div>" + '<h2 id="firstHeading" class="firstHeading">' + location[0] + '</h2>' + '<div id="bodyContent" class="bodycontent">' + '<p><b>Address</b>:' + location[3] + ',' + location[4] + ', India</b></p>' + '<p><b>Price</b>: ' + pr + '<p><b><b>Posted By : </b>' + location[5] + '</b><br/><br/><a href="' + url + '" target="_blank" class="a_tag"> View Details</a></p>' + "</div>" + "</div>";
			marker = new google.maps.Marker({
				position: new google.maps.LatLng(location[1], location[2]),
				map: map,
				title: location[0],
				zIndex: 99999,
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

	$(document).ready(function () {
		setCity("{{$name}}");
		check_for_property_type('RESIDENTIAL');
		var ptype = "{{$property_type}}";
		
		$('#result').hide();

		if($('#property_type_mb').val()=='Sale')
		{
			$('#pills-sale-tab').click();
		}

		if($('#property_type_lp').val()=='Sale')
		{
			$('#pills-sale-tab').click();
		}

		if($('#property_type_lp').val()=='Rent')
		{
			$('#pills-rent-tab').click();
		}

		if($('#property_type_mb').val()=='Rent')
		{
			$('#pills-rent-tab').click();
		}
		
		if(ptype=='Rent')
		{
			$('#pills-rent-tab').click();
		}
		
		if(ptype=='Sale')
		{
			$('#pills-sale-tab').click();
		}

	});
	
	
	$('#pills-sale-tab').on('click', function () {
		$('#property_type').val('Sale');
	});
	

	$('#pills-rent-tab').on('click', function () {
		$('#property_type').val('Rent');
	});
	

	function check_for_property_type(value)
	{
		$('#main_category_id').val(value);
	    $.ajax({
            type:'post',
            url: '{{route('getCategoryFromType')}}',
            data: {key:value},
            cache:false,
            success: function (res) 
            {
                $("#category_id").find('option').remove();
				$("#category_id").append('<option  value="" readonly selected>Choose Category</option>'); 
                $(res).each(function(index,value){
                      $("#category_id").append('<option  value="'+ value.id +'">'+value.name+'</option>'); 
                });
                
                $( '#category_id' ).selectpicker( 'refresh' );
            },
        });
		update_map_by_filter();
	}

	function update_map_by_filter()
	{
		// var city_name = $('#search_city_front1').val();
		// var address = $('#address').val();
		// var address_city = address + ', ' + city_name;
		// initMap(address_city , 12);
	}

	var terms;
	var all_terms;
	function getLocalityData()
	{
		return new Promise(function (resolve, reject) {
			var city_name = $('#search_city_main').val();
			$.ajax({
			type: 'post',
			url: '{{route('getLocalityFromCity')}}',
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

	async function fetchData()
	{
		all_terms = await getLocalityData();
		$("#address").find('option').remove();
		$("#address").append('<option value="">Choose Locality</option>');
		$(all_terms).each(function (index, value) {
			$("#address").append('<option value="' + value + '">' + value + '</option>');
		});
		$('#address').selectpicker('refresh');
	}	

	function showResults(input)
	{
		fetchData();
		$('#result').show();
		$('#suggestion').show();
		res = document.getElementById("result");
		res.innerHTML = '';
		let list = '';
		
		if (input.length > 1)
		{
			input = convertToProperCase(input);
			$.ajax({
				type: 'post',
				url: '{{route('getFrontCityData')}}',
				data: { key: input },
				cache: false,
				async: true,
				success: function (terms) {
					for (i=0; i<terms.length; i++)
					{
						list += '<li onclick=\'choose_locality("'+terms[i]+'")\'>' + terms[i] + '</li>';
					}
					res.innerHTML = '<ul id="suggestion">' + list + '</ul>';
				},
			});
		}
	}

	function convertToProperCase(input) {
    	return input.toLowerCase().replace(/\b\w/g, function (char) {
    		return char.toUpperCase();
    	});
	}


	function choose_locality(value)
	{
		$('#suggestion').hide();
		$('#result').hide();
		$('#search_city_main').val(value);
		fetchData();
	}


    function validNumber()
    {
        $("#mobile").on("keyup", function (){
          var num = $(this).val();
          if(num.length > 10){
            alert("Mobile number should not exceed 10 digits");
          }
        });
    }
    validNumber();
  
  
//   $(function() {
//     var priceRanges = {
//       '1 Lakh': 100000,
//       '5 Lakhs': 500000,
//       '10 Lakhs': 1000000,
//       '20 Lakhs': 2000000,
//       '25 Lakhs': 2500000,
//       '50 Lakhs': 5000000,
//       '1 Crore': 10000000
//     };

//     var slider = $(".slider-range");
//     slider.slider({
//       range: true,
//       min: 100000, // Min value (1 Lakh)
//       max: 10000000, // Max value (1 Crore)
//       step: 100000, // Increment by 1 Lakh
//       values: [100000, 10000000], // Initial range (1 Lakh to 1 Crore)
//       slide: function(event, ui) {
//         // Convert numeric values to price ranges
//         var minPrice = getPriceRange(ui.values[0]);
//         var maxPrice = getPriceRange(ui.values[1]);
        
//         // Display price ranges
//         console.log("Min Price: " + minPrice);
//         console.log("Max Price: " + maxPrice);
//       }
//     });

//     function getPriceRange(value) {
//       var range = Object.entries(priceRanges).find(([label, price]) => price === value);
//       return range ? range[0] : null;
//     }
//   });
  
  
    $(document).ready(function() {
        $(".small_dropdown2").on("click", function() {
          $(".dd_content2").toggle();
        });
        function formatCurrency(amount) {
          var formatted = amount.toLocaleString('en-IN', {
            style: 'currency',
            currency: 'INR'
          });
          // Remove decimal and paisa for whole numbers
          return formatted.replace(/(\.00|,)/g, '');
        }
    
        $("input[name='min_amt']").val($(".slider-range").slider("values", 0));
        $("input[name='max_amt']").val($(".slider-range").slider("values", 1));
    });

  	function getQueryStringParameter(name) {
	    const urlParams = new URLSearchParams(window.location.search);
	    return urlParams.get(name);
	}

	function setFieldAndReload()
	{
		var url = $('select#filter option:selected').data('url');
		console.log(url);
		window.location = url;
	}
	const dropdown = $('#filter');


	const parameterValue = getQueryStringParameter('sort');
	if (parameterValue) {
		dropdown.val(parameterValue);
	}
</script>
@include('front.layout.footer')