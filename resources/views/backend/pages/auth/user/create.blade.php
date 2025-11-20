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

@section('title', __('labels.backend.access.users.management') . ' - ' . __('labels.backend.access.users.create'))

@section('page-header')
    <h1 class="page-header">
        {{ trans('labels.backend.access.users.management') }}
        <small class="hidden-xs">{{ trans('labels.backend.access.users.create') }}</small>
    </h1>
@endsection

@section('breadcrumb-links')
    @include('backend.pages.auth.user.includes.breadcrumb-links')
@endsection

@section('content')
    {{ Form::open(['route' => 'admin.auth.user.store', 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}

    <div class="row">
        <div class="col-md-12 ui-sortable">
            <div class="card">
                <div class="card-header align-items-center d-flex ">
                    <h4 class="card-title mb-0 flex-grow-1">{{ trans('labels.backend.access.users.create') }}</h4>
                    {{--  --}}
                </div>


                <div class="card-body">
                    @include('backend.includes.component.messages')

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
                        {{ Form::label('password', trans('validation.attributes.backend.access.users.password'), ['class' => 'col-lg-2 form-label']) }}

                        <div class="col-lg-10">
                            {{ Form::password('password', ['class' => 'form-control', 'required' => 'required', 'placeholder' => trans('validation.attributes.backend.access.users.password')]) }}
                        </div>
                    </div>
                    <div class="form-group row mb-3">
                        {{ Form::label('password_confirmation', trans('validation.attributes.backend.access.users.password_confirmation'), ['class' => 'col-lg-2 form-label']) }}

                        <div class="col-lg-10">
                            {{ Form::password('password_confirmation', ['class' => 'form-control', 'required' => 'required', 'placeholder' => trans('validation.attributes.backend.access.users.password_confirmation')]) }}
                        </div>
                    </div>
                    <div class="form-group row mb-3">
                        {{ Form::label('status', trans('validation.attributes.backend.access.users.active'), ['class' => 'col-lg-2 form-label']) }}
                        <div class="col-lg-10">
                          <div class="form-check form-switch">
                              {{ Form::checkbox('active',1, false, ['class' => 'form-check-input', 'id'=> 'active'])}}
                              {{ Form::label('active', ' ', ['class' => 'form-check-label']) }}
                          </div>
                        </div>
                    </div>
                    <div class="form-group row mb-3">
                        {{ Form::label('phone_confirmed', trans('validation.attributes.backend.access.users.phone_confirmed'), ['class' => 'col-lg-2 form-label']) }}

                        <div class="col-lg-10">
                            <div class="form-check form-switch">
                                {{ Form::checkbox('phone_confirmed',1, false, ['class' => 'form-check-input', 'id'=> 'phone_confirmed'])}}
                                {{ Form::label('phone_confirmed', ' ', ['class' => 'form-check-label']) }}
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        {{ Form::label('confirmed', trans('validation.attributes.backend.access.users.confirmed'), ['class' => 'col-lg-2 form-label']) }}

                        <div class="col-lg-10">
                            <div class="form-check form-switch">
                                {{ Form::checkbox('confirmed',1, false, ['class' => 'form-check-input', 'id'=> 'confirmed'])}}
                                {{ Form::label('confirmed', ' ', ['class' => 'form-check-label']) }}
                            </div>
                        </div>
                    </div>



                    @if(!config('access.users.requires_approval'))

                    <div class="form-group row mb-3">
                      <label class="col-lg-2 form-label">{{ trans('validation.attributes.backend.access.users.send_confirmation_email') }}<br/>
                          <small>{{ trans('strings.backend.access.users.if_confirmed_off') }}</small>
                      </label>

                      <div class="col-lg-10">
                              <div class="form-check form-switch">
                                  {{ Form::checkbox('confirmation_email',1, false, ['class' => 'form-check-input', 'id'=> 'confirmation_email'])}}
                                  {{ Form::label('confirmation_email', ' ', ['class' => 'form-check-label']) }}
                              </div>
                      </div>
                  </div>

                  @endif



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
                                            {{ Form::checkbox('roles[]',$role->id, old('roles') && in_array($role->name, old('roles')) ? true : false, ['class' => 'form-check-input', 'id'=> 'role-' . $role->id])}}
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
                                                                {{ Form::checkbox('permissions[]',$permission->outlet_code, old('permissions') && in_array($permission->outlet_code, old('permissions')) ? true : false, ['class' => 'form-check-input', 'id'=> 'permission-' . $permission->outlet_code])}}
                                                                {{ Form::label('permission-'.$permission->outlet_code, $permission->outlet_name , ['class' => 'form-check-label']) }}
                                                            </div>

                                                            @endforeach
                                                        @endif
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                </div>

                <div class="card-footer text-end">
                    <a href="{{ route('admin.auth.user.index') }}" class="btn btn-md btn-light">{{ trans('buttons.general.cancel')}}</a>
                    <input type="submit" class="btn btn-md btn-primary m-l-5" value="{{ trans('buttons.general.save')}}" />
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>

@endsection
