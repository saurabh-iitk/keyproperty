<style>
	hr{
		width: 95%;
	    background-color: #ededed;
	}
	@media (max-width: 430px) {
        .media_res {
            padding-top: 30px;
            
        }
	}

	li.add_listing {
		background-color: #ff5a5f !important;
		width: 200px !important
	}

	li.add_listing a {
		color: white !important;
	}
	
	.favnumber {
    position: absolute;
    display: flex;
    top: 28px;
    right: 30px;
    width: 21px;
    height: 20px;
    background: #fff;
    border-radius: 50%;
    color: red;
    justify-content: center;
    font-family: arial;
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
		        <ul id="respMenu" class="ace-responsive-menu text-right" data-menu-style="horizontal" style="margin-left:-50px">
		        	<li>
		        		 <a href="#"><span class="title">@isset($city->districts) {{$city->districts}} @endisset</span></a>
		        		 <ul id="nav">
		        		 	<div class="input-group "  style="width:98%;">
		        		 		<div class="input-group-prepend">
                                  <div class="input-group-text"><i class="flaticon-maps-and-flags"></i></div>
                                </div>
                                <input type="text" class="form-control" id="search_city" name="search_city" data-url="{{route('getCity')}}" placeholder="Search Your Favorite City" style="font-size:14px;">
                                
                            </div>
                            <p class="citysearch"></p>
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
		                <a href="{{url('/search')}}?property_type=Sale&search_city={{$city->districts}}"><span class="title">Buy</span></a>
		            </li>
		            <li>
		                <a href="{{url('/search')}}?property_type=Rent&search_city={{$city->districts}}"><span class="title">Rent</span></a>
		            </li>
		            <!-- <li>
		                <a href="{{url('/project')}}/{{$city->slug}}"><span class="title">Properties</span></a>
		            </li> -->
		            <li>
		                <a href="{{url('/builder/List/')}}"><span class="title">Builder</span></a> 
		            </li>
					<li>
		                <a href="{{url('/broker/List/')}}"><span class="title">Broker</span></a> 
		            </li>
		        
		            <li>
		                <a href="{{url('/find-near-by')}}"><span class="title">FindNearBy</span></a>              
		            </li>
					@if (Auth::check())
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								My Account
							</a>
							<div class="dropdown-menu" aria-labelledby="navbarDropdown">
								<a class="dropdown-item text-dark" href="{{ route('dashboard') }}">Dashboard</a>
								<a class="dropdown-item text-dark" href="{{ route('user.editProfile') }}">Profile</a>
								<a class="dropdown-item text-dark" href="{{ route('user.getpasswordPage') }}">Change Password</a>
								<a class="dropdown-item text-dark" href="{{ route('user.logout') }}">Logout</a>
							</div>
						</li>	

						
					
						<button class="list-inline-item add_listing bg-light" style="border-radius: 13px">
							<a href="account/portal/property/create">
								<span class="flaticon-plus text-dark"></span>
								<span class="dn-lg text-dark">Post Property</span>
							</a>
						</button>


						
						@else
						<li class="list-inline-item list_s">
							<a href="{{ route('login') }}" class="btn flaticon-user">
								<span class="dn-lg">Login / Register</span>
							</a>
						</li>

						<button class="list-inline-item add_listing bg-light" style="border-radius: 13px">
							<a href="{{ route('login') }}">
								<span class="flaticon-plus text-dark"></span>
								<span class="dn-lg text-dark">Post Property</span>
							</a>
						</button>
					@endif
	                
		        </ul>


				<div class="d-flex justify-content-end">
					<div style="margin-top: -50px; margin-right: 14px;">
						<div>
							<span id="wishlist_count" class="favnumber" style="background: red; color:white">
							@if (Auth::check())
							{{Helper::get_fav_count(Auth::user()->id)}}
							@else
							{{'0'}}
							@endif
						</span>
						</div>
						<a href="{{route('favourite_properties')}}">
							<i class="fa fa-heart-o" style="color: white; font-size: 20px;"></i>
						</a>
					</div>
				</div>
				 
		    </nav>

			

		</div>

	</header>
	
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
		        		 	<div class="input-group media_res"  style="width:98%;">
		        		 		<div class="input-group-prepend">
                                  <div class="input-group-text"><i class="flaticon-maps-and-flags"></i></div>
                                </div>
                                <input type="text" class="form-control" id="mbsearch_city" name="search_city" placeholder="Search Your Favorite City" required="" style="font-size:14px;" data-url="{{route('mbgetCity')}}">
                                
                            </div>
                             <p id="mbcitysearch"></p>
							 <br>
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
							<br>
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
		            	
					<a href="{{url('/search')}}?property_type=Sale&search_city={{$city->districts}}"><span class="title">Buy</span></a>
		                <!-- Level Two-->
		            </li>
		            <li>
					<a href="{{url('/search')}}?property_type=Rent&search_city={{$city->districts}}"><span class="title">Rent</span></a>
		                <!-- Level Two-->
		            </li>
		            <!-- <li>
		                <a href="{{url('/project')}}/{{$city->slug}}"><span class="title">Properties</span></a>
		            </li> -->
		            <li>
		                <a href="{{url('/builder/List/')}}"><span class="title">Builder</span></a> 
		            </li>
					<li>
		                <a href="{{url('/broker/List/')}}"><span class="title">Broker</span></a> 
		            </li>
		            
		                <a href="{{url('/find-near-by')}}"><span class="title">FindNearBy</span></a>              
		            </li>
					{{-- Mobile View --}}
					@if (Auth::check())
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								My Account
							</a>
							<div class="dropdown-menu" aria-labelledby="navbarDropdown">
								<a class="dropdown-item text-dark" href="{{ route('dashboard') }}">Dashboard</a>
								<a class="dropdown-item text-dark" href="{{ route('user.editProfile') }}">Profile</a>
								<a class="dropdown-item text-dark" href="{{ route('user.getpasswordPage') }}">Change Password</a>
								<a class="dropdown-item text-dark" href="{{ route('user.logout') }}">Logout</a>
							</div>
						</li>	

						{{-- @else
						<li class="list-inline-item list_s">
							<a href="{{ route('login') }}" class="btn flaticon-user">
								<span class="dn-lg">Login / Register</span>
							</a>
						</li> --}}
						
					@endif

					<br>
					<div style="margin-top: 64px;">
						<div style="margin-top: -50px; margin-right: 14px;">
							<div>
								<span id="wishlist_count" class="favnumber" style="background: red; color:white; margin-right: 78%; margin-top: -97px;">0</span>
							</div>
							<a href="{{route('favourite_properties')}}">
								<i class="fa fa-heart-o" style="color: grey; font-size: 20px; margin-right: -11%; margin-top: -20px"></i>
								
							</a>
						</div>
					</div>
				{{-- Mobile View --}}
			</ul>
			
		</nav>	
	</div>

