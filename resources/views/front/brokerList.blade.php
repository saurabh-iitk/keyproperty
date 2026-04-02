@include('front.layout.header')
@include('front.layout.navbar')


<!-- Listing Grid View -->
<style type="text/css">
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
	/*.feat_property.list .thumb{*/
	/*	left:-26px;*/
	/*}*/
</style>

<section class="our-listing bgc-f7 pb30-991">
	<div class="container">
		@include('front.layout.mobileSearch')
		<div class="row">
			<div class="col-lg-6">
				<div class="breadcrumb_content style2 mb0-991">
					<ol class="breadcrumb">
					    <li class="breadcrumb-item"><a href="#">Home</a></li>
					    <li class="breadcrumb-item active text-thm" aria-current="page">Active Broker List</li>
					</ol>
					<h2 class="breadcrumb_title">Active Broker List</h2>
					<p class="text_green">Showing {{$totalRecord}} Broker List</p>
				</div>
			</div>
		</div>

		<div class="row">
            <div class="col-lg-8 mt20">
				<form method="GET" action="{{url('/broker/List/')}}">
					<div class="home_adv_srch_opt home3 mt40 mb30" style="background:none; box-shadow : none; padding:0px; margin-left:0px; margin-right:0px">
						<div class="tab-content home1_adsrchfrm" id="pills-tabContent">
							<div class="tab-pane fade show active" id="pills-sale" role="tabpanel" aria-labelledby="pills-home-tab">
									<div class="home1-advnc-search home3">
										<ul class="h1ads_1st_list mb0">
											<li class="search_area">
												<div class="form-group">
													<input type="text" class="form-control" id="search_city_main" name="search_city" placeholder="Search Your Favourite City" onKeyUp="showResults(this.value)" value="{{$search_city}}"  autocomplete="off">
													<div id="result"></div>
												</div>
											</li>
											<li>
												<div class="search_option_two">
													<div class="candidate_revew_select">
														<select class="selectpicker w100 show-tick with-ajax" name="address" id="address" data-live-search="true" onchange="update_map_by_filter()" >
															<option value="" readonly selected >Choose Locality</option>
														</select>
													</div>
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
                if(!empty($userData)){
                @endphp
				<div class="row">
					<div class="grid_list_search_result">
						<div class="col-sm-12 col-md-4 col-lg-4 col-xl-5">
							<div class="left_area tac-xsd">
								 <p><i class="fa fa-hand-o-right"></i> {{$totalRecord}} Total Broker <span class="text_blue">Search Result</span></p>
							</div>
						</div>
					</div>
				</div>
					<div class="row">
						@php 
						$path= base_path();     
						$public_url=Helper::cdn_path("/uploads/media");
						$url=url('/')."/uploads/media";
						
							foreach($userData as $user)
							{

								if($user->user_icon)
								{
									$uphoto=Helper::fetch_photo($user->user_icon);
									$userPhoto=$public_url.'/'.$uphoto;
								}
								else
								{
									$userPhoto=$url.'/no-image.png';
								}
                            $urlDetail=$user->user_info; 
						@endphp
						<div class="col-lg-12">
							<div class="feat_property list p20">
							<div class="thumb"  style="background: #efefef;border: 1px solid #ccc;padding: 23px;margin: 0 auto;text-align: center;align-items: center;">
									
									<img class="img-whp " src="{{$userPhoto}}" alt="Broker Logo" style="height: 229px;">
									
								</div>
								<div class="details ">
									<div class="tc_content">
										<a href="{{route('public_profile',$user->slug)}}"><h4>{{$user->name}}</h4></a>
										<p class="text_red"><strong>City Name: {{$user->city}}</strong></p>
										<p>@php echo wordwrap(substr($urlDetail, 0, 200)); @endphp</p>
									</div>
									
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											<li class="list-inline-item"><a href="{{$user->facebook}}"><i class="fa fa-facebook"></i></a></li>
											<li class="list-inline-item"><a href="{{$user->twitter}}"><i class="fa fa-twitter"></i></a></li>
											<li class="list-inline-item"><a href="{{$user->instagram}}"><i class="fa fa-instagram"></i></a></li>
										</ul>
									</div>
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											@if(Auth::check())
											<li class="list-inline-item"><a href="tel:{{$user->phone}}"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
											<li class="list-inline-item"><a href="https://wa.me/{{$user->whatsapp}}?text=Hi+I+found+you+on+KeyProperty,+I+have+a+query"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
											@else
											<li class="list-inline-item"><a href="{{route('login')}}?ref=call&redirect={{url()->current()}}"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
											<li class="list-inline-item"><a href="{{route('login')}}?ref=whatsapp&redirect={{url()->current()}}"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
											@endif
											<x-share-link :urlDetail="$urlDetail" />
										</ul>
									</div>
								</div>
							</div>
						</div>
						@php
						} // end for loop
						@endphp
					</div>
                            {!! $userData->links() !!}
                        @php 
                        } // end if statement

                        @endphp
			</div>
				
		</div>
	</div>
</section>

<script>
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

		var choose_locality = '@if($address){{$address}}@endif';

		$(all_terms).each(function (index, value) {
			if(choose_locality == value)
			{
				$("#address").append('<option selected value="' + value + '">' + value + '</option>');
			}
			else
			{
				$("#address").append('<option value="' + value + '">' + value + '</option>');
			}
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

	$(document).ready(function () {
		@php
		if ($search_city)
		{
			echo "choose_locality('".$search_city."');";
		}
		@endphp
	});

	</script>
	<script>
	$(document).ready(function() {
    $(".share-btn").click(function(e) {
        $('.networks-5').not($(this).next(".networks-5")).each(function() {
            $(this).removeClass("active");
        });

        $(this).next(".networks-5").toggleClass("active");
        e.stopPropagation(); 
    });
    $(document).on('click', function() {
        $('.networks-5').removeClass('active');
    });
});
</script>
@include('front.layout.footer')