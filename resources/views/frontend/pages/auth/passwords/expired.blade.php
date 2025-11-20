@php
if(config('main.frontend.template') == 'transparent') {
    $content_bg= '';
} else {
    $content_bg= 'bg-white';
}
@endphp

@extends('frontend.layouts.empty',[
'paceTop' => true,
'bodyExtraClass' => $content_bg,
])

@section('title', app_name() . ' | ' . __('labels.frontend.passwords.expired_password_box_title'))


@section('content')
<div class="register register-with-news-feed" style="background-image: url('{{config('main.register_bg_image_path')}}'); background-size: cover;  margin-top:-10px">
  <div class="news-feed">
    <div class="news-image" >
    </div>
    <div class="news-caption">
      <h4 class="caption-title"><b>{{ config('main.app_title') }}</b></h4>
      <p>
        {{ config('main.app_tagline') }}
      </p>
    </div>
  </div>
  <div class="right-content">
    <h1 class="register-header">
      {{__('auth.expired_password_box_title')}}
      <small>{{__('auth.expired_password_box_info')}}</small>
    </h1>

@include('frontend.includes.component.messages')

    {{ Form::open(['route' => 'frontend.auth.password.expired.update', 'class' => 'margin-bottom-0', 'id' => 'registration_form','method'=>'PATCH']) }}
    <div class="register-content">

      <label class="control-label">{{__('validation.attributes.old_password')}} <span class="text-danger">*</span></label>
      <div class="row m-b-15 {{ $errors->has('old_password') ? 'has-error' : ''}}">
        <div class="col-md-12">
          {{ Form::password('old_password', ['class' => 'form-control form-control-lg' . ($errors->has('old_password') ? ' is-invalid' : ''), 'required' => 'required', 'placeholder' => __('validation.attributes.old_password'), 'minlength'=>8, 'id' => 'old_password']) }}
          {!! $errors->first('old_password', '<div class=\'invalid-feedback\'>:message</div>') !!}
        </div>
      </div>
      <label class="control-label">{{__('validation.attributes.password')}} <span class="text-danger">*</span></label>
      <div class="row m-b-15 {{ $errors->has('password') ? 'has-error' : ''}}">
        <div class="col-md-12">
          {{ Form::password('password', ['class' => 'form-control form-control-lg' . ($errors->has('password') ? ' is-invalid' : ''), 'required' => 'required', 'placeholder' => __('validation.attributes.password'), 'minlength'=>8, 'id' => 'password']) }}
          {!! $errors->first('password', '<div class=\'invalid-feedback\'>:message</div>') !!}
        </div>
      </div>
      <label class="control-label">{{__('validation.attributes.password_confirmation')}}<span class="text-danger">*</span></label>
      <div class="row m-b-15 {{ $errors->has('password_confirmation') ? 'has-error' : ''}}" id="password_confirmation_container">
        <div class="col-md-12">
          {{ Form::password('password_confirmation', ['class' => 'form-control form-control-lg', 'required' => 'required', 'placeholder' => __('validation.attributes.password_confirmation'), 'minlength'=>8, 'id' => 'password_confirmation']) }}
          {!! $errors->first('password_confirmation', '<div class=\'invalid-feedback\'>:message</div>') !!}
        </div>
      </div>

      <div class="register-buttons">
        {{ Form::submit(__('auth.expired_password_box_button'), ['class' => 'btn btn-success btn-block btn-lg', 'id'=>'submit_button']) }}
      </div>
      <br>
      <hr />
      <p class="text-center text-grey-darker">
        {!! config('isp.copyright') !!}
      </p>
    </div>
    {{Form::close()}}

  </div>
</div>

@endsection

@section('contentx')
    <div class="row justify-content-center align-items-center">
        <div class="col col-sm-6 align-self-center">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <strong>
                        @lang('labels.frontend.passwords.expired_password_box_title')
                    </strong>
                </div><!--card-header-->

                <div class="card-body">
                    @include('frontend.includes.component.messages')
                    {{ Form::open(['route' => 'frontend.auth.password.expired.update', 'class' => 'form-horizontal', 'method' => 'patch']) }}

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label for='old_password'>{{__('validation.attributes.frontend.old_password')}}<label>
                                    {{ Form::password('old_password', ['class' => 'form-control', 'required' => 'required', 'placeholder' => __('validation.attributes.frontend.old_password')]) }}
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label for='password'>{{__('validation.attributes.frontend.password')}}<label>

                                        {{ Form::password('password', ['class' => 'form-control', 'required' => 'required', 'placeholder' => __('validation.attributes.frontend.password')]) }}
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label for='password_confirmation'>{{__('validation.attributes.frontend.password_confirmation')}}<label>

                                        {{ Form::password('password_confirmation', ['class' => 'form-control', 'required' => 'required', 'placeholder' => __('validation.attributes.frontend.password_confirmation')]) }}
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->

                        <div class="row">
                            <div class="col">
                                <div class="form-group mb-0 clearfix">
                                    {{ Form::submit(__('labels.frontend.passwords.update_password_button')) }}
                                </div><!--form-group-->
                            </div><!--col-->
                        </div><!--row-->

                    {{ Form::close() }}
                </div><!-- card-body -->
            </div><!-- card -->
        </div><!-- col-6 -->
    </div><!-- row -->
@endsection
