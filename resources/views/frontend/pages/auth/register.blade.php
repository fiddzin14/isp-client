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

@section('title', __('navs.auth.register'))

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
      {{__('auth.register_box_title')}}
      <small>{{__('auth.register_box_info')}}</small>
    </h1>

@include('frontend.includes.component.messages')

    {{ Form::open(['route' => 'frontend.auth.register', 'class' => 'margin-bottom-0', 'id' => 'registration_form', 'data-parsley-validate'=>true]) }}
    <div class="register-content">
      <label class="control-label">{{__('validation.attributes.name')}} <span class="text-danger">*</span></label>
      <div class="row m-b-15">
        <div class="col-md-12">
          {{ Form::text('name', old('name'),
          ['class' => 'form-control form-control-lg' . ($errors->has('name') ? ' is-invalid' : ''), 'maxlength' => '20', 'required' => 'required', 'placeholder' => __('validation.attributes.name_placeholder'),'id'=>'name','minlength'=>7,'data-parsley-pattern' => "^([a-zA-Z]{3,}\s[a-zA-z]{1,}'?-?[a-zA-Z]{2,}\s?([a-zA-Z]{1,})?)"]) }}
        </div>
      </div>
      <label class="control-label">{{__('validation.attributes.email')}} <span class="text-danger">*</span></label>
      <div class="row m-b-15 {{ $errors->has('email') ? 'has-error' : ''}}">
        <div class="col-md-12">
          {{ Form::email('email', old('email'), ['class' => 'form-control form-control-lg' . ($errors->has('email') ? ' is-invalid' : ''), 'maxlength' => '191', 'required' => 'required', 'placeholder' => __('validation.attributes.email_placeholder'), 'autocomplete'=>'email','data-parsley-type' => 'email', 'id'=>'email']) }}
        </div>
      </div>
      <label class="control-label">{{__('validation.attributes.phone')}} <span class="text-danger">*</span></label>
      <div class="row m-b-15 {{ $errors->has('phone') ? 'has-error' : ''}}">
        <div class="col-md-12">
          {{ Form::text('phone', old('phone'), ['class' => 'form-control form-control-lg' . ($errors->has('phone') ? ' ' : ''), 'id'=>'phone', 'maxlength' => '191', 'required' => 'required', 'placeholder' => __('validation.attributes.phone_placeholder'), 'autocomplete'=>'phone','data-parsley-pattern'=>'08[0-9]{6,10}$']) }}
        </div>
      </div>
      <label class="control-label">{{__('validation.attributes.password')}} <span class="text-danger">*</span></label>
      <div class="row m-b-15 {{ $errors->has('password') ? 'has-error' : ''}}">
        <div class="col-md-12">
          {{ Form::password('password', ['class' => 'form-control form-control-lg' . ($errors->has('password') ? ' is-invalid' : ''), 'required' => 'required', 'placeholder' => __('validation.attributes.password_placeholder'), 'minlength'=>8, 'id' => 'password', 'data-toggle'=>'password', 'data-placement'=>'before']) }}
        </div>
      </div>
      <div id="password_confirmation_container" style="display:none">
      <label class="control-label">{{__('validation.attributes.password_confirmation')}}<span class="text-danger">*</span></label>
      <div class="row m-b-15 {{ $errors->has('password_confirmation') ? 'has-error' : ''}}" id="password_confirmation_container">
        <div class="col-md-12">
          {{ Form::password('password_confirmation', ['class' => 'form-control form-control-lg', 'required' => 'required', 'placeholder' => __('validation.attributes.password_confirmation_placeholder'), 'minlength'=>8, 'id' => 'password_confirmation', 'data-parsley-equalto' => '#password']) }}
        </div>
      </div>
    </div>
      @if(config('main.captcha_status.register_form'))
      {!! no_captcha()->input('g-recaptcha-response'); !!}
      @endif

      <div class="register-buttons">
        {{ Form::submit(__('auth.register_button'), ['class' => 'btn btn-success btn-block btn-lg', 'id'=>'submit_button']) }}
      </div>
      <div class="m-t-20 m-b-40 p-b-40 text-inverse">
        {!! __('auth.already_member_information',['link' => route('frontend.auth.login')]) !!}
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

@push('after-scripts')
@if(config('main.captcha_status.register_form'))
{!! no_captcha()->script() !!}
{!! no_captcha()->getApiScript() !!}
<script>
grecaptcha.ready(function() {
    window.noCaptcha.render('register', function (token) {
        document.querySelector('#g-recaptcha-response').value = token;
    });
});
</script>
@endif

<script src="/plugins/parsleyjs/parsley.min.js"></script>
<script src="/plugins/parsleyjs/i18n/{{ app()->getLocale() }}.js"></script>

<script>
    var name = $('#name').parsley();
    var email = $('#email').parsley();
    var phone = $('#phone').parsley();
    var password = $('#password').parsley();
    var password_confirmation = $('#password_confirmation').parsley();

    $(document).ready(function(){

        $('#password').keypress( function() {
            if($(this).val() != '') {
                $('#password_confirmation_container').fadeIn('slow');
                } else {
                    $('#password_confirmation_container').fadeOut('slow');
            }
        });

        @if($errors->has('name'))
        name.addError('name', {message: '{{$errors->first('name')}}', assert: true, updateClass: true});
        @endif

        @if($errors->has('email'))
        email.addError('email', {message: '{{$errors->first('email')}}', assert: true, updateClass: true});
        @endif

        @if($errors->has('phone'))
        phone.addError('phone', {message: '{{$errors->first('phone')}}', assert: true, updateClass: true});
        @endif

        @if($errors->has('password'))
        password.addError('password', {message: '{{$errors->first('password')}}', assert: true, updateClass: true});
        @endif

        @if($errors->has('password_confirmation'))
        password_confirmation.addError('password_confirmation', {message: '{{$errors->first('password_confirmation')}}', assert: true, updateClass: true});
        $('#password_confirmation_container').fadeIn('slow');
        @endif

    });

</script>

@endpush
