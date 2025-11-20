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

@section ('title', trans('payment-type.management'))

@section('page-header')
    <h1 class="page-header d-print-none">
        {{ trans('payment-type.management') }}
        <small class="hidden-xs">{{ trans('payment-type.edit') }}</small>
    </h1>
@endsection

@section('content')

{!! Form::model($paymenttype, [
'method' => 'PATCH',
'route' => ['admin.master.payment-type.update', $paymenttype],
'class' => 'form-horizontal',
'role' => 'form'
]) !!}
<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-header align-items-center d-flex align-items-center d-flex d-print-none">
                <h4 class="card-title mb-0 flex-grow-1">{{ trans('payment-type.edit') }} : {{ $paymenttype->name }}</h4>
                
            </div>
            <div class="card-body">

                @include('backend.includes.component.messages')
                @include ('backend.pages.master.payment-type.form', ['submitButtonText' => 'Update'])
            </div>
            <div class="card-footer text-end d-print-none">
                    <a href="{{ route('admin.master.payment-type.index') }}" class="btn btn-light btn-md">{{ trans('buttons.general.cancel')}}</a>
                    <input type="submit" class="btn btn-primary btn-md m-l-5" value="{{ trans('buttons.general.crud.update')}}" />
            </div>

        </div>
    </div>
</div>

{!! Form::close() !!}
@endsection