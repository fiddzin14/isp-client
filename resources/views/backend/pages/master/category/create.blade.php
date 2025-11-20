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
        <small class="hidden-xs">{{ trans('category.create') }}</small>
    </h1>
@endsection

@section('content')
{!! Form::open(['route' => 'admin.master.category.store', 'class' => 'form-horizontal',  'role' => 'form', 'id' => 'create-category']) !!}
<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-header align-items-center d-flex align-items-center d-flex d-print-none">
                <h4 class="card-title mb-0 flex-grow-1">{{ trans('category.create') }}</h4>
                
            </div>
            <div class="card-body">
                @include('backend.includes.component.messages')
                @include ('backend.pages.master.category.form')
		    </div>
            <div class="card-footer text-end d-print-none">
                <a href="{{ route('admin.master.category.index') }}" class="btn btn-light">{{ trans('buttons.general.cancel')}}</a>

                <input type="submit" class="btn btn-md btn-primary m-l-5" value="{{ trans('buttons.general.save')}}" />
            </div>
        </div>
    </div>
</div>
{!! Form::close() !!}
@endsection
