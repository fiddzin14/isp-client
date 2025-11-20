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

@section ('title', trans('labels.backend.access.roles.management'))

@push('before-styles')
<link href="/plugins/datatables/datatables.min.css" rel="stylesheet" />
<link href="/plugins/datatables/bootstrap/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
@endpush

@push('after-styles')
{{-- <link href="/css/backend/dt-index.css" rel="stylesheet" />
<link href="/css/backend/right-timeline.css" rel="stylesheet" /> --}}
@endpush

@section('page-header')
<h1 class="page-header">{{ trans('labels.backend.access.roles.management') }}
<small class="hidden-xs">{{ trans('labels.backend.access.roles.index') }}</small></h1>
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
    <div class="panel-heading " style="height: 53px">
        <h4 class="card-title mb-0 flex-grow-1">{{ trans('history.backend.recent_history') }}</h4>
    </div>
    <div class="panel-body {{$panel_bg}}" id="history-content">
        {{ trans('history.backend.none') }}
    </div>
</div>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 ui-sortable">
            <div class="card">
                <div class="card-header align-items-center d-flex ">
                    <h4 class="card-title mb-0 flex-grow-1 hidden-xs">{{ trans('menus.backend.access.roles.main') }}</h4>

                    <div class="pull-right m-r-5 d-none d-md-block">
                        <div class="btn-group pull-right">
                            <a href="{{ route('admin.auth.role.create') }}" class="btn btn-md btn-primary"><i class="fa fa-plus-square fa-lg" data-toggle="tooltip" data-placement="top" title="{{trans('buttons.general.crud.create')}}"></i>  {{trans('menus.backend.access.roles.create')}}</a>
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="m-r-5 d-block d-md-none">
                        <a href="{{ route('admin.auth.role.create') }}" class="btn btn-md btn-primary"><i class="fa fa-plus-square fa-lg" data-toggle="tooltip" data-placement="top" title="{{trans('buttons.general.crud.create')}}"></i></a>
                    </div>
                </div>

                @include('backend.includes.component.messages')

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="data-tables" class="table table-bordered dt-responsive nowrap table-striped align-middle">
                            <thead>
                                <tr>
                                    <th data-priority="1">#</th>
                                    <th data-priority="2">{{ trans('labels.backend.access.roles.table.role') }}</th>
                                    <th>{{ trans('labels.backend.access.roles.table.permissions') }}</th>
                                    <th>{{ trans('labels.backend.access.roles.table.number_of_users') }}</th>
                                    <!-- <th data-priority="5">{{ trans('labels.backend.access.roles.table.sort') }}</th> -->
                                    <th data-priority="3" style="min-width: 120px">{{ trans('labels.general.actions') }}</th>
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
                    <h4 class="modal-title">{{trans('labels.general.infomodaltitle')}}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-info" data-bs-dismiss="modal">{{trans('buttons.general.ok')}}</button>
                </div>
            </div>
        </div>
    </div>


    {{-- DELETE MODAL --}}
    <div id="delete-modal" class="modal fade">
        <div class="modal-dialog">
            <form id="delete-form" action="" method="POST">
                <input type="hidden" name="_method" value="DELETE">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="id" value="">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{__('alerts.backend.roles.modal.delete.title')}}</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">{{__('buttons.general.cancel')}}</button>
                        <button type="submit" class="btn btn-sm btn-danger" data-loading-text="&hellip;">{{__('buttons.general.crud.delete')}}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('after-scripts')
<script src="/plugins/datatables/jquery/jquery-3.7.0.min.js"></script>
<script src="/plugins/datatables/datatables.min.js"></script>
<script src="/plugins/datatables/bootstrap/js/dataTables.bootstrap5.min.js"></script>
<script src="/plugins/datatables/responsive/js/dataTables.responsive.min.js"></script>
<script src="/plugins/datatables/responsive/js/responsive.bootstrap5.min.js"></script>
<script src="/plugins/datatables/buttons/js/buttons.dataTables.min.js"></script>
<script src="/plugins/datatables/buttons/js/buttons.bootstrap.min.js"></script>
<script src="/plugins/datatables/buttons/js/buttons.colVis.min.js"></script>
<script src="/plugins/datatables/buttons/js/buttons.html5.min.js"></script>
<script src="/plugins/datatables/buttons/js/buttons.print.min.js"></script>
<script src="/plugins/datatables/pdfmake/pdfmake.min.js"></script>
<script src="/plugins/datatables/pdfmake/vfs_fonts.js"></script>
<script src="/plugins/datatables/jszip/jszip.min.js"></script>
<script src="/js/backend/history.js"></script>

