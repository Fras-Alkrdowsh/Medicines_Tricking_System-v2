@extends('admin.layouts.master')
@section('css')
<!-- Internal Select2 css -->
<link href="{{URL::asset('admin_assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('admin_assets/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>

@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex"><h4 class="content-title mb-0 my-auto">{{ trans('pharmacy/messages.mail_title') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pharmacy/messages.contact_support_breadcrumb') }}</span></div>
					</div>
					@include('layouts.data')

				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
@include('admin.messages_alert')

				<!-- row opened -->
				<div class="row row-sm">
					
					<div class="col-xl-9 col-lg-8 col-md-12 col-sm-12">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title">{{ trans('pharmacy/messages.contact_support_card_title') }}</h3>
							</div>
							<div class="card-body">
								<form action="{{route('pharmacist.Messages.store')}}" method="post" autocomplete="off">
									@csrf
									<div class="form-group">
										<div class="row align-items-center">
											<label class="col-sm-2">{{ trans('pharmacy/messages.subject_label') }}</label>
											<div class="col-sm-10">
												<input type="text" class="form-control" name="subject">
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row ">
											<label class="col-sm-2">{{ trans('pharmacy/messages.content_label') }}</label>
											<div class="col-sm-10">
												<textarea rows="10" class="form-control" name="message"></textarea>
											</div>
										</div>
									</div>
							</div>
							<div class="card-footer d-sm-flex">
							
								<div class="btn-list mr-auto">
									
									<button class="btn btn-danger btn-space">{{ trans('pharmacy/messages.send_button') }}</button>
								</div>
							</div>
						</form>

						</div>
					</div>
				</div>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
<!-- Moment js -->
<script src="{{URL::asset('admin_assets/plugins/notify/js/notifIt.js')}}"></script>
<script src="{{URL::asset('admin_assets/plugins/notify/js/notifit-custom.js')}}"></script>

<script src="{{URL::asset('admin_assets/plugins/raphael/raphael.min.js')}}"></script>
<!-- Internal Select2.min js -->
<script src="{{URL::asset('admin_assets/plugins/select2/js/select2.min.js')}}"></script>
<script src="{{URL::asset('admin_assets/js/select2.js')}}"></script>
@endsection