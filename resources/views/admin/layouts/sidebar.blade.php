<!-- ========== Left Sidebar Start ========== -->
<div class="left-side-menu">

  <div class="slimscroll-menu">

      <!-- User box -->
      <div class="user-box text-center">
          <img src="{{ asset('assets/images/users/user.png') }}" alt="user-img" title="Mat Helme" class="rounded-circle img-thumbnail avatar-lg">
          <div class="dropdown">
              <a href="#" class="text-dark dropdown-toggle h5 mt-2 mb-1 d-block" data-toggle="dropdown">{{ Auth::user()->name }}</a>
              <div class="dropdown-menu user-pro-dropdown">

                  <!-- item-->
                  <a href="{{ route('admin.profile') }}" class="dropdown-item notify-item">
                      <i class="fe-user mr-1"></i>
                      <span>Profile</span>
                  </a>

                  <!-- item-->
                  <a href="{{ route('admin.setting') }}" class="dropdown-item notify-item">
                      <i class="fe-settings mr-1"></i>
                      <span>Settings</span>
                  </a>

                  <!-- item-->
                  <a href="{{ route('logout') }}" class="dropdown-item notify-item"
                    onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                    <i class="fe-log-out"></i>
                    <span>Logout</span>
                  </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>

              </div>
          </div>
          <p class="text-muted">Admin Head</p>
          <ul class="list-inline">
              <li class="list-inline-item">
                  <a href="{{ route('admin.setting') }}" title="Settings" class="text-muted">
                      <i class="mdi mdi-settings"></i>
                  </a>
              </li>

              <li class="list-inline-item" title="Log out" onclick="event.preventDefault();document.getElementById('logout-form-power').submit();">
                  <a href="{{ route('logout') }}" class="text-custom">
                      <i class="mdi mdi-power"></i>
                  </a>
                  <form id="logout-form-power" action="{{ route('logout') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                </form>
              </li>
          </ul>
      </div>

      <!--- Sidemenu -->
      <div id="sidebar-menu">

          <ul class="metismenu" id="side-menu">

            <li class="menu-title">Menu</li>
            {{-- Dashboard --}}
            <li>
                <a href="{{ route('admin.home') }}">
                    <i class="mdi mdi-view-dashboard"></i>
                    <span> Dashboard </span>
                </a>
            </li>
            {{-- Campaigns 
            <li class="{{ in_array(\Request::route()->getName(),['campaign.create', 'campaign.index', 'campaign.edit', 'campaign.show'])  ? 'active' : '' }} ">
                <a href="javascript: void(0);">
                    <i class="mdi mdi-message-bulleted"></i>
                    <span> Campaigns </span>
                    <span class="menu-arrow"></span>
                </a>
                <ul class="nav-second-level" aria-expanded="false">
                    <li><a href="{{ route('campaign.create') }}">Create</a></li>
                    <li class="{{ in_array(\Request::route()->getName(),['campaign.index', 'campaign.edit', 'campaign.show'])  ? 'active' : '' }}">
                        <a href="{{ route('campaign.index') }}">Manage</a>
                    </li>
                    
                </ul>
            </li>
            --}}
            {{-- user --}}
            <li class="{{ in_array(\Request::route()->getName(),['user.index','user.edit', 'user.create'])  ? 'active' : '' }} ">
                <a href="javascript: void(0);">
                    <i class="fe-users"></i>
                    <span> Users </span>
                    <span class="menu-arrow"></span>
                </a>
                <ul class="nav-second-level" aria-expanded="false">
                    <li>
                        <a href="{{ route('user.create') }}">Create</a>
                    </li>
                    

                    <li class="{{ in_array(\Request::route()->getName(),['user.index','user.edit'])  ? 'active' : '' }}">
                        <a href="{{ route('user.index') }}">Manage</a>
                    </li>
                </ul>
            </li>

           
            <li>
                <a href="{{ route('admin.setting') }}">
                    <i class="fe-settings"></i>
                    <span> Setting </span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.profile') }}">
                    <i class="fe-user"></i>
                    <span> Profile </span>
                </a>
            </li>

            <li>
                <a href="{{ route('logout') }}" class="dropdown-item notify-item"
                    onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                    <i class="fe-log-out"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                </form>
            </li>
          </ul>
      </div>
      <!-- End Sidebar -->
      <div class="clearfix"></div>
  </div>
  <!-- Sidebar -left -->
</div>
<!-- Left Sidebar End -->