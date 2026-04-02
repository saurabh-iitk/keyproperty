<div class="row">
	<div class="col-lg-12">
		<div class="listing_sidebar dn db-991">
			<div class="sidebar_content_details style3">
				<div class="sidebar_listing_list style2 mobile_sytle_sidebar mb0">
					<div class="sidebar_advanced_search_widget">
					<form name="main_search" id="main_search_mb" class="main_search" method="GET" action="{{route('fetchData')}}">

						<h4 class="mb25">Search Property<a class="filter_closed_btn float-right" href="#"><small>Hide Filter</small> <span class="flaticon-close"></span></a></h4>
						<ul class="sasw_list style2 mb0">
							
							                <li>
											<div class="form-group">
												<select class="selectpicker w100 show-tick property_type_buy" name="property_type" id="property_type_buy_mb" data-live-search="true" required>
													<option value="" readonly selected >Choose Buy / Rent</option>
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

											<input type="text" class="form-control search_city_front" id="search_city_front_mb" name="search_city" value="{{ $name ?? '' }}" placeholder="Search Your Favorite City" onchange="update_map_by_filter_mb()" required="" style="font-size:14px;" data-url="{{route('getFrontCity')}}" autocomplete="Off">

										</div>
											<p class="citysearchfront"></p>
										</li>
									
										
										<li >
											<div class="search_option_two mb10 pt10">
												<div class="candidate_revew_select">
													<select class="selectpicker w100 show-tick with-ajax address" name="address" id="address_mb" data-live-search="true" onchange="update_map_by_filter_mb()">
														<option value="" readonly selected >Choose Locality</option>
													</select>
												</div>
											</div>
										</li>
									    
									    <li>
											<div class="search_option_two mb10">
												<div class="candidate_revew_select">
													<select class="selectpicker w100 show-tick main_category_id" name="main_category_id" id="main_category_id_mb" onchange="check_for_property_type_mb(this.value)">
														<option value="" readonly selected >Choose Property Type</option>
														<option value="RESIDENTIAL">Residential</option>
														<option value="COMMERCIAL">Commercial</option>
													</select>
												</div>
											</div>
										</li>
										
										
										
											<li>
											<div class="search_option_two mb10">
												<div class="candidate_revew_select">
													<select class="selectpicker w100 show-tick category_id" name="category_id" id="category_id_mb">
														<option value="" readonly selected >Choose Category</option>
														
													</select>
												</div>
											</div>
										</li>
										<li>
										<div class="input-group mb20" >
											<input type="text" class="form-control title" id="title_mb" name="title" placeholder="Search Keyword..." style="font-size:14px" autocomplette="Off">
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
											<div class="search_option_button">
											<button type="submit" class="btn btn-block btn-thm" onclick="return check_sale_rent_mb()">Search</button>
											</div>
										</li>
							             </ul>
                                    </form>
							</div>
						
						</div>
						
					</div>
				</div>
