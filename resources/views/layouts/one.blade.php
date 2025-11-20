<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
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

    <link rel="icon" type="image/png" href="/favicon.png" />
    {{--- ================== BEGIN BASE CSS STYLE ================== ---}}
@if(config('main.use_cdn'))

    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css" integrity="sha512-1PKOgIY59xJ8Co8+NE6FZ+LOAZKjy+KY8iq0G4B3CyeY6wYHN3yt9PW0XpSriVlkMXe40PTKnXrLnZ9+fkDaog==" crossorigin="anonymous" />

@else

    <link href='/css/font-open-sans.css' rel="stylesheet" />
    <link href='/plugins/fontawesome-free/css/all.min.css' rel="stylesheet" />

@endif

    <link href="{{ mix('/css/one/vendor.css') }}" rel="stylesheet" />

    @stack('before-styles')

    <link href="{{ mix('/css/one.css') }}" rel="stylesheet" />
    <link href="{{ mix('/css/one/theme/'.config('main.one.theme').'.css') }}" rel="stylesheet" id="theme"/>
    {{--- ================== END BASE CSS STYLE ================== ---}}


    @stack('after-styles')

</head>

@php
$bodyClass = (!empty($boxedLayout)) ? 'boxed-layout ' : '';
$bodyClass .= (!empty($paceTop)) ? 'pace-top ' : '';
$bodyClass .= (!empty($bodyExtraClass)) ? $bodyExtraClass . ' ' : '';
@endphp

<body data-spy="scroll" data-target="#header" data-offset="51">

@yield('content')

    @includeWhen(config('main.demo_mode_status'),'includes.component.demo-mode')

    <script src="{{mix('/js/one/manifest.js')}}"></script>
    <script src="{{mix('/js/one/vendor.js')}}"></script>
    <script src="{{mix('/js/one/app.js')}}"></script>

@stack('before-scripts')

    <script>

    var app_url = '{{ url('/') }}';
    $(document).ready(function() {
    	One.init();
    });
    @include('includes.component.swal')

    </script>

    @include('includes.component.ga')

@stack('after-scripts')

</body>
</html>
