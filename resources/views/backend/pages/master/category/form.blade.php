<div class="form-group {{ $errors->has('category_id') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('category_id', trans('category.category_id'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('category_id', null, ['class' => 'form-control' . $errors->first('category_id', ' is-invalid'), 'required']) !!}
        {!! $errors->first('category_id', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('category_name') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('category_name', trans('category.category_name'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('category_name', null, ['class' => 'form-control' . $errors->first('category_name', ' is-invalid'),'required']) !!}
        {!! $errors->first('category_name', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group row mb-3">
    {{ Form::label('category_status', trans('category.active'), ['class' => 'col-md-2 form-label']) }}
    <div class="col-md-6">
      <div class="form-check form-switch">
          {{ Form::checkbox('category_status',1, $check, ['class' => 'form-check-input', 'id'=> 'category_status'])}}
          {{ Form::label('category_status', ' ', ['class' => 'form-check-label']) }}
      </div>
    </div>
</div>