@extends('backend.layouts.default', [
    'boxedLayout' => false,
    'headerInverse' => false,
    'headerMenu' => false,
    'headerMegaMenu' => false,
    'bodyExtraClass' => '',
    'sidebarHide' => false,
    'sidebarTwo' => false,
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

@push('before-styles')
    <link href="/plugins/datatables/datatables.min.css" rel="stylesheet" />
    <link href="/plugins/datatables/bootstrap/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <link href="/plugins/datatables/select/css/select.bootstrap.min.css" rel="stylesheet" />
    <link href="/plugins/datatables/responsive/css/responsive.bootstrap4.min.css" rel="stylesheet" />
@endpush

@push('after-styles')
    {{-- <link href="/css/backend/dt-index.css" rel="stylesheet" />
    <link href="/css/backend/right-timeline.css" rel="stylesheet" /> --}}
@endpush

@section('page-header')
    <h1 class="page-header d-print-none">{{ trans('outlet.management') }}
        <small class="hidden-xs">{{ trans('outlet.index') }}</small>
    </h1>
@endsection

@section('sidebar-right')
    <div class="card">
        <div class="panel-heading  height-50">
            <h4 class="card-title mb-0 flex-grow-1">{{ trans('history.backend.recent_history') }}</h4>
        </div>
        <div class="panel-body bg-silver" id="history-content">
            {{ trans('history.backend.none') }}
        </div>
    </div>
@endsection

@section('content')
    <div class="row d-print-none">
        <div class="col-md-12 ui-sortable">
            <div class="card">
                <div class="card-header align-items-center d-flex align-items-center d-flex d-print-none">
                    <h4 class="card-title mb-0 flex-grow-1">{{ trans('outlet.index') }}</h4>

                    @canany(['manage outlet', 'create outlet'])
                        <div class="pull-right m-r-5 d-none d-md-block">
                            <div class="btn-group pull-right">
                                <a href="{{ route('admin.master.outlet.create') }}" class="btn btn-md btn-primary"><i
                                        class="fa fa-plus-square fa-lg" data-toggle="tooltip" data-placement="top"
                                        title="{{ trans('buttons.general.crud.create') }}"></i>
                                    {{ trans('outlet.header-new') }}</a>
                            </div>
                            <div class="clearfix"></div>
                        </div>

                        <div class="m-r-5 d-block d-md-none">
                            <a href="{{ route('admin.master.outlet.create') }}" class="btn btn-md btn-primary"><i
                                    class="fa fa-plus-square fa-lg" data-toggle="tooltip" data-placement="top"
                                    title="{{ trans('buttons.general.crud.create') }}"></i></a>
                        </div>
                    @endcan

                    {{-- <div class="panel-heading-btn">
                        <a href="#" class="btn btn-icon btn btn-success" data-click="panel-reload"><i
                                class="fa fa-sync"></i></a>
                        <a href="#" class="btn btn-icon btn-inverse" data-click="panel-expand"><i
                                class="fa fa-expand"></i></a>
                    </div> --}}

                </div>

                @include('backend.includes.component.messages')

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="data-tables" class="table table-bordered dt-responsive nowrap table-striped align-middle">
                            <thead>
                                <tr>
                                    <th width="15px" data-priority="1">#</th>
                                    <th width="15px" class="select-checkbox"><input id="dt_checkbox" type="checkbox"
                                            data-priority="2"></th>
                                    <th>{{ trans('outlet.outlet_code') }}</th>
                                    <th>{{ trans('outlet.outlet_name') }}</th>
                                    <th>{{ trans('outlet.manager') }}</th>
                                    <th>{{ trans('outlet.pic') }}</th>
                                    <th>{{ trans('outlet.pic_contact') }}</th>
                                    <th>{{ trans('outlet.email') }}</th>
                                    <th>{{ trans('outlet.address') }}</th>
                                    <th>{{ trans('outlet.no_telp') }}</th>
                                    <th>{{ trans('outlet.outlet_type') }}</th>
                                    {{-- <th>{{ trans('outlet.province') }}</th>
                                    <th>{{ trans('outlet.city') }}</th>
                                    <th>{{ trans('outlet.kecamatan') }}</th>
                                    <th>{{ trans('outlet.kelurahan') }}</th>
                                    <th>{{ trans('outlet.kode_pos') }}</th>
                                    <th>{{ trans('outlet.longitude') }}</th>
                                    <th>{{ trans('outlet.latitude') }}</th>
                                    <th>{{ trans('outlet.description') }}</th>
                                    <th>{{ trans('outlet.reff_code') }}</th> --}}
                                    <th>{{ trans('outlet.is_active') }}</th>
                                    {{-- <th>{{ trans('outlet.foto') }}</th> --}}
                                    <th style="min-width: 120px" data-priority="4">{{ trans('labels.general.actions') }}
                                    </th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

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


    @canany(['manage outlet', 'delete outlet'])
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

        {{-- BATCH DELETE MODAL --}}
        <div id="batch-delete-modal" class="modal fade">
            <div class="modal-dialog">
                <form id="batch-delete-form" action="" method="POST">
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

    <div class="toolbar-data hide" id="toolbar-data">
        <form class="form-inline  m-b-10">
            {{-- -
        {{Form::selectEnableState('filter_status',null,['id'=>'filter_status','class' => 'form-control form-control-sm m-r-10'],true)}}
        - --}}
        </form>
    </div>
@endsection


@push('after-scripts')
    <script src="/plugins/datatables/jquery/jquery-3.7.0.min.js"></script>
    <script src="/plugins/datatables/datatables.min.js"></script>
    <script src="/plugins/datatables/select/js/dataTables.select.min.js"></script>
    <script src="/plugins/datatables/select/js/select.bootstrap.min.js"></script>
    {{-- <script src="/plugins/datatables/rowreorder/js/dataTables.rowReorder.min.js"></script> --}}
    <script src="/plugins/datatables/bootstrap/js/dataTables.bootstrap5.min.js"></script>
    <script src="/plugins/datatables/responsive/js/dataTables.responsive.min.js"></script>
    <script src="/plugins/datatables/responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="/plugins/datatables/buttons/js/buttons.dataTables.min.js"></script>
    <script src="/plugins/datatables/buttons/js/buttons.bootstrap.min.js"></script>
    <script src="/plugins/datatables/buttons/js/buttons.colVis.min.js"></script>
    <script src="/plugins/datatables/buttons/js/buttons.html5.min.js"></script>
    <script src="/plugins/datatables/buttons/js/buttons.print.min.js"></script>
    {{-- <script src="/plugins/datatables/pdfmake/pdfmake.min.js"></script>
    <script src="/plugins/datatables/pdfmake/vfs_fonts.js"></script>
    <script src="/plugins/datatables/jszip/jszip.min.js"></script> --}}
    {{-- <script src="/js/backend/history.js"></script>
    <script src="/js/backend/select.js"></script> --}}
    <script>
        $(function() {
            // setupHistory('Outlet', '{{ route('admin.history.type') }}');
            // loadHistory();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var t = $('#data-tables').DataTable({
                processing: false,
                serverSide: true,
                responsive: {
                    details: true,
                },
                autoWidth: false,
                select: {
                    style: 'multi',
                    selector: 'td:nth-child(2)',
                },
                {{-- -
            rowReorder: {
                selector: 'td:nth-child(3)',
            },

            stateSave: true,
            stateLoadCallback: function(settings) {
                var savedSettings = JSON.parse( localStorage.getItem( 'DataTables_' + settings.sInstance + '_' + window.location.pathname ));
                if (savedSettings != null){
                    if (typeof Cookies.get('outlet.filter.status') === 'undefined'){
                        Cookies.set('outlet.filter.status', $('#filter_status').val());
                    } else {
                        savedSettings.status = Number(Cookies.get('outlet.filter.status'));
                    }
                }
                return savedSettings;
            },
            - --}}
                dom: 'Bf<"toolbar">rtlip',
                buttons: [
                    @can('manage outlet')
                        {{-- -
                {
                    extend: 'selected',
                    className: 'btn btn-default btn-icon btn-success fa fa-check-circle text-white m-r-5 rounded-corner',
                    text: '',
                    action: function ( e, dt, button, config ) {
                        var result_array = [];
                        var selections = dt.rows({selected: true}).ids();
                        for ( var i=0, ien=selections.length ; i<ien ; i++ ) {
                            var rowData = Number(selections[i]);
                            result_array[i] = rowData;
                        }
                        $.ajax({
                            url:      '{{ route("admin.master.outlet.batch-publish") }}',
                            type:     'POST',
                            dataType: 'json',
                            data : {'ids' : JSON.stringify(result_array) },
                            success: function(data) {
                                $('div#info-modal').find('.modal-body p').html(data.message);
                                $('div#info-modal').modal('show');
                                t.draw();
                            },
                            error: function(xhr,err) {
                                $('div#info-modal').find('.modal-body p').html('{{trans('outlet.alert.publish_error')}}');
                                $('div#info-modal').modal('show');
                            },
                        });
                    }
                },

                {
                    extend: 'selected',
                    className: 'btn btn-default btn-icon btn-inverse fa fa-times-circle text-white m-r-5 rounded-corner',
                    text: '',
                    action: function ( e, dt, button, config ) {
                        var result_array = [];
                        var selections = dt.rows({selected: true}).ids();
                        for ( var i=0, ien=selections.length ; i<ien ; i++ ) {
                            var rowData = Number(selections[i]);
                            result_array[i] = rowData;
                        }
                        $.ajax({
                            url:      '{{ route("admin.master.outlet.batch-unpublish") }}',
                            type:     'POST',
                            dataType: 'json',
                            data : {'ids' : JSON.stringify(result_array) },
                            success: function(data) {
                                $('div#info-modal').find('.modal-body p').html(data.message);
                                $('div#info-modal').modal('show');
                                t.draw();
                            },
                            error: function(xhr,err) {
                                $('div#info-modal').find('.modal-body p').html('{{trans('outlet.alert.publish_error')}}');
                                $('div#info-modal').modal('show');
                            },
                        });
                    }
                },
                - --}} {
                            extend: 'selected',
                            className: 'btn btn-md btn-icon btn-danger fa fa-trash text-white m-r-10 rounded-corner f-w-600',
                            text: '',
                            action: function(e, dt, button, config) {
                                var result_array = [];
                                var selections = dt.rows({
                                    selected: true
                                }).ids();
                                for (var i = 0, ien = selections.length; i < ien; i++) {
                                    var rowData = selections[i];
                                    {{-- - var rowData =selections[i]; - --}}
                                    result_array[i] = rowData;
                                }

                                var deleteModal = $('div#batch-delete-modal'),
                                    deleteForm = $('form#batch-delete-form'),
                                    submitBtn = deleteForm.find('button[type=submit]');


                                deleteModal.find('.modal-body p').html(
                                    '{{ trans('outlet.batchdeletemodalconfirm') }}' + selections
                                    .length + ' ' + '{{ trans('outlet.plural') }}' + ' ?');

                                submitBtn.show();
                                deleteModal.modal('show');

                                deleteForm.submit(function(event) {
                                    event.preventDefault();
                                    submitBtn.button('loading');
                                    // deleteForm.attr('action',null);

                                    $.ajax({
                                        url: '{{ route('admin.master.outlet.batch-destroy') }}',
                                        type: 'POST',
                                        dataType: 'json',
                                        data: {
                                            'ids': JSON.stringify(result_array)
                                        },
                                        success: function(data) {
                                            submitBtn.button('reset');
                                            deleteModal.modal('hide');

                                            t.draw();

                                            $('div#info-modal').find(
                                                '.modal-body p').html(data
                                                .message);
                                            $('div#info-modal').modal('show');
                                        },
                                        error: function(xhr, err) {
                                            deleteModal.modal('hide');
                                            submitBtn.button('reset');

                                            $('div#info-modal').find(
                                                '.modal-body p').html(
                                                '{{ trans('outlet.alert.delete_error') }}'
                                                );
                                            $('div#info-modal').modal('show');
                                        },
                                    });

                                    //event.preventDefault();
                                    return false;

                                });
                            }
                        },
                    @endcan

                    {{-- -
                { extend: 'copy',
                    className: 'btn btn-md btn-icon bg-silver fa fa-copy text-white rounded-corner m-r-5' ,
                    exportOptions: {
                        columns: ':visible',
                    },
                    text: '',
                    title: '{{ trans('outlet.index') }}',
                },
                { extend: 'excel', className: 'btn btn-md btn-icon bg-lime fa fa-file-excel text-white rounded-corner m-r-5' ,
                    exportOptions: {
                        columns: ':visible'
                    },
                    text: '',
                    title: '{{ trans('outlet.index') }}',
                },
                { extend: 'pdf', className: 'btn btn-md btn-icon bg-red-lighter fa fa-file-pdf text-white rounded-corner m-r-5',
                    exportOptions: {
                        columns: ':visible'
                    },
                    text: '',
                    title: '{{ trans('outlet.index') }}',
                },
                { extend: 'print', className: 'btn btn-md btn-info btn-icon fa fa-print text-white rounded-corner m-r-5 f-w-600',
                    exportOptions: {
                        columns: ':visible'
                    },
                    autoPrint: true,
                    text: '',
                    title: '{{ trans('outlet.index') }}',
                },
                - --}} 
                    // {
                    //     extend: 'colvis',
                    //     className: 'btn btn-md btn-inverse btn-icon fa fa-tasks text-white rounded-corner f-w-600',
                    //     text: ''
                    // },
                ],
                ajax: {
                    url: '{{ route('admin.master.outlet.get') }}',
                    type: 'post',
                    data: function(d) {
                        if (typeof Cookies.get('outlet.filter.status') === 'undefined') {
                            d.status = $('#filter_status').val();
                        } else {
                            d.status = Number(Cookies.get('outlet.filter.status'));
                        }
                        return d;
                    },
                    error: function(xhr, err) {
                        $('div#info-modal').find('.modal-body p').html(
                            '{{ trans('outlet.error_get_data') }}');
                        $('div#info-modal').modal('show');
                    }
                },
                columns: [{
                        data: 'id',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: null,
                        defaultContent: ' ',
                        searchable: false,
                        sortable: false,
                        className: 'select-checkbox'
                    },
                    {
                        data: 'outlet_code',
                        name: 'outlet_code'
                    },
                    {
                        data: 'outlet_name',
                        name: 'outlet_name'
                    },
                    {
                        data: 'manager',
                        name: 'manager',
                    },
                    {
                        data: 'pic',
                        name: 'pic',
                    },
                    {
                        data: 'pic_contact',
                        name: 'pic_contact',
                    },
                    {
                        data: 'email',
                        name: 'email',
                    },
                    {
                        data: 'address',
                        name: 'address',
                    },
                    {
                        data: 'no_telp',
                        name: 'no_telp',
                    },
                    {
                        data: 'type_relation.type_name',
                        name: 'outlet_type',
                    },
                    // {
                    //     data: 'province',
                    //     name: 'province',
                    // },
                    // {
                    //     data: 'city',
                    //     name: 'city',
                    // },
                    // {
                    //     data: 'kecamatan',
                    //     name: 'kecamatan',
                    // },
                    // {
                    //     data: 'kelurahan',
                    //     name: 'kelurahan',
                    // },
                    // {
                    //     data: 'kode_pos',
                    //     name: 'kode_pos',
                    // },
                    // {
                    //     data: 'longitude',
                    //     name: 'longitude',
                    // },
                    // {
                    //     data: 'latitude',
                    //     name: 'latitude',
                    // },
                    // {
                    //     data: 'description',
                    //     name: 'description',
                    // },
                    {
                        data: 'is_active',
                        name: 'is_active'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        searchable: false,
                        sortable: false
                    }
                ],
                //rowId: 'id',
                rowId: 'index',
                order: [
                    [2, "asc"]
                ],
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                searchDelay: 1000,

                @if (Lang::locale() == 'id') @include('includes.component.dt-id') @endif

            });


            {{-- -
        $("div.toolbar").html($('#toolbar-data').html());
        if (typeof Cookies.get('outlet.filter.status') === 'undefined'){
            Cookies.set('outlet.filter.status', $('#filter_status').val());
        } else {
            $('#filter_status').val(Cookies.get('outlet.filter.status'));
        }
        $('#filter_status').on('change', function() {
            Cookies.set('outlet.filter.status', $(this).val());
            t.draw();
        });
        - --}}

            $('#dt_checkbox').on('click', function() {
                if ($('#dt_checkbox').is(':checked')) {
                    t.rows().select();
                } else {
                    t.rows().deselect();
                }
            });


            function updateCheckbox() {
                if (t.rows('.selected').data().length >= 1) {
                    $('#dt_checkbox').prop('checked', true);
                } else {
                    $('#dt_checkbox').prop('checked', false);
                }
            }
            t.on('select', function() {
                updateCheckbox();
            });
            t.on('deselect', function() {
                updateCheckbox();
            });
            t.on('draw', function() {
                updateCheckbox();
            });



            @canany(['manage outlet', 'delete outlet'])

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

                            $('#data-tables').DataTable().ajax.reload();
                            Swal.fire({
                                title: '{{ __('alerts.general.success') }}',
                                icon: "success",
                                showConfirmButton: true,
                                showCancelButton: false,
                                confirmButtonText: "OK",
                                timer: 5000,
                                text: '{{ __('outlet.alert.deleted') }}',
                            });
                            t.draw();

                        },
                        error: function(xhr, err) {
                            deleteModal.find('.modal-body p').html(
                                '<div class="alert alert-danger">{!! trans('outlet.alert.delete_error') !!}</div>'
                                );
                            submitBtn.button('reset');
                            submitBtn.hide();
                            t.draw();
                        },
                    });
                    return false;
                });
            @endcan

            var printModal = $('div#print-modal');
            $(document).on("click", "#print-link", function(event) {
                event.preventDefault();
                var itemid = $(this).data('id');
                var target = $(this).attr('href');
                $.get(target, function(data, status, xhr) {
                    if (data != null) {
                        printModal.find('.modal-body').html(data);
                    }
                });
                printModal.modal('show');
            });

            {{-- -
        $(document).on("click", "#publish-link", function (event) {
            event.preventDefault();
            var itemid = $(this).data('id');
            var target = $(this).attr('href');
            $.get(target, function(data,status,xhr) {
            });
            t.draw();
        });

        $(document).on("click", "#unpublish-link", function (event) {
            event.preventDefault();
            var itemid = $(this).data('id');
            var target = $(this).attr('href');
            $.get(target, function(data,status,xhr) {
            });
            t.draw();
        });

        - --}}

            $('#data-tables tbody').on('dblclick', 'tr', function() {
                location.replace('{{ route('admin.master.outlet.index') }}' + '/' + t.rows(this).data()[0]
                    .index);
            });

            {{-- -
        t.on( 'row-reorder', function ( e, diff, edit )
        {
            var result_array = [];
            for ( var i=0, ien=diff.length ; i<ien ; i++ ) {
                var rowData = t.row( diff[i].node ).data();
                $row = rowData['id'];
                $new_sort = diff[i].newPosition;
                var obj = { id: $row, sort: $new_sort};
                result_array[i] = obj;
            }

            if(result_array.length > 1) {
                $.ajax({
                    url:      '{{ route('admin.master.outlet.reorder') }}',
                    type:     'POST',
                    dataType: 'json',
                    data : {'orders' : JSON.stringify(result_array) },
                    success: function(data) {
                        //t.draw();
                    }
                });
            }

        });

        - --}}

            t.on('draw', function() {
                var PageInfo = t.page.info();
                t.column(0, {
                    page: 'current'
                }).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1 + PageInfo.start;
                    t.cell(cell).invalidate('dom');

                });
            });

            var search_value;
            var search_timeout = null;
            $('.dataTables_filter input')
                .off()
                .on('keyup', function(event) {
                    search_value = this.value.trim();
                    clearTimeout(search_timeout);
                    search_timeout = setTimeout(function() {
                        if (search_value.length >= 3) {
                            t.search(search_value).draw();
                        }
                    }, t.context[0].searchDelay);
                })
                .on('change', function(event) {
                    if (this.value == '') {
                        t.search('').draw();
                    }
                });

        });
    </script>
@endpush
