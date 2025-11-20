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

@section ('title', trans('settings.management'))

@section('page-header')
    <h1 class="page-header">
        {{ trans('settings.management') }}
    </h1>
@endsection

@section('content')

{!! Form::open([
'method' => 'POST',
'route' => ['admin.main.setting.update'],
'class' => 'form-horizontal',
'role' => 'form',
'enctype' => 'multipart/form-data'
]) !!}
<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-header align-items-center d-flex ">
                <h4 class="card-title mb-0 flex-grow-1">{{ trans('settings.edit') }}</h4>
                
            </div>
            <div class="card-body">

                @include('backend.includes.component.messages')
                @include ('backend/pages/main.setting.form', ['submitButtonText' => 'Update'])
            </div>
            <div class="card-footer text-end">
                    <a href="{{ route('admin.main.setting.index') }}" class="btn btn-light btn-md">{{ trans('buttons.general.cancel')}}</a>
                    <input type="submit" class="btn btn-primary btn-md m-l-5" value="{{ trans('buttons.general.crud.update')}}" />
            </div>

        </div>
    </div>
</div>

{!! Form::close() !!}
@endsection
