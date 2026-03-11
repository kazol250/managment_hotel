          <ul class="menu-inner py-1">
            <!-- Dashboards -->
              <li class="menu-item {{ Route::currentRouteNamed('dashboard')  ? 'active' : '' }}">
                  <a href="{{route('dashboard')}}" class="menu-link">
                      <i class="menu-icon tf-icons ti ti-smart-home"></i>
                      <div data-i18n="Dashboard" class="fs-5">Dashboard</div>
                  </a>
              </li>
              @canany(['user-index','user-create','user-edit','user-delete'])
              <!-- User Management -->
              <li class="menu-header small">
                  <span class="menu-header-text" data-i18n="User Management" class="fs-5">User Management</span>
              </li>
              <li class="menu-item {{ Route::currentRouteNamed('user.index') || Route::currentRouteNamed('user.create') || Route::currentRouteNamed('user.edit') ? 'active open' : '' }}">
                  <a href="javascript:void(0);" class="menu-link menu-toggle">
                      <i class="menu-icon tf-icons ti ti-users"></i>
                      <div data-i18n="User" class="fs-5"> User</div>
                  </a>
                  <ul class="menu-sub">
                      @can('user-create')
                          <li class="menu-item {{Route::currentRouteNamed('user.create') ? 'active' : ''}}">
                              <a href="{{route('user.create')}}" class="menu-link">
                                  <div data-i18n="Add New" class="fs-5">Add New</div>
                              </a>
                          </li>
                      @endcan
                      @canany(['user-index', 'user-edit', 'user-delete'])
                              <li class="menu-item {{Route::currentRouteNamed('user.index') || Route::currentRouteNamed('user.edit') ? 'active' : ''}}">
                                  <a href="{{route('user.index')}}" class="menu-link">
                                  <div data-i18n="User list" class="fs-5">User List</div>
                              </a>
                          </li>
                      @endcan
                  </ul>
              </li>
              @endcanany
          @canany(['setting-index','setting-create','setting-edit','setting-delete'])
              <!-- User Management -->
              <li class="menu-header small">
                  <span class="menu-header-text" data-i18n="Setting Management">Setting Management</span>
              </li>
              <li class="menu-item {{ Request::is('backend/setting/*') ? 'active open' : '' }}">
                  <a href="javascript:void(0);" class="menu-link menu-toggle">
                      <i class="menu-icon tf-icons ti ti-settings"></i>
                      <div data-i18n="User" class="fs-5">Basic Setting</div>
                  </a>
                  <ul class="menu-sub">
                      @canany(['setting-create','setting-index', 'setting-edit', 'setting-delete'])
                          <li class="menu-item {{ Request::segment(3) == 'web_setting' ? 'active' : '' }}">
                              <a href="{{ route('setting.index', 'web_setting') }}" class="menu-link">
                                  <div data-i18n="Setting list" class="fs-5">Web Setting</div>
                              </a>
                          </li>
                          <li class="menu-item {{ Request::segment(3) == 'logo_setting' ? 'active' : '' }}">
                              <a href="{{ route('setting.index', 'logo_setting') }}" class="menu-link">
                                  <div data-i18n="Setting list" class="fs-5">Logo Setting</div>
                              </a>
                          </li>
                      @endcan
                  </ul>
              </li>
          @endcanany
          @canany(['permission-index','permission-create','permission-edit','permission-delete','role-index','role-create','role-edit','role-delete'])
              <!-- Confidential -->
              <li class="menu-header small">
                  <span class="menu-header-text" data-i18n="Confidential">Confidential</span>
              </li>
              <li class="menu-item {{ Route::currentRouteNamed('permission.index') || Route::currentRouteNamed('permission.create') || Route::currentRouteNamed('permission.edit') || Route::currentRouteNamed('role.index') || Route::currentRouteNamed('role.create') || Route::currentRouteNamed('role.edit') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <i class="menu-icon tf-icons ti ti-lock"></i>
                      <div data-i18n="Confidential" class="fs-5">Confidential</div>
                  </a>
                  <ul class="menu-sub">

                      @canany(['role-index','role-create','role-edit','role-delete'])
                          <li class="menu-item {{Route::currentRouteNamed('role.index') || Route::currentRouteNamed('role.create') || Route::currentRouteNamed('role.edit') ? 'active' : ''}}">
                              <a href="{{route('role.index')}}" class="menu-link">
                                  <div data-i18n="Role" class="fs-5">Role</div>
                              </a>
                          </li>
                      @endcan
                      @canany(['permission-index','permission-create','permission-edit','permission-delete'])
                          <li class="menu-item {{Route::currentRouteNamed('permission.index') || Route::currentRouteNamed('permission.create') || Route::currentRouteNamed('permission.edit') ? 'active' : ''}}">
                              <a href="{{route('permission.index')}}" class="menu-link">
                                  <div data-i18n="Permission" class="fs-5">Permission</div>
                              </a>
                          </li>
                      @endcanany
                  </ul>
              </li>
              @endcanany 

            

            <li class="menu-item {{ Request::is('ss*') ? 'active' : '' }}">
              <a href="javascript:void(0)" class="menu-link menu-toggle fs-5">
             <!-- Example with Lucide Web -->
               <i class="fas fa-clipboard-list" style="background-color: white; padding: 5px; border-radius: 50%;"></i> 
                <div data-i18n="prescription" class="ms-3">Frontend</div>
              </a>

              


              <ul class="menu-sub">
                  <li class="menu-item {{Route::currentRouteNamed('main-slider.index') ? 'active' : ''}}">
                  <a href="{{ route('main-slider.index')}}" class="menu-link">
                    <div data-i18n="view" class="fs-5">Main Slider</div>
                  </a>
                </li>
              </ul>


              <ul class="menu-sub">
                  <li class="menu-item {{Route::currentRouteNamed('relax-place.index') ? 'active' : ''}}">
                  <a href="{{ route('relax-place.index')}}" class="menu-link">
                    <div data-i18n="view" class="fs-5">Relax Place</div>
                  </a>
                </li>
              </ul>

                 <ul class="menu-sub">
                  <li class="menu-item {{Route::currentRouteNamed('luxury-room.index') ? 'active' : ''}}">
                  <a href="{{ route('luxury-room.index')}}" class="menu-link">
                    <div data-i18n="view" class="fs-5">Luxury Room</div>
                  </a>
                </li>
              </ul>



            </li>


          <li class="menu-item {{ Request::is('ss*') ? 'active' : '' }}">
              <a href="javascript:void(0)" class="menu-link menu-toggle fs-5">
             <!-- Example with Lucide Web -->
               <i class="fas fa-clipboard-list" style="background-color: white; padding: 5px; border-radius: 50%;"></i> 
                <div data-i18n="prescription" class="ms-3">Floor</div>
              </a>
                    <ul class="menu-sub">
                  <li class="menu-item {{Route::currentRouteNamed('floor.index') ? 'active' : ''}}">
                  <a href="{{ route('floor.index')}}" class="menu-link">
                    <div data-i18n="view" class="fs-5">Floor List</div>
                  </a>
                </li>
              </ul>

            </li>


            <li class="menu-item {{ Request::is('ss*') ? 'active' : '' }}">
              <a href="javascript:void(0)" class="menu-link menu-toggle fs-5">
             <!-- Example with Lucide Web -->
               <i class="fas fa-clipboard-list" style="background-color: white; padding: 5px; border-radius: 50%;"></i> 
                <div data-i18n="prescription" class="ms-3">Room</div>
              </a>
                    <ul class="menu-sub">
                  <li class="menu-item {{Route::currentRouteNamed('room-list.index') ? 'active' : ''}}">
                  <a href="{{ route('room-list.index')}}" class="menu-link">
                    <div data-i18n="view" class="fs-5">Room List</div>
                  </a>
                </li>
              </ul>

            </li>




     
            
            <li class="menu-item w-75">             
              <ul >
                <i class="ti ti-logout fs-7"></i>
                <a class="ms-2"  href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                 <small class="align-middle fs-5">Logout</small>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                  @csrf
                  </form>
                  </a>
              </ul> 

            </li>


          </ul>

        

         



