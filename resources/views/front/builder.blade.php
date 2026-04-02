@include('front.layout.header')
@include('front.layout.navbar')
<!-- Listing Grid View -->
<style type="text/css">
    .dropdown-menu{
        min-width: 0px !important;
    }
</style>
<section class="our-listing bgc-f7 pb30-991">
	<div class="container">
		@include('front.layout.mobileSearch')
		<div class="row">
			<div class="col-lg-6">
				<div class="breadcrumb_content style2 mb0-991">
					<ol class="breadcrumb">
					    <li class="breadcrumb-item"><a href="#">Home</a></li>
					    <li class="breadcrumb-item active text-thm" aria-current="page">{{ucfirst($builder_type)}}</li>
					    <li class="breadcrumb-item active text-thm" aria-current="page">{{$name}}</li>
					</ol>
					<h2 class="breadcrumb_title">Property for {{ucfirst($builder_type)}} in {{$name}}</h2>
					<p class="text_green">Showing {{count($property_data)}} Properties for {{strtoupper($builder_type)}} in {{$name}}</p>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="listing_list_style mb20-xsd tal-991">
					<p class="text_blue">Last Updated: {{date("l jS \of F Y h:i:s A")}}</p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12 col-lg-8">
				@php
                if(!empty($property_data)){
                @endphp
				<div class="row">
					<div class="grid_list_search_result">
						<div class="col-sm-12 col-md-4 col-lg-4 col-xl-5">
							<div class="left_area tac-xsd">
								 <p><i class="fa fa-hand-o-right"></i> {{$totalRecords}} Total Properties <span class="text_blue">Search Result</span></p>
							</div>
						</div>
					</div>
				</div>
					<div class="row">
						@php 
						$path= base_path();     
						$public_url=dirname($path)."/uploads/media";
						//$public_url=public_path()."/uploads/media";
						$url=url('/')."/uploads/media";
						
							foreach($property_data as $property){
								
								$bhk=json_decode($property->bhk_id);
								//$cat=json_decode($property->category_id);
								if(!empty($price1=$property->min_price)){
									$priceShortMin=Helper::getPriceShort($price1);
								}
								if(!empty($price2=$property->def_price)){
									$priceShortMax=Helper::getPriceShort($price2);
								}
								//$type=Helper::fetchCategoryData($cat);

									if($property->user_icon){
										
											$uphoto=Helper::fetch_photo($property->user_icon);
											if(file_exists($public_url.'/'.$uphoto)){
												$userPhoto=$url.'/'.$uphoto;
											}else{
												$userPhoto=$url.'/no-image.png';
											}
										}else{
											$userPhoto=$url.'/no-image.png';
										}
									if($property->feature_img){
										$fphoto=Helper::fetch_photo($property->feature_img);
										if(file_exists($public_url.'/'.$fphoto)){
											$feature_img=$url.'/'.$fphoto;
										}else{
											$feature_img=$url.'/no-image.png';
										}
									}else{
										$feature_img=$url.'/no-image.png';
									} 
								$property_type=$property->property_type;
									if($property_type=="Sale"){
										$str="sale/property-details";
										$urlDetail=url('sale/property-details')."/".$property->slug;
									}else{
										$str="rent/property-details";
										$urlDetail=url('rent/property-details')."/".$property->slug;
									}                   
						@endphp
						<div class="col-lg-12">
							<div class="feat_property list">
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
											@php 
                                            $parameter= Crypt::encrypt($property->user_id);
                                            @endphp
											<li class="list-inline-item">Listed By:</li>
											<li class="list-inline-item"><a href="{{route('public_profile',[$parameter])}}">{{ucfirst($property->name)}}</a></li>
                                            <li class="list-inline-item"><a href="{{route('public_profile',[$parameter])}}"><button class="btn btn-sm btn-success">See {{$builder_type}} Details</button></a></li>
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
					{!! $property_data->links() !!}
                        @php 
                        }

                        @endphp
			</div>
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
										<p class="citysearchfront"></p>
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
		</div>
	</div>
</section>
@include('front.layout.footer')