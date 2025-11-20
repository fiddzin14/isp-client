@extends('frontend.layouts.default',[
    'boxedLayout' => false,
    'headerInverse' => false,
    'headerMenu' => null,
    'headerMegaMenu' => false,
    'bodyExtraClass' => '',
    'sidebarHide' => true,
    'sidebarTwo' => false,
    'sidebarSearch' => false,
    

    'sidebarRight' => false,
    'sidebarLight' => false,
    'sidebarWide' => false,
    'sidebarHide' => true,
    'sidebarMinified' => false,
    'contentFullHeight' => false,
    'contentFullWidth' => null,
    'contentInverseMode' => null,

    'hideMenu' => true,
])

@section('title', 'Cookie Policy' )

@push('after-styles')
@endpush

@section('content')
write your Cookie Policy here...
@endsection
