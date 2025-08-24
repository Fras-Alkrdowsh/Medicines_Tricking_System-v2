@extends('layouts.master2')
@section('css')
@endsection
@section('content')

<div class="container-fluid bg-white">
    @section('navbar-links')
    @auth('web')
								<li class="nav-item"><a href="{{ url('/dashboard') }}" class="nav-link px-2 text-dark">{{ __('auth.user_dashboard') }}</a></li>
							@else
								<li class="nav-item"><a href="{{ route('login') }}" class="nav-link px-2 text-dark">{{ __('auth.user_login') }}</a></li>
								@if (Route::has('register'))
									<li class="nav-item"><a href="{{ route('register') }}" class="nav-link px-2 text-dark">{{ __('auth.user_register') }}</a></li>
								@endif
							@endauth
							@auth('admin')
								<li class="nav-item"><a href="{{ url('/admin/dashboard') }}" class="nav-link px-2 text-dark">{{ __('auth.admin_dashboard') }}</a></li>
							@else
								<li class="nav-item"><a href="{{ route('admin.login') }}" class="nav-link px-2 text-dark">{{ __('auth.admin_login') }}</a></li>
							@endauth
							@auth('pharmacist')
								<li class="nav-item"><a href="{{ url('/pharmacist/dashboard') }}" class="nav-link px-2 text-dark">{{ __('auth.pharmacist_dashboard') }}</a></li>
							@else
								<li class="nav-item"><a href="{{ route('pharmacist.login') }}" class="nav-link px-2 text-dark">{{ __('auth.pharmacist_login') }}</a></li>
								@if (Route::has('pharmacist.register'))
									<li class="nav-item"><a href="{{ route('pharmacist.register') }}" class="nav-link px-2 text-dark">{{ __('auth.pharmacist_register') }}</a></li>
								@endif
							@endauth
   @endsection
    
   
    <div class="row no-gutter">
        <!-- The content half -->
        <div class="col-md-6 col-lg-6 col-xl-7 bg-white">
            <div class="login d-flex align-items-center py-2">
                <!-- Demo content-->
                <div class="container p-0">
                    <div class="row">
                        <div class="col-md-10 col-lg-10 col-xl-9 mx-auto">
                            <div class="card-sigin">
                                <div class="main-signup-header">
                                    <h2 class="text-primary">{{ __('auth.welcome_title') }}</h2>
                                    <h5 class="font-weight-normal mb-4" style="line-height: 1.8;">
                                        {{ __('auth.welcome_description') }}
                                    </h5>

                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End -->
            </div>
        </div><!-- End -->

        <!-- The image half -->
        <div class="col-md-6 col-lg-6 col-xl-5 d-none d-md-flex bg-white">
            <div class="row wd-100p mx-auto text-center">
                <div class="col-md-12 col-lg-12 col-xl-12 my-auto mx-auto wd-100p">
                    <img src="{{URL::asset('admin_assets/img/landing.avif')}}" class="my-auto ht-xl-80p wd-md-100p wd-xl-80p mx-auto" alt="{{ __('auth.system_logo') }}">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
     
@endsection
    



