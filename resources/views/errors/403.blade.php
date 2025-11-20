@extends('layouts.empty', ['paceTop' => true])
@section('title', __('http.403.title'))

@section('content')
<div class="auth-page-wrapper pt-5">
	<!-- auth page bg -->
	<div class="auth-one-bg-position auth-one-bg"  id="auth-particles">
		<div class="bg-overlay"></div>

		<div class="shape">
			<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
				<path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
			</svg>
		</div>
	</div>

	<!-- auth page content -->
	<div class="auth-page-content">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="text-center pt-4">
						<div class="">
							<img src="{{ URL::asset('build/images/error.svg') }}" alt="" class="error-basic-img move-animation">
						</div>
						<div class="mt-n4">
							<h1 class="display-1 fw-medium">403</h1>
							<h3 class="text-uppercase">{{__('http.403.title')}}</h3>
							<p class="text-muted mb-4">{{ __('http.403.description') }}</p>
							<a href="/" class="btn btn-success"><i class="mdi mdi-home me-1"></i>{{trans('navs.general.home')}}</a>
						</div>
					</div>
				</div>
			</div>
			<!-- end row -->

		</div>
		<!-- end container -->
	</div>
	<!-- end auth page content -->

	
	<!-- footer -->
    @include('includes.footer')
	<!-- end Footer -->

</div>
<!-- end auth-page-wrapper -->
@endsection

@push('after-scripts')
	
<!-- particles js -->
<script src="{{ URL::asset('build/libs/particles.js/particles.js') }}"></script>
<!-- particles app js -->
<script src="{{ URL::asset('build/js/pages/particles.app.js') }}"></script>
@endpush