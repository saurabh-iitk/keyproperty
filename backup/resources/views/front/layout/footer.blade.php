<!-- Our Footer -->
	<section class="footer_one">
		<div class="container">
			<div class="row">
				<div class="col-sm-6 col-md-6 col-lg-3 col-xl-3 pr0 pl0">
					<div class="footer_about_widget">
						<h4>About Site</h4>
						<p>We’re reimagining how you buy, sell and rent. It’s now easier to get into a place you love. So let’s do this, together.</p>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
					<div class="footer_qlink_widget">
						<h4>Quick Links</h4>
						<ul class="list-unstyled">
							@foreach($page as $p)
							<li><a href="{{route('page',$p->slug)}}">{{ucfirst($p->title)}}</a></li>
							@endforeach
							<li><a href="{{route('plans')}}">Our Plan</a></li>
						</ul>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
					<div class="footer_contact_widget">
						<h4>Contact Us</h4>
						<ul class="list-unstyled">
							<li><a href="#">info@keyproperty.in</a></li>
							<li><a href="#">Key Property</a></li>
							<li><a href="#">107 - Starlite Tower,</a></li>
							<li><a href="#">Y.N. Road,</a></li>
							<li><a href="#">Indore -452001</a></li>
							<li><a href="#">+91 9981469814</a></li>
						</ul>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
					<div class="footer_social_widget">
						<h4>Follow us</h4>
						<ul class="mb30">
							<li class="list-inline-item"><a href="#"><i class="fa fa-facebook"></i></a></li>
							<li class="list-inline-item"><a href="#"><i class="fa fa-twitter"></i></a></li>
							<li class="list-inline-item"><a href="#"><i class="fa fa-instagram"></i></a></li>
							<li class="list-inline-item"><a href="#"><i class="fa fa-pinterest"></i></a></li>
							<li class="list-inline-item"><a href="#"><i class="fa fa-dribbble"></i></a></li>
							<li class="list-inline-item"><a href="#"><i class="fa fa-google"></i></a></li>
						</ul>
						<h4>Subscribe</h4>
						<form class="footer_mailchimp_form">
						 	<div class="form-row align-items-center">
							    <div class="col-auto">
							    	<input type="email" class="form-control mb-2" id="inlineFormInput" placeholder="Your email">
							    </div>
							    <div class="col-auto">
							    	<button type="submit" class="btn btn-primary mb-2"><i class="fa fa-angle-right"></i></button>
							    </div>
						  	</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Our Footer Bottom Area -->
	<section class="footer_middle_area pt40 pb40">
		<div class="container">
			<div class="row">
				
				<div class="col-lg-12 col-xl-12">
					<div class="copyright-widget text-center">
						<p>© 2023 www.keyproperty.in All rights reserved.</p>
					</div>
				</div>
			</div>
		</div>
	</section>
<a class="scrollToHome" href="#"><i class="flaticon-arrows"></i></a>
</div>
@include('sweetalert::alert')
<!-- Wrapper End -->
@php
$path= base_path(); 
	$public_url=dirname($path)."/uploads/media";
	//$public_url=public_path()."/uploads/media";
	if(!empty($users->logo)){

	 	$logoimage=Helper::fetch_photo($users->logo);
		$logo=$public_url.'/'.$logoimage;

	}else{
		$logo=$public_url.'/no-image.png';
	}
@endphp
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "{{$users->name}}",
  "url": "{{url('/')}}",
  "logo": "{{$logo}}"
}
</script>

<script type="text/javascript" src="{{url('/')}}/html/js/popper.min.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/bootstrap.min.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/jquery.mmenu.all.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/ace-responsive-menu.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/isotop.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/snackbar.min.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/simplebar.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/parallax.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/scrollto.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/jquery-scrolltofixed-min.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/jquery.counterup.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/wow.min.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/slider.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/pricing-slider.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/js/timepicker.js"></script>
<!-- Custom script for all pages --> 
<script type="text/javascript" src="{{url('/')}}/html/js/script.js"></script>
<script type="text/javascript" src="{{url('/')}}/html/front.js"></script>
@php
$settings=Helper::getMapKey();
@endphp
<script>
	function setCity(val){
	$('#search_city_front').val(val);
	 $('#citysearchfront').hide();  
}
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{$settings->map_key}}&callback=initMap&v=weekly&v=3.exp&libraries=places" defer></script>
</body>
</html>