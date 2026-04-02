<!-- Main Sidebar Container -->

  <aside class="main-sidebar sidebar-dark-primary elevation-4">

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
                    <li class="nav-item">
                      <a href="#" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Sate</p>
                      </a>
                    </li>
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
                @if (in_array('project_index', Session::get('permissions')->toArray()))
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
                      <li class="nav-item">
                        <a href="{{ route('whatsapp-lead.index') }}" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Whatsapp Lead</p>
                        </a>
                      </li>
                    </ul>
                   <ul class="nav nav-treeview">
                      <li class="nav-item">
                        <a href="{{ route('all-whatsapp-lead.index') }}" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>All Whatsapp Lead</p>
                        </a>
                      </li>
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
                  </ul>
                </li> 
                @endif
                <li class="nav-header">Manage Area</li>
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

