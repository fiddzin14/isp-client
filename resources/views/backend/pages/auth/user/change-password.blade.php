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

@section('title', __('labels.backend.access.users.management') . ' - ' . __('labels.backend.access.users.change_password'))

@section('page-header')
    <h1 class="page-header">
        {{ trans('labels.backend.access.users.management') }}
        <small class="hidden-xs">{{ trans('labels.backend.access.users.change_password') }}</small>
    </h1>
@endsection

@section('content')

{{ Form::open(['route' => ['admin.auth.user.change-password.post', $user], 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'patch']) }}
    <div class="row">
        <div class="col-md-12 ui-sortable">
            <div class="card">
                <div class="card-header align-items-center d-flex ">
                    <h4 class="card-title mb-0 flex-grow-1">{{ trans('labels.backend.access.users.change_password_for', ['user' => $user->name]) }}</h4>
                    
                </div>
                <div class="card-body">
                    @include('backend.includes.component.messages')


                    <div class="form-group row mb-3">
                        {{ Form::label('password', trans('validation.attributes.backend.access.users.password'), ['class' => 'col-lg-2 form-label', 'placeholder' => trans('validation.attributes.backend.access.users.password')]) }}

                        <div class="col-lg-10">
                            {{ Form::password('password', ['class' => 'form-control', 'required' => 'required', 'autofocus' => 'autofocus']) }}
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        {{ Form::label('password_confirmation', trans('validation.attributes.backend.access.users.password_confirmation'), ['class' => 'col-lg-2 form-label', 'placeholder' => trans('validation.attributes.backend.access.users.password_confirmation')]) }}

                        <div class="col-lg-10">
                            {{ Form::password('password_confirmation', ['class' => 'form-control', 'required' => 'required']) }}
                        </div>
                    </div>
                </div>


                <div class="card-footer text-end">

                    <a href="{{ route('admin.auth.user.index') }}" class="btn btn-light btn-md">{{ trans('buttons.general.cancel')}}</a>

                    <input type="submit" class="btn btn-primary btn-md m-l-5" value="{{ trans('buttons.general.crud.update')}}" />
                </div>

            </div>


        </div>
    </div>
    
{{ Form::close() }}
@endsection
