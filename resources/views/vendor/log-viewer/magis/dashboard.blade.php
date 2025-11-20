@extends('backend.layouts.default')

@section('title', __('menus.backend.log-viewer.main'))

@section('page-header')
<h1 class="page-header">{{ __('menus.backend.log-viewer.main')}} <small>{{ __('menus.backend.log-viewer.dashboard')}}</small></h1>
@endsection

@push('after-styles')
<link href="/css/backend/logs.css" rel="stylesheet">
@endpush

@section('content')
<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-header align-items-center d-flex ">
                <h4 class="card-title mb-0 flex-grow-1 hidden-xs">{{ __('menus.backend.log-viewer.dashboard')}}</h4>
                

            </div>
            <div class="card-body">
                <div class="row">
                    @if (! count($percents))
                    <div class="col-md-12">
                        {{__('menus.backend.log-viewer.no-statistics')}}
                    </div>
                    @else
                    <div class="col-md-4 col-sm-8 col-xs-12">
                        <canvas id="stats-doughnut-chart" height="300"></canvas>
                    </div>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                            <div class="row">
                                @foreach($percents as $level => $item)
                                <div class="col-md-4">
                                    <div class="widget widget-stats level level-{{ $level }} {{ $item['count'] === 0 ? 'level-empty' : '' }}">
                                        <div class="stats-icon stats-icon-lg"> {!! log_styler()->icon($level) !!}</div>
                                        <div class="stats-title">{{ $item['name'] }}</div>
                                        <div class="stats-number">{{ $item['count'] }}</div>
                                        <div class="stats-progress progress">
                                            <div class="progress-bar" style="width: {!! $item['percent'] !!}%;"></div>
                                        </div>

                                    </div>
                                </div>


                                @endforeach
                            </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>



@endsection


@push('after-scripts')

    <script src="/plugins/chart-js/Chart.min.js"></script>
    <script>
        Chart.defaults.global.responsive      = true;
        Chart.defaults.global.scaleFontFamily = "'Source Sans Pro'";
        Chart.defaults.global.animationEasing = "easeOutQuart";
    </script>

    <script>
        $(function() {
            new Chart($('canvas#stats-doughnut-chart'), {
                type: 'doughnut',
                data: {!! $chartData !!},
                options: {
                    legend: {
                        position: 'bottom'
                    }
                }
            });
        });
    </script>
@endpush
