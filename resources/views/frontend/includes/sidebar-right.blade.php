@if(config('main.frontend.template') == 'transparent')
<div id="sidebar-right" class="sidebar sidebar-right">
	<div data-scrollbar="true" data-height="100%">
        @yield('sidebar-right')
	</div>
</div>
@else
<div id="sidebar-right" class="sidebar sidebar-right bg-silver">
	<div data-scrollbar="true" data-height="100%">
        @yield('sidebar-right')
	</div>
</div>
@endif
<div class="sidebar-bg sidebar-right"></div>
