@include('front.layout.header')
@include('front.layout.navbar')
<!-- Inner Page Breadcrumb -->
	<section class="inner_page_breadcrumb">
		<div class="container">
			<div class="row">
				<div class="col-xl-6">
					<div class="breadcrumb_content">
						<ol class="breadcrumb">
						    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
						    <li class="breadcrumb-item active" aria-current="page">{{$data->title}}</li>
						</ol>
						<h4 class="breadcrumb_title">{{$data->title}}</h4>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Our Terms & Conditions -->
	<section class="our-terms bgc-f7">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-xl-12">
					<div class="terms_condition_grid">
						<div class="grids mb30">
							<h3>{{$data->title}}</h3>
					    	<p class="mb20">{!! $data->description !!}</p>
						</div>
						
					</div>
				</div>
			</div>
		</div>
	</section>
@include('front.layout.footer')