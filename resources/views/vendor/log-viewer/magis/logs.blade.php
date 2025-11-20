@extends('backend.layouts.default')

@section('title', __('menus.backend.log-viewer.main'))

@section('page-header')
<h1 class="page-header">{{ __('menus.backend.log-viewer.main')}}<small>{{ __('menus.backend.log-viewer.logs')}}</small></h1>
@endsection

@push('after-styles')
<link href="{{ asset('css/backend/logs.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-header align-items-center d-flex ">
                <h4 class="card-title mb-0 flex-grow-1 hidden-xs">{{ trans('menus.backend.log-viewer.logs') }}</h4>
                

            </div>
            <div class="card-body">
                @include('backend.includes.component.messages')


            {!! $rows->render() !!}

            <div class="table-responsive">
                <table class="table table-bordered dt-responsive nowrap table-striped align-middle table-stats">
                    <thead>
                        <tr>
                            @foreach($headers as $key => $header)
                            <th class="{{ $key == 'date' ? 'text-left' : 'text-center' }}">
                                @if ($key == 'date')
                                    <div class="label label-info">{{ $header }}</div>
                                @else
                                    <div class="level level-{{ $key }}">
                                        {{-- log_styler()->icon($key) . ' ' . $header --}}
                                        {!! log_styler()->icon($key)!!}
                                        <span class="d-none d-md-block">{{ $header }}</span>
                                    </div>
                                @endif
                            </th>
                            @endforeach
                            <th class="text-right" style="min-width:120px">{{__('logs.actions')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($rows))
                            @foreach($rows as $date => $row)
                            <tr>
                                @foreach($row as $key => $value)
                                <td class="{{ $key == 'date' ? 'text-left' : 'text-center' }}">
                                    @if ($key == 'date')
                                        <span class="label label-primary">{{ $value }}</span>
                                    @elseif ($value == 0)
                                        <span class="level level-empty">{{ $value }}</span>
                                    @else
                                        <a href="{{ route('log-viewer::logs.filter', [$date, $key]) }}">
                                            <span class="level level-{{ $key }}">{{ $value }}</span>
                                        </a>
                                    @endif
                                </td>
                                @endforeach
                                <td class="text-right">
                                    <a href="{{ route('log-viewer::logs.show', [$date]) }}" class="btn btn-xs btn-info">
                                        <i class="fa fa-search"></i>
                                    </a>
                                    <a href="{{ route('log-viewer::logs.download', [$date]) }}" class="btn btn-xs btn-success">
                                        <i class="fa fa-download"></i>
                                    </a>
                                    <a href="#" id="delete-log-link" class="btn btn-xs btn-danger" data-log-date="{{ $date }}">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr><td colspan="{!! count($headers) !!}">{{__('logs.empty')}}</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>

            {!! $rows->render() !!}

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
                <input type="hidden" name="date" value="">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ __('menus.backend.log-viewer.deletemodaltitle') }}</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">{{ __('buttons.general.cancel') }}</button>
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

            $(document).on("click", "#delete-log-link", function (event) {
                event.preventDefault();
                var date = $(this).data('log-date');
                deleteLogForm.find('input[name=date]').val(date);
                deleteLogModal.find('.modal-body p').html('{!! __('menus.backend.log-viewer.deletemodaltext')!!}');
                deleteLogModal.modal('show');
            });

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
                            location.reload();
                        }
                        else {
                            alert('AJAX ERROR ! Check the console !');
                            // console.error(data);
                        }
                    },
                    error: function(xhr, textStatus, errorThrown) {
                        alert('AJAX ERROR ! Check the console !');
                        // console.error(errorThrown);
                        submitBtn.button('reset');
                    }
                });

                return false;
            });

            deleteLogModal.on('hidden.bs.modal', function(event) {
                deleteLogForm.find('input[name=date]').val('');
                deleteLogModal.find('.modal-body p').html('');
            });
        });
    </script>
@endpush
