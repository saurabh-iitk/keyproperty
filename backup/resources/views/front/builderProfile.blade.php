@include('front.layout.header')
@php
	$path= base_path();     
	$public_url=dirname($path)."/uploads/media";
	//$public_url=public_path()."/uploads/media";  
	$url=url('/')."/uploads/media";
	$uphoto=Helper::fetch_photo($user->contact_banner);
@endphp
<!-- Listing Grid View -->
<style type="text/css">
    .dropdown-menu{
        min-width: 0px !important;
    }
     .inner_page_breadcrumb:before{
		background-color: rgb(29, 41, 62);
		bottom: 0;
		content: "";
		left: 0;
		opacity: 0;
		position: absolute;
		right: 0;
		top: 0;
    }
	.inner_page_breadcrumb {
	    background-image: url("{{$url}}/{{$uphoto}}");
		background-size:cover ;
		background-repeat:no-repeat;
	    height: 400px;
	    position: relative;
	}
	    background-color: rgb(29, 41, 62);

   


</style>
<!-- Inner Page Breadcrumb -->
<header class="header-nav menu_style_home_one navbar-scrolltofixed stricky main-menu">
		<div class="container-fluid p0">
		    <!-- Ace Responsive Menu -->
			<nav id="builder-menu">
				<ul id="respMenu" class="ace-responsive-menu text-right" data-menu-style="horizontal">
					<li class="nav-item">
					<a class="nav-link" href="{{route('builderProfile',$user->slug)}}">Home</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="#information">About Us</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="#projects">Projects</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="#facts">Facts</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="#testimonial">Testimonials</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="#gallery">Gallery</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="#contact">Contact Us</a>
					</li>
				</ul>
			</nav>
		</div>
</header>
<section class="inner_page_breadcrumb"></section>
<!-- Our info -->
<div data-bs-spy="scroll" data-bs-target="#builder-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0">
	<section class="our-listing bgc-f7 pb30-991" id="information">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-lg-7">
	            		<div class="col-lg-12" id="nav-overview">
							<div class="additional_details">
								<div class="row">
									<div class="col-lg-12">
										<h1>{{strtoupper($user->name)}}</h1>
										<h2 class="text_red">{{$user->slogan}}</h2>
										<hr>
										<h4 class="mb15"><strong>About Us</strong></h4>
									</div>
									<div class="col-md-12 col-lg-12 col-xl-12" style="text-align: justify;">
										{!! $user->user_info !!}
									</div>
									<div class="col-md-12 col-lg-12 col-xl-12">
										{!! $user->site_desc !!}
										
									</div>
									
								</div>
							</div>
						</div>
				</div>
					<div class="col-md-4 col-lg-5">
	                    @php 				
							if($user->user_icon){
								$uphoto=Helper::fetch_photo($user->user_icon);
								if(file_exists($public_url.'/'.$uphoto)){
									$userPhoto=$url.'/'.$uphoto;
								}else{
									$userPhoto=$url.'/no-image.png';
								}
							}else{
								$userPhoto=$url.'/no-image.png';
							}
	                    @endphp
						<div class="sidebar_listing_list">
							<div class="sidebar_advanced_search_widget">
								<div class="sl_creator">
									<div class="media"  style="justify-content: space-around !important;">
										<img class="mr-3" src="{{$userPhoto}}" alt="lc1.png" style="max-width:200px;">
									</div>
								</div>
								<ul class="sasw_list mb0 text-center">
									
									<li class="list-inline-item"><a onclick="callModal();"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
									<li class="list-inline-item"><a onclick="callModal();"><button class="btn btn-outline-danger btn-sm"><i class="fa fa-envelope-o"></i> Send an Email</button></a></li>
								</ul>
							</div>
						</div>
				</div>	
			</div>
		</div>
	</section>
