<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="index" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ URL::asset('build/images/logo-sm.png') }}" alt="" height="35">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('build/images/logo-dark.png') }}" alt="" height="40">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ URL::asset('build/images/logo-sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('build/images/logo-light.png') }}" alt="" height="17">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>{{ trans('menus.backend.sidebar.general') }}</span></li>

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link menu-link {{ active_class(Request::is('admin/dashboard')) }} {{ active_class(Request::is('user/dashboard')) }}">
                        <i class="ri-dashboard-2-line"></i>
                        <span>{{ trans('menus.backend.sidebar.dashboard') }}</span>
                    </a>
                </li>

                @include('backend.includes.menu.main')

                @if ($logged_in_user->isAdmin())

                <li class="menu-title"><span>{{ trans('menus.backend.sidebar.system') }}</span></li>

                <li class="nav-item {{ active_class(Request::is('admin/auth*')) }} ">
                    <a href="#access" class="nav-link menu-link {{ active_class(Request::is('admin/auth/*')) }}" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="access">
                        <b class="caret pull-right"></b>
                        <i class="ri-user-fill"></i>
                        <span>{{ trans('menus.backend.access.title') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ active_class(Request::is('admin/auth*'),'show') }}" id="access">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('admin.auth.user.index') }}" class="nav-link {{ active_class(Request::is('admin/auth/user*')) }}">
                                    {{ trans('labels.backend.access.users.management') }}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.auth.role.index') }}" class="nav-link {{ active_class(Request::is('admin/auth/role*')) }}">
                                    {{ trans('labels.backend.access.roles.management') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.main.setting.index') }}" class="nav-link menu-link  {{ active_class(Request::is('admin/main/setting*')) }}">
                        <i class="ri-settings-2-fill"></i>
                        <span>{{ trans('menus.backend.sidebar.setting') }}</span>
                    </a>
                </li>

                {{-- <li class="has-sub {{ active_class(Request::is('admin/log-viewer*')) }} ">
                    <a href="#">
                        <b class="caret pull-right"></b>
                        <i class="fa fa-list"></i>
                        <span>{{ trans('menus.backend.log-viewer.main') }}</span>
                    </a>
                    <ul class="sub-menu {{ active_class(Request::is('admin/log-viewer*')) }}">
                        <li class="{{ active_class(Request::is('admin/log-viewer')) }}">
                            {!! html_entity_decode(link_to_route('log-viewer::dashboard',
                            '<span>' . trans('menus.backend.log-viewer.dashboard') .'</span>' ))
                            !!}
                        </li>
                        <li class="{{ active_class(Request::is('admin/log-viewer/logs*')) }}">
                            {!! html_entity_decode(link_to_route('log-viewer::logs.list',
                            '<span>' . trans('menus.backend.log-viewer.logs') .'</span>' ))
                            !!}
                        </li>
                    </ul>
                </li> --}}
                @endif
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>
