@extends('layouts.one',[
'paceTop' => true,
])


@push('after-scripts')
<script>
window.onload = function() {detectScroll()};
window.onscroll = function() {detectScroll()};
window.onresize = function(){detectScroll()};

function detectScroll() {
    var w = window.innerWidth;
    var x = document.getElementById("header-navbar");
    var z = document.getElementById("header");

    var isChanged = z.classList.contains("navbar-sm");  //detect changes
    if(!isChanged && (w <980 )) {
        x.style.backgroundColor= '#161616';
    } else {
        x.style.backgroundColor= 'inherit';
    }
}
</script>

@endpush

@section('content')
	<div id="page-container" class="fade">
        @include('one.header')
        @include('one.home')
        @include('one.about')
        @include('one.milestone')
        @include('one.team')
        @include('one.quote')
        @include('one.service')
        @include('one.action')
        @include('one.work')
        @include('one.client')
        @include('one.pricing')
        @include('one.contact')
        @include('one.footer')

        @includeWhen(config('main.one.show_panel'), 'includes.component.theme-panel')
    </div>
@endsection


@push('after-scripts')
    @if(config('main.captcha_status.contact_form'))
    {!! no_captcha()->script() !!}
    {!! no_captcha()->getApiScript() !!}
    <script>
    grecaptcha.ready(function() {
        window.noCaptcha.render('contact', function (token) {
            document.querySelector('#g-recaptcha-response').value = token;
        });
    });
    </script>
    @endif
@endpush
