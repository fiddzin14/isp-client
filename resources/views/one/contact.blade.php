		<!-- begin #contact -->
		<div id="contact" class="content bg-silver-lighter" data-scrollview="true">
			<!-- begin container -->
			<div class="container">
				<h2 class="content-title">Contact Us</h2>
				<p class="content-desc">
					Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum consectetur eros dolor,<br />
					sed bibendum turpis luctus eget
				</p>
				<!-- begin row -->
				<div class="row">
					<!-- begin col-6 -->
					<div class="col-lg-6" data-animation="true" data-animation-type="fadeInLeft">
						<h3>If you have a project you would like to discuss, get in touch with us.</h3>
						<p>
							Morbi interdum mollis sapien. Sed ac risus. Phasellus lacinia, magna a ullamcorper laoreet, lectus arcu pulvinar risus, vitae facilisis libero dolor a purus.
						</p>
						<p>
							<strong>SeanTheme Studio, Inc</strong><br />
							795 Folsom Ave, Suite 600<br />
							San Francisco, CA 94107<br />
							P: (123) 456-7890<br />
						</p>
						<p>
							<span class="phone">+11 (0) 123 456 78</span><br />
							<a href="mailto:hello@emailaddress.com" class="text-primary">seanthemes@support.com</a>
						</p>
					</div>
					<!-- end col-6 -->
					<!-- begin col-6 -->
					<div class="col-lg-6 form-col" data-animation="true" data-animation-type="fadeInRight">
                        <form class="form-horizontal" action="{{route('frontend.contact.send')}}" method="post">
                            @csrf

                            @guest
							<div class="form-group row m-b-15">
								<label class="col-form-label col-md-3 text-md-right">{{__('validation.attributes.name')}} <span class="text-primary">*</span></label>
								<div class="col-md-9 ">
									<input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : ''}}" minlength="6" required value="{{old('name')}}"/>
                                    {!! $errors->first('name', '<div class=\'invalid-feedback\'>:message</div>') !!}
								</div>
							</div>
							<div class="form-group row m-b-15">
								<label class="col-form-label col-md-3 text-md-right">{{__('validation.attributes.email')}} <span class="text-primary">*</span></label>
								<div class="col-md-9">
									<input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : ''}}" value="{{old('email')}}" required />
                  {!! $errors->first('email', '<div class=\'invalid-feedback\'>:message</div>') !!}
								</div>
							</div>
							<div class="form-group row m-b-15">
								<label class="col-form-label col-md-3 text-md-right">{{__('validation.attributes.phone')}}<span class="text-primary">*</span></label>
								<div class="col-md-9">
									<input type="text" name="phone" class="form-control {{ $errors->has('phone') ? 'is-invalid' : ''}}" required value="{{old('phone')}}"/>
                  {!! $errors->first('phone', '<div class=\'invalid-feedback\'>:message</div>') !!}
								</div>
                            </div>
                            @endguest
                            <div class="form-group row m-b-15">
								<label class="col-form-label col-md-3 text-md-right">{{__('validation.attributes.subject')}} <span class="text-primary">*</span></label>
								<div class="col-md-9 ">
									<input type="text" name="subject" class="form-control {{ $errors->has('subject') ? 'is-invalid' : ''}}" minlength="6" required value="{{old('subject')}}"/>
                                    {!! $errors->first('subject', '<div class=\'invalid-feedback\'>:message</div>') !!}
								</div>
							</div>
							<div class="form-group row m-b-15">
								<label class="col-form-label col-md-3 text-md-right ">{{__('validation.attributes.message')}} <span class="text-primary">*</span></label>
								<div class="col-md-9">
									<textarea name="message" class="form-control {{ $errors->has('message') ? 'is-invalid' : ''}}" rows="10" minlength=10 maxlength=400 required>{{old('message')}}</textarea>
                  {!! $errors->first('message', '<div class=\'invalid-feedback\'>:message</div>') !!}
								</div>
							</div>

							@if(config('main.captcha_status.contact_form'))
					        {!! no_captcha()->input('g-recaptcha-response'); !!}
					        @endif

							<div class="form-group row m-b-15">
								<label class="col-form-label col-md-3 text-md-right"></label>
								<div class="col-md-9 text-left">
									<button type="submit" class="btn btn-theme btn-primary btn-block">{{__('buttons.general.send_message')}}</button>
								</div>
							</div>
						</form>
					</div>
					<!-- end col-6 -->
				</div>
				<!-- end row -->
			</div>
			<!-- end container -->
		</div>
		<!-- end #contact -->
