<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-topbar="light" data-sidebar-image="none">
<head>
    <title>

    @hasSection('title')
        @yield('title') - {{ config('main.app_title') }}
    @else
        {{ config('main.app_title') }} - {{ config('main.app_tagline') }}
    @endif

    </title>

    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', config('main.meta_description'))"/>
    <meta name="author" content="@yield('meta_author', config('main.meta_author'))" />
    <meta name="keywords" content="@yield('meta_keywords', config('main.meta_keywords'))" />
    @yield('meta')

    <link rel="shortcut icon" href="{{ URL::asset('build/images/favicon.ico')}}">
    {{--- ================== BEGIN BASE CSS STYLE ================== ---}}
    @stack('before-styles')
    <script src="{{ URL::asset('build/js/layout.js') }}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ URL::asset('build/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ URL::asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ URL::asset('build/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ URL::asset('build/css/custom.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
    {{--- ================== END BASE CSS STYLE ================== ---}}

    @stack('after-styles')

</head>

<body>

@yield('content')

    @includeWhen(config('main.demo_mode_status'),'includes.component.demo-mode')

    <script src="{{ URL::asset('build/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ URL::asset('build/js/plugins.js') }}"></script>

    @stack('before-scripts')

    <script src="{{ URL::asset('build/js/pages/password-addon.init.js') }}"></script>
    {{-- <script src="{{ URL::asset('build/js/pages/sweetalerts.init.js') }}"></script> --}}
    <script src="{{ URL::asset('build/libs/particles.js/particles.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/particles.app.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script
  src="https://code.jquery.com/jquery-3.7.1.min.js"
  integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
  crossorigin="anonymous"></script>
    {{-- <script src="{{ URL::asset('build/js/app.js') }}"></script> --}}
    <script>

    var app_url = '{{ url('/') }}';
    // $(document).ready(function() {
    // });
    // @include('includes.component.swal')

    </script>

    {{-- @include('includes.component.ga') --}}
    @stack('after-scripts')

</body>
</html>
