@include('front.layout.header')
@include('front.layout.navbar')
<style>
	.media-body{
		text-align: center;
	}
	.sl_creator{
		text-align: center;
	}
</style>
<!-- Listing Single Property -->
	<section class="listing-title-area">
		<div class="container">
			@include('front.layout.mobileSearch')
			@php
						$path= base_path();     
					   $public_url=Helper::cdn_path("/uploads/media");
						//$public_url=public_path()."/uploads/media";
						$url=url('/')."/uploads/media";
						
						if($projects->user_icon){
									$user_icon=Helper::fetch_photo($projects->user_icon);
									if(file_exists($public_url.'/'.$user_icon)){
										$userPhoto=$url.'/'.$user_icon;
									}else{
										$userPhoto=$url.'/no-image.png';
									}
								}else{
									$userPhoto=$url.'/no-image.png';
								}

								if($projects->banner){
									$banner=Helper::fetch_photo($projects->banner);
									if(file_exists($public_url.'/'.$banner)){
										$userBanner=$url.'/'.$banner;
									}else{
										$userBanner=$url.'/no-image.png';
									}
								}else{
									$userBanner=$url.'/no-image.png';
								}

			@endphp
			<div class="row">
				<div class="col-lg-12">
					<div class="breadcrumb_content style2 mb0-991">
						<ol class="breadcrumb">
						    <li class="breadcrumb-item"><a href="#">Home</a></li>
						    <li class="breadcrumb-item active text-thm" aria-current="page">{{ucfirst($type)}}</li>
						    
						</ol>
					</div>
				</div>
			
			</div>
			<div class="row mb30">
				<div class="col-lg-8 col-xl-8">
					<div class="single_property_title mt30-767">
						<h2>{{$projects->title}}</h2>
						<p>{{$projects->address}},{{$projects->state}}</p>
					</div>
				</div>
				<div class="col-lg-4 col-xl-4">
					<div class="single_property_social_share">
						<div class="price float-left fn-400">
							<h2>₹ {{$projects->min_price}} to {{$projects->max_price}}</h2>
						</div>
						
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-12 col-lg-12">
					<div class="row">
						<div class="col-lg-12">
							<div class="spls_style_two mb30-520">
								<a class="popup-img" href="{{$userBanner}}"><img class="img-fluid w100" src="{{$userBanner}}" alt="1.jpg" style="height:450px;"></a>
							</div>
						</div>
					</div>
				</div>
				
			</div>
		</div>
	</section>

	<!-- Agent Single Grid View -->
	<section class="our-agent-single bgc-f7 pb30-991">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-lg-8">
					<div class="row">
						<div class="col-lg-12">
							<div class="listing_single_description">
								<h4 class="mb30">Description</h4>
						    	<p class="gpara second_para white_goverlay mt10 mb10">Fully furnished. Elegantly appointed condominium unit situated on premier location. PS6. The wide entry hall leads to a large living room with dining area. This expansive 2 bedroom and 2 renovated marble bathroom apartment has great windows. Despite the interior views, the apartments Southern and Eastern exposures allow for lovely natural light to fill every room. The master suite is surrounded by handcrafted milkwork and features incredible walk-in closet and storage space.</p>
								<div class="collapse" id="collapseExample">
								  	<div class="card card-body">
								    	<p class="mt10 mb10">{!! $projects->content !!}</p>
								  	</div>
								</div>
								<p class="overlay_close">
									<a class="text-thm fz14" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
								   	 Show More <span class="flaticon-download-1 fz12"></span>
								  	</a>
								</p>
							</div>
						</div>
						<div class="col-lg-12">
							<div class="additional_details">
								<div class="row">
									<div class="col-lg-12">
										<h4 class="mb15">Project Information</h4>
									</div>
									<div class="col-md-6 col-lg-6 col-xl-6">
										<ul class="list-inline-item">

											<li><p>Property Size :</p></li>
										
										</ul>
										<ul class="list-inline-item">
											<li><p><span>{{$projects->project_size}} Sq Ft</span></p></li>
											
										</ul>
									</div>
									
								</div>
							</div>
						</div>	
					</div>
				</div>
				<div class="col-lg-4 col-xl-4">
					<div class="sidebar_listing_list">
						<div class="sidebar_advanced_search_widget">
							<div class="sl_creator">
								<h4 class="mb25"><strong>Listed By</strong></h4>
								<div class="media">
									<!-- <img class="mr-3" src="{{$userPhoto}}" alt="lc1.png" style="width:95px;height:95px;"> -->
									<div class="media-body">
								    	<h5 class="mt-0 mb0">{{$projects->name}}</h5>
								    	<p class="mb0">{{$projects->contact}}</p>
								    	<p class="mb0">{{$projects->email}}</p>
								    	<a class="text-thm" href="#">View My Listing</a>
								  	</div>
								</div>
							</div>
								<ul class="sasw_list mb0 text-center">
									
									<li class="search_area"><a href="#"><button class="btn btn-outline-primary btn-lg"><i class="fa fa-phone"></i> Call </button></a></li>
									<!-- <li class="search_area"><a href="#"><button class="btn btn-outline-danger btn-lg"><i class="fa fa-envelope-o"></i> Send an Email</button></a></li> -->
									<li class="search_area"><a href="#"><button class="btn btn-outline-success btn-lg"><i class="fa fa-whatsapp"></i> WhatsApp </button></a></li>
								</ul>
						</div>
					</div>
				</div>
			</div>
			
		</div>
	</section>
@include('front.layout.footer')
@php
	$settings=Helper::getMapKey();
@endphp
<script src="https://maps.googleapis.com/maps/api/js?sensor=false&key={{$settings->map_key}}&callback=initMap&v=weekly&v=3.exp&libraries=places" defer></script>
<script>
  function initMap() {
  var center = {lat: {{!empty($projects->map_lat)?$projects->map_lat:''}}, lng: {{!empty($projects->map_lng)?$projects->map_lng:''}}};
  var map = new google.maps.Map(document.getElementById('map'), {
    zoom: 15,
    center: center,
  });
    var locations = [
       ['<strong>{{$projects->title}}</strong><br>{{$projects->address}}', {{!empty($projects->map_lat)?$projects->map_lat:''}}]
    ];
  var infowindow =  new google.maps.InfoWindow({});
  var marker, count;
  for (count = 0; count < locations.length; count++) {
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[count][1], locations[count][2]),
        map: map,
        title: locations[count][0]
      });
    google.maps.event.addListener(marker, 'click', (function (marker, count) {
          return function () {
            infowindow.setContent(locations[count][0]);
            infowindow.open(map, marker);
          }
        })(marker, count));
    }
}
window.initMap = initMap;
</script>
