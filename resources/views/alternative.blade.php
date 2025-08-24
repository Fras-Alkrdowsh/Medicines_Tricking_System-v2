@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{ trans('user/alternative.medicines_breadcrumb') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('user/alternative.alternatives_breadcrumb') }}</span>
						</div>
					</div>
					@include('layouts.data')

				</div>
				<!-- breadcrumb -->
@endsection
@section('content')

<livewire:medicine-alternative /> 


				
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
<!-- Internal Select2.min js -->

@endsection