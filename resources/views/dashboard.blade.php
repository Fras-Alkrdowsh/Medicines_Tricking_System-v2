@extends('layouts.master')
@section('css')


@endsection

@section('page-header')	
		

@endsection

@section('content')
		<div class="row mt-3">
		<div class="col-lg-4 col-md-6 col-sm-12 mb-4">
			  <a href="{{ route('drugs') }}">
				<div class="card h-100 shadow-sm border-0" style="min-height: 500px;">
					<div class="card-body text-center p-6 d-flex flex-column justify-content-center">
						<div class="mb-5">
							<img src="{{URL::asset('user_assests/img/paper-map-cuate.svg')}}" alt="Locations" class="img-fluid" style="max-height: 250px;" />
						</div>
						<h2 class="card-title text-dark mb-4">{{ trans('user/dashboard.locations') }}</h2>
						<p class="card-text text-muted fs-5">
							{{ trans('user/dashboard.locations_description') }}
						</p>
					</div>
				</div>
				</a>
			</div>
			<div class="col-lg-4 col-md-6 col-sm-12 mb-4">
			   <a href="{{ route('alternative') }}">

				<div class="card h-100 shadow-sm border-0" style="min-height: 500px;">
					<div class="card-body text-center p-6 d-flex flex-column justify-content-center">
						<div class="mb-5">
							<img src="{{URL::asset('user_assests/img/remedy-amico.svg')}}" alt="Medications" class="img-fluid" style="max-height: 250px;" />
						</div>
						<h2 class="card-title text-dark mb-4">{{ trans('user/dashboard.medications') }}</h2>
						<p class="card-text text-muted fs-5">
							{{ trans('user/dashboard.medications_description') }}
						</p>
					</div>
				</div>
				</a>
			</div>
			
			<div class="col-lg-4 col-md-6 col-sm-12 mb-4">
				<a href="{{ route('pharmacy') }}">
				<div class="card h-100 shadow-sm border-0" style="min-height: 500px;">
					<div class="card-body text-center p-6 d-flex flex-column justify-content-center">
						<div class="mb-5">
							<img src="{{URL::asset('user_assests/img/medicine-bro.svg')}}" alt="Services" class="img-fluid" style="max-height: 250px;" />
						</div>
						<h2 class="card-title text-dark mb-4">{{ trans('user/dashboard.services') }}</h2>
						<p class="card-text text-muted fs-5">
							{{ trans('user/dashboard.services_description') }}
						</p>
					</div>
				</div>
				</a>
			</div>
		</div>
@endsection

@section('js')


@endsection