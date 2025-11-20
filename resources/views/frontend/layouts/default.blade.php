<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
<head>
    @include('backend.includes.head')
</head>
@php

if(config('main.backend.template') == 'google') {
    $sidebarLight = true;
}

$bodyClass = (!empty($boxedLayout)) ? 'boxed-layout' : '';
$bodyClass .= (!empty($paceTop)) ? 'pace-top ' : '';
$bodyClass .= (!empty($bodyExtraClass)) ? $bodyExtraClass . ' ' : '';
$sidebarHide = (!empty($sidebarHide)) ? $sidebarHide : '';
$sidebarTwo = (!empty($sidebarTwo)) ? $sidebarTwo : '';
$sidebarSearch = (!empty($sidebarSearch)) ? $sidebarSearch : '';
$topMenu = (!empty($topMenu)) ? $topMenu : '';

if( !isset($hideFooter)) {
    $footer = config('main.frontend.show_footer');
} else {
    $footer = false;
}

$showBreadcrumb = (!empty($hideBreadcrumbs)) ? !$hideBreadcrumbs : true;
@endphp
<body>
    {{-- @include('backend.includes.component.page-loader') --}}
    {{-- 
    @if(config('main.backend.template') == 'transparent')
	<div class="page-cover"></div>
	@endif --}}

    <div id="layout-wrapper">

        @include('backend.includes.header')
        @include('backend.includes.sidebar')

        {{-- @includeWhen(!$sidebarHide, 'backend.includes.sidebar') --}}

        {{-- @includeWhen($sidebarTwo, 'backend.includes.sidebar-right') --}}

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    {{-- @include('backend.includes.component.logged-in-as') --}}
                    
                    @if(!Request::is('admin/dashboard') && $showBreadcrumb)
                        @includeWhen(Breadcrumbs::has(),'backend.includes.component.breadcrumbs')
                    @endif
                    {{-- @yield('page-header') --}}

                    @yield('content')
                </div>
                <!-- container-fluid -->
            </div>
            @includeWhen($footer, 'backend.includes.footer')
        </div>
    </div>

    {{-- @includeWhen(config('main.backend.show_panel'),'backend.includes.component.theme-panel')
    @includeWhen(config('main.backend.how_scroll_to_top'),'backend.includes.component.scroll-top-btn')
    @includeWhen(config('main.demo_mode_status'),'backend.includes.component.demo-mode')
    @includeWhen(config('main.use_notifications'),'backend.includes.component.notification-modal') --}}

    {{-- @include('backend.includes.customizer') --}}
    @include('backend.includes.page-js')

</body>
</html>
