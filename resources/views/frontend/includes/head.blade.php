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
@if(config('main.use_cdn'))
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    @if(config('main.frontend.template') == 'apple')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/4.5.0/collection/icon/icon.css" rel="stylesheet" />
    @endif

    @if(config('main.frontend.template') == 'google' || config('main.backend.template') == 'material')
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900" rel="stylesheet" />
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    @else
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    @endif

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css" integrity="sha512-1PKOgIY59xJ8Co8+NE6FZ+LOAZKjy+KY8iq0G4B3CyeY6wYHN3yt9PW0XpSriVlkMXe40PTKnXrLnZ9+fkDaog==" crossorigin="anonymous" />

@else

    @if(config('main.frontend.template') == 'apple')
    <link href="/plugins/ionicons/css/ionicons.min.css" rel="stylesheet"/>
    @endif

    @if(config('main.frontend.template') == 'google' || config('main.backend.template') == 'material')
    <link href="/css/font-roboto.css" rel="stylesheet" />
    <link href="/css/font-material-icons.css" rel="stylesheet" />
    @else
    <link href="/css/font-open-sans.css" rel="stylesheet" />
    @endif

    <link href='/plugins/fontawesome-free/css/all.min.css' rel="stylesheet" />

@endif
<link href="{{ mix('/css/frontend/vendor.css') }}" rel="stylesheet" />
@stack('before-styles')
<link href="{{ mix('/css/'.config('main.frontend.template').'/styles.css') }}" rel="stylesheet" />
<link href="{{ mix('/css/'.config('main.frontend.template').'/theme/'.config('main.frontend.theme').'.css') }}" rel="stylesheet" id="theme"/>

@stack('after-styles')

@empty($hideNotification)

@if(config('main.use_notifications'))
<script src="//{{ Request::getHost() }}:{{config('main.notification_port')}}/socket.io/socket.io.js"></script>
@endif

@endempty


@if(config('main.frontend.template') == 'transparent')
<style>
    .message-wrapper {
        color: #333333;
    }
    .inbox .list-email>li.list-group-item.selected {
        background: rgb(108 99 98);
    }
    .inbox .list-email>li.list-group-item
    {
        background-color: #5a5b5e;
    }
</style>
@endif

<style>
.profile-header .profile-header-cover {
    background-position: unset !important;
}
</style>
