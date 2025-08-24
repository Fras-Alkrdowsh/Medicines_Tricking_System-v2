@extends('layouts.master')
@section('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{ trans('user/pharmacies.pharmacies_breadcrumb') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('user/pharmacies.pharmacy_details_breadcrumb') }}</span>
						</div>
					</div>
					@include('layouts.data')

				</div>
				<!-- breadcrumb -->
@endsection
@section('content')

<livewire:pharmacy-places /> 


				
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
<script>
    const map = L.map('map').setView([33.5130695, 36.3095814], 13);
     
     L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
         attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
     }).addTo(map);
       
</script>
@endsection