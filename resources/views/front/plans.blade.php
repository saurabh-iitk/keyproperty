@include('front.layout.header')
@include('front.layout.navbar')
<section class="inner_page_breadcrumb">
		<div class="container">
			<div class="row">
				<div class="col-xl-6">
					<div class="breadcrumb_content">
						<ol class="breadcrumb">
						    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
						    <li class="breadcrumb-item active" aria-current="page">{{$title}}</li>
						</ol>
						<h1 class="breadcrumb_title">{{$title}}</h1>
					</div>
				</div>
			</div>
		</div>
</section>
<!-- Inner Page Breadcrumb -->

<section class="our-service pb-pd-20">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 offset-lg-3">
					<div class="main-title text-center">
						<h2>Choose Your Perfect Plan From Us</h2>
						<p>We provide full service at every step</p>
					</div>
				</div>
			</div>
			<div class="row">
				@php
				 if(!empty($plans)){
				 	foreach($plans as $plan){
					$parameter= Crypt::encrypt($plan->id);
				@endphp
				<div class="col-sm-6 col-md-6 col-lg-3">
					<div class="pricing_table pt0">
						<div class="pricing_header pb0">
							<div class="price">₹ {{$plan->amount}}</div>
							<h4>{{$plan->name}}</h4>
							<p>{!!$plan->short_description!!}</p>
						</div>
						<div class="pricing_content ">
							<ul class="mb0 pt0">
								<li><i class="fa fa-check"></i> {{$plan->posting_count}} Property Listings</li>
								<li><i class="fa fa-check"></i> {{$plan->user_count}} User Listings</li>
								<li>@if($plan->profile_page_allowed)
									<i class="fa fa-check"></i>
									@else
									<i class="fa fa-close"></i>
									@endif
									Profile Page
								</li>

								<li>@if($plan->profile_page_allowed)
									<i class="fa fa-check"></i>
									@else
									<i class="fa fa-close"></i>
									@endif
									Email Support
								</li>

								<li>@if($plan->profile_page_allowed)
									<i class="fa fa-check"></i>
									@else
									<i class="fa fa-close"></i>
									@endif
									Phone Support
								</li>

								<li>@if($plan->profile_page_allowed)
									<i class="fa fa-check"></i>
									@else
									<i class="fa fa-close"></i>
									@endif
									Leads
								</li>

							</ul>
						</div>
						<div class="pricing_footer">
							<a class="btn pricing_btn btn-block" href="{{route('razorpay',['id'=>$parameter])}}">Select Package</a>
						</div>
					</div>
				</div>
				@php 
					} 
						}
				@endphp
				
			</div>
		</div>
</section>
@include('front.layout.footer')