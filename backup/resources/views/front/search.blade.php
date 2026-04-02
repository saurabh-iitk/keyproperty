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
					    <li class="breadcrumb-item active text-thm" aria-current="page">{{ucfirst($property_type)}}</li>
					    <li class="breadcrumb-item active text-thm" aria-current="page">{{$name}}</li>
					</ol>
					<h3 class="breadcrumb_title">Search Properties for {{ucfirst($property_type)}} in {{$name}}</h>
					<p><i class="fa fa-hand-o-right"></i> Showing {{count($property_data)}} Properties for Current Page</p>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="listing_list_style mb20-xsd tal-991">
					<p class="text_green">Last Updated: {{date("l jS \of F Y h:i:s A")}}</p>
				</div>
				<div class="dn db-991 mt30 mb0">
					<div id="main2">
						<span id="open2" class="flaticon-filter-results-button filter_open_btn style2"> Show Filter</span>
					</div>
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
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                <div class="left_area tac-xsd">
                                    <p><i class="fa fa-hand-o-right"></i> {{$totalRecords}} Total Properties <span class="text_blue">Search Result for Category {{$category_name}}</span></p>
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
                                $price=$property->def_price;
                                $priceShort=Helper::getPriceShort($price);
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

                                    <img class="img-whp" src="{{$feature_img}}" alt="fp1.jpg">
                                    <div class="thmb_cntnt">
                                        <ul class="icon mb0">
                                            <li class="list-inline-item"><a href="#"><span class="flaticon-transfer-1"></span></a></li>
                                            <li class="list-inline-item"><a href="#"><span class="flaticon-heart"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="details">
                                    <a href="{{$urlDetail}}">
                                    <div class="tc_content">
                                        <div class="dtls_headr">
                                            @if($property->assurity)
                                            <ul class="tag">
                                                <li class="list-inline-item"><a href="#"><strong>{{($property->assurity==1)?'Keyproperty Assured':'NA'}}</strong></a></li>
                                            </ul>
                                            @endif
                                            <a class="fp_price" href="#"><small class="price-text">₹ {{$priceShort}}</small></a>
                                        </div>
                                        <p class="text-thm"></p>
                                        <h4>{{$property->title}}</h4>
                                        <p class="text_green">{{Helper::fetchCategoryData($property->category_id)}}</p>
                                        <p><span class="flaticon-placeholder"></span> {{$property->address}}</p>
                                        <ul class="prop_details mb0">
                                            @if(!empty($property->no_bed))<li class="list-inline-item"><a href="#">Beds: <strong>{{$property->no_bed}}</strong></a></li>@endif
                                            @if(!empty($property->no_bed))<li class="list-inline-item"><a href="#">Baths: <strong>{{$property->no_bathroom}}</strong></a></li>@endif
                                            @if(!empty($property->no_bed))<li class="list-inline-item"><a href="#">Area of Land (Sqft.): <strong>{{$property->square}}</strong></a></li>@endif
                                            @if(!empty($property->no_bed))<li class="list-inline-item"><a href="#">Carpet Area (Sqft.): <strong>{{$property->area}}</strong></a></li>@endif
                                            <li class="list-inline-item"><a href="#">Possession Status: <strong>{{($property->possession == 1)?'New':'Ongoing'}}</strong></a></li><br>
                                            <li><a href="#"><strong>Promoter Name:</strong>{{$property->promoter_name}}</a></li>
                                            <!-- <li><a href="#"><strong>Promoter Email:</strong> {{$property->promoter_email}}</a></li>
                                            <li><a href="#"><strong>Promoter Mobile:</strong> {{$property->promoter_mobile}}</a></li> -->
                                            <li><i class="fa fa-download bg-red"></i> <a href="{{$property->brochure_link}}" target="_blank"><strong>Download Brochure</strong></a></li>
                                        </ul>
                                    </div>
                                    </a>
                                    <div class="fp_footer">
                                        <ul class="fp_meta float-left mb0">
                                        <li class="list-inline-item"><a href="#">Listed By:</a></li>
                                        <li class="list-inline-item"><a href="#">{{$property->name}}</a></li>
                                        
                                        <li class="list-inline-item"><a href="#">PID:</a></li>
                                        <li class="list-inline-item"><a href="#">{{$property->id}}</a></li>
                                        </ul>
                                        
                                        
                                        <div class="fp_pdate float-right"><img src="{{$userPhoto}}" alt="Profile Pics" style="width:60px;height:60px;"></div>
                                    </div>
                                    <div class="fp_footer">
                                        <ul class="fp_meta float-left mb0">
                                            
                                            <li class="list-inline-item"><a href="#"><button class="btn btn-primary btn-sm"><i class="fa fa-phone"></i> Call Agent</button></a></li>
                                            <li class="list-inline-item"><a href="#"><button class="btn btn-danger btn-sm"><i class="fa fa-envelope-o"></i> Email</button></a></li>
                                            <li class="list-inline-item"><a href="#"><button class="btn btn-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
                                            <li class="list-inline-item"><a href="{{$urlDetail}}"><button class="btn btn-outline-info btn-sm"><i class="fa fa-edit"></i> Details</button></a></li>
                                        </ul>	
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php
                        }
                        @endphp
                                {!! $property_data->links() !!}
					</div>
           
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
                        <div class="terms_condition_widget">
                            <h4 class="title">Properties by Categories</h4>
                            <div class="widget_list">
                                <ul class="list_details">
                                    @php
                                    foreach($category_data as $catval){
                                    $catCount=Helper::getCountCatePropertyonCity($catval->id,$city_data->district_id);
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
                            <h4 class="title">All Running Projects</h4>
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