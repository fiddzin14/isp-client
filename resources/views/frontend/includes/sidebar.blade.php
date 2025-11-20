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

                <li class="nav-header">{{ trans('menus.frontend.sidebar.general') }}</li>

                <li class="{{ active_class(Request::is('user/dashboard')) }}">
                    <a href="{{ route('frontend.user.dashboard') }}">
                        <i class="fa fa-laptop"></i>
                        <span>{{ trans('menus.frontend.sidebar.dashboard') }}</span>
                    </a>
                </li>

                @if($showNotifications)
                <li class="{{ active_class(Request::is('user/notification')) }}">
                    <a href="{{ route('frontend.notification.index') }}">
                        <i class="fa fa-bell"></i>
                        <span>{{ trans('menus.frontend.sidebar.notification') }}</span>
                    </a>
                </li>
                @endif


                @if(config('main.frontend.template') == 'google')
                <!-- none -->
                @elseif(config('main.frontend.template') == 'apple')
                <li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i class="ion-ios-arrow-back"></i> <span>Collapse</span></a></li>
                @else
                <li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i class="fa fa-angle-double-left"></i></a></li>
                @endif

            </ul>
        </div>
    </div>
    <div class="sidebar-bg"></div>
