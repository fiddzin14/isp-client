<script src="{{mix('/js/frontend/manifest.js')}}"></script>
<script src="{{mix('/js/frontend/vendor.js')}}"></script>
<script src="{{mix('/js/frontend/app.js')}}"></script>
<script src="{{mix('/js/'.config('main.frontend.template').'.js')}}"></script>
@stack('before-scripts')
<script>
var app_url = '{{ url('/') }}';
$(document).ready(function() {
	App.init();
});
@include('frontend.includes.component.swal')
</script>
@include('frontend.includes.component.ga')
@stack('after-scripts')
