@extends('layouts.master2')
@section('css')
<!-- Sidemenu-responsive-tabs css -->
@endsection
@section('navbar-links')
	<li class="nav-item"><a href="{{ url('/') }}" class="nav-link px-2 text-dark">{{ __('auth.main_page') }}</a></li>				
@endsection
@section('content')

<div class="container-fluid">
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
                                    <h2 class="text-primary">{{ trans('auth.forgot') }}</h2>
                                    <p class="mg-b-20"> {{ trans('auth.forgot_label') }} </p>

                                    <x-auth-session-status class="mb-4" :status="session('status')" />

                                            <form method="POST" action="{{ route('pharmacist.password.email') }}">
                                                 @csrf
                                                <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label>{{ trans('auth.email_label') }}</label> 
                                                <input class="form-control" name="email" value="{{old('email')}}" type="email" required autofocus placeholder="{{ trans('auth.email_placeholder') }}">
                                                <div id="emailHelp" class="form-text text-danger">
                                                    @error('email')
                                                        {{$message}}
                                                    @enderror
                                                </div>
                                            </div>
                                           

                                        </div>
                                    
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <button class="btn btn-main-primary btn-block">{{ trans('auth.send') }}</button>
                                            </div>
                                        </div>
                                       
                                    </form>
                                    <div class="main-signup-footer mt-5">
                                        <p>{{ trans('auth.back_to_login') }} <a href="{{ route('login') }}">{{ trans('auth.login') }}</a></p>
                                    </div>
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
                    <img src="{{URL::asset('admin_assets/img/forgot-password.avif')}}" class="my-auto ht-xl-80p wd-md-100p wd-xl-80p mx-auto" alt="logo">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
     
@endsection










