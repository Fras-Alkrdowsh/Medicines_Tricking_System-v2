@extends('admin.layouts.master')

@section('css')
<!--  Owl-carousel css-->
<link href="{{URL::asset('admin_assets/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>

<link href="{{URL::asset('admin_assets/plugins/owl-carousel/owl.carousel.css')}}" rel="stylesheet" />
<!-- Maps css -->

@endsection
@section('page-header')

	
				
				<div class="breadcrumb-header justify-content-between">
					<div class="left-content">
						<div>
							
						  <h2 class="main-content-title tx-24 mg-b-1 mg-b-lg-1">{{ trans('pharmacy/dashboard.welcome_back', ['name' => Auth::user()->name]) }}</h2>
						  <p class="mg-b-0">{{ trans('pharmacy/dashboard.sales_monitoring_dashboard') }}</p>
						</div>
					</div>
					<div class="main-dashboard-header-right">
						<div>
							<label class="tx-13">{{ trans('pharmacy/dashboard.customer_ratings') }}</label>
							<div class="main-star">
								<i class="typcn typcn-star active"></i> <i class="typcn typcn-star active"></i> <i class="typcn typcn-star active"></i> <i class="typcn typcn-star active"></i> <i class="typcn typcn-star"></i> <span>(14,873)</span>
							</div>
						</div>
						<div>
							<label class="tx-13">{{ trans('pharmacy/dashboard.online_sales') }}</label>
							<h5>563,275</h5>
						</div>
						<div>
							<label class="tx-13">{{ trans('pharmacy/dashboard.offline_sales') }}</label>
							<h5>783,675</h5>
						</div>
					</div>
				</div>
				<!-- /breadcrumb -->
