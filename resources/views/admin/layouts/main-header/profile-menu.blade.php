                            @if (Auth::guard('admin')->check())
							<div class="dropdown main-profile-menu nav nav-item nav-link">
								<a class="profile-user d-flex" href=""><img alt="" src="{{URL::asset('admin_assets/img/admin.jfif')}}"></a>
								<div class="dropdown-menu">
									<div class="main-header-profile bg-primary p-3">
										<div class="d-flex wd-100p">
											<div class="main-img-user"><img alt="" src="{{URL::asset('admin_assets/img/admin.jfif')}}" class=""></div>
											<div class="mr-3 my-auto">
												<h6>{{Auth::user()->name}}</h6><span>{{Auth::user()->email}}</span>
											</div>
										</div>
									</div>
									<a class="dropdown-item" href="{{route('admin.profile.edit')}}"><i class="bx bx-user-circle"></i>{{ trans('user/dashboard.profile') }}</a>
									<a class="dropdown-item" href="{{route('admin.profile.edit')}}"><i class="bx bx-cog"></i>{{ trans('user/dashboard.edit_profile') }}</a>
									
									<form method="POST" action="{{ route('admin.logout') }}">
										@csrf
										<a class="dropdown-item" href="#"
										   onclick="event.preventDefault();
										this.closest('form').submit();"><i class="bx bx-log-out"></i>{{ trans('user/dashboard.logout') }}</a>
									</form>
								</div>
							</div>
							@endif

							@if (Auth::guard('pharmacist')->check())
							<div class="dropdown main-profile-menu nav nav-item nav-link">
								<a class="profile-user d-flex" href=""><img alt="" src="{{URL::asset('admin_assets/img/pharmacy.jfif')}}"></a>
								<div class="dropdown-menu">
									<div class="main-header-profile bg-primary p-3">
										<div class="d-flex wd-100p">
											<div class="main-img-user"><img alt="" src="{{URL::asset('admin_assets/img/pharmacy.jfif')}}" class=""></div>
											<div class="mr-3 my-auto">
												<h6>{{Auth::user()->name}}</h6><span>{{Auth::user()->email}}</span>
											</div>
										</div>
									</div>
									<a class="dropdown-item" href="{{ route('pharmacist.profile.edit') }}"><i class="bx bx-user-circle"></i>{{ trans('user/dashboard.profile') }}</a>
									<a class="dropdown-item" href="{{ route('pharmacist.profile.edit') }}"><i class="bx bx-cog"></i>{{ trans('user/dashboard.edit_profile') }}</a>
									
									<form method="POST" action="{{ route('pharmacist.logout') }}">
										@csrf
										<a class="dropdown-item" href="#"
										onclick="event.preventDefault();
										this.closest('form').submit();"><i class="bx bx-log-out"></i>{{ trans('user/dashboard.logout') }}</a>
									</form>
																
								</div>
							</div>
							@endif