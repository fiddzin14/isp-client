<title>
@hasSection('title')
    @yield('title') | {{ config('main.app_title') }}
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
<link href="{{ URL::asset('build/libs/jsvectormap/css/jsvectormap.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{ URL::asset('build/libs/swiper/swiper-bundle.min.css')}}" rel="stylesheet" type="text/css" />

<link href='/plugins/fontawesome-free/css/all.min.css' rel="stylesheet" />
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
@stack('before-styles')

<style>
    .dropdown-toggle:after {
        content: none;
    }

    table.dataTable td.dataTables_empty{
        padding: 12px;
    }

    @media screen and (max-width: 767px)
    {
        div.dt-buttons {
            width: inherit;
        }
    }

    table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-control, table.dataTable.dtr-inline.collapsed>tbody>tr>th.dtr-control {
        position: relative;
        padding-left: 30px;
        cursor: pointer;
    }

    table.dataTable.dtr-inline.collapsed>tbody>tr>th.dtr-control:before, table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-control:before {
        background-color: #405189;
        border-color: var(--vz-secondary-bg);
    }
    table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-control:before, table.dataTable.dtr-inline.collapsed>tbody>tr>th.dtr-control:before {
        top: 50%;
        left: 5px;
        height: 1em;
        width: 1em;
        margin-top: -9px;
        display: block;
        position: absolute;
        color: white;
        border: 0.15em solid white;
        border-radius: 1em;
        box-shadow: 0 0 0.2em #444;
        box-sizing: content-box;
        text-align: center;
        text-indent: 0 !important;
        font-family: "Courier New",Courier,monospace;
        line-height: 1em;
        content: "+";
        background-color: #337ab7;
    }

    .select2-selection__rendered {
        line-height: 31px !important;
    }
    .select2-container .select2-selection--single {
        height: 34px !important;
    }
    .select2-selection__arrow {
        height: 34px !important;
    }
</style>

@stack('after-styles')

{{-- @if(config('main.use_notifications'))
<script src="//{{ Request::getHost() }}:{{config('main.notification_port')}}/socket.io/socket.io.js"></script>
@endif --}}
