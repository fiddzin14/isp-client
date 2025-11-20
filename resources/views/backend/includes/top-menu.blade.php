@php
$showNotifications = config('main.use_notifications');
@endphp
<div id="top-menu" class="top-menu">
	<ul class="nav">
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

		@include('backend.includes.menu.sample')
		
		@if ($logged_in_user->isAdmin())

		<li class="has-sub {{ active_class(Request::is('admin/auth*')) }} ">
			<a href="#">
				<i class="fa fa-users"></i>
				<span>{{ trans('menus.backend.access.title') }}</span>
				<b class="caret"></b>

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

		<li class="has-sub {{ active_class(Request::is('admin/log-viewer*')) }} ">
			<a href="#">
				<i class="fa fa-list"></i>
				<span>{{ trans('menus.backend.log-viewer.main') }}</span>
				<b class="caret"></b>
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
		
		<li class="menu-control menu-control-left">
			<a href="javascript:;" data-click="prev-menu"><i class="fa fa-angle-left"></i></a>
		</li>
		<li class="menu-control menu-control-right">
			<a href="javascript:;" data-click="next-menu"><i class="fa fa-angle-right"></i></a>
		</li>
	</ul>
</div>
</div>
