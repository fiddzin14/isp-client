@extends('frontend.layouts.default', ['contentFullHeight' => true])

@section('title', 'Dashboard')

@section('page-headerxxx')
<h1 class="page-header">{{__('notifications.header-menu')}}
    <small>
        {{ __('notifications.index')}}
    </small>
</h1>
@endsection


@push('css')

@endpush

@php
    $data = json_decode($notification->data,true);
    $unread = ($notification->read_at == null) ? ' unread' : '';
@endphp

@section('content')
			<div class="vertical-box with-grid">

				<div class="vertical-box-column bg-white">
					<div class="vertical-box">
						<div class="wrapper bg-silver-lighter clearfix">
							<div class="pull-left">

								<div class="btn-group m-r-5">
									<a href="{{route('admin.notification.destroy',['id'=>$notification->id])}}" class="btn btn-white btn-sm"><i class="fa fa-trash f-s-14 m-r-3 m-r-xs-0 t-plus-1"></i> <span class="hidden-xs">{{__('buttons.general.crud.delete')}}</span></a>
								</div>
							</div>
							<div class="pull-right">

								<div class="btn-group m-l-5">
									<a href="{{route('admin.notification.index')}}" class="btn btn-white btn-sm"><i class="fa fa-times f-s-14 t-plus-1"></i></a>
								</div>
							</div>
						</div>
						<div class="vertical-box-row">
							<div class="vertical-box-cell">
								<div class="vertical-box-inner-cell">
									<div data-scrollbar="true" data-height="100%">
										<div class="wrapper">
											<h3 class="m-t-0 m-b-15 f-w-500">{{$data['subject']}}</h3>
											<ul class="media-list underline m-b-15 p-b-15">
												<li class="media media-sm clearfix">
													<a href="javascript:;" class="pull-left">
														<img class="media-object rounded-corner" alt="" src="/img/brand/logo-icon-otomain.png" />
													</a>
													<div class="media-body">
														<div class="email-from text-inverse f-s-14 f-w-600 m-b-3">
															{{__('strings.notifications.from')}} {{ app_name()}}
														</div>
														<div class="m-b-3"><i class="fa fa-clock fa-fw"></i> {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}</div>
														<div class="email-to">
															{{__('strings.notifications.to')}} : {{auth()->user()->full_name}}
														</div>
													</div>
												</li>
											</ul>


											<p class="f-s-12 text-inverse">
												{{renderMarkdown($data['details'])}}
											</p>

										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="wrapper bg-silver-lighter text-right clearfix">

							<div class="btn-group m-l-5">
								<a href="{{route('admin.notification.index')}}" class="btn btn-white btn-sm"><i class="fa fa-times"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
@endsection
