@extends('backend.layouts.default', [
    'boxedLayout' => false,
    'headerInverse' => false,
    'headerMenu' => false,
    'headerMegaMenu' => false,
    'bodyExtraClass' => '',
    'pageContainerExtraClass' => ' page-right-sidebar-collapsed',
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

@section('title', trans('settings.management'))

@section('page-header')
    <h1 class="page-header">
        {{ trans('settings.management') }}
    </h1>
@endsection

@php
    if (config('main.backend.template') == 'transparent') {
        $panel_bg = '';
    } else {
        $panel_bg = 'bg-silver';
    }
@endphp

@section('sidebar-right')
    <div class="card">
        <div class="panel-heading  height-50">
            <h4 class="card-title mb-0 flex-grow-1">{{ trans('history.backend.recent_history') }}</h4>
        </div>
        <div class="panel-body  {{ $panel_bg }}" id="history-content" style="padding-top:0">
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
        $(function() {
            setupHistory('Setting', '{{ route('admin.history.type') }}');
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
                        <h4 class="card-title mb-0 flex-grow-1 hidden-xs">{{ trans('settings.show') }}</h4>


                        <div class="pull-right">
                            <div class="btn-group pull-right m-r-10">
                                <a href="{{ route('admin.main.setting.edit') }}" class="btn btn-md btn-primary"><i
                                        class="fa fa-pencil-alt fa-lg" data-toggle="tooltip" data-placement="top"
                                        title="{{ trans('buttons.general.crud.edit') }}"></i>
                                    {{ trans('buttons.general.crud.edit') }}</a>


                            </div>
                            <div class="clearfix">

                            </div>
                        </div>

                        <div class="panel-heading-btn pull-right">
                            <a href="#" class="btn btn-icon btn-inverse" data-click="panel-expand"><i
                                    class="fa fa-expand"></i></a>
                        </div>

                    </div>


                    <div class="card-body">

                        <div role="tabpanel">

                            <ul class="nav nav-pills m-b-10" role="tablist">
                                <li role="presentation" class="nav-item">
                                    <a href="#company" aria-controls="company" role="tab" data-bs-toggle="tab"
                                        class="nav-link show active">{{ trans('settings.tabs.company') }}</a>
                                </li>
                                {{-- <li role="presentation" class="nav-item">
                                    <a href="#ttd" aria-controls="ttd" role="tab" data-bs-toggle="tab"
                                        class="nav-link show">{{ trans('settings.tabs.ttd') }}</a>
                                </li> --}}


                            </ul>
                            <div class="tab-content mt-3">
                                <div role="tabpanel" class="tab-pane mt-30 active" id="company">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <tbody>
                                              @foreach ($company as $item)
                                                @if ($item->type == 'file')
                                                  <tr>
                                                      <th> {{ trans('settings.' . $item->setting_name) }} </th>
                                                      <td> <img src="{{ $item->setting_value }}" alt="" width="50px"> </td>
                                                  </tr>
                                                @else
                                                  <tr>
                                                      <th> {{ trans('settings.' . $item->setting_name) }} </th>
                                                      <td> {{ $item->setting_value }} </td>
                                                  </tr>
                                                @endif
                                              @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                                <div role="tabpanel" class="tab-pane mt-30" id="ttd">
                                  <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <tbody>
                                          @foreach ($ttd as $item)
                                            <tr>
                                                <th> {{ trans('settings.' . $item->setting_name) }} </th>
                                                <td> {{ $item->setting_value }} </td>
                                            </tr>
                                          @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end hidden-print">
                            <a href="{{ route('admin.main.setting.index') }}"
                                class="btn btn-light">{{ trans('buttons.general.back') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
