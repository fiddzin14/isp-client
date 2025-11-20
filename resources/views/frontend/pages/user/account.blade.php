@extends('frontend.layouts.default',[
    'boxedLayout' => false,
    'headerInverse' => false,
    'headerMenu' => false,
    'headerMegaMenu' => false,
    'bodyExtraClass' => '',
    'sidebarHide' => false,
    'sidebarTwo' => false,
    'sidebarSearch' => false,
    'topMenu' => true,

    'sidebarRight' => false,
    'sidebarLight' => false,
    'sidebarWide' => false,
    'sidebarHide' => true,
    'sidebarMinified' => false,
    'contentFullHeight' => true,
    'contentFullWidth' => true,
    'contentInverseMode' => null,
])

@section('title', __('navs.frontend.user.account'))

@section('content')
{{-- <div class="position-relative mx-n4 mt-n4">
	<div class="profile-wid-bg profile-setting-img">
		<img src="{{ URL::asset('build/images/profile-bg.jpg') }}" class="profile-wid-img" alt="">
		<div class="overlay-content">
			<div class="text-end p-3">
				<div class="p-0 ms-auto rounded-circle profile-photo-edit">
					<input id="profile-foreground-img-file-input" type="file" class="profile-foreground-img-file-input">
					<label for="profile-foreground-img-file-input" class="profile-photo-edit btn btn-light">
						<i class="ri-image-edit-line align-bottom me-1"></i> Change Cover
					</label>
				</div>
			</div>
		</div>
	</div>
</div> --}}

<div class="row mt-5">
	<div class="col-xxl-3">
		<div class="card mt-n5">
			<div class="card-body p-4">
				<div class="text-center">
					<div class="profile-user position-relative d-inline-block mx-auto mb-4">
						@if($logged_in_user->picture)
							<img src="{{ $logged_in_user->picture }}" class="rounded-circle avatar-xl img-thumbnail user-profile-image" id="picture" alt="profile">
						@else
							<img src="{{ asset('/img/user/user.png') }}" class="rounded-circle avatar-xl img-thumbnail user-profile-image" id="picture" alt="profile">
						@endif
					</div>
					<h5 class="fs-16 mb-1">{{ $logged_in_user->full_name }}</h5>
					<p class="text-muted mb-0">{{ $logged_in_user->roles_label }}</p>
				</div>
			</div>
		</div>
		<!--end card-->
	</div>
	<!--end col-->
	<div class="col-xxl-9">
		<div class="card mt-xxl-n5">
			<div class="card-header">
				<ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
					<li class="nav-item">
						<a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab">
							<i class="fas fa-home"></i>
							{{__('labels.frontend.user.profile.tabs.edit')}}
						</a>
					</li>
					@if($logged_in_user->canChangePassword())
					<li class="nav-item">
						<a class="nav-link" data-bs-toggle="tab" href="#changePassword" role="tab">
							<i class="far fa-user"></i>
							{{__('labels.frontend.user.profile.tabs.change_password')}}
						</a>
					</li>
					@endif
				</ul>
			</div>
			<div class="card-body p-4">
				@include('frontend.includes.component.messages')
				<div class="tab-content">
					@include('frontend.pages.user.account.tabs.edit')
					@includeWhen($logged_in_user->canChangePassword(),'frontend.pages.user.account.tabs.change-password')
				</div>
			</div>
		</div>
	</div>
	<!--end col-->
</div>
<!--end row-->
@endsection