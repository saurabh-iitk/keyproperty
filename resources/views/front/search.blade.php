@include('front.layout.header')
@include('front.layout.navbar')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Listing Grid View -->
<style type="text/css">

.feat_property .property-tag a:first-child {
        background-color: #1cbd7d;
        float:left;
    }
    
    .feat_property .property-tag a:hover {
        color: #fefefe;
    }

	.feat_property .property-tag a {
    border-radius: 3px;
    height: 25px;
    line-height: 25px;
    text-align: center;
    width: auto;
    padding: 0 10px;
    background-color: #ff5a5f;
    margin-right: .5rem;
    display: inline-block;
    font-size: 14px;
    font-family: "Nunito";
    color: #fefefe;
    font-weight: 600;
    float:right !important;
}

	.feat_property .property-tag {
        position: absolute;
        top: 20px;
        left: 22px;
    }


    .feat_property .thumb
    {
        background-color: #1d293e;
        border-radius: 8px;
        display: -webkit-flex;
        display: -moz-flex;
        display: -ms-flex;
        display: -o-flex;
        display: flex;
        overflow: hidden;
        margin: 10px 10px 0 10px;
        position: relative;
    }	

	div a.thumb-image img.img-whp
	{
		height: 100% !important;
		width: 100% !important;
	}


