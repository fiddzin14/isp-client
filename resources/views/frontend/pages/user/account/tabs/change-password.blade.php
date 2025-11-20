<div class="tab-pane" id="changePassword" role="tabpanel">
	{{ Form::open(['route' => ['frontend.auth.password.update'], 'class' => 'form-horizontal', 'method' => 'patch']) }}
		<div class="row g-2">
			<div class="col-lg-4">
				<div>
					<label for="old_password" class="form-label">{{ __('validation.attributes.frontend.old_password') }}*</label>
					{{ Form::password('old_password',['class' => 'form-control', 'required' => 'required', 'placeholder' => __('validation.attributes.frontend.old_password')]) }}
				</div>
			</div>
			<!--end col-->
			<div class="col-lg-4">
				<div>
					<label for="password" class="form-label">{{ __('validation.attributes.frontend.new_password') }}*</label>
					{{ Form::password('password', ['class' => 'form-control', 'required' => 'required', 'placeholder' => __('validation.attributes.frontend.new_password')]) }}	
				</div>
			</div>
			<!--end col-->
			<div class="col-lg-4">
				<div>
					<label for="password_confirmation" class="form-label">{{ __('validation.attributes.frontend.new_password_confirmation') }}*</label>
					{{ Form::password('password_confirmation', ['class' => 'form-control', 'required' => 'required', 'placeholder' => __('validation.attributes.frontend.new_password_confirmation')]) }}
				</div>
			</div>
			<!--end col-->
			<div class="col-lg-12">
				<div class="text-end">
					{{ Form::submit(__('labels.general.buttons.update'), ['class' => 'btn btn-primary width-150', 'id' => 'change-password']) }}
				</div>
			</div>
			<!--end col-->
		</div>
		<!--end row-->
		{{ Form::close() }}
</div>