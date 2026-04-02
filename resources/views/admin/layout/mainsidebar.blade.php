<!-- Main Sidebar Container -->

<aside class="main-sidebar sidebar-dark-primary elevation-4" id="sidebarMenu">

  <!-- Brand Logo -->

  <a href="{{route('dashboard')}}" class="brand-link">

  <img class="logo1 img-fluid" src="{{url('/')}}/html/images/header-logo.png" alt="header-logo.png">

  <span>{{ Auth::user()->role->name }}</span>

  </a>

  <!-- Sidebar -->

    <div class="sidebar">

      <!-- Sidebar Menu -->

        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
              <li class="nav-item menu-open">
                <a href="{{route('dashboard')}}" class="nav-link active">

                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                Dashboard
                </p>
                </a>  
              </li>
              @if (in_array('master_settings', Session::get('permissions')->toArray()))
              <li class="nav-item">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-cogs"></i>
                <p>
                  Masters
                  <i class="fas fa-angle-left right"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                  <!-- <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>State</p>
                    </a>
                  </li> -->
                  @if (in_array('city_index', Session::get('permissions')->toArray()))
                  <li class="nav-item">
                    <a href="{{ route('city.index') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>City</p>
                    </a>
                  </li>
                  @endif
                  @if (in_array('amenities_index', Session::get('permissions')->toArray()))
                  <li class="nav-item">
                    <a href="{{ route('amenities.index') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Amenities</p>
                    </a>
                  </li>
                  @endif
                  @if (in_array('furnishing_index', Session::get('permissions')->toArray()))
                  <li class="nav-item">
                    <a href="{{ route('furnishing.index') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Furnishing</p>
                    </a>
                  </li>
                  @endif
                  @if (in_array('category_index', Session::get('permissions')->toArray()))
                  <li class="nav-item">
                    <a href="{{ route('category.index') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Category</p>
                    </a>
                  </li>
                  @endif
                  @if (in_array('category_index', Session::get('permissions')->toArray()))
                  <li class="nav-item">
                    <a href="{{ route('bhk.index') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>BHK</p>
                    </a>
                  </li>
                  @endif
                </ul>
              </li>
              @endif
              @if (in_array('master_settings', Session::get('permissions')->toArray()))
               <li class="nav-item">
                <a href="{{route('page.index')}}" class="nav-link">
                <i class="nav-icon fas fa-edit"></i>
                <p>
                  Page Settings
                </p>
                </a>
              </li>
              @endif
              <li class="nav-item">
                <a href="{{route('favourite_properties')}}" class="nav-link">
                <i class="nav-icon fas fa-heart"></i>
                <p>
                Favourite Properties
                </p>
                </a>
              </li>
              <!-- @if (in_array('project_index', Session::get('permissions')->toArray()))
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-sticky-note"></i>
                  <p>
                    Manage Project
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                  <ul class="nav nav-treeview">
                    <li class="nav-item">
                      <a href="{{ route('project.index') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>List Project</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="{{route('project.create')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Add Project</p>
                      </a>
                    </li>
                  </ul>
              </li>
              @endif -->
              
              
              @if (in_array('user_plan_index', Session::get('permissions')->toArray()))

              <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-tags"></i>
                    <p>
                        Manage User Plans
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('user-plan.index') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>All User Plans</p>
                        </a>
                    </li>
                    @if (in_array('user_plan_add', Session::get('permissions')->toArray()))
                    <li class="nav-item">
                        <a href="{{ route('user-plan.create') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Add User Plan</p>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif



              @if (in_array('report_index', Session::get('permissions')->toArray()))
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fa fa-pencil-square"></i>
                  <p>
                    Manage Report
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                 <ul class="nav nav-treeview">
                    
                
                    
                  </ul>
              </li>
              @endif
              @if (in_array('manage_property', Session::get('permissions')->toArray()))
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-building"></i>
                  <p>
                    Manage Property
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                 <ul class="nav nav-treeview">
                    <li class="nav-item">
                      <a href="{{route('property.index')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>List Properties</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="{{route('property.create')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Add Property</p>
                      </a>
                    </li>
                  </ul>
              </li>
              @endif
              @if (in_array('manage_findNearby_leads', Session::get('permissions')->toArray()))
              
              
               <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-location-arrow"></i>
                  <p>
                    Leads Find Nearby
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                 <ul class="nav nav-treeview">
                    <li class="nav-item">
                      <a href="{{route('findNearby_leads.index')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>List Leads</p>
                      </a>
                    </li>
                    
                  </ul>
              </li>
              @endif
              @if (in_array('manage_broker_leads', Session::get('permissions')->toArray()))
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="fas fa-location-arrow"></i>
                  <p>
                     Manage Brokers Nearby
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                 
              </li>
              @endif
              @if (in_array('manage_payment', Session::get('permissions')->toArray()))
              <li class="nav-item">
                
                
                 <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-rupee"></i>
                  <p>
                    Manage Payment
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                
                 <ul class="nav nav-treeview">
                    <li class="nav-item">
                      <a href="{{route('payment.index')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>List Payment</p>
                      </a>
                    </li>
                   
                  </ul>
              </li>
              @endif

              @if (in_array('leads_whatsapp', Session::get('permissions')->toArray()) ||
              in_array('leads_property', Session::get('permissions')->toArray())  ||
              in_array('leads_all_whatsapp', Session::get('permissions')->toArray()) ||
              in_array('leads_nearby', Session::get('permissions')->toArray()))
              <li class="nav-item">
                 <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-location-arrow"></i>
                  <p>
                    All Leads
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                
                 <ul class="nav nav-treeview">

                  @if (in_array('leads_nearby', Session::get('permissions')->toArray()))
                    <li class="nav-item">
                      <a href="{{route('findNearby.index')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p> Nearby Leads</p>
                      </a>
                    </li>
                  @endif

                  @if (in_array('leads_property', Session::get('permissions')->toArray()))
                    <li class="nav-item">
                      <a href="{{route('property_lead_report')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Property Leads</p>
                      </a>
                    </li>
                    @endif
                    
                    @if (in_array('leads_whatsapp', Session::get('permissions')->toArray()))
                    <li class="nav-item">
                      <a href="{{ route('whatsapp-lead.index') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Whatsapp Leads</p>
                      </a>
                    </li>
                    @endif
                    
                    @if (in_array('leads_all_whatsapp', Session::get('permissions')->toArray()))
                    <li class="nav-item">
                      <a href="{{ route('all-whatsapp-lead.index') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>All Whatsapp Leads</p>
                      </a>
                    </li>
                    @endif

                  </ul>
              </li>
              @endif

              
              @if (in_array('package_index', Session::get('permissions')->toArray()))
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-sticky-note"></i>
                  <p>
                    Manage Package
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                 <ul class="nav nav-treeview">
                    <li class="nav-item">
                      <a href="{{route('package.index')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>List Package</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="{{route('package.create')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Add Package</p>
                      </a>
                    </li>
                  </ul>
              </li>
              @endif
              @if (in_array('promo_index', Session::get('permissions')->toArray()))

              <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-tags"></i>
                    <p>
                        Promo Codes
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('promo-codes.index') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>All Promo Codes</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('promo-codes.create') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Add Promo Code</p>
                        </a>
                    </li>
                </ul>
            </li>
            @endif


              @if (in_array('role_index', Session::get('permissions')->toArray()))
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-user"></i>
                  <p>
                    Manage Role
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                  <ul class="nav nav-treeview">
                    <li class="nav-item">
                      <a href="{{ route('role.index') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>List Role</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="{{route('role.create')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Add Role</p>
                      </a>
                    </li>
                  </ul>
              </li>
              @endif 
              @if (in_array('manage_user', Session::get('permissions')->toArray())) 
              <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-users"></i>
                    <p>
                    Manage Users
                    <i class="right fas fa-angle-left"></i>
                    </p>
                  </a>
                  <ul class="nav nav-treeview">
                    <li class="nav-item">
                      <a href="{{route('user.index')}}" class="nav-link">

                        <i class="far fa-circle nav-icon"></i>

                        <p>List Users</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="{{route('user.create')}}" class="nav-link">

                        <i class="far fa-circle nav-icon"></i>

                        <p>Add Users</p>
                      </a>
                    </li>
                    
                  </ul>
              </li> 
              @endif


              @if (in_array('bookmark_link_index', Session::get('permissions')->toArray())) 
              <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-users"></i>
                    <p>
                    Manage Bookmarks
                    <i class="right fas fa-angle-left"></i>
                    </p>
                  </a>
                  <ul class="nav nav-treeview">
                    <li class="nav-item">
                      <a href="{{route('bookmark-link.index')}}" class="nav-link">

                        <i class="far fa-circle nav-icon"></i>

                        <p>List Bookmark Link</p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="{{route('bookmark-link.create')}}" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Add Bookmark Link</p>
                      </a>
                    </li>
                    
                  </ul>
              </li> 
              @endif


              @if (in_array('manage_plans', Session::get('permissions')->toArray()))
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-edit"></i>
                  <p>
                    Manage Plans
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
              </li> 
              @endif
              @if (in_array('manage_settings', Session::get('permissions')->toArray()))
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-cogs"></i>
                  <p>Settings<i class="fas fa-angle-left right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{route('user.general')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>General Setting</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{route('propertyData')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Export/Import Property</p>
                    </a>
                  </li>

                  <li class="nav-item">
                    <a href="{{route('userData')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Export/Import Users</p>
                    </a>
                  </li>
                </ul>
              </li> 
              @endif
              <!-- <li class="nav-header">Manage Area</li> -->
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-user"></i>
                  <p>Manage Account<i class="fas fa-angle-left right"></i></p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{route('user.editProfile')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Edit Profile</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{route('user.getpasswordPage')}}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Change Password</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{route('user.logout')}}" class="nav-link">
                    <i class="nav-icon fas fa-lock text-danger"></i>
                    <p class="text">Logout</p>
                  </a>
                  </li>
                </ul>
              </li> 
              
          </ul>
        </nav>

      <!-- /.sidebar-menu -->

    </div>

  <!-- /.sidebar -->

</aside>

<!-- /. Main Sidebar Container -->

