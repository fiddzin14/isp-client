@php
    if(config('main.frontend.template') == 'facebook') {
        $headerInverse = true;
    }

	$headerClass = (!empty($headerInverse)) ? 'navbar-inverse ' : 'navbar-default ';
	$headerMenu = (!empty($headerMenu)) ? $headerMenu : '';
	$headerMegaMenu = (!empty($headerMegaMenu)) ? $headerMegaMenu : '';
	$headerTopMenu = (!empty($headerTopMenu)) ? $headerTopMenu : '';
    $showSearch = (!empty($showSearch)) ? $showSearch : false;
	$hideMenu = (!empty($hideMenu)) ? true : false;

	//$showNotifications = (!empty($showNotifications)) ? $showNotifications : false;
	$showNotifications = config('main.use_notifications');
@endphp
<div id="header" class="header {{ $headerClass }} hidden-print">
	<div class="navbar-header">


        @if((config('main.frontend.template') == 'google') || (config('main.frontend.template') == 'material'))
            @if (!$sidebarHide)
    		<button type="button" class="navbar-toggle collapsed navbar-toggle-left" data-click="sidebar-minify">
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
    		</button>
    		@endif

            @if($sidebarTwo)
            <button type="button" class="navbar-toggle pull-left" data-click="right-sidebar-toggled">
    			<span class="icon-bar"></span>
    			<span class="icon-bar"></span>
    			<span class="icon-bar"></span>
    		</button>
            @endif

        @else
    		@if ($sidebarTwo)
    		<button type="button" class="navbar-toggle pull-left" data-click="right-sidebar-toggled">
    			<span class="icon-bar"></span>
    			<span class="icon-bar"></span>
    			<span class="icon-bar"></span>
    		</button>
    		@endif
        @endif

		<a href="{{url('/')}}" class="navbar-brand">
		@if(config('main.use_logo_image'))
			 <span>
				 <img src="{{ asset(config('main.logo_image_path')) }}" alt="{{config('main.app_name')}}">
			 </span>
		@else
			 <span class="brand"></span>
			 <span>{{ config('main.app_name') }}</span>
		 @endif
		</a>

	
		@if ($headerMegaMenu)
			<button type="button" class="navbar-toggle pt-0 pb-0 mr-0" data-toggle="collapse" data-target="#top-navbar">
				<span class="fa-stack fa-lg text-inverse">
					<i class="far fa-square fa-stack-2x"></i>
					<i class="fa fa-cog fa-stack-1x"></i>
				</span>
			</button>
		@endif
		@if ($topMenu)
			<button type="button" class="navbar-toggle pt-0 pb-0 mr-0 collapsed" data-click="top-menu-toggled">
				<span class="fa-stack fa-lg text-inverse">
					<i class="far fa-square fa-stack-2x"></i>
					<i class="fa fa-cog fa-stack-1x"></i>
				</span>
			</button>
		@endif
		@if (!$sidebarHide && !$headerTopMenu)
		<button type="button" class="navbar-toggle" data-click="sidebar-toggled">
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
		</button>
		@endif
		@if ($headerTopMenu)
			<button type="button" class="navbar-toggle" data-click="top-menu-toggled">
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>
		@endif
	</div>

	@if(!$hideMenu)
	@includeWhen($headerMegaMenu, 'frontend.includes.header-mega-menu')


    @if((config('main.frontend.template') == 'google') && ($showSearch))
	<ul class="navbar-nav d-flex flex-grow-1">
    @else
    <ul class="navbar-nav navbar-right">
    @endif


    @if ($showSearch)
        @if(config('main.frontend.template') == 'apple')
        <li class="navbar-form">
            <form action="" method="POST" name="search_form">
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Enter keyword" />
                    <button type="submit" class="btn btn-search"><i class="ion-ios-search"></i></button>
                </div>
            </form>
        </li>
        @elseif(config('main.frontend.template') == 'material')
        <li>
            <a href="#" data-toggle="navbar-search" class="icon">
                <i class="material-icons">search</i>
            </a>
        </li>
        @elseif(config('main.frontend.template') == 'google')
        <li class="navbar-form flex-grow-1">
            <form action="" method="POST" name="search">
                <div class="form-group">
                    <input type="text" class="form-control" placeholder='Try searching "Users Today"' />
                    <button type="submit" class="btn btn-search"><i class="fa fa-search"></i></button>
                </div>
            </form>
        </li>
        @else
        <li class="navbar-form">
            <form action="" method="POST" name="search_form">
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Enter keyword" />
                    <button type="submit" class="btn btn-search"><i class="fa fa-search"></i></button>
                </div>
            </form>
        </li>
        @endif
    @endif

    @if($showNotifications)
			@include('frontend.includes.component.notification')
    @endif

		@if (config('locale.status') && count(config('locale.languages')) > 1)
		<li class="dropdown navbar-language">
			<a href="#" class="dropdown-toggle" data-toggle="dropdown">
				<span class="name">
					<img class="flag rounded-corner" src="/img/flag/{{ app()->getLocale() }}.png" style="height: 22px;width: 22px;border: 1px solid #242b30">
				</span>
                <span class="name d-none d-sm-inline">&nbsp;</span>
                {{--<span class="name d-none d-sm-inline">{{ strtoupper(app()->getLocale()) }}<b class="caret"></b></span>--}}

			</a>

            <div class="dropdown-menu" >
				@include('frontend.includes.component.lang')
			</div>

		</li>
		@endif

        @guest
            <li class="nav-item">
                <a href="{{ route('frontend.index') }}" class="dropdown-item {{ active_class(Route::is('frontend.index')) }}">@lang('navs.general.home')</a>
                <a href="{{route('frontend.auth.login')}}" class="nav-link {{ active_class(Route::is('frontend.auth.login')) }}">@lang('navs.frontend.login')</a>

                @if(config('access.registration'))
                <a href="{{route('frontend.auth.register')}}" class="nav-link {{ active_class(Route::is('frontend.auth.register')) }}">@lang('navs.frontend.register')</a>
                @endif
            </li>
        @else
            <li class="dropdown navbar-user">
                <a href="#" class="dropdown-toggle" id="navbarDropdownMenuUser" data-toggle="dropdown">
                   <img src="{{ $logged_in_user->picture }}" alt="" />
                   <span class="d-none d-md-inline">{{$logged_in_user->name}}</span> <b class="caret"></b>
                   </a>

                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuUser">
									 <a href="{{ route('frontend.index') }}" class="dropdown-item {{ active_class(Route::is('frontend.index')) }}">@lang('navs.general.home')</a>
										<a href="{{ route('frontend.user.dashboard') }}" class="dropdown-item {{ active_class(Route::is('frontend.user.dashboard')) }}">@lang('navs.frontend.user.dashboard')</a>
                    <a href="{{ route('frontend.user.account') }}" class="dropdown-item {{ active_class(Route::is('frontend.user.account')) }}">@lang('navs.frontend.user.account')</a>
										@can('view backend')
										<a href="{{ route('admin.dashboard') }}" class="dropdown-item">@lang('navs.frontend.user.administration')</a>
										@endcan
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item" onclick="event.preventDefault();document.getElementById('logout-form').submit();">@lang('navs.general.logout')</a>
                      <form id="logout-form" action="{{ route('frontend.auth.logout') }}" method="POST" style="display: none;">
                          @csrf
                      </form>
                </div>
            </li>
        @endguest

		@if($sidebarTwo)
		<li class="divider d-none d-md-block"></li>
		<li class="d-none d-md-block">
			<a href="javascript:;" data-click="right-sidebar-toggled" class="f-s-14">
				<i class="fa fa-th"></i>
			</a>
		</li>
		@endif

    </ul>
	@endif

    @if((config('main.frontend.template') == 'material') && ($showSearch))
    <div class="search-form">
		<button class="search-btn" type="submit"><i class="material-icons">search</i></button>
		<input type="text" class="form-control" placeholder="Search Something..." />
		<a href="#" class="close" data-dismiss="navbar-search"><i class="material-icons">close</i></a>
	</div>
    @endif

</div>
