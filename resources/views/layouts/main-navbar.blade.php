<header class="py-2 bg-white text-dark w-100 border-bottom">
			<div class="container-fluid">
				<div class="row align-items-center">
					<div class="col-12 col-lg-9 d-flex align-items-center flex-wrap mb-2 mb-lg-0">
						<a href="/" class="d-flex align-items-center text-dark text-decoration-none me-3">
							<img src="{{URL::asset('user_assests/img/brand/favicon.png')}}" width="40" height="32" alt="DRUGTRACK Logo" class="me-2">
							<span class="h4 mb-0 ml-2 text-dark font-weight-bold mr-4">DRUGTRACK</span>
						</a>
						<ul class="nav flex-row ms-4">
							@yield('navbar-links')
						</ul>
					</div>
					<div class="col-12 col-lg-3 d-flex justify-content-lg-end justify-content-center">
						<!-- Language Switcher -->
						<div class="dropdown">
							<a href="#" class="d-flex align-items-center nav-link px-2 text-dark" data-toggle="dropdown" aria-expanded="false">
								@if (App::getLocale() == 'ar')
									<span class="avatar country-Flag mr-0 align-self-center bg-transparent">
										<img src="{{URL::asset('admin_assets/img/flags/syria_flag.png')}}" alt="ar" style="width: 20px; height: 15px;">
									</span>
									<strong class="mr-2 ml-2 my-auto">{{ LaravelLocalization::getCurrentLocaleName() }}</strong>
								@else
									<span class="avatar country-Flag mr-0 align-self-center bg-transparent">
										<img src="{{URL::asset('admin_assets/img/flags/us_flag.jpg')}}" alt="en" style="width: 20px; height: 15px;">
									</span>
									<strong class="mr-2 ml-2 my-auto">{{ LaravelLocalization::getCurrentLocaleName() }}</strong>
								@endif
								<div class="my-auto">
									<i class="fas fa-chevron-down"></i>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow" x-placement="bottom-end">
								@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
									<a class="dropdown-item" rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
										@if($properties['native'] == "English")
											<i class="flag-icon flag-icon-us"></i>
										@elseif($properties['native'] == "العربية")
											<i class="flag-icon flag-icon-sy"></i>
										@endif
										{{ $properties['native'] }}
									</a>
								@endforeach
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>