<script>
$(function () {
    setupHistory('Role','{{ route('admin.history.type') }}');
    loadHistory();

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var t = $('#data-tables').DataTable({
        dom: 'lfrtip',
        processing: true,
        serverSide: true,
        autoWidth: false,
        responsive: {
            details: true,
        },
        stateSave: true,
        dom: 'Bf<"toolbar">rtlip',
        buttons: [

            { extend: 'copy',
                className: 'btn-md btn-icon btn-info fa fa-copy text-white mr-3' ,
                exportOptions: {
                    columns: ':visible',
                },
                text: '',
                title: '{{ trans('labels.backend.access.roles.management') }}',
            },
            { extend: 'excel', className: 'btn-md btn-icon btn-success fa fa-file-excel text-white mr-3' ,
                exportOptions: {
                    columns: ':visible'
                },
                text: '',
                title: '{{ trans('labels.backend.access.roles.management') }}',
            },
            { extend: 'pdf', className: 'btn-md btn-icon btn-danger fa fa-file-pdf text-white mr-3',
                exportOptions: {
                    columns: ':visible'
                },
                text: '',
                title: '{{ trans('labels.backend.access.roles.management') }}',
            },
            { extend: 'print', className: 'btn-md btn-info btn-icon fa fa-print text-white mr-3 f-w-600',
                exportOptions: {
                    columns: ':visible'
                },
                autoPrint: false,
                text: '',
                title: '{{ trans('labels.backend.access.roles.management') }}',
            },
            
        ],
        ajax: {
            url: '{{ route("admin.auth.role.get") }}',
            type: 'post',
            error: function (xhr, err) {
                $('div#info-modal').find('.modal-body p').html('{{trans('exceptions.backend.access.roles.error_get_data')}}');
                $('div#info-modal').modal('show');
            }
        },
        columns: [
            {data: 'id', name: 'id', searchable: false, sortable: false},
            {data: 'name', name: 'name'},
            {data: 'permissions', name: 'permissions', searchable: false, sortable: false},
            {data: 'users', name: 'users', searchable: false, sortable: false},
            {data: 'actions', name: 'actions', searchable: false, sortable: false}
        ],
        rowId: 'index',
        order: [[0, "asc"]],
        lengthMenu:  [[10, 25, 50, 100, -1], [10, 25, 50, 100, "*"]],
        searchDelay: 1500,
        language: {
                processing: " "
        },
        @if(Lang::locale() == 'id')
            @include('includes.component.dt-id')
        @endif
    });

    var deleteModal = $('div#delete-modal'),
    deleteForm  = $('form#delete-form'),
    submitBtn      = deleteForm.find('button[type=submit]');

    $(document).on("click", "#delete-link", function (event) {
        event.preventDefault();
        var itemid = $(this).data('id');
        var target = $(this).attr('href');
        deleteForm.attr('action',target);
        deleteForm.find('input[name=id]').val(itemid);
        deleteModal.find('.modal-body p').html('{!!__('alerts.backend.roles.modal.delete.text')!!}');
        submitBtn.show();
        deleteModal.modal('show');
    });

    deleteForm.submit(function(event) {
        event.preventDefault();
        submitBtn.button('loading');
        $.ajax({
            url:      $(this).attr('action'),
            type:     $(this).attr('method'),
            dataType: 'json',
            data:     $(this).serialize(),
            success: function(data) {
                submitBtn.button('reset');
                deleteModal.modal('hide');
                $('#roles-table').DataTable().ajax.reload();
                $.gritter.add({
                    title: '{{__('alerts.general.success')}}',
                    text: '{{__('alerts.backend.roles.deleted')}}',
                });
                t.draw();
            },
            error: function() {
                deleteModal.find('.modal-body p').html('<div class="alert alert-danger">{!! trans('alerts.backend.roles.modal.delete.error') !!}</div>');
                submitBtn.button('reset');
                submitBtn.hide();
                t.draw();
            }
        });
        return false;
    });

    t.on('dblclick','tr',function() {
        location.replace('{{route("admin.auth.role.index")}}' + '/' + t.rows(this).data()[0].id + '/edit');
    });

    //line numbers
    t.on('draw',function() {
        var PageInfo = t.page.info();
        t.column(0, { page: 'current' }).nodes().each( function (cell, i) {
            cell.innerHTML = i + 1 + PageInfo.start;
            t.cell(cell).invalidate('dom');
        });
    });

    var search_value;
    var search_timeout=null;
    $('.dataTables_filter input')
    .off()
    .on('keyup', function(event) {
            search_value=this.value.trim();
            clearTimeout(search_timeout);
            search_timeout=setTimeout(function(){
                if((search_value.length >= 3) || search_value.length == 0) {
                    t.search(search_value).draw();
                }
            }, t.context[0].searchDelay);
    })
    .on('change', function(event) {
        if(this.value == '') {
            t.search('').draw();
        }
    });
});
</script>
@endpush
