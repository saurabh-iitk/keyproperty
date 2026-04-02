@include('front.layout.header')
@include('front.layout.navbar')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style type="text/css">
	.select2-container {
    padding-top: 6px;
	}
	.select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 1px solid #aaa;
    border-radius: 4px;
    height: 44px;
    margin-top: 0px;
    border-color: #f4eded;
	padding-top: 6px;

}
	.show {
   
   margin-top:-50px;
}
	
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
    
    .feat_property .property-action .fp_price {
        bottom: 15px;
        font-size: 22px;
        font-family: "Nunito";
        color: #ffffff;
        font-weight: bold;
        left: 30px;
        line-height: 1.2;
        position: absolute;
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
    .dropdown-menu{
        min-width: 0px !important;
    }
	
	.home1-advnc-search .search_option_two .dropdown.bootstrap-select .dropdown-menu.show, .home1-advnc-search .dropdown.bootstrap-select .dropdown-menu.show
	{
		max-height: 200px !important;
	}

	ul.dropdown-menu.inner.show {
		max-height: 200px !important;		
	}

	div.gm-style-iw-d
	{
		cursor:pointer !important;
	}
	.property-action
	{
		z-index: +9999;
	}
	li.list-inline-item {
		padding: 2px;
	}
	.feat_property .details .fp_footer
	{
		border:none;
		padding: 13px  20px;
	}
	
	.feat_property .details .fp_footer .fp_pdate
	{
		margin: 0 !important;
	}
	.sasw_list button.btn.dropdown-toggle
	{
		border-radius: 4px !important;
	}
	.sasw_list .search_area
	{
		padding: 0px !important;
	}
</style>


	<section class="our-listing bgc-f7 pb30-991">
		<div class="container">
			@include('front.layout.mobileSearch')
			@php  
				$city_data_allow=Helper::getAllowedCity();
				$site_mobile = Helper::getSiteContact('mobile');
                $site_whatsapp = Helper::getSiteContact('whatsapp');
                $site_email = Helper::getSiteContact('email');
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
					<!-- <div class="listing_list_style mb20-xsd tal-991">
						<a href="{{route('plans')}}"><button class="btn btn-danger"> + Our Plan</button></a>
					</div> -->
					<div class="dn db-991 mt30 mb0">
						<div id="main2">
							<span id="open2" class="flaticon-filter-results-button filter_open_btn style2 show"> Show Filter</span>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-4 col-xl-4">
					<div class="sidebar_listing_grid1 dn-991">
						<div class="sidebar_listing_list">
							<div class="sidebar_advanced_search_widget">
								<form name="main_search" id="main_search" method="GET" action="{{route('fetchData')}}">
									<ul class="sasw_list mb0">
										<li>
											<div class="form-group">
							                        <select class="w100 show-tick property_type_buy" name="property_type" id="property_type_buy_lp" data-live-search="true" style="height: 45px; border-radius: 5px; border-color: #ebebeb; color:gray;" required>
														<option class="text-danger" readonly selected >Choose Buy / Rent</option>
														<option value="Sale">Buy</option>
														<option value="Rent">Rent</option>
												</select>
											</div>
										</li>

										<li class="search_area">
										<div class="input-group"  style="width:100%;">
											<div class="input-group-prepend">
												<div class="input-group-text"><i class="flaticon-maps-and-flags"></i></div>
											</div>
											<input type="text" class="form-control search_city_front" id="search_city_front_lp" name="search_city"  placeholder="Search Your Favorite City" onchange="update_map_by_filter_lp()" required="" style="font-size:14px;" value="{{ $name ?? '' }}" data-url="{{route('getFrontCity')}}" autocomplete="Off">
										</div>
											<p class="citysearchfront"></p>
										</li>
									
										
										<li >
											<div class="search_option_two mb10 pt10 Select_two">
												<div class="candidate_revew_select"style="height: 44px;  border-color: #ece8e8;">
													<select class="w100 show-tick with-ajax address select2"style="height: 42px; border-color: #f0ebeb; " name="address" id="address_lp" data-live-search="true" onchange="update_map_by_filter_lp()">
														<option value="" readonly selected >Choose Locality</option>
													</select>
												</div>
											</div>
										</li>
									    
									    <li>
											<div class="search_option_two mb10">
												<div class="candidate_revew_select">
												<select class="w100 show-tick main_category_id"style="height: 45px; border-radius: 5px; border-color: #ebebeb; color:#484848; " name="main_category_id" id="main_category_id_lp" onchange="check_for_property_type_lp(this.value)">

														<option value="" readonly selected >Choose Property Type</option>
														<option value="RESIDENTIAL">Residential</option>
														<option value="COMMERCIAL">Commercial</option>
													</select>
												</div>
											</div>
										</li>
										
										
										
											<li>
											<div class="search_option_two mb10 Select_two">
												<div class="candidate_revew_select">
													<select class="w100 show-tick category_id Select2"style="height: 45px; border-radius: 5px; border-color: #ebebeb; color:#484848; " name="category_id" id="category_id_lp" onchange="check_for_bhk_lp(this.value)">
														<option value="" readonly selected >Choose Category</option>
														
													</select>
												</div>
											</div>
										</li>


	
										<li>
										<div class="input-group mb20" >
											<input type="text" class="form-control title" id="title_lp" name="title" placeholder="Search Keyword..." style="font-size:14px" autocomplette="Off">
										</div>
									
										
									    </li>
									    
									    
										<li>
											<div class="search_option_two bhk_input" id="bhk_input_lp" style="display:none">
												<div class="candidate_revew_select">
													<select class="selectpicker w100 show-tick">
														<option>Choose BHK</option>
														@php
														foreach($bhk_data as $bhk){
														@endphp
	
														<option value="{{$bhk->id}}">{{$bhk->name}}</option>
	
														@php
														}
														@endphp
													</select>
												</div>
											</div>
										</li>
	
										<li style="display:none">
											<div class="search_option_two">
												<div class="candidate_revew_select">
													<select class="selectpicker w100 show-tick" multiple>
														<option>Choose Amenities</option>
														@php
														foreach($amenities_data as $amenities){
														@endphp
	
														<option value="{{$amenities->id}}">{{$amenities->name}}</option>
	
														@php
														}
														@endphp
													</select>
												</div>
											</div>
										</li>
										<h4>Price</h4>
										<li>
											    <div class="input-group mb-3" style="width:298px">
                                                    <select id="min_price" name="min_amt" class="price-filter form-control">
                                                      <option selected disabled>Min.</option>
                                                    </select>
                                                    <span class="input-group-text" style=" width: 25px; padding: 0 5px; border-radius: 0; ">to</span>
                                                    <select id="max_price" name="max_amt" class="price-filter form-control">
                                                        <option selected disabled>Max.</option>
                                                    </select>
                                                </div>
											</li>
										
										<li>
											<div class="search_option_button">
												<button type="submit" class="btn btn-block btn-thm" onclick="return check_sale_rent_lp()">Search</button>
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
						<p style="float:left">Total Properties: <span id="property_count_map">0</span></p>
						<div class="home_two_map style2"style="margin-right:34px;">
							<div id="map"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	@php
	if(count($featured_property_data)> 0){
	@endphp
	<section id="feature-property" class="feature-property bgc-f7">
		<div class="container ovh">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center mb40 mt40">
						<h2>Featured Properties in {{$city->districts}}</h2>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="feature_property_slider">
						@php 
						    $public_url=Helper::cdn_path("/uploads/media");
						    $placeholder=$public_url.'/no-image.png';
							foreach($featured_property_data as $property)
							{
						    	$bhk=json_decode($property->bhk_id);
							    $cat=json_decode($property->category_id);
							    $priceShortMin ='';
							    $priceShortMax ='';
								
								if(!empty($price1=$property->min_price))
								{
									$priceShortMin=Helper::getPriceShort($price1);
								}
								if(!empty($price2=$property->def_price))
								{
									$priceShortMax=Helper::getPriceShort($price2);
								}
								
							    $user_icon=$property->file_name;
							
							    if($property->user_icon)
							    {
									$uphoto=$property->user_image;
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
    								$fphoto=$property->feature_image;
    								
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
							
							@include('front.partial.property-item')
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
	if(count($recent_property_data)> 0){
	@endphp
	<section id="feature-property" class="feature-property bgc-f7">
		<div class="container ovh">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center mb40 mt40">
						<h2>Recent Properties in {{$city->districts}}</h2>
					</div>
				</div>
			    <div class="col-lg-12">
					<div class="feature_property_slider">
						@php 
						    $public_url=Helper::cdn_path("/uploads/media");
						    $placeholder=$public_url.'/no-image.png';
							foreach($recent_property_data as $property)
							{
						    	$bhk=json_decode($property->bhk_id);
							    $cat=json_decode($property->category_id);
							    $priceShortMin ='';
							    $priceShortMax ='';
								
								if(!empty($price1=$property->min_price))
								{
									$priceShortMin=Helper::getPriceShort($price1);
								}
								if(!empty($price2=$property->def_price))
								{
									$priceShortMax=Helper::getPriceShort($price2);
								}
								
							    $user_icon=$property->file_name;
							
							    if($property->user_icon)
							    {
									$uphoto=$property->user_image;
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
    								$fphoto=$property->feature_image;
    								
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
						
							@include('front.partial.property-item');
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
	if(count($popular_property_data)> 0){
	@endphp
	<section id="feature-property" class="feature-property bgc-f7">
		<div class="container ovh">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center mb40 mt40">
						<h2>Popular Properties {{$city->districts}}</h2>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="feature_property_slider">
						@php 
						    $public_url=Helper::cdn_path("/uploads/media");
						    $placeholder=$public_url.'/no-image.png';
							foreach($popular_property_data as $property)
							{
						    	$bhk=json_decode($property->bhk_id);
							    $cat=json_decode($property->category_id);
							    $priceShortMin ='';
							    $priceShortMax ='';
								
								if(!empty($price1=$property->min_price))
								{
									$priceShortMin=Helper::getPriceShort($price1);
								}
								if(!empty($price2=$property->def_price))
								{
									$priceShortMax=Helper::getPriceShort($price2);
								}
								
							    $user_icon=$property->file_name;
							
							    if($property->user_icon)
							    {
									$uphoto=$property->user_image;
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
    								$fphoto=$property->feature_image;
    								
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
						
						@include('front.partial.property-item');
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
	<section id="why-chose" class="whychose_us bgc-f7 pb30 pt30">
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
	<section id="our-partners" class="our-partners pt30 pb30">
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

	@php
    $propertyTitle = "Your Property Title Here";
	@endphp
	<x-ask-for-price :propertyTitle="$propertyTitle" />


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

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> 

	<script type="text/javascript">
	$(document).ready(function(){
		$('.select2').select2({})
	})
	</script>

<script>
	
	var latitude;
	var longitude;
	var adr = '{{$name}}, India';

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

		$(".small_dropdown2").on("click", function() {
			$(".dd_content2").toggle();
		});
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
	function initMap_mb(adr, zoomValue=9)
	{
		var geocoder = new google.maps.Geocoder();
		if(adr==null)
		{
			adr  =  '{{$name}}, India';
		}
		console.log(adr);
		var address = adr ;
		var loc=new Array();
		geocoder.geocode({'address':address},function(results, status){
			if (status == google.maps.GeocoderStatus.OK) {   
					
				latitude=parseFloat(results[0].geometry.location.lat());
				longitude=parseFloat(results[0].geometry.location.lng());
				locateMap_mb(latitude, longitude, address, zoomValue);
			}
		});
	}	
	function initMap_lp(adr, zoomValue=9)
	{
		var geocoder = new google.maps.Geocoder();
		if(adr==null)
		{
			adr  =  '{{$name}}, India';
		}
		var address = adr ;
		var loc=new Array();
		geocoder.geocode({'address':address},function(results, status){
			if (status == google.maps.GeocoderStatus.OK) {   
					
				latitude=parseFloat(results[0].geometry.location.lat());
				longitude=parseFloat(results[0].geometry.location.lng());
				locateMap_lp(latitude, longitude, address, zoomValue);
			}
		});
	}
	function locateMap_mb(latitude, longitude, address, zoomValue)
	{
		const myLatLng = { lat: latitude, lng: longitude };
		const map = new google.maps.Map(document.getElementById("map"), {
			zoom: zoomValue,
			center: myLatLng,
		});
		$('#property_count_map').html(0);
		var locations = [];

		if($('#address_mb').val()!='' || $('#search_city_front_mb').val()!='')
		{
			$.ajax({
				type:'post',
				url: '{{route('getHomeLocation')}}',
				data: {locality: $('#address_mb').val(), city: $('#search_city_front_mb').val()},
				dataType: "json",
				async:false,
				success: function (res) 
				{
					locations = res;
				}
			});
		}

		
		
		var marker, i;
		var property_type = '';
		var main_category_type ='';
		var category_id = '';

		property_type = $('select#property_type_buy_mb option:selected').val();
		main_category_type = $('select#main_category_id_mb option:selected').val();
		if($('select#category_id_mb option:selected').val()!='')
		{
			category_id = $('select#category_id_mb option:selected').text();
		}

		if(property_type!='')
		{
			var result1 = [];
			for (var i = 0; i < locations.length; i++)
			{
				if (locations[i][10] == property_type)
				{
					result1.push(locations[i]);
				}
			}
			locations = result1;
		}

		if(category_id!='')
		{
			var result3 = [];
			for (var i = 0; i < locations.length; i++)
			{
				if (locations[i][11] == category_id)
				{
					result3.push(locations[i]);
				}
			}
			locations = result3;
		}

		if(main_category_type!='')
		{
			var result2 = [];
			for (var i = 0; i < locations.length; i++)
			{
				if (locations[i][12] == main_category_type)
				{
					result2.push(locations[i]);
				}
			}
			locations = result2;
		}
		if(locations)
		{
			$('#property_count_map').html(locations.length);
			for (let i = 0; i < locations.length; i++)
			{
				const location = locations[i];
				const price = location[9];
				const url = "{{url('/sale/property-details/')}}" + "/" + location[8];
				let pr;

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
				'<div class="content" style="width:70%;text-align:left">' +
					'<a target="_blank" href="' + url + '" class="a_tag">' +
					'<div id="siteNotice"></div>' +
					'<h2 class="firstHeading">' + location[0] + '</h2>' +
					'<div class="bodycontent">' +
					'<p><b>Address</b>: ' + location[3] + ', ' + location[4] + ', India</p>' +
					'<p><b>Price</b>: ' + pr + '</p>' +
					'<p><b>Posted By: </b>' + location[5] + '</p>' +
					'<p><a target="_blank" href="' + url + '" class="a_tag">View Details</a></p>' +
					'</a>' +
					'</div>' +
					'</div>';

				const infowindow = new google.maps.InfoWindow({
					content: contentString
				});

				const marker = new google.maps.Marker({
					position: new google.maps.LatLng(location[1], location[2]),
					map: map,
					title: location[0],
					zIndex: 99999,
					link: url
				});

				google.maps.event.addListener(marker, 'click', function() {
					infowindow.open(map, marker);
				});

				google.maps.event.addListener(infowindow, 'domready', function() {
					const infowindowContainer = document.querySelector('.gm-style-iw');
					infowindowContainer.addEventListener('click', function(event) {
						if (event.target.tagName === 'A') {
							return; // If it's a link, do not redirect
						}
						const link = infowindowContainer.querySelector('a');
						if (link) {
							const url = link.getAttribute('href');
							window.open(url, '_blank');
						}
					});
				});
			}
		}
	}
	function locateMap_lp(latitude, longitude, address, zoomValue)
	{
		const myLatLng = { lat: latitude, lng: longitude };
		const map = new google.maps.Map(document.getElementById("map"), {
			zoom: zoomValue,
			center: myLatLng,
		});
		
		var locations = [];

		if($('#address_lp').val()!='' || $('#search_city_front_lp').val()!='')
		{
			$.ajax({
				type:'post',
				url: '{{route('getHomeLocation')}}',
				data: {locality: $('#address_lp').val(), city: $('#search_city_front_lp').val()},
				dataType: "json",
				async:false,
				success: function (res) 
				{
					locations = res;
				}
			});
		}
		
		
		var marker, i;
		var property_type = '';
		var main_category_type ='';
		var category_id = '';

		property_type = $('select#property_type_buy_lp option:selected').val();
		main_category_type = $('select#main_category_id_lp option:selected').val();
		if($('select#category_id_lp option:selected').val()!='')
		{
			category_id = $('select#category_id_lp option:selected').val();
		}

		if(property_type!='')
		{
			var result1 = [];
			for (var i = 0; i < locations.length; i++)
			{
				if (locations[i][10] == property_type)
				{
					result1.push(locations[i]);
				}
			}
			locations = result1;
		}

		if(category_id!='')
		{
			var result3 = [];
			for (var i = 0; i < locations.length; i++)
			{
				if (locations[i][11] == category_id)
				{
					result3.push(locations[i]);
				}
			}
			locations = result3;
		}

		if(main_category_type!='')
		{

			var result2 = [];
			for (var i = 0; i < locations.length; i++)
			{
				if (locations[i][12] == main_category_type)
				{
					result2.push(locations[i]);
				}
			}
			locations = result2;
		}
		if(locations)
		{
			$('#property_count_map').html(locations.length);
			for (let i = 0; i < locations.length; i++)
			{
				const location = locations[i];
				const price = location[9];
				const url = "{{url('/sale/property-details/')}}" + "/" + location[8];
				let pr;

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
				'<div class="content" style="width:70%;text-align:left">' +
					'<a target="_blank" href="' + url + '" class="a_tag">' +
					'<div id="siteNotice"></div>' +
					'<h2 class="firstHeading">' + location[0] + '</h2>' +
					'<div class="bodycontent">' +
					'<p><b>Address</b>: ' + location[3] + ', ' + location[4] + ', India</p>' +
					'<p><b>Price</b>: ' + pr + '</p>' +
					'<p><b>Posted By: </b>' + location[5] + '</p>' +
					'<p><a target="_blank" href="' + url + '" class="a_tag">View Details</a></p>' +
					'</a>' +
					'</div>' +
					'</div>';

				const infowindow = new google.maps.InfoWindow({
					content: contentString
				});

				const marker = new google.maps.Marker({
					position: new google.maps.LatLng(location[1], location[2]),
					map: map,
					title: location[5],
					zIndex: 99999,
					link: url
				});

				google.maps.event.addListener(marker, 'click', function() {
					infowindow.open(map, marker);
				});

				google.maps.event.addListener(infowindow, 'domready', function() {
					const infowindowContainer = document.querySelector('.gm-style-iw');
					infowindowContainer.addEventListener('click', function(event) {
						if (event.target.tagName === 'A') {
							return; // If it's a link, do not redirect
						}
						const link = infowindowContainer.querySelector('a');
						if (link) {
							const url = link.getAttribute('href');
							window.open(url, '_blank');
						}
					});
				});
			}
		}
	}
	function initMap()
	{
		initMap_lp();
		initMap_mb();
	}

	window.initMap = initMap;
	// Add event listeners to the input fields for additional validation
	

	function validateInput() {
		// Get the input element
		var input = this;

		input.value = input.value.replace(/^-/, '');

		// Ensure the input is not negative
		if (parseFloat(input.value) < 0 || isNaN(input.value)) {
			input.value = "";
		}
	}
	
	function check_for_bhk_lp(id)
	{
		// if(id==1)
		// {
		// 	$('#bhk_input_lp').show();
		// }
		// else
		// {
		// 	$('#bhk_input_lp').hide();

		// }
		update_map_by_filter_lp();
	}

	function check_for_bhk_mb(id)
	{
		if(id==1)
		{
			$('#bhk_input_mb').show();
		}
		else
		{
			$('#bhk_input_mb').hide();

		}
		update_map_by_filter_mb();
	}
	
	function check_for_property_type_lp(value)
	{
	    $.ajax({
            type:'post',
            url: '{{route('getCategoryFromType')}}',
            data: {key:value},
            cache:false,
            success: function (res) 
            {
                $("#category_id_lp").find('option').remove();
				$("#category_id_lp").append('<option  value="" readonly selected>Choose Category</option>'); 
                $(res).each(function(index,value){
                      $("#category_id_lp").append('<option  value="'+ value.id +'">'+value.name+'</option>'); 
                });
                
                $( '#category_id_lp' ).selectpicker( 'refresh' );
            },
        });
		update_map_by_filter_lp();
	}

	function check_for_property_type_mb(value)
	{
	    $.ajax({
            type:'post',
            url: '{{route('getCategoryFromType')}}',
            data: {key:value},
            cache:false,
            success: function (res) 
            {
                $("#category_id_mb").find('option').remove();
				$("#category_id_mb").append('<option  value="" readonly selected>Choose Category</option>'); 
                $(res).each(function(index,value){
                      $("#category_id_mb").append('<option  value="'+ value.id +'">'+value.name+'</option>'); 
                });
                
                $( '#category_id_mb' ).selectpicker( 'refresh' );
            },
        });
		update_map_by_filter_mb();
	}

	function update_map_by_filter_lp()
	{
		var city_name = $('#search_city_front_lp').val();
		var address = $('#address_lp').val();
		var address_city = address + ', ' + city_name;
		initMap_lp(address_city , 12);
	}

	function update_map_by_filter_mb()
	{
		var city_name = $('#search_city_front_mb').val();
		var address = $('#address_mb').val();
		var address_city = address + ', ' + city_name;
		initMap(address_city , 12);
	}

	function check_sale_rent_lp() {
		var property_type_buy = $('#property_type_buy_lp').val();
		if (property_type_buy == 'Choose Buy / Rent') {
			alert('Please Choose Buy/Rent');
			return false;
		}
		return true;
	}

	function check_sale_rent_mb()
	{
		var property_type_buy = $('#property_type_buy_mb :selected').val();
		if(property_type_buy=='')
		{
			alert('Please Choose Buy/Rent');
			return false;
		}
	}

	    
	
  </script>

@php
$settings=Helper::getMapKey();
@endphp
<script src="https://maps.googleapis.com/maps/api/js?key={{$settings->map_key}}&callback=initMap&v=weekly&v=3.exp&libraries=places" defer></script>
@include('front.layout.footer')