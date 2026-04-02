<style>
	hr{
		width: 95%;
	    background-color: #ededed;
	}
</style>
<body>
<div class="wrapper">
	<div class="preloader"></div>
	<!-- Main Header Nav -->
	<header class="header-nav menu_style_home_one navbar-scrolltofixed stricky main-menu">
		<div class="container-fluid p0">
		    <!-- Ace Responsive Menu -->
		    <nav>
		        <!-- Menu Toggle btn-->
		        <div class="menu-toggle">
		            <img class="nav_logo_img img-fluid" src="{{url('/')}}/html/images/header-logo.png" alt="header-logo.png">
		            <button type="button" id="menu-btn">
		                <span class="icon-bar"></span>
		                <span class="icon-bar"></span>
		                <span class="icon-bar"></span>
		            </button>
		        </div>
		        <a href="{{url('/')}}" class="navbar_brand float-left dn-smd">
		            <img class="logo1 img-fluid" src="{{url('/')}}/html/images/header-logo.png" alt="header-logo.png">
		            <img class="logo2 img-fluid" src="{{url('/')}}/html/images/header-logo2.png" alt="header-logo2.png">
		            <span>Keyproperty.in</span>
		        </a>
		        @php
		        $city_data_allow=Helper::getAllowedCity();
		        $city_data_not=Helper::getNotAllowedCity();
		        $city_data=Helper::getLocation();
		        $city=Session::get('location_data');
		        @endphp
		        <ul id="respMenu" class="ace-responsive-menu text-right" data-menu-style="horizontal">
		        	<li>
		        		 <a href="#"><span class="title">{{$city->districts}}</span></a>
		        		 <ul id="nav">
		        		 	<div class="input-group"  style="width:98%;">
		        		 		<div class="input-group-prepend">
                                  <div class="input-group-text"><i class="flaticon-maps-and-flags"></i></div>
                                </div>
                                <input type="text" class="form-control" id="search_city" name="search_city" data-url="{{route('getCity')}}" placeholder="Search Your Favorite City" style="font-size:14px;">
                                
                            </div>
                            <p id="citysearch"></p>
		        		 	<hr>
		        		 	<h4>Top Cities</h4>
		        		 	<hr>
							@php
								foreach($city_data_allow as $allow){
							@endphp
							<li class="list-inline-item">
								<a href="{{url('/')}}/{{$allow->slug}}-real-estate"><div class="city_brd">
								<img src="{{url('/')}}/uploads/icon/{{(!empty($allow->icon)?$city->icon:'no-image.png')}}" style="width: 55%;"/>
									<br>
								{{$allow->districts}}
								</div></a>
							</li>
							@php
								}
							@endphp
							<hr>
							<h4>Other Cities</h4>
							@php
								foreach($city_data_not as $allownot){
							@endphp
							<li class="other_li">
								<a href="{{url('/')}}/{{$allownot->slug}}-real-estate">{{$allownot->districts}}</a>

							</li>
							@php
								}
							@endphp		                    
		                </ul>     		
		        	</li>
		            <li>
		                <a href="{{url('/sale')}}/{{$city->slug}}"><span class="title">Sale</span></a>
		                <!-- Level Two-->
		            </li>
		            <li>
		                <a href="{{url('/rent')}}/{{$city->slug}}"><span class="title">Rent</span></a>
		                <!-- Level Two-->
		            </li>
		            <li>
		                <a href="{{url('/project')}}/{{$city->slug}}"><span class="title">Project</span></a>
		            </li>
		            <li>
		                <a href="{{url('/builder/List/')}}"><span class="title">Builder</span></a> 
		            </li>
		            {{-- <li>
		                <a href="#"><span class="title">Agents</span></a>
		            </li>
		            <li>
		                <a href="#"><span class="title">Home Loan</span></a>	              
		            </li> --}}
		            <li>
		                <a href="#"><span class="title">Contractor</span></a>		              
		            </li>
		            <li>
		                <a href="#"><span class="title">Interior</span></a>		              
		            </li>
		            <li>
		                <a href="#"><span class="title">Legal</span></a>              
		            </li>
		            <li>
		                <a href="{{url('/find-near-by')}}"><span class="title">FindNearBy</span></a>              
		            </li>
	                <li class="list-inline-item list_s"><a href="{{route('login')}}" class="btn flaticon-user"> <span class="dn-lg">Sign In</span></a></li>
		        </ul>
		    </nav>
		</div>
	</header>
	<!-- Modal -->
	<div class="sign_up_modal modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
		    <div class="modal-content">
		      	<div class="modal-header">
		        	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
		      	</div>
		      	<div class="modal-body container pb20">
		      		<div class="row">
		      			<div class="col-lg-12">
				    		<ul class="sign_up_tab nav nav-tabs" id="myTab" role="tablist">
							  	<li class="nav-item active">
							    	<a class="nav-link" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Keyproperty.in</a>
							  	</li>
							  	
							</ul>
		      			</div>
		      		</div>
		      		<form action="{{route('login')}}" method="POST">
         			{{ csrf_field() }}
						<div class="tab-content container" id="myTabContent">
						  	<div class="row mt25 tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
						  		<div class="col-lg-6 col-xl-6">
						  			<div class="login_thumb">
						  				<img class="img-fluid w100" src="{{url('/')}}/html/images/resource/login.jpg" alt="login.jpg">
						  			</div>
						  		</div>
						  		<div class="col-lg-6 col-xl-6">
									<div class="login_form">
										
											<div class="heading">
												<h4>Login</h4>
											</div>
											<hr>
											<div class="input-group mb-2 mr-sm-2">
											    <input type="email" class="form-control" id="email" name="email" placeholder="Email ID" required>
											    <div class="input-group-prepend">
											    	<div class="input-group-text"><i class="flaticon-user"></i></div>
											    </div>
											</div>
											<div class="input-group form-group">
										    	<input type="password" class="form-control" id="password" name="password" placeholder="Password" required autocomplete="off">
											    <div class="input-group-prepend">
											    	<div class="input-group-text"><i class="flaticon-password"></i></div>
											    </div>
											</div>
											<div class="form-group custom-control custom-checkbox">
												<input type="checkbox" class="custom-control-input" id="exampleCheck1">
												<label class="custom-control-label" for="exampleCheck1">Remember me</label>
												<a class="btn-fpswd float-right" href="#">Lost your password?</a>
											</div>
											<button type="submit" class="btn btn-log btn-block btn-thm">Log In</button>
										
									</div>
						  		</div>
						  	</div>
						</div>
					</form>
		      	</div>
		    </div>
		</div>
	</div>
	<!-- Main Header Nav For Mobile -->
	<div id="page" class="stylehome1 h0">
		<div class="mobile-menu">
			<div class="header stylehome1">
				<div class="main_logo_home2 text-center">
					
		            <img class="nav_logo_img img-fluid mt20" src="{{url('/')}}/html/images/header-logo2.png" alt="header-logo2.png">
		            	<span class="mt20">Keyproperty.in</span>
				</div>
				
				<ul class="menu_bar_home2">
	                <li class="list-inline-item list_s"><a href="{{route('login')}}"><span class="flaticon-user"></span></a></li>
					<li class="list-inline-item"><a href="#menu"><span></span></a></li>
				</ul>
			</div>
		</div><!-- /.mobile-menu -->
		<nav id="menu" class="stylehome1">
			<ul>
		            <li>
		        		 <a href="#"><span class="title">{{$city_data}}</span></a>
		        		 <ul>
		        		 	<div class="input-group"  style="width:98%;">
		        		 		<div class="input-group-prepend">
                                  <div class="input-group-text"><i class="flaticon-maps-and-flags"></i></div>
                                </div>
                                <input type="text" class="form-control" id="mbsearch_city" name="search_city" placeholder="Search Your Favorite City" required="" style="font-size:14px;" data-url="{{route('mbgetCity')}}">
                                
                            </div>
                             <p id="mbcitysearch"></p>
		        		 	<h4>Top Cities</h4>
		        		 	<hr>
							@php
								foreach($city_data_allow as $allow){
							@endphp
							<li><a href="{{url('/')}}/{{$allow->slug}}-real-estate"><span class="city_brd text-center"><img src="{{url('/')}}/uploads/icon/{{(!empty($allow->icon)?$city->icon:'no-image.png')}}" style="width:20%;" />
									<br>{{$allow->districts}}</span></a></li>
							@php
								}
							@endphp
							<hr>
							<h4>Other Cities</h4>
							@php
								foreach($city_data_not as $allownot){
									
							@endphp
							<li>
								<a href="{{url('/')}}/{{$allownot->slug}}-real-estate">{{$allownot->districts}}</a>

							</li>
							@php
								}
							@endphp		                    
		                </ul>     		
		        	</li>
		            <li>
		            	
		                <a href="{{url('/buy')}}/{{$city_data}}"><span class="title">Buy</span></a>
		                <!-- Level Two-->
		            </li>
		            <li>
		                <a href="#"><span class="title">Rent</span></a>
		                <!-- Level Two-->
		            </li>
		            <li>
		                <a href="#"><span class="title">Project</span></a>
		            </li>
		            <li>
		                <a href="#"><span class="title">Builder</span></a> 
		            </li>
		            {{-- <li>
		                <a href="#"><span class="title">Agents</span></a>
		            </li>
		            <li>
		                <a href="#"><span class="title">Home Loan</span></a>	              
		            </li> --}}
		            <li>
		                <a href="#"><span class="title">Contractor</span></a>		              
		            </li>
		            <li>
		                <a href="#"><span class="title">Interior</span></a>		              
		            </li>
		            <li>
		                <a href="#"><span class="title">Legal</span></a>              
		            </li>
					<li>
		                <a href="{{url('/find-near-by')}}"><span class="title">FindNearBy</span></a>              
		            </li>
			</ul>
		</nav>			
	</div>

