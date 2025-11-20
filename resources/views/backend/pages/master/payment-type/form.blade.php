<div class="form-group {{ $errors->has('type') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('type', trans('payment-type.type'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::selectTypePaymentType(
            'type',
            $paymenttype->type ?? old('type') ?? null,
            [
                'class' => 'form-control ' . ($errors->has('type') ? ' is-invalid' : ''),
                'required' => 'required',
            ],
            false,
        ) !!}
        {!! $errors->first('type', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('type_name') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('type_name', trans('payment-type.type_name'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('type_name', null, ['class' => 'form-control' . $errors->first('type_name', ' is-invalid'),'required']) !!}
        {!! $errors->first('type_name', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group row mb-3">
    {{ Form::label('is_active', trans('payment-type.active'), ['class' => 'col-md-2 form-label']) }}
    <div class="col-md-4">
      <div class="form-check form-switch">
          {{ Form::checkbox('is_active',1, $paymenttype->is_active ?? old('is_active') ?? true, ['class' => 'form-check-input', 'id'=> 'is_active'])}}
          {{ Form::label('is_active', ' ', ['class' => 'form-check-label']) }}
      </div>
    </div>
</div>

<div class="form-group row mb-3">
    {{ Form::label('is_confirm', trans('payment-type.is_confirm'), ['class' => 'col-md-2 form-label']) }}
    <div class="col-md-4">
      <div class="form-check form-switch">
          {{ Form::checkbox('is_confirm',1, $paymenttype->is_confirm ?? old('is_confirm') ?? false, ['class' => 'form-check-input', 'id'=> 'is_confirm'])}}
          {{ Form::label('is_confirm', ' ', ['class' => 'form-check-label']) }}
      </div>
    </div>
</div>