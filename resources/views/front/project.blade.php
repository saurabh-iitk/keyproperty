@include('front.layout.header')
@include('front.layout.navbar')

<!-- Listing Grid View -->
<style type="text/css">
    .dropdown-menu{
        min-width: 0px !important;
    }
		
.select2-selection__rendered{
    font-size: 14px;
    color: #495057;
}

.select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 1px solid #fff;
    border-radius: 4px;
}	

</style>

<div class="row laptop-only">
            <div class="col-lg-12 mt20">
				<form method="GET" action="{{route('fetchData')}}">
					
						<div class="tab-content home1_adsrchfrm" id="pills-tabContent">
							<div class="tab-pane fade show active" id="pills-sale" role="tabpanel" aria-labelledby="pills-home-tab">
									<div class="home1-advnc-search home3">
										<ul class="h1ads_1st_list mb0">
											<li class="search_area">
												<div class="form-group">
													<input type="text" class="form-control" id="search_city_main" name="search_city" placeholder="Search Your Favourite City" onKeyUp="showResults(this.value)"  autocomplete="off">
													<div id="result"></div>
												</div>
											</li>
											<li>
												<div class="search_option_two mb10">
													<div class="candidate_revew_select ">
														<select class="selectpicker w100 show-tick with-ajax responsive search_option_two " name="address" id="address" data-live-search="true" onchange="update_map_by_filter()">
															<option value="" readonly selected style="border: hidden;">Choose Locality</option>
														</select>
													</div>
												</div>
											</li>
											<li>
												<div class="search_option_two">
													<div class="candidate_revew_select">
														<select class="selectpicker w100 show-tick " name="category_id" id="category_id" onchange="check_for_bhk(this.value)" data-live-search="true" >
															<option value="" readonly selected >Choose Category</option>
														</select>
													</div>
												</div>
											</li>

											<li>
												<div class="input-group">
													<input type="text" class="form-control" id="title" name="title" placeholder="Search Keyword..." style="font-size:14px" autocomplette="Off">
												</div>
											</li>

											<li>
												<div class="small_dropdown2 home3">
													<div id="prncgs2" class="btn dd_btn property_select_price"style="display: block;top: 96px;right: 14%;">
														<span>Price</span>
														<label><span class="dropdown-toggle"></span></label>
													</div>

													<div class="dd_content2 property_select_price--slider home3">
														<div class="pricing_acontent">
															<div class="clearfix">
																<input type="text" name="min_amt" class="amount" placeholder="0">
																<input type="text" name="max_amt" class="amount2" placeholder="900000000000">
															</div>
															<input type="hidden" id="max_value" value="900.00">
															<div class="slider-range ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content">
															</div>
														</div>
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
<section class="our-listing bgc-f7 pb30-991">
	<div class="container">
		@include('front.layout.mobileSearch')
		<div class="row">
			<div class="col-lg-6">
				<div class="breadcrumb_content style2 mb0-991">
					<ol class="breadcrumb">
					    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
					    
					    <li class="breadcrumb-item active text-thm" aria-current="page">{{$name}}</li>
					</ol>
					<h2 class="breadcrumb_title">Properties in {{$name}}</h2>
					<p>Showing {{$count}} Properties for {{$name}}</p>
				</div>
			</div>
			<div class="col-lg-6">
				<!-- <div class="listing_list_style mb20-xsd tal-991">
					<p>Last Updated: {{date("l jS \of F Y h:i:s A")}}</p>
				</div> -->
				<div class="dn db-991 mt30 mb0">
					<div id="main2">
						<span id="open2" class="flaticon-filter-results-button filter_open_btn style2" style="width: 142px; height: 42px; margin-top: -30px"> Show Filter</span>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12 col-lg-8">
				<div class="row">

					<div class="grid_list_search_result">
						<div class="col-sm-12 col-md-4 col-lg-4 col-xl-5">
							<div class="left_area tac-xsd">
								<?php
									if ($count > 0) {
										echo "<p>Search results: $count </p>";
									} else {
										echo "<p><b>No Search Results There</b></p>";
									}
								?>
							</div>
						</div>

						@php
							$page_route = strtolower($page_type);
							$currentUrl = request()->fullUrl();
							$currentUrl = preg_replace('/([&?]sort=[^&]*)/', '', $currentUrl);
						@endphp

						<div class="col-sm-12 col-md-8 col-lg-12 col-xl-7">
							<div class="half_map_advsrch_navg  text-right tac-xsd">
								<ul>
									<li class="list-inline-item"><span class="shrtby">Sort by:</span>
										<select onchange="setFieldAndReload()" name="filter" id="filter" class="selectpicker property-select-filter show-tick">
											<option data-url="{{route($page_route, $slug)}}?sort=latest" value="latest" >Latest</option>
											<option data-url="{{route($page_route, $slug)}}?sort=oldest" value="oldest" >Oldest</option>
											<option data-url="{{route($page_route, $slug)}}?sort=price_high" value="price_high" >Rs. [high to low]</option>
											<option data-url="{{route($page_route, $slug)}}?sort=price_low" value="price_low" >Rs. [low to high]</option>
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
					$path= base_path();     
					$public_url=Helper::cdn_path("/uploads/media");
					//$public_url=public_path()."/uploads/media";
					// $url=url('/')."/uploads/media";
					$placeholder=$public_url.'/no-image.png';

					foreach($project_data as $project){
						
						$bhk=json_decode($project->bhk_id);
						$cat=json_decode($project->category_id);
                        $price=$project->def_price;
                        $priceShort=Helper::getPriceShort($price);
                        //$type=Helper::fetchCategoryData($cat);

						if($project->user_icon)
								{
									$user_icon=Helper::fetch_photo($project->user_icon);
									
								     $final_file=$public_url.'/'.$user_icon;
								    if(@fopen($final_file, 'r'))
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

								if($project->banner){
									 $banner=Helper::fetch_photo($project->banner);
									if(@fopen($public_url.'/'.$banner, 'r'))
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
                       
                    

						$urlDetail=url('project/project-details')."/".$project->slug;
							                 
					@endphp
					<div class="col-lg-12">
						<div class="feat_property list">
							<div class="thumb">

								<img class="img-whp" src="{{$userBanner}}" alt="fp1.jpg">
								<div class="thmb_cntnt">
									<div class="thmb_cntnt">
											@if($project->is_assured==1)
											<ul class="tag mb0">
												<li class="list-inline-item"><a href="#">Assured</a></li>
											</ul>
											@endif
											<a class="fp_price" href="#"><small class="price-text">₹ {{$project->min_price}} to {{$project->max_price}}</small></a>
									</div>
								</div>
							</div>

							
							<div class="details pt-3">
									<a href="{{url('project/project-details')}}/{{$project->slug}}">
									<div class="tc_content">
										<!-- <p class="text-thm">Size: {{$project->project_size}} Sq.Ft.</p> -->
										<h4>{{$project->title}}</h4>
										<p class="text-thm">Size: {{$project->project_size}} Sq.Ft.</p>

										<p><span class="flaticon-placeholder"></span>{{$project->address}} , {{$project->districts}} , {{$project->state}}</p>
										
									</div>
									</a>

									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											
											<li class="list-inline-item"><a href="#">Listed By:</a></li>
											<li class="list-inline-item"><a href="#">{{$project->name}}</a></li>
										</ul>
										<div class="fp_pdate float-right"><img src="{{$userPhoto}}" alt="pposter1.png" style="width: 45px;"></div>
									</div>
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											<li class="list-inline-item"><a href=""><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
											<li class="list-inline-item"><a href="https://web.whatsapp.com/send?"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> Whatsapp</button></a></li>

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
			</div>
		
		</div>
	</div>
</section>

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

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
  $(document).ready(function() {
    $(".small_dropdown2").on("click", function() {
      $(".dd_content2").toggle();
    });

    $(".slider-range").slider({
      range: true,
      min: 0,
      max: 900000000000,
      values: [0, 900000000000],
      slide: function(event, ui) {
        $("input[name='min_amt']").val(ui.values[0]);
        $("input[name='max_amt']").val(ui.values[1]);
      }
    });

    $("input[name='min_amt']").val($(".slider-range").slider("values", 0));
    $("input[name='max_amt']").val($(".slider-range").slider("values", 1));
  });


  function getQueryStringParameter(name)
		 {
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

<script>
    $(document).ready(function() {
        // $('.filters').select2();
    });
</script>



@include('front.layout.footer')