</div>
<!-- Our facts -->
@if(!empty($user->fact_title1))
<div data-bs-spy="scroll" data-bs-target="#builder-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0">
	<section id="facts" class="feature-property bgc-f7">
		<div class="container ovh">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center mb40">
						<h2>Facts</h2>
					</div>
				</div>
			</div>
			<div class="row">
			@php
			if(!empty($user->fact_title1)){

							$fact_photo1=Helper::fetch_photo($user->fact_photo1);
							if(file_exists($public_url.'/'.$fact_photo1)){
								$fp1=$url.'/'.$fact_photo1;
							}else{
								$fp1=$url.'/no-image.png';
							}
						
			@endphp
				<div class="col-lg-4">
					<div class="feature_property_slider">
						<div class="item">
							<div class="feat_property">
								<div class="thumb">
									<img class="img-whp " src="{{$fp1}}" alt="fp1.jpg" style="height: 229px;">
								</div>
								<div class="details">
									<div class="tc_content">
										<a href="#" class="text-center"><h4>{{$user->fact_title1}}</h4></a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			@php
			}
			@endphp
			@php
			if(!empty($user->fact_title2)){

							$fact_photo2=Helper::fetch_photo($user->fact_photo2);
							if(file_exists($public_url.'/'.$fact_photo2)){
								$fp2=$url.'/'.$fact_photo2;
							}else{
								$fp2=$url.'/no-image.png';
							}
						
			@endphp
				<div class="col-lg-4">
					<div class="feature_property_slider">
						<div class="item">
							<div class="feat_property">
								<div class="thumb">
									<img class="img-whp " src="{{$fp2}}" alt="fp1.jpg" style="height: 229px;">
								</div>
								<div class="details">
									<div class="tc_content">
										<a href="#" class="text-center"><h4>{{$user->fact_title2}}</h4></a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			@php
			}
			@endphp
			@php
			if(!empty($user->fact_title3)){

							$fact_photo3=Helper::fetch_photo($user->fact_photo3);
							if(file_exists($public_url.'/'.$fact_photo3)){
								$fp3=$url.'/'.$fact_photo3;
							}else{
								$fp3=$url.'/no-image.png';
							}
						
			@endphp
				<div class="col-lg-4">
					<div class="feature_property_slider">
						<div class="item">
							<div class="feat_property">
								<div class="thumb">
									<img class="img-whp " src="{{$fp3}}" alt="fp1.jpg" style="height: 229px;">
								</div>
								<div class="details">
									<div class="tc_content">
										<a href="#" class="text-center"><h4>{{$user->fact_title3}}</h4></a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			@php
			}
			@endphp
			</div>
		</div>
	</section>
