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

    <link rel="icon" type="image/png" href="/favicon.png" />
    {{--- ================== BEGIN BASE CSS STYLE ================== ---}}
@if(config('main.use_cdn'))

    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />

@else

    <link href="/css/font-open-sans.css" rel="stylesheet" />
    <link href='/plugins/fontawesome-free/css/all.min.css' rel="stylesheet" />

@endif

    <!-- Layout config Js -->
<script src="{{ URL::asset('build/js/layout.js') }}"></script>
<!-- Bootstrap Css -->
<link href="{{ URL::asset('build/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
<!-- Icons Css -->
<link href="{{ URL::asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
<!-- App Css-->
<link href="{{ URL::asset('build/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
<!-- custom Css-->
<link href="{{ URL::asset('build/css/custom.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
{{-- @yield('css') --}}

@stack('before-styles')
@stack('after-styles')