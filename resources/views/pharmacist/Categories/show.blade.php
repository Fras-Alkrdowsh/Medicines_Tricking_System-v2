@extends('admin.layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{ trans('pharmacy/categories.categories_title') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pharmacy/categories.show_breadcrumb_prefix') }} {{$category->name}}</span>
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
										<i class="fe fe-tag me-2"></i>
										{{ trans('pharmacy/categories.show_category_details_title') }}
									</h3>
								</div>
								
								<div class="row">
									<div class="col-xl-5 col-lg-12 col-md-12 mb-4">
										<div class="card shadow-sm">
											<div class="card-body text-center p-4">
												@if($category->image)
													<img src="{{URL::asset('admin_assets/img/categories/'.$category->image->path)}}" alt="Category Image" class="img-fluid rounded shadow-sm" style="max-height: 300px; width: 100%; object-fit: cover;">
												@else
													<img src="{{URL::asset('admin_assets/img/category.jfif')}}" alt="Category Image" class="img-fluid rounded shadow-sm" style="max-height: 300px; width: 100%; object-fit: cover;">
												@endif
											</div>
										</div>
									</div>
									
									<div class="col-xl-7 col-lg-12 col-md-12">
										<div class="card shadow-sm">
											<div class="card-body p-4">
												<div class="d-flex justify-content-between align-items-start mb-3">
													<div>
														<h4 class="text-primary mb-1">{{$category->name}}</h4>
														<div class="rating mb-2">
															<div class="stars">
																<span class="fa fa-star checked text-warning"></span>
																<span class="fa fa-star checked text-warning"></span>
																<span class="fa fa-star checked text-warning"></span>
																<span class="fa fa-star text-muted"></span>
																<span class="fa fa-star text-muted"></span>
															</div>
															<span class="text-muted ms-2">{{ trans('pharmacy/categories.reviews_count', ['count' => 25]) }}</span>
														</div>
													</div>
													<div class="text-end">
														<span class="badge bg-info fs-6">{{ trans('pharmacy/categories.category_badge') }}</span>
													</div>
												</div>
												
												<div class="row">
													@if($category->description)
													<div class="col-12 mb-3">
														<div class="d-flex align-items-start">
															<div class="bg-light rounded-circle p-2 me-4 mt-1">
																<i class="fe fe-file-text text-primary"></i>
															</div>
															<div>
																<small class="text-muted d-block">{{ trans('pharmacy/categories.description_label') }}</small>
																<strong>{{$category->description}}</strong>
															</div>
														</div>
													</div>
													@endif
													
													<div class="col-md-6 mb-3">
														<div class="d-flex align-items-center">
															<div class="bg-light rounded-circle p-2 me-4">
																<i class="fe fe-package text-success"></i>
															</div>
															<div>
																<small class="text-muted d-block">{{ trans('pharmacy/categories.medicines_count_label') }}</small>
																<strong class="text-success">{{ count($medicines) }}</strong>
															</div>
														</div>
													</div>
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
				<div class="row">
                    @foreach ($medicines as $medicine)
                    <div class="col-lg-3">
						<div class="card item-card">
							<div class="card-body pb-0 h-100">
								<div class="text-center">
                                    @if($medicine->image)
                                    <img src="{{URL::asset('admin_assets/img/medicines/'.$category->image->path)}}" alt="img" class="img-fluid">

                                     @else
                                     <img src="{{URL::asset('admin_assets/img/medicine.jpg')}}" alt="img" class="img-fluid">

                                   
                                @endif
								</div>
								<div class="card-body cardbody relative">
									<div class="cardtitle">
										<span>{{ trans('pharmacy/categories.show_medicine_name_label') }}</span>
										<a>{{$medicine->name}}</a>
									</div>
									<div class="cardprice">
										<span class="cardtitle">{{ trans('pharmacy/categories.show_medicine_quantity_label') }}</span>
										<span>{{$medicine->quantity}}</span>
									</div>
								</div>
							</div>
							<div class="text-center border-top pt-3 pb-3 pl-2 pr-2 ">
								<a href="{{route('pharmacist.Medicine.show',$medicine->id)}}" class="btn btn-primary">{{ trans('pharmacy/categories.show_medicine_details_button') }}</a>
							</div>
						</div>
					</div>
                    @endforeach
					
					
				</div>
				<!-- /row -->

		
@endsection
@section('js')

@endsection