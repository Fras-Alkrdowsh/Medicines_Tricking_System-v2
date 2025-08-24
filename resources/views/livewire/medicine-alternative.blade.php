<div>
<div class="row row-sm">
    <div class="col-xl-12">
        <div class="card custom-card shadow-sm">
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-lg-10 col-md-12 mb-2">
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="fe fe-search text-muted"></i>
                    </span>
                            <input type="text" class="form-control shadow-sm" wire:model="searchInput" placeholder="{{ trans('user/alternative.enter_medicine_name_placeholder') }}">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-12 mb-2">
                        <button class="btn btn-primary w-100 shadow-sm" wire:click="getAlternative()" type="button">
                            <i class="fe fe-search me-1"></i> {{ trans('user/alternative.search_button') }}
                        </button>
                    </div>
                </div>
                
                <div class="d-flex align-items-center mb-4">
                    <h3 class="text-primary mb-0">
                        <i class="fe fe-package me-2"></i>
                        {{ trans('user/alternative.find_alternative_title') }}
                    </h3>
                </div>
                <p class="mb-4 text-muted fs-6">{{ trans('user/alternative.find_alternative_description') }}</p>
                
                    @if ($medicines)
                <div class="row">
                    <div class="col-xl-5 col-lg-12 col-md-12 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body text-center p-4">
                                @if($medicines->image)
                                    <img src="{{URL::asset('admin_assets/img/medicines/'.$medicines->image->path)}}" alt="Medicine Image" class="img-fluid rounded shadow-sm" style="max-height: 300px; width: 100%; object-fit: cover;">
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
                                        <h4 class="text-primary mb-1">{{$medicines->name}}</h4>
                                        <div class="rating mb-2">
                                <div class="stars">
                                                <span class="fa fa-star checked text-warning"></span>
                                                <span class="fa fa-star checked text-warning"></span>
                                                <span class="fa fa-star checked text-warning"></span>
                                    <span class="fa fa-star text-muted"></span>
                                    <span class="fa fa-star text-muted"></span>
                                            </div>
                                            <span class="text-muted ms-2">{{ trans('user/alternative.reviews_count', ['count' => 41]) }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    @if($medicines->category)
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle p-2 me-4">
                                                <i class="fe fe-tag text-info"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">{{ trans('pharmacy/categories.category_name_label') }}</small>
                                                <strong class="text-info">{{$medicines->category->name}}</strong>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="col-12 mb-3">
                                        <div class="d-flex align-items-start">
                                            <div class="bg-light rounded-circle p-2 me-4 mt-1">
                                                <i class="fe fe-file-text text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">{{ trans('user/alternative.medicine_description_label') }}</small>
                                                <strong>{{$medicines->description}}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

			@if ($medicines)
<div class="row mt-4">
    <div class="col-12">
        <div class="d-flex align-items-center mb-4">
            <h3 class="text-primary mb-0">
                <i class="fe fe-list me-2"></i>
                {{ trans('user/alternative.alternatives_section_title') }} :
            </h3>
            <span class="fs-5 ms-3 h4 text-primary mr-2 ">{{ count($medicines->alternatives) }} بديل</span>
        </div>
        
        @forelse ($medicines->alternatives as $medicine)
        <div class="row mb-4">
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
                                  @if($medicine->category)

									<div class="cardprice">
										<span class="cardtitle">{{ trans('pharmacy/categories.category_name_label')  }}</span>
										<span>{{$medicine->category->name}}</span>
									</div>
                                    @endif
								</div>
							</div>
							<div class="text-center border-top pt-3 pb-3 pl-2 pr-2 ">
							</div>
						</div>
					</div>
          
        </div>
            @empty
            <div class="col-12">
            <div class="alert alert-info text-center shadow-sm">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="fe fe-info-circle me-3 fs-4"></i>
                    <div>
                        <h5 class="mb-1">{{ trans('user/alternative.no_alternatives_message') }}</h5>
                        <p class="mb-0 text-muted">{{ trans('user/alternative.no_alternatives_available_message') }}</p>
                    </div>
                </div>
                </div>
            </div>
            @endforelse
    </div>
</div>
            @endif
            </div>