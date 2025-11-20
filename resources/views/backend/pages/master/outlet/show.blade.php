@extends('backend.layouts.default', [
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

@section('title', trans('outlet.management'))

@section('page-header')
    <h1 class="page-header d-print-none">
        {{ trans('outlet.management') }}
        <small class="hidden-xs">{{ trans('outlet.show') }}</small>
    </h1>
@endsection

@section('sidebar-right')
    <div class="card">
        <div class="panel-heading  height-50">
            <h4 class="card-title mb-0 flex-grow-1">{{ trans('history.backend.recent_history') }}</h4>
        </div>
        <div class="panel-body bg-silver" id="history-content" style="padding-top:0">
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
            setupHistory('Outlet', '{{ route('admin.history.entity') }}', {{ $outlet->getKey() }});
            loadHistory();
        });
    </script>
@endpush

@section('content')
    <div class="row">
        <div class="col-md-12 ui-sortable">
            <div class="panel">
                <div class="card">
                    <div class="card-header align-items-center d-flex align-items-center d-flex d-print-none">
                        <h4 class="card-title mb-0 flex-grow-1">{{ $outlet->outlet_code }}</h4>


                        <div class="pull-right">

                            <div class="d-none d-sm-block btn-group pull-right m-r-10">

                                @canany(['manage outlet', 'edit outlet'])

                                    <a href="{{ route('admin.master.outlet.edit', $outlet) }}" class="btn btn-md btn-primary"><i
                                            class="fa fa-pencil-alt fa-lg" data-toggle="tooltip" data-placement="top"
                                            title="{{ trans('buttons.general.crud.edit') }}"></i>
                                        {{ trans('buttons.general.crud.edit') }}</a>
                                @endcan
                                <a href="{{ route('admin.master.outlet.print', $outlet) }}" data-id="print-link"
                                    id="print-link" class="btn btn-md btn-success"><i class="fa fa-print"
                                        data-toggle="tooltip" data-placement="top"
                                        title="{{ trans('buttons.general.crud.print') }}"></i>
                                    {{ trans('buttons.general.crud.print') }}</a>
                                @canany(['manage outlet', 'destroy outlet'])
                                    <a href="{{ route('admin.master.outlet.destroy', $outlet) }}" data-id="delete-link"
                                        id="delete-link" class="btn btn-md btn-danger"><i class="fa fa-times fa-lg"
                                            data-toggle="tooltip" data-placement="top"
                                            title="{{ trans('buttons.general.crud.delete') }}"></i>
                                        {{ trans('buttons.general.crud.delete') }}</a>
                                @endcan
                            </div>

                            <div class="d-block d-sm-none btn-group pull-right m-r-10">

                                @canany(['manage outlet', 'edit outlet'])

                                    <a href="{{ route('admin.master.outlet.edit', $outlet) }}" class="btn btn-md btn-primary"><i
                                            class="fa fa-pencil-alt fa-lg" data-toggle="tooltip" data-placement="top"
                                            title="{{ trans('buttons.general.crud.edit') }}"></i>
                                        {{ trans('buttons.general.crud.edit') }}</a>
                                @endcan
                                <a href="{{ route('admin.master.outlet.print', $outlet) }}" data-id="print-link"
                                    id="print-link" class="btn btn-md btn-success"><i class="fa fa-print"
                                        data-toggle="tooltip" data-placement="top"
                                        title="{{ trans('buttons.general.crud.print') }}"></i>
                                    {{ trans('buttons.general.crud.print') }}</a>
                                @canany(['manage outlet', 'destroy outlet'])
                                    <a href="{{ route('admin.master.outlet.destroy', $outlet) }}" data-id="delete-link"
                                        id="delete-link" class="btn btn-md btn-danger"><i class="fa fa-times fa-lg"
                                            data-toggle="tooltip" data-placement="top"
                                            title="{{ trans('buttons.general.crud.delete') }}"></i>
                                        {{ trans('buttons.general.crud.delete') }}</a>
                                @endcan
                            </div>


                            <div class="clearfix">

                            </div>
                        </div>

                        {{-- <div class="panel-heading-btn pull-right">
                            <a href="#" class="btn btn-icon btn-inverse" data-click="panel-expand"><i
                                    class="fa fa-expand"></i></a>
                        </div> --}}

                    </div>


                    <div class="card-body">

                        <div role="tabpanel">

                            <!-- Nav pills -->
                            <ul class="nav nav-pills m-b-10" role="tablist">
                                <li role="presentation" class="nav-item">
                                    <a href="#overview" aria-controls="overview" role="tab" data-toggle="tab"
                                        class="nav-link show active">{{ trans('outlet.tabs.overview') }}</a>
                                </li>


                            </ul>
                            <div class="tab-content mt-3">

                                <div role="tabpanel" class="tab-pane mt-30 active" id="overview">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <tbody>
                                                <tr>
                                                    <th>{{ trans('outlet.outlet_code') }}</th>
                                                    <td>{{ $outlet->outlet_code }}</td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.outlet_name') }} </th>
                                                    <td> {{ $outlet->outlet_name }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.manager') }} </th>
                                                    <td> {{ $outlet->manager }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.pic') }} </th>
                                                    <td> {{ $outlet->pic }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.pic_contact') }} </th>
                                                    <td> {{ $outlet->pic_contact }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.email') }} </th>
                                                    <td> {{ $outlet->email }} </td>
                                                </tr>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.outlet_type') }} </th>
                                                    <td> {{ $outlet->outlet_type }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.address') }} </th>
                                                    <td> {{ $outlet->address }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.province') }} </th>
                                                    <td> {{ $outlet->province }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.city') }} </th>
                                                    <td> {{ $outlet->city }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.kecamatan') }} </th>
                                                    <td> {{ $outlet->kecamatan }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.kelurahan') }} </th>
                                                    <td> {{ $outlet->kelurahan }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.kode_pos') }} </th>
                                                    <td> {{ $outlet->kode_pos }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.longitude') }} </th>
                                                    <td> {{ $outlet->longitude }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.latitude') }} </th>
                                                    <td> {{ $outlet->latitude }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.description') }} </th>
                                                    <td> {{ $outlet->description }} </td>
                                                </tr>
                                                <tr>
                                                    <th> {{ trans('outlet.is_active') }} </th>
                                                    <td>{!! $outlet->status_label !!} </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>



                            </div>



                        </div>
                        <div class="card-footer text-end d-print-none d-print-none">
                            <a href="{{ route('admin.master.outlet.index') }}"
                                class="btn btn-light">{{ trans('buttons.general.back') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- PRINT MODAL --}}
    <div id="print-modal" class="modal fade">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body" style="width:100%">
                    <p></p>
                </div>
                <div class="modal-footer d-print-none" style="width:100%">
                    <button type="button" class="btn btn-sm btn-light"
                        data-bs-dismiss="modal">{{ trans('buttons.general.cancel') }}</button>
                    <button type="button" class="btn btn-sm btn-success" onclick="window.print()"><i
                            class="fa fa-print text-white t-plus-1 fa-fw fa-lg"></i>
                        {{ trans('buttons.general.print') }}</a></button>
                </div>
            </div>
        </div>
    </div>

    @canany(['manage outlet', 'destroy outlet'])
        {{-- DELETE MODAL --}}
        <div id="delete-modal" class="modal fade">
            <div class="modal-dialog">
                <form id="delete-form" action="" method="POST">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="id" value="">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">{{ trans('outlet.deletemodaltitle') }}</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                
                            </button>
                        </div>
                        <div class="modal-body">
                            <p></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-light"
                                data-bs-dismiss="modal">{{ trans('buttons.general.cancel') }}</button>
                            <button type="submit" class="btn btn-sm btn-danger"
                                data-loading-text="Loading&hellip;">{{ trans('buttons.general.crud.delete') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endcan

    {{-- INFO MODAL --}}
    <div id="info-modal" class="modal fade">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ trans('outlet.infomodaltitle') }}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-info"
                        data-bs-dismiss="modal">{{ trans('buttons.general.ok') }}</button>
                </div>
            </div>
            </form>
        </div>
    </div>

@endsection


@push('after-scripts')
    <script>
        $(function() {
            var printModal = $('div#print-modal');
            $(document).on("click", "#print-link", function(event) {
                event.preventDefault();
                var itemid = $(this).data('id');
                var target = $(this).attr('href');
                $.get(target, function(data, status, xhr) {
                    if (data != null) {
                        printModal.find('.modal-body p').html(data);
                    }
                });
                printModal.modal('show');
            });

            @canany(['manage outlet', 'destroy outlet'])
                var deleteModal = $('div#delete-modal'),
                    deleteForm = $('form#delete-form'),
                    submitBtn = deleteForm.find('button[type=submit]');

                $(document).on("click", "#delete-link", function(event) {
                    event.preventDefault();
                    var itemid = $(this).data('id');
                    var target = $(this).attr('href');
                    deleteForm.attr('action', target);
                    deleteForm.find('input[name=id]').val(itemid);
                    deleteModal.find('.modal-body p').html('{{ trans('outlet.deletemodalconfirm') }}');
                    submitBtn.show();
                    deleteModal.modal('show');
                });

                deleteForm.submit(function(event) {
                    event.preventDefault();
                    submitBtn.button('loading');
                    $.ajax({
                        url: $(this).attr('action'),
                        type: $(this).attr('method'),
                        dataType: 'json',
                        data: $(this).serialize(),
                        success: function(data) {
                            submitBtn.button('reset');
                            deleteModal.modal('hide');

                            $('div#info-modal').find('.modal-body p').html(
                                '{{ trans('outlet.alert.deleted') }}');
                            $('div#info-modal').modal('show');

                            setTimeout(function() {
                                location.replace(
                                    '{{ route('admin.master.outlet.index') }}');
                            }, 3000);


                        },
                        error: function(xhr, err) {
                            deleteModal.modal('hide');
                            submitBtn.button('reset');

                            $('div#info-modal').find('.modal-body p').html(
                                '{{ trans('outlet.alert.delete_error') }}');
                            $('div#info-modal').modal('show');
                        },
                    });
                    return false;
                });
            @endcan

        });
    </script>
@endpush
