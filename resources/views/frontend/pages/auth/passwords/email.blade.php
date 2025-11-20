@php
    if (config('main.frontend.template') == 'transparent') {
        $content_bg = '';
    } else {
        $content_bg = 'bg-white';
    }
@endphp

@extends('frontend.layouts.empty', [
    'paceTop' => true,
    'bodyExtraClass' => $content_bg,
])


@section('title', __('navs.auth.passwords.email'))

@section('content')
<div class="auth-page-wrapper pt-5">
  <!-- auth page bg -->
  <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
      <div class="bg-overlay"></div>

      <div class="shape">
          <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
              viewBox="0 0 1440 120">
              <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
          </svg>
      </div>
  </div>

  <!-- auth page content -->
  <div class="auth-page-content">
      <div class="container">
          <div class="row">
              <div class="col-lg-12">
                  <div class="text-center mt-sm-5 mb-4 text-white-50">
                      <div>
                          <a href="index" class="d-inline-block auth-logo">
                              <img src="{{ URL::asset('build/images/logo-light.png') }}" alt="" height="20">
                          </a>
                      </div>
                      <p class="mt-3 fs-15 fw-medium">{{ config('main.app_title') }}</p>
                  </div>
              </div>
          </div>
          <!-- end row -->

          <div class="row justify-content-center">
              <div class="col-md-8 col-lg-6 col-xl-5">
                  <div class="card mt-4">

                      <div class="card-body p-4">
                          <div class="text-center mt-2">
                              <h5 class="text-primary">{{ __('auth.reset_password_box_title') }}</h5>
                              <p class="text-muted">{{ __('auth.reset_password_box_info') }}</p>

                              <lord-icon src="https://cdn.lordicon.com/rhvddzym.json" trigger="loop"
                                  colors="primary:#0ab39c" class="avatar-xl">
                              </lord-icon>

                          </div>

                          <div class="p-2">
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif

                            {{ Form::open(['route' => 'frontend.auth.password.email.post', 'class' => 'margin-bottom-0', 'id' => 'registration_form']) }}
                                  <div class="mb-4">
                                      <label class="form-label">{{ __('validation.attributes.email') }} <span
                                        class="text-danger">*</span></label>
                                        {{ Form::email('email', old('email'), ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : ''), 'maxlength' => '191', 'required' => 'required', 'placeholder' => __('validation.attributes.email'), 'autocomplete' => 'email']) }}
                                        {!! $errors->first('email', '<div class=\'invalid-feedback\'>:message</div>') !!}
                                  </div>

                                  <div class="text-center mt-4">
                                      {{ Form::submit(__('passwords.send_password_reset_link_button'), ['class' => 'btn btn-success w-100', 'id' => 'submit_button']) }}
                                  </div>
                              </form><!-- end form -->
                          </div>
                      </div>
                      <!-- end card body -->
                  </div>
                  <!-- end card -->

                  <div class="mt-4 text-center">
                      <p class="mb-0">{!! __('auth.already_remember_information', ['link' => route('frontend.auth.login')]) !!}</p>
                  </div>

              </div>
          </div>
          <!-- end row -->
      </div>
      <!-- end container -->
  </div>
  <!-- end auth page content -->

  <!-- footer -->
  <footer class="footer">
      <div class="container">
          <div class="row">
              <div class="col-lg-12">
                  <div class="text-center">
                    {!! config('main.copyright') !!}
                  </div>
              </div>
          </div>
      </div>
  </footer>
  <!-- end Footer -->
</div>
<!-- end auth-page-wrapper -->
@endsection

@push('after-scripts')
    @if (config('main.captcha_status.reset_password_form'))
        {!! no_captcha()->script() !!}
        {!! no_captcha()->getApiScript() !!}
        <script>
            grecaptcha.ready(function() {
                window.noCaptcha.render('resetpwd', function(token) {
                    document.querySelector('#g-recaptcha-response').value = token;
                });
            });
        </script>
    @endif
@endpush
