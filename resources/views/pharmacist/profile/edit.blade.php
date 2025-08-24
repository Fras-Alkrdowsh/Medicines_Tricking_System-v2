@extends('admin.layouts.master')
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
                <h5 class="modal-title" id="exampleModalLabel">{{ trans('pharmacy/profile.delete_account_modal_title') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('pharmacist.profile.destroy') }}" method="post">
                @method('delete')
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status">{{ trans('pharmacy/profile.delete_account_modal_confirmation_label') }}</label>
                        <input class="form-control" id="password" name="password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('pharmacy/profile.modal_close_button') }}</button>
                    <button type="submit" class="btn btn-danger">{{ trans('pharmacy/profile.modal_confirm_button') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{ trans('pharmacy/profile.breadcrumb_profile') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pharmacy/profile.breadcrumb_edit_profile') }}</span>
						</div>
					</div>
					@include('layouts.data')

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
											<img alt="" src="{{URL::asset('admin_assets/img/pharmacy.jfif')}}"><a class="fas fa-camera profile-edit" href="JavaScript:void(0);"></a>
										</div>
										<div class="d-flex justify-content-between mg-b-20">
											<div>
												<h5 class="main-profile-name">{{Auth::user()->name}}</h5>
												<p class="main-profile-name-text">{{Auth::user()->email}}</p>
											</div>
										</div>
										
										
										<hr class="mg-y-30">
										<label class="main-content-label tx-13 mg-b-20">{{ trans('pharmacy/profile.personal_information_label') }}</label>
										<div class="main-profile-social-list">
										
											<div class="media">
												<div class="media-icon bg-primary-transparent text-primary">
													<i class="icon ion-md-phone-portrait"></i>
												</div>
												<div class="media-body">
													<span>{{ trans('pharmacy/profile.phone_number_label') }}</span>
													<div>
														{{Auth::user()->Phone}}
													</div>
												</div>
											</div>
											<div class="media">
												<div class="media-icon bg-success-transparent text-success">
													<i class="icon ion-logo-slack"></i>
												</div>
												<div class="media-body">
													<span>{{ trans('pharmacy/profile.email_label_sidebar') }}</span>
													<div>
														{{Auth::user()->email}}
													</div>
												</div>
											</div>
											<div class="media">
												<div class="media-icon bg-info-transparent text-info">
													<i class="icon ion-md-locate"></i>
												</div>
												<div class="media-body">
													<span>{{ trans('pharmacy/profile.current_location_label') }}</span>
													<div>
														{{Auth::user()->address}}											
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
								<div class="mb-4 main-content-label">{{ trans('pharmacy/profile.delete_account_card_title') }}</div>
								<form class="form-horizontal" method="POST" action="{{ route('pharmacist.profile.destroy') }}">
									@csrf
									@method('delete')
									<p>{{ trans('pharmacy/profile.delete_account_warning_text') }}</p>
							
							</div>
							<div class="card-footer text-left">
								<p  class="btn btn-danger waves-effect waves-light" data-toggle="modal" data-target="#delete">{{ trans('pharmacy/profile.delete_account_button') }}</p>
							</div>
						</div>
					</div>

					<!-- Col -->
					<div class="col-lg-8">
						<div class="card">
							<div class="card-body">
								<div class="mb-4 main-content-label">{{ trans('pharmacy/profile.personal_information_form_label') }}</div>
								<form class="form-horizontal" method="POST" action="{{ route('pharmacist.profile.update') }}">
									@csrf
									@method('patch')
									<div class="mb-4 main-content-label">{{ trans('pharmacy/profile.username_form_subheading') }}</div>
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('pharmacy/profile.username_form_label') }}</label>
											</div>
											<div class="col-md-9">
												<input type="text" name="name" class="form-control"  placeholder="{{ trans('pharmacy/profile.username_form_placeholder') }}" value="{{Auth::user()->name}}">
											</div>
										</div>
									</div>
									
									<div class="mb-4 main-content-label">{{ trans('pharmacy/profile.contact_information_form_label') }}</div>
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('pharmacy/profile.email_form_label') }}</label>
											</div>
											<div class="col-md-9">
												<input type="text" name="email" class="form-control"  placeholder="{{ trans('pharmacy/profile.email_form_placeholder') }}" value="{{Auth::user()->email}}">
											</div>
										</div>
									</div>
									
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('pharmacy/profile.phone_form_label') }}</label>
											</div>
											<div class="col-md-9">
												<input type="text" name="phone" class="form-control"  placeholder="{{ trans('pharmacy/profile.phone_form_placeholder') }}" value="{{Auth::user()->Phone}}">
											</div>
										</div>
									</div>

									<div class="mb-4 main-content-label">{{ trans('pharmacy/profile.address_form_label') }}</div>
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('pharmacy/profile.current_address_form_label') }}</label>
											</div>
											<div class="col-md-6">
												<input type="text" name="address" class="form-control" id="searchInput"  placeholder="{{ trans('pharmacy/profile.current_address_form_placeholder') }}" value="{{Auth::user()->address}}">
											</div>
											<p class="btn btn-main-primary " onclick="searchLocation()">{{ trans('pharmacy/profile.search_button') }}</p>

										</div>
										
									</div>
									
									<input type="hidden" name="latitude" value="{{Auth::user()->latitude}}" id="lat">
                                     <input type="hidden" name="longitude" value="{{Auth::user()->longitude}}" id="long">
									
									
									
								
							</div>
							<div class="card-footer text-left">
								<button  class="btn btn-primary waves-effect waves-light">{{ trans('pharmacy/profile.update_data_button') }}</button>
							</div>
						</form>

						</div>
						<div class="card">
							<div class="card-body">
								<div class="mb-4 main-content-label">{{ trans('pharmacy/profile.change_password_form_label') }}</div>
								<form class="form-horizontal" method="POST" action="{{ route('password.update') }}">
									@csrf
									@method('PUT')
									
									
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('pharmacy/profile.current_password_label') }}</label>
											</div>
											<div class="col-md-9">
												<input name="current_password" type="password" class="form-control"  placeholder="" value="">
											</div>
										</div>
									</div>
									
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('pharmacy/profile.new_password_label') }}</label>
											</div>
											<div class="col-md-9">
												<input  name="password" type="password" class="form-control"  placeholder="" value="">
											</div>
										</div>
									</div>
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">{{ trans('pharmacy/profile.confirm_password_label') }}</label>
											</div>
											<div class="col-md-9">
												<input  name="password_confirmation" type="password" class="form-control"  placeholder="" value="">
											</div>
										</div>
									</div>
									
									
									
							</div>
							<div class="card-footer text-left">
								<button  class="btn btn-primary waves-effect waves-light">{{ trans('pharmacy/profile.save_password_button') }}</button>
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
<!--Internal  Chart.bundle js -->
<script src="{{URL::asset('admin_assets/plugins/chart.js/Chart.bundle.min.js')}}"></script>
<!-- Internal Select2.min js -->
<script>
	// إنشاء خريطة Leaflet
	 let latituded = document.getElementById("lat");
		let longtuded = document.getElementById("long");
   

	function searchLocation() {
	   


		const locationName = $('#searchInput').val();
	   
		const url = 'https://nominatim.openstreetmap.org/search?q='+locationName+'&format=json&limit=1';

		fetch(url)
			.then(response => {
				if (!response.ok) {
					throw new Error('Network response was not ok');
				}
				return response.json();
			})
			.then(data => {
				console.log('Response:', data); // عرض محتوى الرد في وحدة التحكم

				if (data && data.length > 0 && data[0].lat && data[0].lon) {
					const lat = data[0].lat;
					const lon = data[0].lon;
				   
						latituded.value = lat; 
						longtuded.value = lon; 
						alert('{{ trans("pharmacy/profile.alert_address_added_successfully") }}');
				} else {
					console.error('No data found for the location entered.');
					alert('{{ trans("pharmacy/profile.alert_location_not_found") }}');
				}
			})
			.catch(error => {
				console.error('Failed to fetch data from OpenStreetMap.', error);
				alert('{{ trans("pharmacy/profile.alert_osm_fetch_error") }}');
			});
	}
</script>
@endsection