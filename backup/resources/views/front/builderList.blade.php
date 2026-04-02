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
					    <li class="breadcrumb-item active text-thm" aria-current="page">Active Builder List</li>
					</ol>
					<h2 class="breadcrumb_title">Active Builder List</h2>
					<p class="text_green">Showing {{$totalRecord}} Builder List</p>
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
                if(!empty($userData)){
                @endphp
				<div class="row">
					<div class="grid_list_search_result">
						<div class="col-sm-12 col-md-4 col-lg-4 col-xl-5">
							<div class="left_area tac-xsd">
								 <p><i class="fa fa-hand-o-right"></i> {{$totalRecord}} Total Builders <span class="text_blue">Search Result</span></p>
							</div>
						</div>
					</div>
				</div>
					<div class="row">
						@php 
						$path= base_path();     
						$public_url=Helper::cdn_path("/uploads/media");
						//$public_url=public_path()."/uploads/media";
						$url=url('/')."/uploads/media";
						
							foreach($userData as $user){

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
                            $string=$user->user_info; 
                      
						@endphp
						<div class="col-lg-12">
							<div class="feat_property list">
							<div class="thumb"  style="background: #efefef;border: 1px solid #ccc;padding: 23px;margin: 0 auto;text-align: center;align-items: center;">
									
									<img class="img-whp " src="{{$userPhoto}}" alt="Builder" style="height: 229px;">
									
								</div>
								<div class="details">
									<div class="tc_content">
										<a href="{{route('builderProfile',$user->slug)}}"><h4>{{$user->name}}</h4></a>
										<p class="text_red"><strong>Member Since : {{date('d-m-Y',strtotime($user->created_at))}}</strong></p>
										<p>@php echo wordwrap(substr($string, 0, 200)); @endphp</p>
									</div>
									
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											<li class="list-inline-item"><a href="{{$user->facebook}}"><i class="fa fa-facebook"></i></a></li>
                                            <li class="list-inline-item"><a href="{{$user->twitter}}"><i class="fa fa-twitter"></i></a></li>
											<li class="list-inline-item"><a href="{{$user->instagram}}"><i class="fa fa-instagram"></i></a></li>
										</ul>
									</div>
									<div class="fp_footer">
										<ul class="fp_meta float-left mb0">
											<li class="list-inline-item"><a href="#"><button class="btn btn-primary btn-sm"><i class="fa fa-phone"></i> Call</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-danger btn-sm"><i class="fa fa-envelope-o"></i> Email</button></a></li>
											<li class="list-inline-item"><a href="#"><button class="btn btn-success btn-sm"><i class="fa fa-whatsapp"></i> WhatsApp</button></a></li>

										</ul>	
									</div>
								</div>
							</div>
						</div>
						@php
						} // end for loop
						@endphp
					</div>
                            {!! $userData->links() !!}
                        @php 
                        } // end if statement

                        @endphp
			</div>
				
		</div>
	</div>
</section>
@include('front.layout.footer')