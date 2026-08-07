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
                  <a href="{{ route('profile') }}" class="dropdown-item notify-item">
                      <i class="fe-user mr-1"></i>
                      <span>Profile</span>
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
                <a href="{{ route('user.home') }}">
                    <i class="mdi mdi-view-dashboard"></i>
                    <span> Dashboard </span>
                </a>
            </li>

            {{-- Chat --}}
            <li>
                <a href="{{ route('user.chat') }}">
                    <i class="mdi mdi-message"></i>
                    <span> Chat </span>
                </a>
            </li>

          {{-- Dialer --}}
            <li class="{{ \Request::route()->getName() == 'call.dialer' ? 'active' : '' }}">
                <a href="{{ route('call.dialer') }}">
                    <i class="mdi mdi-phone"></i>
                    <span> Dialer </span>
                </a>
            </li>
			  
			  
			{{-- log --}}
            <li>
                <a href="{{ route('user.log') }}">
                    <i class="mdi mdi-view-dashboard"></i>
                    <span> Logs </span>
                </a>
            </li>

            {{-- Campaigns --}}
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
           
            
            {{-- Schedule --}}
            <li class="{{ in_array(\Request::route()->getName(),['schedule.create', 'schedule.index', 'schedule.edit', 'schedule.show'])  ? 'active' : '' }} ">
                <a href="javascript: void(0);">
                    <i class="mdi mdi-message-bulleted"></i>
                    <span> scheduled </span>
                    <span class="menu-arrow"></span>
                </a>
                <ul class="nav-second-level" aria-expanded="false">
                    <li><a href="{{ route('schedule.create') }}">Create</a></li>
                    <li class="{{ in_array(\Request::route()->getName(),['schedule.index', 'schedule.edit', 'schedule.show'])  ? 'active' : '' }}">
                        <a href="{{ route('schedule.index') }}">Manage</a>
                    </li>
                    
                </ul>
            </li>
            
            {{-- fax --}}
            <li class="{{ in_array(\Request::route()->getName(),['fax.create', 'fax.index'])  ? 'active' : '' }} ">
                <a href="javascript: void(0);">
                    <i class="mdi mdi-fax"></i>
                    <span> fax </span>
                    <span class="menu-arrow"></span>
                </a>
                <ul class="nav-second-level" aria-expanded="false">
                    <li><a href="{{ route('fax.create') }}">Create</a></li>
                    <li class="{{ in_array(\Request::route()->getName(),['fax.index'])  ? 'active' : '' }}">
                        <a href="{{ route('fax.index','outbound') }}">Sent</a>
                    </li>
                    <li class="{{ in_array(\Request::route()->getName(),['fax.index'])  ? 'active' : '' }}">
                        <a href="{{ route('fax.index','inbound') }}">Received</a>
                    </li>
                    
                </ul>
            </li>
			  
			  <li class="{{ in_array(\Request::route()->getName(),['responder.create', 'responder.index', 'responder.edit'])  ? 'active' : '' }} ">
                <a href="javascript: void(0);">
                    <i class="mdi mdi-message"></i>
                    <span> Auto Responder </span>
                    <span class="menu-arrow"></span>
                </a>
                <ul class="nav-second-level" aria-expanded="false">
                    <li><a href="{{ route('responder.create') }}">Create</a></li>
                    <li class="{{ in_array(\Request::route()->getName(),['responder.index', 'responder.edit', 'responder.show'])  ? 'active' : '' }}">
                        <a href="{{ route('responder.index') }}">Manage</a>
                    </li>
                    
                </ul>
            </li>
            {{-- Contacts --}}
            <li class="{{ in_array(\Request::route()->getName(),['contact.index','contact.edit', 'contact.upload', 'contact.create'])  ? 'active' : '' }} ">
                <a href="javascript: void(0);">
                    <i class="mdi mdi-contacts"></i>
                    <span> Contacts </span>
                    <span class="menu-arrow"></span>
                </a>
                <ul class="nav-second-level" aria-expanded="false">
                    <li>
                        <a href="{{ route('contact.create') }}">Create</a>
                    </li>
                    <li>
                        <a href="{{ route('contact.upload') }}">Upload</a>
                    </li>

                    <li class="{{ in_array(\Request::route()->getName(),['contact.index','contact.edit'])  ? 'active' : '' }}">
                        <a href="{{ route('contact.index') }}">Manage</a>
                    </li>
                </ul>
            </li>

            {{-- Group --}}
            <li class="{{ in_array(\Request::route()->getName(),['group.index','group.edit', 'group.create', 'group.show'])  ? 'active' : '' }} ">
                <a href="javascript: void(0);">
                    <i class="mdi mdi-group"></i>
                    <span> Groups </span>
                    <span class="menu-arrow"></span>
                </a>
                <ul class="nav-second-level" aria-expanded="false">
                    <li><a href="{{ route('group.create') }}">Create</a></li>
                    <li class="{{ in_array(\Request::route()->getName(),['group.index','group.edit', 'group.show'])  ? 'active' : '' }}">
                        <a href="{{ route('group.index') }}">Manage</a>
                    </li>
                    
                </ul>
            </li>
                

            {{-- Template--}}
            <li class="{{ in_array(\Request::route()->getName(),['template.index','template.edit', 'template.create'])  ? 'active' : '' }} ">
                <a href="javascript: void(0);">
                    <i class="mdi mdi-message-bulleted"></i>
                    <span> Template </span>
                    <span class="menu-arrow"></span>
                </a>
                
                <ul class="nav-second-level" aria-expanded="false">
                    <li><a href="{{ route('template.create') }}">Create</a></li>
                    <li class="{{ in_array(\Request::route()->getName(),['template.index','template.edit'])  ? 'active' : '' }}">
                        <a href="{{ route('template.index') }}">Manage</a>
                    </li>
                    
                </ul>
            </li>

            
            <li>
                <a href="{{ route('opt.index') }}">
                    <i class="fa fa-outdent"></i>
                    <span> Optout </span>
                </a>
            </li>
            
            <li>
                <a href="{{ route('time') }}">
                    <i class="fa fa-cog"></i>
                    <span> Setting </span>
                </a>
            </li>
           
            <li>
                <a href="{{ route('profile') }}">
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