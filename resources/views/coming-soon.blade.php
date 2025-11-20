@extends('layouts.empty',[
'paceTop' => true,
'bodyExtraClass' => 'bg-white',
])

@section('title', __('navs.general.coming-soon'))

@push('after-styles')
    <link href="/plugins/countdown/jquery.countdown.css" rel="stylesheet" />
@endpush

@section('content')

    <div class="coming-soon">
        <div class="coming-soon-header">
            <div class="bg-cover"></div>
            @if(config('main.use_logo_image') == true)
            <div class="brand">
            <span>
                <img src="{{ asset(config('main.logo_image_path')) }}" alt="{{ config('main.app_title') }}">
            </span>
            </div>
            @else
            <div class="brand">
            <b>{{ config('main.app_title') }}</b><br/>
            <small>{{ config('main.app_tagline') }}</small>
            </div>
            @endif

            <div class="desc">
                {!! __('coming-soon.intro') !!}
            </div>
            <div class="timer">
                <div id="timer"></div>
            </div>
        </div>
        <div class="coming-soon-content">
            <div class="desc">
                {!! __('coming-soon.body') !!}
            </div>

    
        </div>
    </div>
@endsection

@push('after-scripts')
@if(config('main.coming_soon_status'))
    <script src="/plugins/countdown/jquery.plugin.min.js"></script>
    <script src="/plugins/countdown/jquery.countdown.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#timer').countdown({until: new Date('{{config('main.coming_soon_etd')}}') });
    });
    </script>
@endif
@endpush