@endsection
@section('content')
@include('admin.messages_alert')

				<!-- row -->
				<div class="row">
					<div class="col-lg-3 col-md-6 mb-4">
						<div class="card bg-white text-dark shadow-sm border-0">
							<div class="card-body py-4">
								<div class="d-flex justify-content-between align-items-center">
									<div>
										<h5 class="tx-13 mb-2" style="font-size:1.05rem;">{{ trans('pharmacy/dashboard.all_groups') }}</h5>
										<h2 class="counter mb-0 font-weight-bold" style="font-size:2rem;">{{Auth::user()->catigories->count()}}</h2>
									</div>
									<div class="counter-icon rounded-circle bg-info text-white d-flex align-items-center justify-content-center ml-3" style="width:56px;height:56px;">
										<i class="fas fa-layer-group fa-xl"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 mb-4">
						<div class="card bg-white text-dark shadow-sm border-0">
							<div class="card-body py-4">
								<div class="d-flex justify-content-between align-items-center">
									<div>
										<h5 class="tx-13 mb-2" style="font-size:1.05rem;">{{ trans('pharmacy/dashboard.medicines_category_title') }}</h5>
										<h2 class="counter mb-0 font-weight-bold" style="font-size:2rem;">{{Auth::user()->medicines->count()}}</h2>
									</div>
									<div class="counter-icon rounded-circle bg-primary text-white d-flex align-items-center justify-content-center ml-3" style="width:56px;height:56px;">
										<i class="fas fa-capsules fa-xl"></i>
									</div>
								</div>
							</div>
						</div>

					</div>
					<div class="col-lg-3 col-md-6 mb-4">
						<div class="card bg-white text-dark shadow-sm border-0">
							<div class="card-body py-4">
								<div class="d-flex justify-content-between align-items-center">
									<div>
										<h5 class="tx-13 mb-2" style="font-size:1.05rem;">{{ trans('pharmacy/dashboard.services_category_title') }}</h5>
										<h2 class="counter mb-0 font-weight-bold" style="font-size:2rem;">{{Auth::user()->services->count()}}</h2>
									</div>
									<div class="counter-icon rounded-circle bg-success text-white d-flex align-items-center justify-content-center ml-3" style="width:56px;height:56px;">
										<i class="fas fa-concierge-bell fa-xl"></i>
									</div>
								</div>
							</div>
						</div>

					</div>
					<div class="col-lg-3 col-md-6 mb-4">
						<div class="card bg-white text-dark shadow-sm border-0">
							<div class="card-body py-4">
								<div class="d-flex justify-content-between align-items-center">
									<div>
										<h5 class="tx-13 mb-2" style="font-size:1.05rem;">{{ trans('pharmacy/dashboard.customer_ratings') }}</h5>
										<h2 class="counter mb-0 font-weight-bold" style="font-size:2rem;">7253</h2>
									</div>
									<div class="counter-icon rounded-circle bg-warning text-white d-flex align-items-center justify-content-center ml-3" style="width:56px;height:56px;">
										<i class="fas fa-star fa-xl"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- row closed -->

				<!-- row opened -->
				<div class="row row-sm">
					<div class="col-md-12 col-lg-12 col-xl-7">
						<div class="card">
							<div class="card-header bg-transparent pd-b-0 pd-t-20 bd-b-0">
								<div class="d-flex justify-content-between">
									<h4 class="card-title mb-0">{{ trans('pharmacy/dashboard.order_status_title') }}</h4>
									<i class="mdi mdi-dots-horizontal text-gray"></i>
								</div>
								<p class="tx-12 text-muted mb-0">{{ trans('pharmacy/dashboard.order_status_description') }}</p>
							</div>
							<div class="card-body">
								<div class="total-revenue">
																	  <div>
									  <h4>120,750</h4>
									  <label><span class="bg-primary"></span>{{ trans('pharmacy/dashboard.success_orders') }}</label>
									</div>
									<div>
									  <h4>56,108</h4>
									  <label><span class="bg-danger"></span>{{ trans('pharmacy/dashboard.pending_orders') }}</label>
									</div>
									<div>
									  <h4>32,895</h4>
									  <label><span class="bg-warning"></span>{{ trans('pharmacy/dashboard.failed_orders') }}</label>
									</div>
								  </div>
								<div id="bar" class="sales-bar mt-4"></div>
							</div>
						</div>
					</div>
					<div class="col-lg-12 col-xl-5">
						<div class="card card-dashboard-map-one">
							<label class="main-content-label">{{ trans('pharmacy/dashboard.sales_revenue_title') }}</label>
							<span class="d-block mg-b-20 text-muted tx-12">{{ trans('pharmacy/dashboard.sales_revenue_description') }}</span>
							<div class="d-flex justify-content-center align-items-center" style="min-height:240px;">
								<img src="{{URL::asset('admin_assets/img/pharmacy_dashboard.webp')}}" alt="" class="img-fluid" style="max-height:270px;">
							</div>
						</div>
					</div>
				</div>
				<!-- row closed -->

				<!-- row opened -->
				<div class="row row-sm">
					<div class="col-xl-4 col-md-12 col-lg-12">
						<div class="card">
							<div class="card-header pb-1">
								<h3 class="card-title mb-2">{{ trans('pharmacy/dashboard.last_added_medicines_title') }}</h3>
								<p class="tx-12 mb-0 text-muted">{{ trans('pharmacy/dashboard.last_added_medicines_description') }}</p>
							</div>
							<div class="card-body p-0 customers mt-1">
								<div class="list-group list-lg-group list-group-flush">
									@forelse(Auth::user()->medicines()->latest()->take(4)->get() as $medicine)
									<div class="list-group-item list-group-item-action" href="#">
										<div class="media mt-0">
											@if($medicine->image)
												<img class="avatar-lg rounded-circle ml-3 my-auto" src="{{ asset('storage/' . $medicine->image->path) }}" alt="{{ $medicine->name }}" style="width: 50px; height: 50px; object-fit: cover;">
											@else
												<div class="avatar-lg rounded-circle ml-3 my-auto d-flex align-items-center justify-content-center bg-white text-info" style="width: 50px; height: 50px;">
													<i class="fas fa-pills fa-lg"></i>
												</div>
											@endif
											<div class="media-body">
												<div class="d-flex align-items-center">
													<div class="mt-0">
														<h5 class="mb-1 tx-15">{{ $medicine->name }}</h5>
														<p class="mb-0 tx-13 text-muted">
															{{ trans('pharmacy/dashboard.quantity') }}: {{ $medicine->quantity }} 
															<span class="text-{{ $medicine->quantity > 10 ? 'success' : ($medicine->quantity > 5 ? 'warning' : 'danger') }} ml-2">
																{{ $medicine->quantity > 10 ? trans('pharmacy/dashboard.available') : ($medicine->quantity > 5 ? trans('pharmacy/dashboard.limited') : trans('pharmacy/dashboard.out_of_stock')) }}
															</span>
														</p>
													</div>
													<div class="mr-auto text-right">
														<small class="text-muted">{{ $medicine->created_at->diffForHumans() }}</small>
													
													</div>
												</div>
											</div>
										</div>
									</div>
									@empty
									<div class="list-group-item text-center py-4">
										<i class="fas fa-capsules fa-2x text-muted mb-2"></i>
										<p class="text-muted mb-0">{{ trans('pharmacy/dashboard.no_medicines_added') }}</p>
									</div>
									@endforelse
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-md-12 col-lg-6">
						<div class="card">
							<div class="card-header pb-1">
								<h3 class="card-title mb-2">{{ trans('pharmacy/dashboard.last_added_services_title') }}</h3>
								<p class="tx-12 mb-0 text-muted">{{ trans('pharmacy/dashboard.last_added_services_description') }}</p>
							</div>
							<div class="card-body p-0 customers mt-1">
								<div class="list-group list-lg-group list-group-flush">
									@forelse(Auth::user()->services()->latest()->take(4)->get() as $service)
									<div class="list-group-item list-group-item-action" href="#">
										<div class="media mt-0">
											<div class="avatar-lg rounded-circle ml-3 my-auto d-flex align-items-center justify-content-center bg-white text-success" style="width: 50px; height: 50px;">
												<i class="fas fa-concierge-bell fa-lg"></i>
											</div>
											<div class="media-body">
												<div class="d-flex align-items-center">
													<div class="mt-0">
														<h5 class="mb-1 tx-15">{{ $service->name }}</h5>
														<p class="mb-0 tx-13 text-muted">
															{{ trans('pharmacy/dashboard.price') }}: {{ $service->price }} {{ trans('pharmacy/dashboard.currency') }} 
															<span class="text-{{ $service->status == 'enable' ? 'success' : 'danger' }} ml-2">
																{{ $service->status == 'enable' ? trans('pharmacy/dashboard.available_service') : trans('pharmacy/dashboard.unavailable_service') }}
															</span>
														</p>
													</div>
													<div class="mr-auto text-right">
														<small class="text-muted">{{ $service->created_at->diffForHumans() }}</small>
													</div>
												</div>
											</div>
										</div>
									</div>
									@empty
									<div class="list-group-item text-center py-4">
										<i class="fas fa-bell-concierge fa-2x text-muted mb-2"></i>
										<p class="text-muted mb-0">{{ trans('pharmacy/dashboard.no_services_added') }}</p>
									</div>
									@endforelse
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-md-12 col-lg-6">
						<div class="card">
							<div class="card-header pb-0">
								<h3 class="card-title mb-2">{{ trans('pharmacy/dashboard.recent_orders_title') }}</h3>
								<p class="tx-12 mb-0 text-muted">{{ trans('pharmacy/dashboard.recent_orders_description') }}</p>
							</div>
							<div class="card-body sales-info ot-0 pt-0 pb-0">
								<div id="chart" class="ht-150"></div>
								<div class="row sales-infomation pb-0 mb-0 mx-auto wd-100p">
									<div class="col-md-6 col">
										<p class="mb-0 d-flex"><span class="legend bg-primary brround"></span>{{ trans('pharmacy/dashboard.delivered') }}</p>
										<h3 class="mb-1">5238</h3>
										<div class="d-flex">
											<p class="text-muted ">{{ trans('pharmacy/dashboard.last_6_months') }}</p>
										</div>
									</div>
									<div class="col-md-6 col">
										<p class="mb-0 d-flex"><span class="legend bg-info brround"></span>{{ trans('pharmacy/dashboard.cancelled') }}</p>
											<h3 class="mb-1">3467</h3>
										<div class="d-flex">
											<p class="text-muted">{{ trans('pharmacy/dashboard.last_6_months') }}</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="card ">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="d-flex align-items-center pb-2">
											<p class="mb-0">{{ trans('pharmacy/dashboard.total_sales') }}</p>
										</div>
										<h4 class="font-weight-bold mb-2">$7,590</h4>
										<div class="progress progress-style progress-sm">
											<div class="progress-bar bg-primary-gradient wd-80p" role="progressbar" aria-valuenow="78" aria-valuemin="0" aria-valuemax="78"></div>
										</div>
									</div>
									<div class="col-md-6 mt-4 mt-md-0">
										<div class="d-flex align-items-center pb-2">
											<p class="mb-0">{{ trans('pharmacy/dashboard.active_users') }}</p>
										</div>
										<h4 class="font-weight-bold mb-2">$5,460</h4>
										<div class="progress progress-style progress-sm">
											<div class="progress-bar bg-danger-gradient wd-75" role="progressbar"  aria-valuenow="45" aria-valuemin="0" aria-valuemax="45"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- row close -->

			
			</div>
		</div>
		<!-- Container closed -->
