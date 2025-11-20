@extends('backend.layouts.default',[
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

@section('title', __('labels.backend.access.roles.management') . ' - ' . __('labels.backend.access.roles.create'))

@section('page-header')
    <h1 class="page-header">
        {{ trans('labels.backend.access.roles.management') }}
        <small class="hidden-xs">{{ trans('labels.backend.access.roles.create') }}</small>
    </h1>
@endsection

@section('content')

{{ Form::open(['route' => ['admin.auth.role.store'], 'class' => 'form-horizontal', 'role' => 'form', 'id' => 'create-role']) }}

<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-header align-items-center d-flex ">
                <h4 class="card-title mb-0 flex-grow-1">{{ trans('labels.backend.access.roles.create') }}</h4>
            </div>
            <div class="card-body">
                @include('backend.includes.component.messages')

                <div class="form-group row mb-3">
                    {{ Form::label('name', trans('validation.attributes.backend.access.roles.name'), ['class' => 'col-lg-2 form-label']) }}
                    <div class="col-lg-10">
                        {{ Form::text('name', null, ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'autofocus' => 'autofocus', 'placeholder' => trans('validation.attributes.backend.access.roles.name')]) }}
                    </div>
                </div>

                <div class="form-group row mb-3">
                    {{ Form::label('associated-permissions', trans('validation.attributes.backend.access.roles.associated_permissions'), ['class' => 'col-lg-2 form-label']) }}

                    <div class="col-md-8">
                        @if($permissions->count())
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>List</th>
                                    <th>Tambah</th>
                                    <th>Edit</th>
                                    <th>Hapus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                @foreach($permissions as $permission)
                                    <td>
                                        @if($permission->is_parent == '1')
                                        <div class="form-check form-switch">
                                            {{ Form::checkbox('permissions[]',$permission->id, old('permissions') && in_array($permission->name, old('permissions')) ? true : false, ['class' => 'form-check-input parent-group', 'id'=> 'permission-' . $permission->id,'data-group' => $permission->group_name])}}
                                            {{ Form::label('permission-'.$permission->id, trans($permission->name_translate), ['class' => 'form-check-label','style' => 'font-weight:bold']) }}
                                        </div>
                                        @else
                                        <div class="form-check form-switch">
                                            {{ Form::checkbox('permissions[]',$permission->id, old('permissions') && in_array($permission->name, old('permissions')) ? true : false, ['class' => 'form-check-input ' . $permission->group_name, 'id'=> 'permission-' . $permission->id])}}
                                            {{-- {{ Form::label('permission-'.$permission->id, trans($permission->name_translate), ['class' => 'form-check-label']) }} --}}
                                        </div>
                                        @endif
                                    </td>
                                    @if ($loop->iteration % 5 == 0)
                                        </tr>
                                        <tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                        @endif
                    </div>
                    {{-- {{ Form::label('associated-menu', trans('validation.attributes.backend.access.roles.associated_menu'), ['class' => 'col-lg-2 control-label']) }} --}}

                    {{-- <div class="col-md-4">

                        @if(count($menus))
                            @foreach($menus as $menu)
                                @if($menu['is_header'] == '1')

                                <div class="form-check form-switch mt-2">
                                    {{ Form::checkbox('menus[]',$menu['id'], old('menus') && in_array($menu['name'], old('menus')) ? true : false, ['class' => 'form-check-input parent-menu', 'id'=> 'menu-' . $menu['id'],'data-group' => 'header-' . $menu['id']])}}
                                    {{ Form::label('menu-'.$menu['id'], trans($menu['name']), ['class' => 'form-check-label','style' => 'font-weight:bold']) }}
                                </div>
                                
                                @else
                                    @if ($menu['is_parent'] == '1')

                                    <div class="form-check form-switch">
                                        {{ Form::checkbox('menus[]',$menu['id'], old('menus') && in_array($menu['name'], old('menus')) ? true : false, ['class' => 'form-check-input parent-menu header-' . $menu['id_parent'], 'id'=> 'menu-' . $menu['id'] , 'data-group' => 'header-' . $menu['id']])}}
                                        {{ Form::label('menu-'.$menu['id'], trans($menu['name']), ['class' => 'form-check-label','style' => 'font-weight:bold']) }}
                                    </div>
                                    @elseif ($menu['is_child'] == '1')

                                    <div class="form-check form-switch">
                                        &nbsp;{{ Form::checkbox('menus[]',$menu['id'], old('menus') && in_array($menu['name'], old('menus')) ? true : false, ['class' => 'form-check-input header-' . $menu['id_parent'], 'id'=> 'menu-' . $menu['id']])}}
                                        {{ Form::label('menu-'.$menu['id'], trans($menu['name']), ['class' => 'form-check-label']) }}
                                    </div>
                                    @else

                                    <div class="form-check form-switch">
                                        {{ Form::checkbox('menus[]',$menu['id'], old('menus') && in_array($menu['name'], old('menus')) ? true : false, ['class' => 'form-check-input header-' . $menu['id_parent'], 'id'=> 'menu-' . $menu['id']])}}
                                        {{ Form::label('menu-'.$menu['id'], trans($menu['name']), ['class' => 'form-check-label']) }}
                                    </div>
                                    @endif

                                @endif
                            @endforeach
                        @endif

                    </div> --}}
                </div>

                <div class="card-footer text-end">
                    <a href="{{ route('admin.auth.role.index') }}" class="btn btn-light btn-md">{{ trans('buttons.general.cancel')}}</a>
                    <input type="submit" class="btn btn-primary btn-md m-l-5" value="{{ trans('buttons.general.crud.create')}}" />
                </div>
            </div>
        </div>
    </div>
</div>

{{ Form::close() }}
@endsection

@push('after-scripts')
<script>
    var getGroup = function (selector,checked = true,parent = 'no') {
        var group = $('#' + selector).data('group');
        var value = $('#' + selector).is(':checked');

        $('.' + group).each(function (i) {
            if (value == true) {
                if (checked == true && !$(this).hasClass(parent)) {
                    $(this).prop('checked',true);
                }
                $(this).removeAttr('disabled');
            }else{
                if (checked == true && !$(this).hasClass(parent)) {
                    $(this).prop('checked',false);
                }
                $(this).attr('disabled','disabled');
            }
        });
    }

    $(document).ready(function () {
        $('.parent-group').each(function (i) {
            getGroup($(this).attr('id'),false);
        });

        $('.parent-menu').each(function (i) {
            console.log($(this).attr('id'));
            getGroup($(this).attr('id'),false);
        });

        $('.parent-group').change(function (e) {
            let id = $(this).attr('id');
            getGroup(id);
        });

        $('.parent-menu').change(function (e) {
            let id = $(this).attr('id');
            getGroup(id,true,'parent-menu');
        });
    });
</script>
@endpush
