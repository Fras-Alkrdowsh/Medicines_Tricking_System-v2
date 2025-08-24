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
										<h5 class="tx-13 mb-2" style="font-size:1.05rem;">{{ trans('admin/main_sidebar.all_pharmacies') }}</h5>
										<h2 class="counter mb-0 font-weight-bold" style="font-size:2rem;">{{\App\Models\Pharmacist::count()}}</h2>
								</div>
									<div class="counter-icon rounded-circle bg-info text-white d-flex align-items-center justify-content-center ml-3" style="width:56px;height:56px;">
										<i class="fas fa-clinic-medical fa-xl"></i>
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
										<h5 class="tx-13 mb-2" style="font-size:1.05rem;">{{ trans('admin/pharmacies.Active pharmacies') }}</h5>
										<h2 class="counter mb-0 font-weight-bold" style="font-size:2rem;">{{\App\Models\Pharmacist::where('status','enable')->count()}}</h2>
									</div>
									<div class="counter-icon rounded-circle bg-primary text-white d-flex align-items-center justify-content-center ml-3" style="width:56px;height:56px;">
										<i class="fas fa-check-circle fa-xl"></i>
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
										<h5 class="tx-13 mb-2" style="font-size:1.05rem;">{{ trans('admin/main_sidebar.registration_requests') }}</h5>
										<h2 class="counter mb-0 font-weight-bold" style="font-size:2rem;">{{\App\Models\Pharmacist::where('status','disable')->count()}}</h2>
										</div>
									<div class="counter-icon rounded-circle bg-success text-white d-flex align-items-center justify-content-center ml-3" style="width:56px;height:56px;">
										<i class="fas fa-times-circle fa-xl"></i>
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
									<h4 class="card-title mb-0">{{ trans('pharmacy/dashboard.admin_order_status_title') }}</h4>
									<i class="mdi mdi-dots-horizontal text-gray"></i>
								</div>
								<p class="tx-12 text-muted mb-0">{{ trans('pharmacy/dashboard.admin_order_status_description') }}</p>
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
							<label class="main-content-label">{{ trans('pharmacy/dashboard.admin_sales_revenue_title') }}</label>
							<span class="d-block mg-b-20 text-muted tx-12">{{ trans('pharmacy/dashboard.admin_sales_revenue_description') }}</span>
							<div class="d-flex justify-content-center align-items-center" style="min-height:270px;">
								<img src="{{URL::asset('admin_assets/img/admin_dashboard.jfif')}}" alt="" class="img-fluid" style="max-height:270px;">
							</div>
						</div>
					</div>
				</div>
				<!-- row closed -->
				
				

			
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