@endsection
@section('js')
<script src="{{URL::asset('admin_assets/plugins/notify/js/notifIt.js')}}"></script>
<script src="{{URL::asset('admin_assets/plugins/notify/js/notifit-custom.js')}}"></script>
<!--Internal  Chart.bundle js -->
<script src="{{URL::asset('admin_assets/plugins/chart.js/Chart.bundle.min.js')}}"></script>
<!-- Moment js -->

<script src="{{URL::asset('admin_assets/js/dashboard.sampledata.js')}}"></script>
<script src="{{URL::asset('admin_assets/js/chart.flot.sampledata.js')}}"></script>
<!--Internal Apexchart js-->
<script src="{{URL::asset('admin_assets/js/apexcharts.js')}}"></script>

<script src="{{URL::asset('admin_assets/js/modal-popup.js')}}"></script>
<!--Internal  index js -->
<script src="{{URL::asset('admin_assets/js/index.js')}}"></script>
	
<script src="{{URL::asset('admin_assets/plugins/counters/waypoints.min.js')}}"></script>
<script src="{{URL::asset('admin_assets/plugins/counters/counterup.min.js')}}"></script>
<!--Internal Time Counter -->
<script src="{{URL::asset('admin_assets/plugins/counters/jquery.missofis-countdown.js')}}"></script>
<script src="{{URL::asset('admin_assets/plugins/counters/counter.js')}}"></script>
@endsection