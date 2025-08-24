<div>
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-lg-10 col-md-12 mb-2">
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fe fe-search text-muted"></i>
                        </span>
                                <input type="text" class="form-control shadow-sm" wire:model="searchInput" placeholder="{{ trans('user/pharmacies.enter_pharmacy_name_placeholder') }}">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-12 mb-2">
                            <button class="btn btn-primary w-100 shadow-sm" wire:click="getPharmacy()" type="button">
                                <i class="fe fe-search me-1"></i> {{ trans('user/pharmacies.search_button') }}
                            </button>
                        </div>
                    </div>
                    <div class="text-end mb-4">
                        <h3 class="text-primary mb-2">
                            <i class="fe fe-map-pin me-2"></i>
                            {{ trans('user/pharmacies.find_pharmacy_details_title') }}
                        </h3>
                        <p class="text-muted mb-0">{{ trans('user/pharmacies.find_pharmacy_details_description') }}</p>
                    </div>
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fe fe-map me-2"></i>
                                {{ trans('user/pharmacies.map_title') }}
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div wire:ignore class="ht-450" id="map"></div>
                        </div>
                    </div>


                        @if ($pharmacies)
                    <div class="row">
                        <div class="col-xl-5 col-lg-12 col-md-12 mb-4">
                            <div class="card shadow-sm">
                                <div class="card-body text-center p-4">
                                    <img src="{{URL::asset('admin_assets/img/pharmacy.jfif')}}" alt="Pharmacy Image" class="img-fluid rounded shadow-sm" style="max-height: 300px; width: 100%; object-fit: cover;">
                                </div>
                            </div>
                            </div>
                           
                        <div class="col-xl-7 col-lg-12 col-md-12">
                            <div class="card shadow-sm">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h4 class="text-primary mb-1">{{$pharmacies->name}}</h4>
                                            <div class="rating mb-2">
                                    <div class="stars">
                                                    <span class="fa fa-star checked text-warning"></span>
                                                    <span class="fa fa-star checked text-warning"></span>
                                                    <span class="fa fa-star checked text-warning"></span>
                                        <span class="fa fa-star text-muted"></span>
                                        <span class="fa fa-star text-muted"></span>
                                    </div>
                                                <span class="text-muted ms-2">{{ trans('user/pharmacies.reviews_count', ['count' => 41]) }}</span>
                                            </div>
                                </div>
                                        <div class="text-end">
                                @if ($pharmacies->work == 'enable')
                                                <span class="fs-6 text-success fw-bold">{{ trans('user/pharmacies.work_status_open') }}</span>
                                @else
                                                <span class="fs-6 text-danger fw-bold">{{ trans('user/pharmacies.work_status_closed') }}</span>
                                @endif
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded-circle p-2 me-4">
                                                    <i class="fe fe-mail text-primary"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">{{ trans('user/pharmacies.email_label') }}</small>
                                                    <strong>{{$pharmacies->email}}</strong>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded-circle p-2 me-4">
                                                    <i class="fe fe-phone text-primary"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">{{ trans('user/pharmacies.phone_label') }}</small>
                                                    <strong>{{$pharmacies->Phone}}</strong>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12 mb-3">
                                            <div class="d-flex align-items-start">
                                                <div class="bg-light rounded-circle p-2 me-4 mt-1">
                                                    <i class="fe fe-map-pin text-primary"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">{{ trans('user/pharmacies.address_label') }}</small>
                                                    <strong>{{$pharmacies->address}}</strong>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class="d-flex align-items-start">
                                                <div class="bg-light rounded-circle p-2 me-4 mt-1">
                                                    <i class="fe fe-calendar text-primary"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">{{ trans('user/pharmacies.availability_days_label') }}</small>
                                @forelse ($pharmacies->appointments as $item)
                                                        <span class="text-primary fw-semibold fs-6 me-2">{{ $item->name }}</span>
                                @empty
                                                        <span class="text-muted fs-6">{{ trans('user/pharmacies.not_specified_yet') }}</span>
                                @endforelse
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
                @if ($pharmacies)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex align-items-center mb-4">
                            <h3 class="text-primary mb-0">
                                <i class="fe fe-briefcase me-2"></i>
                                {{ trans('user/pharmacies.pharmacy_services_title') }}
                            </h3>
                    </div>
                        
                    @forelse ($pharmacies->services as $pharmacy_service)
                        <div class="row mb-4">
                            <div class="col-xl-5 col-lg-12 col-md-12 mb-4">
                                <div class="card shadow-sm">
                                    <div class="card-body text-center p-4">
                                        <img src="{{URL::asset('admin_assets/img/servies.jpg')}}" alt="Service Image" class="img-fluid rounded shadow-sm" style="max-height: 300px; width: 100%; object-fit: cover;">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-xl-7 col-lg-12 col-md-12">
                                <div class="card shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h4 class="text-primary mb-1">{{$pharmacy_service->name}}</h4>
                                                <div class="rating mb-2">
                                        <div class="stars">
                                                        <span class="fa fa-star checked text-warning"></span>
                                                        <span class="fa fa-star checked text-warning"></span>
                                                        <span class="fa fa-star checked text-warning"></span>
                                                        <span class="fa fa-star text-muted"></span>
                                                        <span class="fa fa-star text-muted"></span>
                                                    </div>
                                                    <span class="text-muted ms-2">{{ trans('user/pharmacies.reviews_count', ['count' => 41]) }}</span>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle p-2 me-4">
                                                        <i class="fe fe-tag text-info"></i>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted d-block">{{ trans('user/pharmacies.service_type_label') }}</small>
                                                        <strong class="text-info">{{$pharmacy_service->type}}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Service Price -->
                                            <div class="col-md-6 mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle p-2 me-4">
                                                        <i class="fe fe-credit-card text-warning"></i>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted d-block">{{ trans('user/pharmacies.service_price_label') }}</small>
                                                        <strong class="text-warning">{{ number_format($pharmacy_service->price, 2) }} {{ trans('user/pharmacies.currency_label') }}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12 mb-3">
                                                <div class="d-flex align-items-start">
                                                    <div class="bg-light rounded-circle p-2 me-4 mt-1">
                                                        <i class="fe fe-file-text text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted d-block">{{ trans('user/pharmacies.service_description_label') }}</small>
                                                        <strong>{{$pharmacy_service->description}}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle p-2 me-4">
                                                        <i class="fe fe-check-circle {{ $pharmacy_service->status == 'enable' ? 'text-success' : 'text-danger' }}"></i>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted d-block">{{ trans('user/pharmacies.service_status_label') }}</small>
                                                        <strong class="{{ $pharmacy_service->status == 'enable' ? 'text-success' : 'text-danger' }}">
                                                            {{ $pharmacy_service->status == 'enable' ? trans('user/pharmacies.service_status_available') : trans('user/pharmacies.service_status_unavailable') }}
                                                        </strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="text-center mt-4 pt-3 border-top">
                                          
                                        </div>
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
                                        <h5 class="mb-1">{{ trans('user/pharmacies.no_services_message') }}</h5>
                                        <p class="mb-0 text-muted">{{ trans('user/pharmacies.no_services_available_message') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
                @endif
    
                    
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                      Livewire.on('confirm', (event) => {
                          var pharmacies = event.pharmacy;
                              console.log(pharmacies.name);
                  
                              L.marker([pharmacies.latitude, pharmacies.longitude])
                                  .addTo(map)
                                  .bindPopup('<h5>' + '{{ trans("user/pharmacies.popup_pharmacy_address") }}' + pharmacies.address + '<br></h5>' +
                                  '<h5>' + '{{ trans("user/pharmacies.popup_pharmacy_name") }}' + pharmacies.name+'<br></h5>'
                              );
                          });
                      });
                  </script>