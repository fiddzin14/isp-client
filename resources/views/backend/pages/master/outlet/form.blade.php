<div class="form-group {{ $errors->has('outlet_code') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('outlet_code', trans('outlet.outlet_code'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('outlet_code', null, ['class' => 'form-control' . $errors->first('outlet_code', ' is-invalid'), 'required']) !!}
        {!! $errors->first('outlet_code', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('outlet_name') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('outlet_name', trans('outlet.outlet_name'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('outlet_name', null, ['class' => 'form-control' . $errors->first('outlet_name', ' is-invalid'),'required']) !!}
        {!! $errors->first('outlet_name', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('manager') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('manager', trans('outlet.manager'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('manager', null, ['class' => 'form-control' . $errors->first('manager', ' is-invalid'),'required']) !!}
        {!! $errors->first('manager', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('pic') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('pic', trans('outlet.pic'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('pic', null, ['class' => 'form-control' . $errors->first('pic', ' is-invalid'),'required']) !!}
        {!! $errors->first('pic', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('pic_contact') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('pic_contact', trans('outlet.pic_contact'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('pic_contact', null, ['class' => 'form-control' . $errors->first('pic_contact', ' is-invalid')]) !!}
        {!! $errors->first('pic_contact', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('email') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('email', trans('outlet.email'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('email', null, ['class' => 'form-control' . $errors->first('email', ' is-invalid'),'required']) !!}
        {!! $errors->first('email', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('outlet_type') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('outlet_type', trans('outlet.outlet_type'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::selectOutletType(
            'outlet_type',
            $outlet->outlet_type ?? old('outlet_type') ?? null,
            [
                'class' => 'form-control ' . ($errors->has('outlet_type') ? ' is-invalid' : ''),
                'required' => 'required',
            ],
            false,
        ) !!}
        {!! $errors->first('outlet_type', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('address') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('address', trans('outlet.address'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('address', null, ['class' => 'form-control' . $errors->first('address', ' is-invalid'),'required']) !!}
        {!! $errors->first('address', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('province') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('province', trans('outlet.province'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('province', null, ['class' => 'form-control' . $errors->first('province', ' is-invalid')]) !!}
        {!! $errors->first('province', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('city') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('city', trans('outlet.city'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('city', null, ['class' => 'form-control' . $errors->first('city', ' is-invalid')]) !!}
        {!! $errors->first('city', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('kecamatan') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('kecamatan', trans('outlet.kecamatan'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('kecamatan', null, ['class' => 'form-control' . $errors->first('kecamatan', ' is-invalid')]) !!}
        {!! $errors->first('kecamatan', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('kelurahan') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('kelurahan', trans('outlet.kelurahan'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('kelurahan', null, ['class' => 'form-control' . $errors->first('kelurahan', ' is-invalid')]) !!}
        {!! $errors->first('kelurahan', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('kode_pos') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('kode_pos', trans('outlet.kode_pos'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('kode_pos', null, ['class' => 'form-control' . $errors->first('kode_pos', ' is-invalid')]) !!}
        {!! $errors->first('kode_pos', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('longitude') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('longitude', trans('outlet.longitude'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('longitude', null, ['class' => 'form-control' . $errors->first('longitude', ' is-invalid')]) !!}
        {!! $errors->first('longitude', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('latitude') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('latitude', trans('outlet.latitude'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('latitude', null, ['class' => 'form-control' . $errors->first('latitude', ' is-invalid')]) !!}
        {!! $errors->first('latitude', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('no_telp') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('no_telp', trans('outlet.no_telp'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('no_telp', null, ['class' => 'form-control' . $errors->first('no_telp', ' is-invalid')]) !!}
        {!! $errors->first('no_telp', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group {{ $errors->has('description') ? 'has-error' : ''}} row mb-3">
    {!! Form::label('description', trans('outlet.description'), ['class' => 'col-md-2 form-label']) !!}
    <div class="col-md-6">
        {!! Form::text('description', null, ['class' => 'form-control' . $errors->first('description', ' is-invalid')]) !!}
        {!! $errors->first('description', '<p class="invalid-feedback">:message</p>') !!}
    </div>
</div>

<div class="form-group row mb-3">
    {{ Form::label('is_active', trans('outlet.active'), ['class' => 'col-md-2 form-label']) }}
    <div class="col-md-6">
      <div class="form-check form-switch">
          {{ Form::checkbox('is_active',1, $check, ['class' => 'form-check-input', 'id'=> 'is_active'])}}
          {{ Form::label('is_active', ' ', ['class' => 'form-check-label']) }}
      </div>
    </div>
</div>

@push('after-styles')
  {{-- <link href="/css/backend/dt-index.css" rel="stylesheet" /> --}}
  <link href="/plugins/select2/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('after-scripts')
    {{-- <script src="/plugins/datatables/select.bootstrap4.min.js"></script> --}}
    <script src="/plugins/select2/dist/js/select2.full.min.js"></script>
    <script src="/js/ribuan.js"></script>

    <script>
        var pickers = ['outlet_type'];
        
        $(function() {
            //select pickers
            // $.fn.selectpicker.Constructor.DEFAULTS.style = 'btn-white';
            $.each(pickers, function(i, val) {
                $('#' + val).select2();
            });
        });
    </script>
@endpush