@extends('admin.layouts.master')
@section('css')
    <!--Internal   Notify -->
    <link href="{{URL::asset('admin_assets/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection
@section('title')
   {{ trans('pharmacy/categories.edit_page_title') }}
@endsection
<style>
    #category_image {
  display: none;
}
</style>
@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{ trans('pharmacy/categories.categories_title') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ trans('pharmacy/categories.edit_breadcrumb_suffix') }}</span>
        </div>
    </div>
</div>
<!-- breadcrumb -->
@endsection
@section('content')
@include('admin.messages_alert')
<!-- row -->
<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-body">
                <form action="{{route('pharmacist.Category.update',$category->id)}}" method="post" autocomplete="off" enctype="multipart/form-data">
                    @csrf
                @method('PUT')
                    <div class="row">
                        <div class="col">
                            <label>{{ trans('pharmacy/categories.category_name_label') }}</label>
                            <input type="text" name="name"  value="{{$category->name}}" class="form-control @error('name') is-invalid @enderror " required>
                        </div>

                       
                    </div>
                    <br>

                   
                    <div class="row">
                        <div class="col">
                            <label>{{ trans('pharmacy/categories.description_label') }}</label>
                            <textarea rows="5" cols="10" class="form-control"  name="description">{{$category->description}}</textarea>
                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <div class="col-2">
                            <label for="category_image" class="btn btn-success">{{ trans('pharmacy/categories.edit_image_button') }}</label>
                             <input class="form-control form-control-lg" id="category_image" name='category_image' type="file">

                        </div>
                        <div class="col-2">
                           <button class="btn btn-success">{{ trans('pharmacy/categories.update_data_button') }}</button>

                        </div>
                    </div>


                </form>
            </div>
        </div>
    </div>
</div>
<!-- row closed -->
@endsection
@section('js')

    <!--Internal  Datepicker js -->
  
    <script src="{{URL::asset('admin_assets/plugins/notify/js/notifIt.js')}}"></script>
    <script src="{{URL::asset('admin_assets/plugins/notify/js/notifit-custom.js')}}"></script>
@endsection