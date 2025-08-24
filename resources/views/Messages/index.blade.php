@extends('layouts.master')
@section('css')
<!-- Internal Select2 css -->
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex"><h4 class="content-title mb-0 my-auto">{{ trans('user/messages.mail_breadcrumb') }} </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('user/messages.inbox_breadcrumb') }}</span></div>
					</div>
					@include('layouts.data')
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
				<!-- row opened -->
				<div class="row row-sm">
					@forelse ($messages as $message)
						<div class="col-xl-9 col-lg-8 col-md-12 col-sm-12">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title">{{ trans('user/messages.inbox_title') }}  <span class="badge badge-primary">{{ trans('user/messages.inbox_badge') }}</span></h4>
								</div>
								<div class="card-body">
									<div class="email-media">
										<div class="mt-0 d-sm-flex">
											<img class="ml-2 rounded-circle avatar-xl" src="{{ $message->sendable && method_exists($message->sendable, 'getAvatar') ? $message->sendable->getAvatar() : URL::asset('admin_assets/img/faces/6.png') }}" alt="avatar">
											<div class="media-body">
												<div class="float-left d-none d-md-flex fs-15">
													<span class="mr-3">{{ $message->created_at->diffForHumans()}}</span>
													<small class="mr-3"><i class="bx bx-star tx-18" data-toggle="tooltip" title="" data-original-title="{{ trans('user/messages.rated_tooltip') }}"></i></small>
													<small class="mr-3"><i class="bx bx-reply tx-18" data-toggle="tooltip" title="" data-original-title="{{ trans('user/messages.reply_tooltip') }}"></i></small>
													<div class="mr-3">
														<a href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class="fe fe-more-horizontal  tx-18" data-toggle="tooltip" title="" data-original-title="{{ trans('user/messages.view_more_tooltip') }}"></i></a>
														<div class="dropdown-menu">
															<a class="dropdown-item" href="#">{{ trans('user/messages.dropdown_reply') }}</a>
															<a class="dropdown-item" href="#">{{ trans('user/messages.dropdown_report_spam') }}</a>
															<a class="dropdown-item" href="#">{{ trans('user/messages.dropdown_delete') }}</a>
															<a class="dropdown-item" href="#">{{ trans('user/messages.dropdown_show_original') }}</a>
															<a class="dropdown-item" href="#">{{ trans('user/messages.dropdown_print') }}</a>
															<a class="dropdown-item" href="#">{{ trans('user/messages.dropdown_filter') }}</a>
														</div>
													</div>
												</div>
												<div class="media-title  font-weight-bold mt-3">
													{{ $message->sendable ? ($message->sendable->name ?? $message->sendable->email ?? '---') : '---' }}
													<span class="text-muted">({{ class_basename($message->sendable_type) }})</span>
												</div>
												<p class="mb-0">{{ $message->sendable && property_exists($message->sendable, 'email') ? $message->sendable->email : '' }}</p>
												<small class="mr-2 d-md-none">{{ $message->created_at->format('M d , Y h:i a') }}</small>
												<small class="mr-2 d-md-none"><i class="fe fe-star text-muted" data-toggle="tooltip" title="" data-original-title="{{ trans('user/messages.rated_tooltip') }}"></i></small>
												<small class="mr-2 d-md-none"><i class="fa fa-reply text-muted" data-toggle="tooltip" title="" data-original-title="{{ trans('user/messages.reply_tooltip') }}"></i></small>
											</div>
										</div>
									</div>
									<div class="eamil-body mt-5">
										<h6>{{$message->subject}}</h6>
										<p>{{$message->message}}. </p>
										<p class="mb-0">{{ trans('user/messages.thanking_you_sir') }}</p>
										<hr>
									</div>
								</div>
								<div class="card-footer text-left">
									<a class="btn btn-primary mt-1 mb-1" href="#"><i class="fa fa-reply"></i> {{ trans('user/messages.dropdown_reply') }}</a>
									<a class="btn btn-info mt-1 mb-1" href="#"><i class="fa fa-share"></i> {{ trans('user/messages.forward_button') }}</a>
								</div>
							</div>
						</div>
					@empty
						<div class="col-12">
							<div class=" alert alert-info text-center">
								{{ trans('user/messages.no_messages_to_read') }}
							</div>
						</div>
					@endforelse
				</div>
			</div>
		</div>
@endsection
@section('js')

@endsection