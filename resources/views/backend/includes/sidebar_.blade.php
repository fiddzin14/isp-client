@php
$sidebarClass = (!empty($sidebarTransparent)) ? 'sidebar-transparent' : '';
$showNotifications = config('main.use_notifications');
@endphp
<div id="sidebar" class="sidebar {{ $sidebarClass }} hidden-print">
    <div data-scrollbar="true" data-height="100%">
        @if (!$sidebarSearch)
        <ul class="nav">
            <li class="nav-profile">
                <a href="javascript:;" data-toggle="nav-profile">
                    <div class="cover with-shadow"></div>
                    <div class="image">
                        <img src="{{ $logged_in_user->picture }}" alt="" />
                    </div>
                    @auth
                    <div class="info">
                        <b class="caret pull-right"></b>
                        {{ $logged_in_user->name }}
                        <small>{{ $logged_in_user->roles_label }}</small>
                    </div>
                    @endauth
                </a>
            </li>
            <li>
                <ul class="nav nav-profile">
                    {{--
                        <li><a href="javascript:;"><i class="fa fa-cog"></i> Settings</a></li>
                        <li><a href="javascript:;"><i class="fa fa-pencil-alt"></i> Send Feedback</a></li>
                        <li><a href="javascript:;"><i class="fa fa-question-circle"></i> Helps</a></li>
                        --}}
                        @auth
                        <li><a href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa fa-sign-out-alt"></i> Log Out</a></li>
                        @endauth
                    </ul>
                </li>
            </ul>
            @endif
            <ul class="nav">
                @if ($sidebarSearch)
                <li class="nav-search">
                    <input type="text" class="form-control" placeholder="Sidebar menu filter..." data-sidebar-search="true" />
                </li>
                @endif

                <li class="nav-header">{{ trans('menus.backend.sidebar.general') }}</li>

                <li class="{{ active_class(Request::is('admin/dashboard')) }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fa fa-th-large"></i>
                        <span>{{ trans('menus.backend.sidebar.dashboard') }}</span>
                    </a>
                </li>

                @if($showNotifications)
                <li class="{{ active_class(Request::is('admin/notification')) }}">
                    <a href="{{ route('admin.notification.index') }}">
                        <i class="fa fa-bell"></i>
                        <span>{{ trans('menus.backend.sidebar.notification') }}</span>
                    </a>
                </li>
                @endif

                @include('backend.includes.menu.main')

                @if ($logged_in_user->isAdmin())

                <li class="nav-header">{{ trans('menus.backend.sidebar.system') }}</li>

                <li class="has-sub {{ active_class(Request::is('admin/auth*')) }} ">
                    <a href="#">
                        <b class="caret pull-right"></b>
                        <i class="fa fa-users"></i>
                        <span>{{ trans('menus.backend.access.title') }}</span>

                    </a>
                    <ul class="sub-menu {{ active_class(Request::is('admin/auth/*')) }}">
                        <li class="{{ active_class(Request::is('admin/auth/user*')) }}">
                            {!! html_entity_decode(link_to_route('admin.auth.user.index',
                            '<span>' . trans('labels.backend.access.users.management') .'</span>' ))
                            !!}
                        </li>
                        <li class="{{ active_class(Request::is('admin/auth/role*')) }}">
                            {!! html_entity_decode(link_to_route('admin.auth.role.index',
                            '<span>' . trans('labels.backend.access.roles.management') .'</span>' ))
                            !!}
                        </li>

                    </ul>
                </li>

                <li class="{{ active_class(Request::is('admin/main/setting*')) }}">
                    <a href="{{ route('admin.main.setting.index') }}">
                        <i class="fa fa-cog"></i>
                        <span>{{ trans('menus.backend.sidebar.setting') }}</span>
                    </a>
                </li>

                <li class="has-sub {{ active_class(Request::is('admin/log-viewer*')) }} ">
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
                </li>
                @endif

                @if(config('main.backend.template') == 'google')
                <!-- none -->
                @elseif(config('main.backend.template') == 'apple')
                <li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i class="ion-ios-arrow-back"></i> <span>Collapse</span></a></li>
                @else
                <li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i class="fa fa-angle-double-left"></i></a></li>
                @endif
            </ul>
        </div>
    </div>
    <div class="sidebar-bg"></div>
