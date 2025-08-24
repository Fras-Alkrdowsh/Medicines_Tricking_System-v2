@extends('admin.layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{ trans('pharmacy/medicines.medicines_title') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pharmacy/medicines.show_breadcrumb_prefix') }} {{$medicine->name}}</span>
						</div>
					</div>
					@include('layouts.data')

				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
				<!-- row -->
				<div class="row row-sm">
					<div class="col-xl-12">
						<div class="card custom-card shadow-sm">
							<div class="card-body">
								<div class="d-flex align-items-center mb-4">
									<h3 class="text-primary mb-0">
										<i class="fe fe-package me-2"></i>
										{{ trans('pharmacy/medicines.show_medicine_details_title') }}
									</h3>
								</div>
								
								<div class="row">
									<div class="col-xl-5 col-lg-12 col-md-12 mb-4">
										<div class="card shadow-sm">
											<div class="card-body text-center p-4">
												@if($medicine->image)
													<img src="{{URL::asset('admin_assets/img/medicines/'.$medicine->image->path)}}" alt="Medicine Image" class="img-fluid rounded shadow-sm" style="max-height: 300px; width: 100%; object-fit: cover;">
												@else
													<img src="{{URL::asset('admin_assets/img/medicine.jpg')}}" alt="Medicine Image" class="img-fluid rounded shadow-sm" style="max-height: 300px; width: 100%; object-fit: cover;">
												@endif
											</div>
										</div>
									</div>
									
									<div class="col-xl-7 col-lg-12 col-md-12">
										<div class="card shadow-sm">
											<div class="card-body p-4">
												<div class="d-flex justify-content-between align-items-start mb-3">
													<div>
														<h4 class="text-primary mb-1">{{$medicine->name}}</h4>
														<div class="rating mb-2">
															<div class="stars">
																<span class="fa fa-star checked text-warning"></span>
																<span class="fa fa-star checked text-warning"></span>
																<span class="fa fa-star checked text-warning"></span>
																<span class="fa fa-star text-muted"></span>
																<span class="fa fa-star text-muted"></span>
															</div>
															<span class="text-muted ms-2">{{ trans('pharmacy/medicines.reviews_count', ['count' => 41]) }}</span>
														</div>
													</div>
													<div class="text-end">
														<span class="badge bg-success fs-6">{{ trans('pharmacy/medicines.available_badge') }}</span>
													</div>
												</div>
												
												<div class="row">
													@if($category)
													<div class="col-md-6 mb-3">
														<div class="d-flex align-items-center">
															<div class="bg-light rounded-circle p-2 me-4">
																<i class="fe fe-tag text-info"></i>
															</div>
															<div>
																<small class="text-muted d-block">{{ trans('pharmacy/categories.category_name_label') }}</small>
																<strong class="text-info">{{$category->name}}</strong>
															</div>
														</div>
													</div>
													@endif
													
													<div class="col-md-6 mb-3">
														<div class="d-flex align-items-center">
															<div class="bg-light rounded-circle p-2 me-4">
																<i class="fe fe-box text-success"></i>
															</div>
															<div>
																<small class="text-muted d-block">{{ trans('pharmacy/medicines.show_available_quantity_label') }}</small>
																<strong class="text-success">{{$medicine->quantity}}</strong>
															</div>
														</div>
													</div>
													
													@if($medicine->description)
													<div class="col-12 mb-3">
														<div class="d-flex align-items-start">
															<div class="bg-light rounded-circle p-2 me-4 mt-1">
																<i class="fe fe-file-text text-primary"></i>
															</div>
															<div>
																<small class="text-muted d-block">{{ trans('pharmacy/medicines.medicine_description_label') }}</small>
																<strong>{{$medicine->description}}</strong>
															</div>
														</div>
													</div>
													@endif
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /row -->

				<!-- row -->
				@if ($medicine->alternatives && count($medicine->alternatives) > 0)
				<div class="row mt-4">
					<div class="col-12">
						<div class="d-flex align-items-center mb-4">
							<h3 class="text-primary mb-0">
								<i class="fe fe-list me-2"></i>
								{{ trans('pharmacy/medicines.alternatives_section_title') }} :
							</h3>
							<span class="fs-5 ms-3 h4 text-primary mr-2">{{ count($medicine->alternatives) }} {{ trans('pharmacy/medicines.alternative_count_text') }}</span>
						</div>
						
						@foreach ($medicine->alternatives as $alternative)
						<div class="col-lg-3">
						<div class="card item-card">
							<div class="card-body pb-0 h-100">
								<div class="text-center">
                                    @if($alternative->image)
                                    <img src="{{URL::asset('admin_assets/img/medicines/'.$alternative->image->path)}}" alt="img" class="img-fluid">

                                     @else
                                     <img src="{{URL::asset('admin_assets/img/medicine.jpg')}}" alt="img" class="img-fluid">

                                   
                                @endif
								</div>
								<div class="card-body cardbody relative">
									<div class="cardtitle">
										<span>{{ trans('pharmacy/categories.show_medicine_name_label') }}</span>
										<a>{{$alternative->name}}</a>
									</div>
									
									<div class="cardprice">
										<span class="cardtitle">{{ trans('pharmacy/categories.show_medicine_quantity_label') }}</span>
										<span>{{$alternative->quantity}}</span>
									</div>
								</div>
							</div>
							<div class="text-center border-top pt-3 pb-3 pl-2 pr-2 ">
								<a href="{{route('pharmacist.Medicine.show',$alternative->id)}}" class="btn btn-primary">{{ trans('pharmacy/categories.show_medicine_details_button') }}</a>
							</div>
						</div>
					</div>
						<!-- <div class="row mb-4">
							<div class="col-xl-5 col-lg-12 col-md-12 mb-4">
								<div class="card shadow-sm">
									<div class="card-body text-center p-4">
										@if($alternative->image)
											<img src="{{URL::asset('admin_assets/img/medicines/'.$alternative->image->path)}}" alt="Alternative Medicine Image" class="img-fluid rounded shadow-sm" style="max-height: 300px; width: 100%; object-fit: cover;">
										@else
											<img src="{{URL::asset('admin_assets/img/medicine.jpg')}}" alt="Alternative Medicine Image" class="img-fluid rounded shadow-sm" style="max-height: 300px; width: 100%; object-fit: cover;">
										@endif
									</div>
								</div>
							</div>
							
							<div class="col-xl-7 col-lg-12 col-md-12">
								<div class="card shadow-sm">
									<div class="card-body p-4">
										<div class="d-flex justify-content-between align-items-start mb-3">
											<div>
												<h4 class="text-primary mb-1">{{$alternative->name}}</h4>
												<div class="rating mb-2">
													<div class="stars">
														<span class="fa fa-star checked text-warning"></span>
														<span class="fa fa-star checked text-warning"></span>
														<span class="fa fa-star checked text-warning"></span>
														<span class="fa fa-star text-muted"></span>
														<span class="fa fa-star text-muted"></span>
													</div>
													<span class="text-muted ms-2">{{ trans('pharmacy/medicines.reviews_count', ['count' => 41]) }}</span>
												</div>
											</div>
											<div class="text-end">
												<span class="badge bg-success fs-6">{{ trans('pharmacy/medicines.alternative_available_badge') }}</span>
											</div>
										</div>
										
										<div class="row">
											@if($alternative->category)
											<div class="col-md-6 mb-3">
												<div class="d-flex align-items-center">
													<div class="bg-light rounded-circle p-2 me-4">
														<i class="fe fe-tag text-warning"></i>
													</div>
													<div>
														<small class="text-muted d-block">{{ trans('pharmacy/categories.category_name_label') }}</small>
														<strong class="text-warning">{{$alternative->category->name}}</strong>
													</div>
												</div>
											</div>
											@endif
											
											<div class="col-md-6 mb-3">
												<div class="d-flex align-items-center">
													<div class="bg-light rounded-circle p-2 me-4">
														<i class="fe fe-box text-success"></i>
													</div>
													<div>
														<small class="text-muted d-block">{{ trans('pharmacy/medicines.show_alternative_quantity_label') }}</small>
														<strong class="text-success">{{$alternative->quantity}}</strong>
													</div>
												</div>
											</div>
											
											@if($alternative->description)
											<div class="col-12 mb-3">
												<div class="d-flex align-items-start">
													<div class="bg-light rounded-circle p-2 me-4 mt-1">
														<i class="fe fe-file-text text-primary"></i>
													</div>
													<div>
														<small class="text-muted d-block">{{ trans('pharmacy/medicines.medicine_description_label') }}</small>
														<strong>{{$alternative->description}}</strong>
													</div>
												</div>
											</div>
											@endif
										</div>
										
										<div class="text-center mt-4 pt-3 border-top">
											<a href="{{route('pharmacist.Medicine.show',$alternative->id)}}" class="btn btn-primary shadow-sm">
												<i class="fe fe-eye me-1"></i> {{ trans('pharmacy/medicines.show_details_button') }}
											</a>
										</div>
									</div>
								</div>
							</div>
						</div> -->
						@endforeach
					</div>
				</div>
				@else
				<div class="row mt-4">
					<div class="col-12">
						<div class="alert alert-info text-center shadow-sm">
							<div class="d-flex align-items-center justify-content-center">
								<i class="fe fe-info-circle me-3 fs-4"></i>
								<div>
									<h5 class="mb-1">{{ trans('pharmacy/medicines.no_alternatives_message') }}</h5>
									<p class="mb-0 text-muted">{{ trans('pharmacy/medicines.no_alternatives_available_message') }}</p>
								</div>
							</div>
						</div>
					</div>
				</div>
				@endif
				<!-- /row -->

		
@endsection
@section('js')

@endsection