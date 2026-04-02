<!-- Our Footer -->

<style>
	.fa.fa-twitter{
	font-family:sans-serif;
	}
	.fa.fa-twitter::before{
		content:"𝕏";
		font-size:1.0em;
	}
	.list-unstyled{
		color:#8090a3;
	}
	
	.sidebar_content_details 
	{
		width: 75%; 
	}
</style>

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
							<li><a href="{{url('sitemap.xml')}}">Sitemap</a></li>
						</ul>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
					<div class="footer_contact_widget">
						<h4>Contact Us</h4>
						<ul class="list-unstyled">
							<li><a href="mailto:info@keyproperty.in">info@keyproperty.in</a></li>
							<li>Key Property 107, </li>
							<li>Starlite Tower, Y.N. Road, Indore, 452001.</li>
							<!-- <li><a href="tel:9987650731">+91 9987650731</a></li> -->
				
						</ul>
					</div>
				</div>
				<div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
					<div class="footer_social_widget">
						<h4>Follow us</h4>
						<ul class="mb30">
							<li class="list-inline-item"><a href="https://www.facebook.com/profile.php?id=61556446945754 "><i class="fa fa-facebook"></i></a></li>
							<!-- <li class="list-inline-item"><a href="https://twitter.com/Keypropert48950">
							    <object data="{{url('/')}}/assets/x-twitter.svg" width="14" height="14"></object>
							</li> -->
							<li class="list-inline-item"><a href="https://twitter.com/Keypropert48950" target="_blank"><i class="fa fa-twitter"></i></a></li>
							<li class="list-inline-item"><a href="https://www.instagram.com/keyproperty520/" target="_blank"><i class="fa fa-instagram"></i></a></li>
							<li class="list-inline-item"><a href="https://in.pinterest.com/keyproperty520/" target="_blank"><i class="fa fa-pinterest"></i></a></li>
							<li class="list-inline-item"><a href="https://www.linkedin.com/in/keyproperty-india-98233b2b4/" target="_blank"><i class="fa fa-linkedin"></i></a></li>
							<li class="list-inline-item"><a href="#"><i class="fa fa-youtube-play" target="_blank"></i></a></li>

						</ul>
						<!-- <h4>Subscribe</h4>
						<form class="footer_mailchimp_form">
						 	<div class="form-row align-items-center">
							    <div class="col-auto">
							    	<input type="email" class="form-control mb-2" id="inlineFormInput" placeholder="Your email">
							    </div>
							    <div class="col-auto">
							    	<button type="submit" class="btn btn-primary mb-2"><i class="fa fa-angle-right"></i></button>
							    </div>
						  	</div>
						</form> -->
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
						<p>© 2024 Key Property. All Rights Reserved.</p>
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
<script>

	$(document).ready(function () {
		var url = window.location.href;
		var queryParams = new URLSearchParams(new URL(url).search);
		if (queryParams.has('ptype')) {
			var ptypeValue = queryParams.get('ptype');
			$('.property_type_buy').val(ptypeValue);
 			$('.property_type_buy').selectpicker( 'refresh' );
		} 
	});

	function setCity(val)
	{
		var page_location = '{{ $location = $location ?? "other" }}';
		if(page_location=='homepage')
		{
			var final_value;
			var property_type_buy_lp = $('select#property_type_buy_lp option:selected').val();
			var property_type_buy_mb = $('select#property_type_buy_mb option:selected').val();

			if(property_type_buy_lp!='')
			{
				 final_value = property_type_buy_lp
			}

			if(property_type_buy_mb!='')
			{
				 final_value = property_type_buy_mb
			}

			console.log(final_value);

			val = val.toLowerCase();
			var base  = '{{url('/')}}/';
			window.location = base+val+'-real-estate?ptype='+final_value;
		}

	    $('.search_city_front').val(val);
	    $('.citysearchfront').hide();
        $.ajax({
            type:'post',
            url: '{{route('getLocalityFromCity')}}',
            data: {key:val},
            cache:false,
            success: function (res) 
            {
                $("#address").find('option').remove();
				$("#address").append('<option  value="" readonly selected>Choose Locality</option>'); 
                $(res).each(function(index,value){
                      $("#address").append('<option  value="'+ value +'">'+value+'</option>'); 
                });
                $( '#address' ).selectpicker( 'refresh' );
            },
        });
    }

	$(document).ready(function () {

		if($('#search_city_front_lp').val()!='')
		{
			var val = $('#search_city_front_lp').val();
			$('.citysearchfront').hide();
			$.ajax({
				type:'post',
				url: '{{route('getLocalityFromCity')}}',
				data: {key:val},
				cache:false,
				success: function (res) 
				{
					$("#address_lp").find('option').remove();
					$("#address_lp").append('<option  value="" readonly selected>Choose Locality</option>'); 
					$(res).each(function(index,value){
						$("#address_lp").append('<option  value="'+ value +'">'+value+'</option>'); 
					});
					$( '#address_lp' ).selectpicker( 'refresh' );
				},
			});
		}

		if($('#search_city_front_mb').val()!='')
		{
			var val = $('#search_city_front_lp').val();
			$('.citysearchfront').hide();
			$.ajax({
				type:'post',
				url: '{{route('getLocalityFromCity')}}',
				data: {key:val},
				cache:false,
				success: function (res) 
				{
					$("#address_mb").find('option').remove();
					$("#address_mb").append('<option  value="" readonly selected>Choose Locality</option>'); 
					$(res).each(function(index,value){
						$("#address_mb").append('<option  value="'+ value +'">'+value+'</option>'); 
					});
					$( '#address_mb' ).selectpicker( 'refresh' );
				},
			});
		}
	});


	$(".filter_open_btn").on('click', function(){
		$(".sidebar_content_details.style3").addClass("sidebar_ml0");
	});

	$(".filter_closed_btn").on('click', function(){
		$(".sidebar_content_details.style3").removeClass("sidebar_ml0");
	});


</script>
</body>
</html>