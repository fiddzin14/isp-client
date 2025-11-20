@extends('frontend.layouts.default',[
    'boxedLayout' => false,
    'headerInverse' => false,
    'headerMenu' => false,
    'headerMegaMenu' => false,
    'bodyExtraClass' => '',
    'sidebarHide' => false,
    'sidebarTwo' => false,
    'sidebarSearch' => false,
    'topMenu' => true,

    'sidebarRight' => false,
    'sidebarLight' => false,
    'sidebarWide' => false,
    'sidebarHide' => true,
    'sidebarMinified' => false,
    'contentFullHeight' => null,
    'contentFullWidth' => null,
    'contentInverseMode' => null,
])

@section('title', __('navs.frontend.dashboard') )

@push('after-styles')
<style>
#content {
     background: url(/img/cover/cover-scrum-board.png) no-repeat fixed;
     background-size: 360px;
     background-position: bottom right;
     overflow-x: hidden;
}
</style>
@endpush

@section('content')
<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <strong>@lang('strings.frontend.dashboard.welcome') {{ $logged_in_user->name }}!</strong>
            </div>
            <div class="card-body">
                {!! __('strings.frontend.welcome') !!}
            </div>
        </div>
    </div>
</div>
@endsection
