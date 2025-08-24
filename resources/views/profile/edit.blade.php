@extends('layouts.master')
@section('css')
<!-- Internal Select2 css -->
@endsection
@section('page-header')
<!-- Modal -->
<div class="modal fade" id="delete" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ trans('user/profile.delete_account_modal_title') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('profile.destroy') }}" method="post">
                @method('delete')
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status">{{ trans('user/profile.delete_account_modal_confirmation_label') }}</label>
                        <input class="form-control" id="password" name="password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('user/profile.modal_close_button') }}</button>
                    <button type="submit" class="btn btn-danger">{{ trans('user/profile.modal_confirm_button') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{ trans('user/profile.breadcrumb_profile') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('user/profile.breadcrumb_edit_profile') }}</span>
						</div>
					</div>
					<div class="d-flex my-xl-auto right-content">
						<div class="pr-1 mb-3 mb-xl-0">
							<button type="button" class="btn btn-info btn-icon ml-2"><i class="mdi mdi-filter-variant"></i></button>
						</div>
						<div class="pr-1 mb-3 mb-xl-0">
							<button type="button" class="btn btn-danger btn-icon ml-2"><i class="mdi mdi-star"></i></button>
						</div>
						<div class="pr-1 mb-3 mb-xl-0">
							<button type="button" class="btn btn-warning  btn-icon ml-2"><i class="mdi mdi-refresh"></i></button>
						</div>
						<div class="mb-3 mb-xl-0">
							<div class="btn-group dropdown">
								<button type="button" class="btn btn-primary">{{ trans('user/profile.date_button') }}</button>
								<button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" id="dropdownMenuDate" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<span class="sr-only">{{ trans('user/profile.toggle_dropdown_sr') }}</span>
								</button>
								<div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownMenuDate" data-x-placement="bottom-end">
									<a class="dropdown-item" href="#">{{ trans('user/profile.year_2015') }}</a>
									<a class="dropdown-item" href="#">{{ trans('user/profile.year_2016') }}</a>
									<a class="dropdown-item" href="#">{{ trans('user/profile.year_2017') }}</a>
									<a class="dropdown-item" href="#">{{ trans('user/profile.year_2018') }}</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
				<!-- row -->
				<div class="row row-sm">
					<!-- Col -->
					<div class="col-lg-4">
						<div class="card mg-b-20">
							<div class="card-body">
								<div class="pl-0">
									<div class="main-profile-overview">
										<div class="main-img-user profile-user">
											<img alt="" src="{{URL::asset('admin_assets/img/faces/6.png')}}"><a class="fas fa-camera profile-edit" href="JavaScript:void(0);"></a>
										</div>
										<div class="d-flex justify-content-between mg-b-20">
											<div>
												<h5 class="main-profile-name">{{Auth::user()->name}}</h5>
												<p class="main-profile-name-text">{{Auth::user()->email}}</p>
											</div>
										</div>
										
										
										<hr class="mg-y-30">
										<label class="main-content-label tx-13 mg-b-20">{{ trans('user/profile.personal_information_sidebar_label') }}</label>
										<div class="main-profile-social-list">
										
											<div class="media">
												<div class="media-icon bg-success-transparent text-success">
													<i class="icon ion-logo-slack"></i>
												</div>
												<div class="media-body">
													<span>{{ trans('user/profile.email_sidebar_label') }}</span>
													<div>
														{{Auth::user()->email}}
													</div>
												</div>
											</div>
										
										</div>
										<hr class="mg-y-30">
									
										
										
									</div><!-- main-profile-overview -->
								</div>
							</div>
						</div>
						<div class="card mg-b-20">
							<div class="card-body">
								<div class="mb-4 main-content-label">{{ trans('user/profile.delete_account_card_title') }}</div>
								<form class="form-horizontal" method="POST" action="{{ route('profile.destroy') }}">
									@csrf
									@method('delete')
									<p>{{ trans('user/profile.delete_account_warning_text') }}</p>
							
							</div>
							<div class="card-footer text-left">
								<p  class="btn btn-danger waves-effect waves-light" data-toggle="modal" data-target="#delete">{{ trans('user/profile.delete_account_button') }}</p>
							</div>
						</div>
					</div>

					<!-- Col -->
					<div class="col-lg-8">
						<div class="card">
							<div class="card-body">
								<div class="mb-4 main-content-label">{{ trans('user/profile.personal_information_form_title') }}</div>
								<form class="form-horizontal" method="POST" action="{{ route('profile.update') }}">
									@csrf
									@method('patch')
									<div class="mb-4 main-content-label">{{ trans('user/profile.username_form_subheading') }}</div>
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('user/profile.username_form_label') }}</label>
											</div>
											<div class="col-md-9">
												<input type="text" name="name" class="form-control"  placeholder="{{ trans('user/profile.username_form_placeholder') }}" value="{{Auth::user()->name}}">
											</div>
										</div>
									</div>
									
									<div class="mb-4 main-content-label">{{ trans('user/profile.contact_information_form_title') }}</div>
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('user/profile.email_form_label') }}</label>
											</div>
											<div class="col-md-9">
												<input type="text" name="email" class="form-control"  placeholder="{{ trans('user/profile.email_form_placeholder') }}" value="{{Auth::user()->email}}">
											</div>
										</div>
									</div>
									
								
								
								
							</div>
							<div class="card-footer text-left">
								<button  class="btn btn-primary waves-effect waves-light">{{ trans('user/profile.update_data_button') }}</button>
							</div>
						</form>

						</div>
						<div class="card">
							<div class="card-body">
								<div class="mb-4 main-content-label">{{ trans('user/profile.change_password_form_title') }}</div>
								<form class="form-horizontal" method="POST" action="{{ route('password.update') }}">
									@csrf
									@method('PUT')
									
									
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('user/profile.current_password_label') }} </label>
											</div>
											<div class="col-md-9">
												<input name="current_password" type="password" class="form-control"  placeholder="" value="">
											</div>
										</div>
									</div>
									
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('user/profile.new_password_label') }} </label>
											</div>
											<div class="col-md-9">
												<input  name="password" type="password" class="form-control"  placeholder="" value="">
											</div>
										</div>
									</div>
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('user/profile.confirm_password_label') }}</label>
											</div>
											<div class="col-md-9">
												<input  name="password_confirmation" type="password" class="form-control"  placeholder="" value="">
											</div>
										</div>
									</div>
									
									
									
								
							</div>
							<div class="card-footer text-left">
								<button  class="btn btn-primary waves-effect waves-light">{{ trans('user/profile.save_password_button') }} </button>
							</div>
						</form>

						</div>
						<div class="card">
							

						</div>
					</div>
					<!-- /Col -->
				</div>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')


@endsection