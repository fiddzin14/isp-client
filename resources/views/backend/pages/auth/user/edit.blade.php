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

@section('title', __('labels.backend.access.users.management') . ' - ' . __('labels.backend.access.users.edit'))

@section('page-header')
    <h1 class="page-header">
        {{ trans('labels.backend.access.users.management') }}
        <small class="hidden-xs">{{ trans('labels.backend.access.users.edit') }}</small>
    </h1>
@endsection

@section('breadcrumb-links')
    @include('backend.pages.auth.user.includes.breadcrumb-links')
@endsection

@section('content')
    {{ Form::model($user, ['route' => ['admin.auth.user.update', $user], 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'PATCH']) }}


     <div class="row">
        <div class="col-md-12 ui-sortable">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">{{ trans('labels.backend.access.users.edit') }}</h4>
                    
                </div>
                 @include('backend.includes.component.messages')
                <div class="card-body">
                    <div class="form-group row mb-3">
                        {{ Form::label('first_name', trans('validation.attributes.backend.access.users.first_name'), ['class' => 'col-lg-2 form-label']) }}

                        <div class="col-lg-10">
                            {{ Form::text('first_name', null, ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'autofocus' => 'autofocus', 'placeholder' => trans('validation.attributes.backend.access.users.first_name')]) }}
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        {{ Form::label('last_name', trans('validation.attributes.backend.access.users.last_name'),
                        ['class' => 'col-lg-2 form-label']) }}

                        <div class="col-lg-10">
                            {{ Form::text('last_name', null, ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'placeholder' => trans('validation.attributes.backend.access.users.last_name')]) }}
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        {{ Form::label('email', trans('validation.attributes.backend.access.users.email'), ['class' => 'col-lg-2 form-label']) }}

                        <div class="col-lg-10">
                            {{ Form::email('email', null, ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'placeholder' => trans('validation.attributes.backend.access.users.email')]) }}
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        {{ Form::label('username', trans('validation.attributes.backend.access.users.username'), ['class' => 'col-lg-2 form-label']) }}

                        <div class="col-lg-10">
                            {{ Form::text('username', null, ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'placeholder' => trans('validation.attributes.backend.access.users.username')]) }}
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        {{ Form::label('phone', trans('validation.attributes.backend.access.users.phone'), ['class' => 'col-lg-2 form-label']) }}

                        <div class="col-lg-10">
                            {{ Form::text('phone', null, ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'placeholder' => trans('validation.attributes.backend.access.users.phone')]) }}
                        </div>
                    </div>




                        <div class="form-group row mb-3">
                            {{ Form::label('Abilities', trans('validation.attributes.backend.access.users.abilities'), ['class' => 'col-lg-2 form-label']) }}

                            <div class="table-responsive col-md-10">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>@lang('labels.backend.access.users.table.roles')</th>
                                            <th>@lang('labels.backend.access.users.table.permissions')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>

                                                @if($roles->count())
                                                <div id="accordion" class="accordion">
                                                    @foreach($roles as $role)
						<div class="card">
							<div class="card-header align-items-center d-flex pointer-cursor d-flex align-items-center" data-toggle="collapse" data-target="#collapse-{{$role->id}}">
                                <div class="form-check form-switch">
                                    {{ Form::checkbox('roles[]',$role->id, in_array($role->name, $userRoles), ['class' => 'form-check-input', 'id'=> 'role-' . $role->id])}}
                                    {{ Form::label('role-'.$role->id, str_replace('-',' ',ucwords($role->name, " -")), ['class' => 'form-check-label']) }}
                                </div>
							</div>
							<div id="collapse-{{$role->id}}" class="collapse" data-parent="#accordion">
								<div class="card-body">
                                    @if($role->id != 1)
                                        @if($role->permissions->count())
                                            @foreach($role->permissions as $permission)
                                                <i class="fas fa-dot-circle"></i> {{ str_replace('-',' ',ucwords($permission->name, " -")) }}
                                            @endforeach
                                        @else
                                            @lang('labels.general.none')
                                        @endif
                                    @else
                                        @lang('labels.backend.access.users.all_permissions')
                                    @endif
								</div>
							</div>
						</div>

                        @endforeach
					</div>
                @endif
                                            </td>
                                            <td>
                                                @if($permissions->count())
                                                    @foreach($permissions as $permission)

                                                    <div class="form-check form-switch">
                                                        {{ Form::checkbox('permissions[]',$permission->outlet_code, in_array($permission->outlet_code, $userPermissions), ['class' => 'form-check-input', 'id'=> 'permission-' . $permission->outlet_code])}}
                                                        {{ Form::label('permission-'.$permission->outlet_code, $permission->outlet_name, ['class' => 'form-check-label']) }}
                                                    </div>

                                                    @endforeach
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div><!--col-->

                            {{--
                            <div class="col-lg-3">
                                @if (count($roles) > 0)
                                    @foreach($roles as $role)
                                        <input type="checkbox" value="{{$role->id}}" name="assignees_roles[{{ $role->id }}]" {{ is_array(old('assignees_roles')) ? (in_array($role->id, old('assignees_roles')) ? 'checked' : '') : (in_array($role->id, $user_roles) ? 'checked' : '') }} id="role-{{$role->id}}" /> <label for="role-{{$role->id}}">{{ $role->name }}</label>
                                            <a href="#" data-role="role_{{$role->id}}" class="show-permissions small">
                                                (
                                                    <span class="show-text">{{ trans('labels.general.show') }}</span>
                                                    <span class="hide-text hide">{{ trans('labels.general.hide') }}</span>
                                                    {{ trans('labels.backend.access.users.permissions') }}
                                                )
                                            </a>
                                        <br/>
                                        <div class="permission-list hide" data-role="role_{{$role->id}}">
                                            @if ($role->all)
                                                {{ trans('labels.backend.access.users.all_permissions') }}<br/><br/>
                                            @else
                                                @if (count($role->permissions) > 0)
                                                    <blockquote class="small">
                                                        @foreach ($role->permissions as $perm)
                                                {{$perm->display_name}}<br/>
                                                        @endforeach
                                                    </blockquote>
                                                @else
                                                    {{ trans('labels.backend.access.users.no_permissions') }}<br/><br/>
                                                @endif
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    {{ trans('labels.backend.access.users.no_roles') }}
                                @endif
                            </div>
                            --}}
                        </div>

                </div>

                <div class="card-footer text-end">
                        <a href="{{ route('admin.auth.user.index') }}" class="btn btn-light btn-md">{{ trans('buttons.general.cancel')}}</a>
                        <input type="submit" class="btn btn-primary btn-md m-l-5" value="{{ trans('buttons.general.crud.update')}}" />
                </div>
            </div>


            @if ($user->id == 1)
                {{ Form::hidden('status', 1) }}
                {{ Form::hidden('confirmed', 1) }}
                {{ Form::hidden('assignees_roles[0]', 1) }}
            @endif

    </div>
</div>

{{ Form::close() }}
@endsection
