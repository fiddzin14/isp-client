<div class="form-group {{ $errors->has('cust_code') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('cust_code', trans('customer.cust_code'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('cust_code', null, ['class' => 'form-control' . $errors->first('cust_code', ' is-invalid'), 'required']) !!}
        {!! $errors->first('cust_code', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('cust_name') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('cust_name', trans('customer.cust_name'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('cust_name', null, ['class' => 'form-control' . $errors->first('cust_name', ' is-invalid'),'required']) !!}
        {!! $errors->first('cust_name', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('contact') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('contact', trans('customer.contact'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('contact', null, ['class' => 'form-control' . $errors->first('contact', ' is-invalid'),'required']) !!}
        {!! $errors->first('contact', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('email') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('email', trans('customer.email'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('email', null, ['class' => 'form-control' . $errors->first('email', ' is-invalid'),'required']) !!}
        {!! $errors->first('email', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('address') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('address', trans('customer.address'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('address', null, ['class' => 'form-control' . $errors->first('address', ' is-invalid'),'required']) !!}
        {!! $errors->first('address', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('province') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('province', trans('customer.province'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('province', null, ['class' => 'form-control' . $errors->first('province', ' is-invalid')]) !!}
        {!! $errors->first('province', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('city') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('city', trans('customer.city'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('city', null, ['class' => 'form-control' . $errors->first('city', ' is-invalid')]) !!}
        {!! $errors->first('city', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('kecamatan') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('kecamatan', trans('customer.kecamatan'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('kecamatan', null, ['class' => 'form-control' . $errors->first('kecamatan', ' is-invalid')]) !!}
        {!! $errors->first('kecamatan', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('kelurahan') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('kelurahan', trans('customer.kelurahan'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('kelurahan', null, ['class' => 'form-control' . $errors->first('kelurahan', ' is-invalid')]) !!}
        {!! $errors->first('kelurahan', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('kode_pos') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('kode_pos', trans('customer.kode_pos'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('kode_pos', null, ['class' => 'form-control' . $errors->first('kode_pos', ' is-invalid')]) !!}
        {!! $errors->first('kode_pos', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('longitude') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('longitude', trans('customer.longitude'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('longitude', null, ['class' => 'form-control' . $errors->first('longitude', ' is-invalid')]) !!}
        {!! $errors->first('longitude', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('latitude') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('latitude', trans('customer.latitude'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('latitude', null, ['class' => 'form-control' . $errors->first('latitude', ' is-invalid')]) !!}
        {!! $errors->first('latitude', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('description') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('description', trans('customer.description'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('description', null, ['class' => 'form-control' . $errors->first('description', ' is-invalid')]) !!}
        {!! $errors->first('description', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('reff_code') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('reff_code', trans('customer.reff_code'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('reff_code', null, ['class' => 'form-control' . $errors->first('reff_code', ' is-invalid')]) !!}
        {!! $errors->first('reff_code', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group row mb-3">
    {{ Form::label('is_active', trans('customer.active'), ['class' => 'col-md-2 form-label']) }}
    <div class="col-md-6">
      <div class="form-check form-switch">
          {{ Form::checkbox('is_active',1, $check, ['class' => 'form-check-input', 'id'=> 'is_active'])}}
          {{ Form::label('is_active', ' ', ['class' => 'form-check-label']) }}
      </div>
    </div>
</div>