.modal-content{
		width: 75%;
	}
    .dropdown-menu{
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
		/* border: 1px dotted #ccc; */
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
		width: 210px;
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
	li.list-inline-item {
		padding: 2px;
	}

	.feat_property.list .details .tc_content
	{
		padding: 0px 20px 0px !important;
	}
	.candidate_revew_select .show
	{
		background: white !important;
	}
	.order_list li
	{
		padding-left: 0px !important
	}
	.order_list li a
	{
		line-height: 30px !important;
		margin-left: 0px !important;
	}
</style>
<script>
    function redirectTo(url)
    {
        window.location.href=url;
    }
</script>
<section class="our-listing bgc-f7 pb30-991">
	<div class="container">
		@include('front.layout.mobileSearch')

		<div class="row">
			<div class="col-xs-12 col-lg-12">
				<div class="breadcrumb_content style2 mb0-991">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="#">Home</a></li>
						<li class="breadcrumb-item active text-thm" aria-current="page">Search</li>
					</ol>
					<p class="text_green">Showing {{count($property_data)}} Properties</p>
				</div>
			</div>
		</div>
		
		
        <div class="row laptop-only">
            <div class="col-lg-12 mt20">
				<form method="GET" action="{{route('fetchData')}}">
					<input type="hidden" name="property_type" id="property_type" value="Sale">
					<input type="hidden" name="main_category_id" id="main_category_id" value="RESIDENTIAL">
					<div class="home_adv_srch_opt home3 mt40 mb30" style="background:none; box-shadow : none; padding:0px; margin-left:0px; margin-right:0px">
						<ul class="nav nav-pills" id="pills-tab" role="tablist" style="float: left;    margin-right: 10%;">
							<li class="nav-item">
								<a class="nav-link " id="pills-sale-tab" data-toggle="pill" href="#pills-sale" role="tab" aria-controls="pills-sale" aria-selected="true" onclick="set_property_type('Sale')">Buy</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pills-rent-tab" data-toggle="pill" href="#pills-rent" role="tab" aria-controls="pills-rent" aria-selected="true" onclick="set_property_type('Rent')">Rent</a>
							</li>
						</ul>
						<ul class="nav nav-pills" id="residential-commercial-tab" role="tablist">
							<li class="nav-item">
								<a class="nav-link" id="residential-tab" data-toggle="pill" href="#residential-tab" role="tab" aria-controls="residential-tab" aria-selected="false" onclick="check_for_property_type('RESIDENTIAL')">Residential</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="commercial-tab" data-toggle="pill" href="#commercial-tab" role="tab" aria-controls="commercial-tab" aria-selected="false" onclick="check_for_property_type('COMMERCIAL')">Commercial</a>
							</li>
						</ul>
						<div class="tab-content home1_adsrchfrm" id="pills-tabContent">
							<div class="tab-pane fade show active" id="pills-sale" role="tabpanel" aria-labelledby="pills-home-tab">
									<div class="home1-advnc-search home3">
										<ul class="h1ads_1st_list mb0">
											<li class="search_area">
												<div class="form-group">
													<input type="text" class="form-control" id="search_city_main" name="search_city" value="{{ucfirst($city_name)}}" placeholder="Search Your Favourite City" onKeyUp="showResults(this.value)"  autocomplete="off" style="width:160px">
													<div id="result"></div>
												</div>
											</li>
											<li>
												<div class="search_option_two select_two" >
													<div class="candidate_revew_select">
														<select class="form-control" name="address" id="address" data-live-search="true" onchange="update_map_by_filter()" >
															<option value="" readonly   >Choose Locality</option>
															@foreach ( $locality_data as $single_locality)
															<option value="{{$single_locality}}">{{$single_locality}}</option>
															@endforeach
														</select>
													</div>
												</div>
											</li>
											<li>
												<div class="search_option_two select_two">
													<div class="candidate_revew_select">
														<select  class="selectpicker w100 show-tick select2 form-control" name="category_id" id="category_id" data-live-search="true">
															<option value="" readonly selected >Choose Category</option>
														</select>
													</div>
												</div>
											</li>

											<li>
												<div class="input-group" >
													<input type="text" class="form-control" id="title" name="title" placeholder="Search Keyword..." value="{{$search_title}}" autocomplette="Off" style="font-size:14px; width:140px">
												</div>
											</li>

											<li>
												<div class="input-group" style="width:260px">
													<select id="min_price" name="min_amt" class="min_amt price-filter form-control">
													
													<option selected disabled>Min.</option>
    												<option value="" disabled selected hidden>Min</option>
													</select>
													<span class="input-group-text" style=" width: 25px; padding: 0 4px; border-radius: 0; ">to</span>
													<select id="max_price" name="max_amt" class="max_amt price-filter form-control">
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
                @php
                
                $site_mobile = Helper::getSiteContact('mobile');
                $site_whatsapp = Helper::getSiteContact('whatsapp');
                $site_email = Helper::getSiteContact('email');
                
                            
                if(!empty($property_data)){
                @endphp
				<div class="row">
					<div class="grid_list_search_result">
						<div class="col-sm-12 col-md-4 col-lg-4 col-xl-5">
							<div class="left_area tac-xsd">
								<?php
									if ($total_record > 0) {
										echo "<p>Total Properties: $total_record </p>";
									} else {
										echo "<p><b>No Properties Found There</b></p>";
									}
								?>
							</div>
						</div>
						@php
							$currentUrl = request()->fullUrl();
							$currentUrl = preg_replace('/([&?]sort=[^&]*)/', '', $currentUrl);
						@endphp
						<div class="col-sm-12 col-md-8 col-lg-12 col-xl-7">
							<div class="half_map_advsrch_navg  text-right tac-xsd">
								<ul>
									<li class="list-inline-item"><span class="shrtby">Sort by:</span>
										<select onchange="setFieldAndReload()" name="filter" id="filter" class="selectpicker property-select-filter show-tick">
											<option data-url="{{ $currentUrl }}&sort=latest" value="latest">Latest</option>
											<option data-url="{{ $currentUrl }}&sort=oldest" value="oldest">Oldest</option>
											<option data-url="{{ $currentUrl }}&sort=price_high" value="price_high">Price [high to low]</option>
											<option data-url="{{ $currentUrl }}&sort=price_low" value="price_low">Price [low to high]</option>
											<option data-url="{{ $currentUrl }}&sort=name_high" value="name_high">Name [a-z]</option>
											<option data-url="{{ $currentUrl }}&sort=name_low" value="name_low">Name [z-a]</option>
										</select>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>


				<div class="row">
					@php 
					$path= base_path();     
					$url=url('/')."/uploads/media";
					$public_url=Helper::cdn_path("/uploads/media");
					$url=Helper::cdn_path("/uploads/media");
				
					foreach($property_data as $property)
					{
						$bhk=json_decode($property->bhk_id);
						$price=$property->def_price;
						if($price>0)
						{
							$priceShort=Helper::getPriceShort($price);
						}
						else
						{
							$priceShort = null;
						}

						if($property->user_icon)
						{
							$uphoto=Helper::fetch_photo($property->user_icon);
							$userPhoto = trim($public_url.'/'.$uphoto);
						}
						else
						{
							$userPhoto=$public_url.'/no-image.png';
						}
							
						if($property->feature_img)
						{
							$fphoto=Helper::fetch_photo($property->feature_img);
							$final_url = trim($public_url.'/'.$fphoto);
							$feature_img = $final_url;
						}
						else
						{
							$feature_img=$public_url.'/no-image.png';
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
						$profile_type = 'public_profile';
					@endphp
					<div class="col-lg-12">
						<div class="feat_property list">
							<div class="thumb">
								<a class="thumb-image" target="_blank" href="{{$urlDetail}}">
									<img class="img-whp " src="{{$feature_img}}" alt="{{$property->slug}} Featured Image" style="height: 229px;">
								</a>
							
								<div class="property-tag">
									@if($property->assurity)
									<a>{{($property->assurity==1)?'Keyproperty Assured':'NA'}}</a>
									@else
										<a style="display:none"></a>
									@endif
									@if(!empty($property->property_type))
									<a>{{$property->property_type}}</a>
									@else
										<a style="display:none"></a>
									@endif
								</div>
							</div>

							<div class="details">
								<div class="tc_content mt25">
									<div class="dtls_headr float-right ">
										@if($property->min_price > 0)
											<h2>₹ {{$property->low_cost}} to ₹ {{$property->high_cost}}</h2>
										@else
										<h2 data-toggle="modal" class="askforprice btn btn-md btn-primary" style="cursor:pointer;color:white" onclick="save_lead('{{$property->title}}', '{{$property->id}}')">Ask for Price</h2>
										@endif
									</div>
									<h4><a target="_blank" href="{{$urlDetail}}">{{$property->title}}</a></h4>
									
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
									<p><span class="flaticon-placeholder"></span> {{$property->address}}, {{$property->districts}}</p>
									<ul class="prop_details mb0" >
										@if(!empty($property->no_bed))<li class="list-inline-item">Beds : <strong>{{$property->no_bed}}</strong></li><br>@endif
										@if(!empty($property->no_bathroom))<li class="list-inline-item">Baths : <strong>{{$property->no_bathroom}}</strong></li><br>@endif
										@if(!empty($property->project_size))<li class="list-inline-item"> <strong>{{$property->project_size}}</strong></li><br>@endif
										@if(!empty($property->square))<li class="list-inline-item"><strong>{{$property->square}}</strong> to <strong>{{$property->area}}</strong></li><Br>@endif
										@if(!empty($property->possession))<li class="list-inline-item">Possession Status : <strong>{{($property->possession == 1)?'New':'Ongoing'}}</strong></li><br>@endif
										<li class="list-inline-item" style="width:100%">Property ID : <strong>{{$property->id}}</strong></li>
									</ul>
								</div>
								</a>
								<div class="fp_footer pt0">
									<ul class="fp_meta float-left mb0" >
										<li class="list-inline-item"><a target="_blank" href="{{route($profile_type, $property->user_slug)}}">Listed By : <strong>{{$property->name}}</strong></a></li>
									</ul>
									<div class="fp_pdate float-right"><img src="{{$userPhoto}}" alt="Profile Pics" style="width:40px;height:40px;"></div>
								</div>
								<div class="fp_footer">
									<ul class="fp_meta float-left mb0">
										@if (Auth::check())
												<li class="list-inline-item"><a href="tel:{{$property->contact}}"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
												<li class="list-inline-item"><a href="https://wa.me/{{$property->whatsapp}}?text=Hey%20KeyProperty%2C%0AI%27m%20interested%20in%20this%20property%20{{$urlDetail}}%0APrice%3A%20INR%20{{urlencode($property->def_price)}}%0ALocation%3A%20India%20%3E%20{{urlencode($city_name)}}%0APID%3A%20{{urlencode($property->id)}}%0APlease%20send%20me%20more%20information%0A"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
											@else
												<li class="list-inline-item"><a href="{{route('login')}}?ref=call&redirect={{Helper::simple_crypt(url()->full())}}"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
												<li class="list-inline-item"><a href="{{route('login')}}?ref=whatsapp&redirect={{Helper::simple_crypt(url()->full())}}"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
											@endif
										<x-share-link :urlDetail="$urlDetail" />
										<li class="list-inline-item" style="position: absolute;right: 24px;top: 7px;">
											<a class="service-wishlist {{Helper::is_marked_favourite($property->id)}}" id="fav_{{$property->id}}" style="font-size: 20px;" onclick="mark_favourite('{{$property->id}}')"><i class="fa fa-heart"></i></a>
										</li>
									</ul>	
								</div>
							</div>
						</div>
					</div>
					@php
					}
					@endphp
					{{ $property_data->appends(request()->query())->links() }}
				</div>
					@php 
					}
					@endphp           
			</div>
			<div class="col-lg-4 col-xl-4">
				<div class="terms_condition_widget">
					<h4 class="title">Properties by Categories</h4>
					<div class="widget_list">
						<ul class="list_details">
						<?php 
							foreach($property_data_summary as $property_data)
							{?>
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
							foreach($locality_data_summary as $locality)
							{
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

@include('front.partial.bookmark-links')

@php
    $propertyTitle = "Your Property Title Here";
@endphp
<x-ask-for-price :propertyTitle="$propertyTitle" />

<!-- Modal -->
<div class="modal fade" id="mark_favourite" tabindex="-1" role="dialog" aria-labelledby="mark_favourite" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width:400px">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="mark_favourite">Login with Mobile No..</h5>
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
					$('.top_message_login').show().css('color', 'red').html('You are already Logged in, Please Reload Page');
				}

				if (response.action == 'OTP_SENT') {
					$('.step1').hide();
					$('.step2').show();
					$('.top_message_login').show().css('color', 'green').html('We have sent 4 digit OPT on given Mobile No.');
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
			url: '{{route('resendLoginOtp')}}',
			data: {
				mobile: mobile
			},
			cache: false,
			success: function(response) {
				if (response.action == 'OTP_RESENT') {
					$('.top_message').css('color', 'green').show().html('We have resent the OTP on given Mobile No.');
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
				} else {
					$('.top_message_login').show().css('color', 'red').html('Entered OTP does not match');
				}
			},
		});
	}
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

$('.step1').fadeIn();
$('.step2').fadeOut();
$('.message').fadeOut();
$('.top_message').hide();
$('.top_message').css('color', 'green');
$('.top_message').css('margin-bottom', '10px');
$('#resend_otp').css('color', '#007bff');
$('#resend_otp').css('margin-bottom', '5px');

$('.askforprice').on('click', function () {
	$('.step1').fadeIn();
	$('.step2').fadeOut();
	$('.message').fadeOut();
	$('.top_message').hide();
   
});

function save_lead(property_name, id)
{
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
				title: location[5],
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

	// window.initMap = initMap;

	

	$(document).ready(function () {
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
			'Unlimited': 1000000000000,
		};

    	var select = $('.price-filter');
		$.each(priceOptions, function(display, value) {
			var option = $('<option>', {
				value: value,
				text: display
			});
			select.append(option);
		});
		var selected_min_amt = "{{$min_amt}}";
		var selected_max_amt = "{{$max_amt}}";
		$('.min_amt').val(selected_min_amt);
		$('.max_amt').val(selected_max_amt);
		var property_type =  '{{$property_type}}';
		var main_category_id =  '{{$main_category_id}}';
		check_for_property_type(main_category_id);
		set_property_type(property_type);
		$('#result').hide();

		if(property_type == 'Rent')
		{
			$('#pills-rent-tab').click();
		}

		if(property_type == 'Sale' || property_type == 'Buy')
		{
			$('#pills-sale-tab').click();
		}


		if(main_category_id == 'COMMERCIAL')
		{
			$('#commercial-tab').click();
		}

		if(main_category_id == 'RESIDENTIAL')
		{
			$('#residential-tab').click();
		}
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
				var category_id = "{{$search_category_id}}";
				$( '#category_id' ).val(category_id);
                $( '#category_id' ).selectpicker( 'refresh' );
            },
        });
		update_map_by_filter();
	}

	function set_property_type(value)
	{
		if(value == 'Sale' || value == 'Buy')
		{
			$('#property_type').val('Sale');
		}
		else
		{
			$('#property_type').val(value);
		}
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
		$("#address").append('<option value="">-- Please Choose Locality --</option>');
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


	function choose_locality(value, first =false)
	{
		$('#suggestion').hide();
		$('#result').hide();
		$('#search_city_main').val(value);
		fetchData();
	}

</script>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> 
<script>
		$(document).ready(function() {
			var search_address = "{{$search_address}}";
			$('#address').val(search_address);
			$('#address').selectpicker('refresh');
			$(".small_dropdown2").on("click", function() {
				$(".dd_content2").toggle();
			});
			$("input[name='min_amt']").val($(".slider-range").slider("values", 0));
			$("input[name='max_amt']").val($(".slider-range").slider("values", 1));
		});


		function getQueryStringParameter(name) {
        var urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
		}

		function setFieldAndReload() {
			var url = $('select#filter option:selected').data('url');
			window.location.href = url;
		}

		$(document).ready(function () {
			var dropdown = $('#filter');
			var parameterValue = getQueryStringParameter('sort');
			if (parameterValue !== null) {
				dropdown.val(parameterValue);
			}
		});
</script>
@include('front.layout.footer')