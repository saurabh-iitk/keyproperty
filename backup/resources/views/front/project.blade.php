@include('front.layout.header')
@include('front.layout.navbar')
<!-- Listing Grid View -->
<section class="our-listing bgc-f2 pb30-991">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="tab-content home1_adsrchfrm" id="pills-tabContent">
					<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
						<div class="home1-advnc-search">
							<ul class="h1ads_1st_list mb0">
								<li class="list-inline-item">
								    <div class="form-group">
								    	<input type="text" class="form-control" id="exampleInputName1" placeholder="Enter keyword...">
								    </div>
								</li>
								<li class="list-inline-item">
									<div class="search_option_two">
										<div class="candidate_revew_select">
											<select class="selectpicker w100 show-tick">
												<option>Property Type</option>
												<option>Apartment</option>
												<option>Bungalow</option>
												<option>Condo</option>
												<option>House</option>
												<option>Land</option>
												<option>Single Family</option>
											</select>
										</div>
									</div>
								</li>
								<li class="list-inline-item">
								    <div class="form-group">
								    	<input type="text" class="form-control" id="exampleInputEmail" placeholder="Location">
								    	<label for="exampleInputEmail"><span class="flaticon-maps-and-flags"></span></label>
								    </div>
								</li>
								<li class="list-inline-item">
									<div class="small_dropdown2">
									    <div id="prncgs" class="btn dd_btn">
									    	<span>Price</span>
									    	<label for="exampleInputEmail2"><span class="fa fa-angle-down"></span></label>
									    </div>
									  	<div class="dd_content2">
										    <div class="pricing_acontent">
												<!-- <input type="text" class="amount" placeholder="$52,239"> 
												<input type="text" class="amount2" placeholder="$985,14">
												<div class="slider-range"></div> -->
										    	<span id="slider-range-value1"></span>
												<span id="slider-range-value2"></span>
											    <div id="slider"></div>
										    </div>
									  	</div>
									</div>
								</li>
								<li class="custome_fields_520 list-inline-item">
									<div class="navbered">
									  	<div class="mega-dropdown">
										    <span id="show_advbtn" class="dropbtn">Advanced <i class="flaticon-more pl10 flr-520"></i></span>
										    <div class="dropdown-content">
										      	<div class="row p15">
										      		<div class="col-lg-12">
										      			<h4 class="text-thm3">Amenities</h4>
										      		</div>
											        <div class="col-xxs-6 col-sm col-lg col-xl">
										                <ul class="ui_kit_checkbox selectable-list">
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck1">
																	<label class="custom-control-label" for="customCheck1">Air Conditioning</label>
																</div>
										                	</li>
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck2">
																	<label class="custom-control-label" for="customCheck2">Lawn</label>
																</div>
										                	</li>
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck3">
																	<label class="custom-control-label" for="customCheck3">Swimming Pool</label>
																</div>
										                	</li>
										                </ul>
											        </div>
											        <div class="col-xxs-6 col-sm col-lg col-xl">
										                <ul class="ui_kit_checkbox selectable-list">
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck4">
																	<label class="custom-control-label" for="customCheck4">Barbeque</label>
																</div>
										                	</li>
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck5">
																	<label class="custom-control-label" for="customCheck5">Microwave</label>
																</div>
										                	</li>
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck6">
																	<label class="custom-control-label" for="customCheck6">TV Cable</label>
																</div>
										                	</li>
										                </ul>
											        </div>
											        <div class="col-xxs-6 col-sm col-lg col-xl">
										                <ul class="ui_kit_checkbox selectable-list">
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck7">
																	<label class="custom-control-label" for="customCheck7">Dryer</label>
																</div>
										                	</li>
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck8">
																	<label class="custom-control-label" for="customCheck8">Outdoor Shower</label>
																</div>
										                	</li>
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck9">
																	<label class="custom-control-label" for="customCheck9">Washer</label>
																</div>
										                	</li>
										                </ul>
											        </div>
											        <div class="col-xxs-6 col-sm col-lg col-xl">
										                <ul class="ui_kit_checkbox selectable-list">
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck10">
																	<label class="custom-control-label" for="customCheck10">Gym</label>
																</div>
										                	</li>
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck11">
																	<label class="custom-control-label" for="customCheck11">Refrigerator</label>
																</div>
										                	</li>
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck12">
																	<label class="custom-control-label" for="customCheck12">WiFi</label>
																</div>
										                	</li>
										                </ul>
											        </div>
											        <div class="col-xxs-6 col-sm col-lg col-xl">
										                <ul class="ui_kit_checkbox selectable-list">
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck13">
																	<label class="custom-control-label" for="customCheck13">Laundry</label>
																</div>
										                	</li>
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck14">
																	<label class="custom-control-label" for="customCheck14">Sauna</label>
																</div>
										                	</li>
										                	<li>
																<div class="custom-control custom-checkbox">
																	<input type="checkbox" class="custom-control-input" id="customCheck15">
																	<label class="custom-control-label" for="customCheck15">Window Coverings</label>
																</div>
										                	</li>
										                </ul>
											        </div>
										      	</div>
										      	<div class="row p15 pt0-xsd">
										      		<div class="col-lg-11 col-xl-10">
										      			<ul class="apeartment_area_list mb0">
										      				<li class="list-inline-item">
																<div class="candidate_revew_select">
																	<select class="selectpicker w100 show-tick">
																		<option>Bathrooms</option>
																		<option>1</option>
																		<option>2</option>
																		<option>3</option>
																		<option>4</option>
																		<option>5</option>
																		<option>6</option>
																		<option>7</option>
																		<option>8</option>
																	</select>
																</div>
										      				</li>
										      				<li class="list-inline-item">
																<div class="candidate_revew_select">
																	<select class="selectpicker w100 show-tick">
																		<option>Bedrooms</option>
																		<option>1</option>
																		<option>2</option>
																		<option>3</option>
																		<option>4</option>
																		<option>5</option>
																		<option>6</option>
																		<option>7</option>
																		<option>8</option>
																	</select>
																</div>
										      				</li>
										      				<li class="list-inline-item">
																<div class="candidate_revew_select">
																	<select class="selectpicker w100 show-tick">
																		<option>Year built</option>
																		<option>2013</option>
																		<option>2014</option>
																		<option>2015</option>
																		<option>2016</option>
																		<option>2017</option>
																		<option>2018</option>
																		<option>2019</option>
																		<option>2020</option>
																	</select>
																</div>
										      				</li>
										      				<li class="list-inline-item">
																<div class="candidate_revew_select">
																	<select class="selectpicker w100 show-tick">
																		<option>Built-up Area</option>
																		<option>Adana</option>
																		<option>Ankara</option>
																		<option>Antalya</option>
																		<option>Bursa</option>
																		<option>Bodrum</option>
																		<option>Gaziantep</option>
																		<option>İstanbul</option>
																		<option>İzmir</option>
																		<option>Konya</option>
																	</select>
																</div>
										      				</li>
										      			</ul>
										      		</div>
										      		<div class="col-lg-1 col-xl-2">
										      			<div class="mega_dropdown_content_closer">
											      			<h5 class="text-thm text-right mt15"><span id="hide_advbtn" class="curp">Hide</span></h5>
										      			</div>
										      		</div>
										      	</div>
										    </div>
										</div>
									</div>
								</li>
								<li class="list-inline-item">
									<div class="search_option_button">
									    <button type="submit" class="btn btn-thm">Search</button>
									</div>
								</li>
							</ul>
						</div>
					</div>				
				</div>
			</div>
		</div>
	</div>
