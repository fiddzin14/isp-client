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

@section ('title', trans('category.management'))

@section('page-header')
    <h1 class="page-header d-print-none">
        {{ trans('category.management') }}
        <small class="hidden-xs">{{ trans('category.edit') }}</small>
    </h1>
@endsection

@section('content')

{!! Form::model($category, [
'method' => 'PATCH',
'route' => ['admin.master.category.update', $category],
'class' => 'form-horizontal',
'role' => 'form'
]) !!}
<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-header align-items-center d-flex align-items-center d-flex d-print-none">
                <h4 class="card-title mb-0 flex-grow-1">{{ trans('category.edit') }} : {{ $category->name }}</h4>
                
            </div>
            <div class="card-body">

                @include('backend.includes.component.messages')
                @include ('backend.pages.master.category.form', ['submitButtonText' => 'Update'])
            </div>
            <div class="card-footer text-end d-print-none">
                    <a href="{{ route('admin.master.category.index') }}" class="btn btn-light btn-md">{{ trans('buttons.general.cancel')}}</a>
                    <input type="submit" class="btn btn-primary btn-md m-l-5" value="{{ trans('buttons.general.crud.update')}}" />
            </div>

        </div>
    </div>
</div>

{!! Form::close() !!}
@endsection
