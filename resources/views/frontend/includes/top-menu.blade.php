@php
$showNotifications = config('main.use_notifications');
@endphp
<div id="top-menu" class="top-menu">
	<ul class="nav">
		<li class="{{ active_class(Request::is('user/dashboard')) }}">
            <a href="{{ route('frontend.user.dashboard') }}">
                <i class="fa fa-laptop"></i>
                <span>{{ trans('menus.frontend.sidebar.dashboard') }}</span>
            </a>
        </li>

        <li class="{{ active_class(Request::is('user/account')) }}">
            <a href="{{ route('frontend.user.account') }}">
                <i class="fa fa-user"></i>
                <span>{{ trans('navs.frontend.user.account') }}</span>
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

		<li class="menu-control menu-control-left">
			<a href="javascript:;" data-click="prev-menu"><i class="fa fa-angle-left"></i></a>
		</li>
		<li class="menu-control menu-control-right">
			<a href="javascript:;" data-click="next-menu"><i class="fa fa-angle-right"></i></a>
		</li>
	</ul>
</div>
