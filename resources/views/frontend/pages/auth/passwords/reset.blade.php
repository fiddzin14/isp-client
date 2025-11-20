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

@section('title', __('navs.auth.passwords.reset'))

@section('content')
<div class="register register-with-news-feed" style="background-image: url('{{config('main.register_bg_image_path')}}'); background-size: cover; margin-top:-10px">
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
      {{__('auth.reset_password_box_title')}}
      <small>{{__('auth.password_update_info')}}</small>
    </h1>

    {{ Form::open(['route' => 'frontend.auth.password.reset', 'class' => 'margin-bottom-0', 'id' => 'registration_form']) }}
    <div class="register-content">
        @include('frontend.includes.component.messages')
        {{--
      <label class="control-label">{{__('validation.attributes.email')}} <span class="text-danger">*</span></label>
      <div class="row m-b-15 {{ $errors->has('email') ? 'has-error' : ''}}">
        <div class="col-md-12">
          {{ Form::email('email', $email ?? old('email'), ['class' => 'form-control form-control-lg' . ($errors->has('email') ? ' is-invalid' : ''), 'maxlength' => '191', 'required' => 'required', 'placeholder' => __('validation.attributes.email'), 'autocomplete'=>'email']) }}
          {!! $errors->first('email', '<div class=\'invalid-feedback\'>:message</div>') !!}
        </div>
      </div>
      --}}
      {{ Form::hidden('email',$email)}}
      {{ Form::hidden('token',$token)}}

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
        {{ Form::submit(__('passwords.reset_password_button'), ['class' => 'btn btn-success btn-block btn-lg', 'id'=>'submit_button']) }}
      </div>
      <div class="m-t-20 m-b-40 p-b-40 text-inverse">
        {!! __('auth.back_to_login',['link' => route('frontend.auth.login')]) !!}
      </div>
      <hr />
      <p class="text-center text-grey-darker">
        {!! config('isp.copyright') !!}
      </p>
    </div>
    {{Form::close()}}

  </div>
</div>
@endsection
