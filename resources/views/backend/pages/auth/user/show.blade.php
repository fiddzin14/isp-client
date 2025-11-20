@extends('backend.layouts.default',[
    'boxedLayout' => false,
    'headerInverse' => false,
    'headerMenu' => false,
    'headerMegaMenu' => false,
    'bodyExtraClass' => '',
    'sidebarHide' => false,
    'sidebarTwo' => true,
    'sidebarSearch' => false,
    'topMenu' => false,

    'sidebarRight' => false,
    'sidebarLight' => false,
    'sidebarWide' => false,
    'sidebarHide' => false,
    'sidebarMinified' => false,
    'contentFullHeight' => null,
    'contentFullWidth' => null,
    'contentInverseMode' => null,
])

@section('title', __('labels.backend.access.users.management') . ' - ' . __('labels.backend.access.users.view'))

@section('page-header')
<h1 class="page-header">
    {{ trans('labels.backend.access.users.management') }}
    <small class="hidden-xs">{{ trans('labels.backend.access.users.view') }}</small>
</h1>
@endsection

@section('breadcrumb-links')
    @include('backend.pages.auth.user.includes.breadcrumb-links')
@endsection

@php
if(config('main.backend.template') == 'transparent') {
    $panel_bg= '';
} else {
    $panel_bg= 'bg-silver';
}
@endphp

@section('sidebar-right')
<div class="card">
  <div class="panel-heading  height-50">
    <h4 class="card-title mb-0 flex-grow-1">{{ trans('history.backend.recent_history') }}</h4>
  </div>
  <div class="panel-body  {{$panel_bg}}" id="history-content" style="padding-top:0">
    {{ trans('history.backend.none') }}
  </div>
</div>
@endsection

@push('after-styles')
<link href="/css/backend/right-timeline.css" rel="stylesheet" />
@endpush

@push('after-scripts')
<script src="/js/backend/history.js"></script>
<script>
    $(function () {
        setupHistory('User','{{ route('admin.history.entity') }}', {{$user->getKey()}});
        loadHistory();
    });
</script>
@endpush

@section('content')
<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="panel">
            <div class="card">
                <div class="card-header align-items-center d-flex ">
                    <h4 class="card-title mb-0 flex-grow-1 hidden-xs">{{ trans('labels.backend.access.users.view') }}</h4>
                    
                    {{--@include('backend.pages.access.includes.partials.user-header-buttons')--}}
                </div>
                <div class="card-body">

                    <div role="tabpanel">

                        <!-- Nav pills -->
                        <ul class="nav nav-pills m-b-10" role="tablist">
                            <li role="presentation" class="nav-item">
                                <a href="#overview" aria-controls="overview" role="tab" data-toggle="tab" class="nav-link active show">{{ trans('labels.backend.access.users.tabs.titles.overview') }}</a>
                            </li>

                            {{-- <li role="presentation">
                                <a href="#audit" aria-controls="audit" role="tab" data-toggle="tab" class="nav-link">{{ trans('labels.backend.access.users.tabs.titles.audit') }}</a>
                            </li> --}}
                        </ul>

                        <div class="tab-content">

                            <div role="tabpanel" class="tab-pane mt-30 active" id="overview">
                                @include('backend.pages.auth.user.show.tabs.overview')
                            </div><!--tab overview profile-->

{{--
                            <div role="tabpanel" class="tab-pane mt-30" id="audit">
                                @include('backend.pages.auth.user.show.tabs.audit')
                            </div><!--tab panel audit--> --}}

                        </div><!--tab content-->

                    </div><!--tab panel-->

                </div>

                <div class="card-footer text-end">
                        <a href="{{ route('admin.auth.user.index') }}" class="btn btn-light">{{ trans('buttons.general.back')}}</a>
                </div>

            </div>
        </div>
    </div>
</div>
    @endsection



