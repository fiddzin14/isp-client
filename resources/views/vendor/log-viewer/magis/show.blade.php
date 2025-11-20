@extends('backend.layouts.default')

@section('title', __('menus.backend.log-viewer.main'))

@section('page-header')
<h1 class="page-header">{{ __('menus.backend.log-viewer.main')}}<small>{{ __('menus.backend.log-viewer.logs')}} [{{ $log->date }}]</small></h1>
@endsection



@push('after-styles')
<link href="{{ asset('css/backend/logs.css')}}" rel="stylesheet">
<style>
.error {
    margin: 0 auto;
    height: auto;
    display: block;
}
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-header align-items-center d-flex ">
                <h4 class="card-title mb-0 flex-grow-1 hidden-xs">{{__('menus.backend.log-viewer.log')}} [{{ $log->date }}]</h4>
                

            </div>
            <div class="card-body">
                @include('backend.includes.component.messages')



                <div class="row">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="panel-heading"><i class="fa fa-fw fa-flag"></i> {{__('logs.levels')}}</div>
                            <ul class="list-group">
                                @foreach($log->menu() as $level => $item)
                                @if ($item['count'] === 0)
                                <a href="#" class="list-group-item disabled">
                                    <span class="badge">
                                        {{ $item['count'] }}
                                    </span>
                                    {!! $item['icon'] !!} {{ $item['name'] }}
                                </a>
                                @else
                                <a href="{{ $item['url'] }}" class="list-group-item {{ $level }}">
                                    <span class="badge level-{{ $level }}">
                                        {{ $item['count'] }}
                                    </span>
                                    <span class="level level-{{ $level }}">
                                        {!! $item['icon'] !!} {{ $item['name'] }}
                                    </span>
                                </a>
                                @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="card">
                            <div class="panel-heading">
                                {{__('logs.log_info')}}

                                <div class="group-btns pull-right">
                                    <a href="{{ route('log-viewer::logs.download', [$log->date]) }}" class="btn btn-xs btn-success">
                                        <i class="fa fa-download"></i> {{__('buttons.general.download')}}
                                    </a>
                                    <a href="#delete-log-modal" class="btn btn-xs btn-danger" data-toggle="modal">
                                        <i class="fa fa-trash-o"></i> {{__('buttons.general.crud.delete')}}
                                    </a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-condensed">
                                    <thead>
                                        <tr>
                                            <td>{{__('logs.file_path')}}</td>
                                            <td colspan="5">{{ $log->getPath() }}</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{__('logs.log_entries')}}</td>
                                            <td>
                                                <span class="label label-primary">{{ $entries->total() }}</span>
                                            </td>
                                            <td>{{__('logs.size')}}</td>
                                            <td>
                                                <span class="label label-primary">{{ $log->size() }}</span>
                                            </td>
                                            <td>{{__('logs.created_at')}}</td>
                                            <td>
                                                <span class="label label-primary">{{ $log->createdAt() }}</span>
                                            </td>
                                            <td>{{__('logs.updated_at')}}</td>
                                            <td>
                                                <span class="label label-primary">{{ $log->updatedAt() }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card">
                            @if ($entries->hasPages())
                            <div class="panel-heading">
                                {!! $entries->render() !!}

                                <span class="label label-info pull-right">
                                    Page {!! $entries->currentPage() !!} of {!! $entries->lastPage() !!}
                                </span>
                            </div>
                            @endif

                            <div class="table-responsive">
                                <table id="entries" class="table table-condensed">
                                    <thead>
                                        <tr>
                                            <th>ENV</th>
                                            <th style="width: 120px;">{{__('logs.level')}}</th>
                                            <th style="width: 65px;">{{__('logs.time')}}</th>
                                            <th>{{__('logs.header')}}</th>
                                            <th class="text-right">{{__('logs.actions')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($entries as $key => $entry)
                                        <tr>
                                            <td>
                                                <span class="label label-env">{{ $entry->env }}</span>
                                            </td>
                                            <td>
                                                <span class="level level-{{ $entry->level }}">
                                                    {!! $entry->level() !!}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="label label-default">
                                                    {{ $entry->datetime->format('H:i:s') }}
                                                </span>
                                            </td>
                                            <td>
                                                <p>{{ $entry->header }}</p>
                                            </td>
                                            <td class="text-right">
                                                @if ($entry->hasStack())
                                                <a class="btn btn-xs btn-default" role="button" data-toggle="collapse" href="#log-stack-{{ $key }}" aria-expanded="false" aria-controls="log-stack-{{ $key }}">
                                                    <i class="fa fa-toggle-on"></i> Stack
                                                </a>
                                                @endif
                                            </td>
                                        </tr>
                                        @if ($entry->hasStack())
                                        <tr>
                                            <td colspan="5" class="stack">
                                                <div class="stack-content collapse" id="log-stack-{{ $key }}">
                                                    {!! preg_replace("/\n/", '<br>', $entry->stack) !!}
                                                </div>
                                            </td>
                                        </tr>
                                        @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            @if ($entries->hasPages())
                            <div class="card-footer">
                                <span class="label label-info pull-right">
                                    Page {!! $entries->currentPage() !!} of {!! $entries->lastPage() !!}
                                </span>
                                {!! $entries->render() !!}

                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- DELETE MODAL --}}
<div id="delete-log-modal" class="modal fade">
    <div class="modal-dialog">
        <form id="delete-log-form" action="{{ route('log-viewer::logs.delete') }}" method="POST">
            <input type="hidden" name="_method" value="DELETE">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="date" value="{{ $log->date }}">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title">{{ __('menus.backend.log-viewer.deletemodaltitle') }}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>{!! __('menus.backend.log-viewer.deletemodaltext')!!}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-white " data-bs-dismiss="modal">{{ __('buttons.general.cancel') }}</button>
                    <button type="submit" class="btn btn-sm btn-danger" data-loading-text="Loading&hellip;">{{ __('buttons.general.crud.delete') }}</button>
                </div>


            </div>
        </form>
    </div>
</div>
@endsection

@push('after-scripts')
<script>
$(function () {
    var deleteLogModal = $('div#delete-log-modal'),
    deleteLogForm  = $('form#delete-log-form'),
    submitBtn      = deleteLogForm.find('button[type=submit]');

    deleteLogForm.submit(function(event) {
        event.preventDefault();
        submitBtn.button('loading');

        $.ajax({
            url:      $(this).attr('action'),
            type:     $(this).attr('method'),
            dataType: 'json',
            data:     $(this).serialize(),
            success: function(data) {
                submitBtn.button('reset');
                if (data.result === 'success') {
                    deleteLogModal.modal('hide');
                    location.replace("{{ route('log-viewer::logs.list') }}");
                }
                // else {
                //     alert('OOPS ! This is a lack of coffee exception !')
                // }
            },
            error: function(xhr, textStatus, errorThrown) {
                alert('AJAX ERROR ! Check the console !');
                // console.error(errorThrown);
                submitBtn.button('reset');
            }
        });

        return false;
    });
});
</script>
@endpush