</section>
<section class="our-listing bgc-f7 pb30-991">
	<div class="container">
		@include('front.layout.mobileSearch')
		<div class="row">
			<div class="col-lg-6">
				<div class="breadcrumb_content style2 mb0-991">
					<ol class="breadcrumb">
					    <li class="breadcrumb-item"><a href="#">Home</a></li>
					    <li class="breadcrumb-item active text-thm" aria-current="page"></li>
					    <li class="breadcrumb-item active text-thm" aria-current="page">{{$name}}</li>
					</ol>
					<h2 class="breadcrumb_title">Projects in {{$name}}</h2>
					<p>Showing {{$count}} Projects for {{$name}}</p>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="listing_list_style mb20-xsd tal-991">
					<p>Last Updated: {{date("l jS \of F Y h:i:s A")}}</p>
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
				<div class="row">
					<div class="grid_list_search_result">
						<div class="col-sm-12 col-md-4 col-lg-4 col-xl-5">
							<div class="left_area tac-xsd">
								<p>{{$count}} Search results</p>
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
                       
                    //    if($project->user_icon){
					// 				$user_icon=Helper::fetch_photo($project->user_icon);
					// 				if(file_exists($public_url.'/'.$user_icon)){
					// 					$userPhoto=$url.'/'.$user_icon;
					// 				}else{
					// 					$userPhoto=$url.'/no-image.png';
					// 				}
					// 			}else{
					// 				$userPhoto=$url.'/no-image.png';
					// 			}

					// 			if($project->banner){
					// 				$banner=Helper::fetch_photo($project->banner);
					// 				if(file_exists($public_url.'/'.$banner)){
					// 					$userBanner=$url.'/'.$banner;
					// 				}else{
					// 					$userBanner=$url.'/no-image.png';
					// 				}
					// 			}else{
					// 				$userBanner=$url.'/no-image.png';
					// 			}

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
							<div class="details">
									<a href="{{url('project/project-details')}}/{{$project->slug}}">
									<div class="tc_content">
										<p class="text-thm">Size: {{$project->project_size}} Sq.Ft.</p>
										<h4>{{$project->title}}</h4>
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
											
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-danger btn-sm"><i class="fa fa-envelope-o"></i> Email</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
											<li class="list-inline-item"><a href="{{url('project/project-details')}}/{{$project->slug}}"><button class="btn btn-outline-info btn-sm"><i class="fa fa-edit"></i> Details</button></a></li>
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
@include('front.layout.footer')