</div>
@endif
<!-- Our Projects -->
	<div data-bs-spy="scroll" data-bs-target="#builder-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0">
		@php
		if(count($property_data)> 0){
		@endphp
		<section id="projects" class="feature-property bgc-f7">
			<div class="container ovh">
				<div class="row">
					<div class="col-lg-6 offset-lg-3">
						<div class="main-title text-center mb40">
							<h2>{{ucfirst($user_type)}} Properties</h2>
						</div>
					</div>
				</div>
				<div class="row">
				@php 
								
								$url=url('/')."/uploads/media";
								foreach($property_data as $property){
								$bhk=json_decode($property->bhk_id);
								$cat=json_decode($property->category_id);
								$price=$property->def_price;
								$priceShort=Helper::getPriceShort($price);
								//$type=Helper::fetchCategoryData($cat);

								$user_icon=$property->user_icon;
								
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
					<div class="col-lg-4">
						<div class="feature_property_slider">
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
												<li class="list-inline-item"><a href="#"><button class="btn btn-outline-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
												<li class="list-inline-item"><a href="#"><button class="btn btn-outline-danger btn-sm"><i class="fa fa-envelope-o"></i> Email</button></a></li>
												<li class="list-inline-item"><a href="#"><button class="btn btn-outline-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>
												<li class="list-inline-item"><a href="{{$urlDetail}}"><button class="btn btn-outline-info btn-sm"><i class="fa fa-edit"></i> Details</button></a></li>
											</ul>	
										</div>
									</div>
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
		</section>
		@php } @endphp
	</div>
<!-- Our Testimonials -->
@if(!empty($user->test_name1))
	<div data-bs-spy="scroll" data-bs-target="#builder-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0">
		<section class="our-testimonials bgc-f7" id="testimonial">
			<div class="container ovh">
				<div class="row">
					<div class="col-lg-6 offset-lg-3">
						<div class="main-title text-center">
							<h2>Testimonials</h2>
						</div>
					</div>
				</div>
				<div class="row">
					@php
			 			if($user->testPhoto1){
							$testphoto1=Helper::fetch_photo($user->testPhoto1);
							if(file_exists($public_url.'/'.$testphoto1)){
								$tp1=$url.'/'.$testphoto1;
							}else{
								$tp1=$url.'/no-image.png';
							}
						}else{
							$tp1=$url.'/no-image.png';
						}
					@endphp  
					<div class="col-lg-4">
						<div class="testimonial_slider_home9">
							<div class="item">
								<div class="testimonial_post">
									<div class="details">
										<div class="icon text-thm"><span class="fa fa-quote-left"></span></div>
										<p>{{$user->test_desc1}}</p>
									</div>
									<div class="thumb">
										<img src="{{$tp1}}" alt="#">
										<h4 class="title">{{$user->test_name1}}</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
					@php
			 			if($user->testPhoto2){
							$testphoto2=Helper::fetch_photo($user->testPhoto2);
							if(file_exists($public_url.'/'.$testphoto2)){
								$tp2=$url.'/'.$testphoto2;
							}else{
								$tp2=$url.'/no-image.png';
							}
						}else{
							$tp2=$url.'/no-image.png';
						} 
					@endphp 
					<div class="col-lg-4">
						<div class="testimonial_slider_home9">
							<div class="item">
								<div class="testimonial_post">
									<div class="details">
										<div class="icon text-thm"><span class="fa fa-quote-left"></span></div>
										<p>{{$user->test_desc2}}</p>
									</div>
									<div class="thumb">
										<img src="{{$tp2}}" alt="#">
										<h4 class="title">{{$user->test_name2}}</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
					@php
			 			if($user->testPhoto3){
							$testphoto3=Helper::fetch_photo($user->testPhoto3);
							if(file_exists($public_url.'/'.$testphoto3)){
								$tp3=$url.'/'.$testphoto3;
							}else{
								$tp3=$url.'/no-image.png';
							}
						}else{
							$tp3=$url.'/no-image.png';
						}
					@endphp  
					<div class="col-lg-4">
						<div class="testimonial_slider_home9">
							<div class="item">
								<div class="testimonial_post">
									<div class="details">
										<div class="icon text-thm"><span class="fa fa-quote-left"></span></div>
										<p>{{$user->test_desc3}}</p>
									</div>
									<div class="thumb">
										<img src="{{$tp3}}" alt="#">
										<h4 class="title">{{$user->test_name3}}</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
@endif
<!-- Our Gallery -->
@if(!empty($gal=json_decode($user->gallery)))
<div data-bs-spy="scroll" data-bs-target="#builder-menu" data-bs-offset="0" class="scrollspy-example" tabindex="0">
	<section id="gallery" class="feature-property bgc-f7">
		<div class="container ovh">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center mb40">
						<h2>Gallery</h2>
					</div>
				</div>
			</div>
			<div class="row">
				@php
	                   foreach($gal as $g){
							
							$img=Helper::fetch_photo($g);
							if(file_exists($public_url.'/'.$img)){
								$gallery=$url.'/'.$img;
							}else{
								$gallery=$url.'/no-image.png';
							}
				@endphp
				<div class="col-lg-4">
					<div class="feature_property_slider">
						<div class="item">
							<div class="feat_property">
								<div class="thumb">
									<img class="img-whp " src="{{$gallery}}" alt="fp1.jpg" style="height: 229px;">
								</div>

							</div>
						</div>
					</div>
				</div>
			@php } @endphp
			</div>
		</div>
	</section>
</div>
@endif
<section class="footer_one" id="contact">
		<div class="container">
			<div class="row">
				<div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 pr0 pl0">
					<div class="footer_about_widget">
						<h4>Communicate with Us</h4>
						<ul class="list-unstyled">
							<li><a href="#"><i class="fa fa-envelope-o"></i> {{$user->email}}</a></a></li>
							<li><a href="#"><i class="fa fa-whatsapp"></i> {{$user->whatsapp}}</a></li>
							<li><a href="#"><i class="fa fa-phone"></i> {{$user->contact}}</a></a></li>
						</ul>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-6 col-xl-6">
					<div class="footer_social_widget">
						<h4>Follow us</h4>
						<ul class="mb30">
							<li class="list-inline-item"><a href="{{$user->facebook}}" target="_blank"><i class="fa fa-facebook"></i></a></li>
							<li class="list-inline-item"><a href="{{$user->twitter}}" target="_blank"><i class="fa fa-twitter"></i></a></li>
							<li class="list-inline-item"><a href="{{$user->instagram}}" target="_blank"><i class="fa fa-instagram"></i></a></li>
						</ul>
				
					</div>
				</div>
			</div>
		</div>
</section>
<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
<script src="//code.jquery.com/jquery-1.11.0.min.js"></script>
<script>
	function callModal(){
		$('#myModal').modal('show');
	}
</script>