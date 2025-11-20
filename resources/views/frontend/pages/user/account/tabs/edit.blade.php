<div class="tab-pane active" id="personalDetails" role="tabpanel">
    {{ Form::model($logged_in_user, ['route' => 'frontend.user.profile.update', 'class' => 'form-horizontal', 'method' => 'PATCH', 'files' => true, 'id' => 'form_edit_profile', 'name' => 'form_edit_profile']) }}
        <div class="row">
            <div class="col-lg-12">
                <div class="mb-3">
                    <label for="username" class="form-label">{{ __('validation.attributes.frontend.username') }}</label>
                    {{ Form::text('username', null,
                        ['class' => 'form-control',$logged_in_user->canChangeUsername() ? 'required' : 'disabled' , 'minlength'=> 3 , 'maxlength' => '20', 'placeholder' => __('validation.attributes.frontend.username')]) }}
                </div>
            </div>

            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="first_name" class="form-label">{{ __('validation.attributes.frontend.first_name') }}</label>
                    {{ Form::text('first_name', null,
                        ['class' => 'form-control','required' => 'required', 'minlength'=> 3, 'maxlength' => '20', 'placeholder' => __('validation.attributes.frontend.first_name')]) }}
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="last_name" class="form-label">{{ __('validation.attributes.frontend.last_name') }}</label>
                    {{ Form::text('last_name', null,
                        ['class' => 'form-control','required' => 'required', 'minlength'=>3, 'maxlength' => '20', 'placeholder' => __('validation.attributes.frontend.last_name')]) }}    
                </div>
            </div>

            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="phone" class="form-label">{{ __('validation.attributes.frontend.phone') }}</label>
                    {{ Form::text('phone', null,
                        ['class' => 'form-control', $logged_in_user->canChangePhone() ? 'required' : 'disabled', 'minlength'=> 3, 'maxlength' => '20', 'placeholder' => __('validation.attributes.frontend.phone')]) }}
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('validation.attributes.frontend.email') }}</label>
                    {{ Form::text('email', null,
                        ['class' => 'form-control', $logged_in_user->canChangeEmail() ? 'required' : 'disabled', 'minlength'=>3, 'maxlength' => '20', 'placeholder' => __('validation.attributes.frontend.email')]) }}    
                </div>
            </div>
            
            <div class="col-lg-12">
                <div class="mb-3">
                    <label for="phonenumberInput" class="form-label">{{__('validation.attributes.frontend.avatar')}}</label><br>
                    <input type="radio" name="avatar_type" value="none" {{ $logged_in_user->avatar_type == 'none' ? 'checked' : '' }} /> None
                    <input type="radio" name="avatar_type" value="gravatar" {{ $logged_in_user->avatar_type == 'gravatar' ? 'checked' : '' }} /> Gravatar
                    <input type="radio" name="avatar_type" value="storage" {{ $logged_in_user->avatar_type == 'storage' ? 'checked' : '' }} /> Upload
                    @foreach($logged_in_user->providers as $provider)
                        @if(strlen($provider->avatar))
                            <input type="radio" name="avatar_type" value="{{ $provider->provider }}" {{ $logged_in_user->avatar_type == $provider->provider ? 'checked' : '' }} /> {{ ucfirst($provider->provider) }}
                        @endif
                    @endforeach

                    <div class="form-group hidden mt-2" id="avatar_location">
                        <input name="avatar_location" type="file" id="avatar_location" accept="image/x-png,image/jpeg,image/jpg" >
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="hstack gap-2 justify-content-end">
                    {{ Form::submit(__('labels.general.buttons.update'), ['class' => 'btn btn-primary width-150' , 'id' => 'update-profile']) }}</button>
                </div>
            </div>
        </div>
    {{ Form::close() }}
</div>
<!--end tab-pane-->

@push('after-scripts')
    <script>
        $(function() {
            var avatar_location = $("#avatar_location");

            if ($('input[name=avatar_type]:checked').val() === 'storage') {
                avatar_location.show();
            } else {
                avatar_location.hide();
            }

            $('input[name=avatar_type]').change(function() {
                if ($(this).val() === 'storage') {
                    avatar_location.show();
                } else {
                    avatar_location.hide();
                }
            });

            $('input[name=avatar_location]').change(function() {

                if (this.files && this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#picture').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });

        });



    </script>
@endpush
