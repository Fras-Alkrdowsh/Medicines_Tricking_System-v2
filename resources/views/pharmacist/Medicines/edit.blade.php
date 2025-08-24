@extends('admin.layouts.master')
@section('css')
    <!--Internal   Notify -->
    <link href="{{URL::asset('admin_assets/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection
@section('title')
    {{ trans('pharmacy/medicines.edit_page_title') }} 
@endsection
<style>
    #medicine_image {
  display: none;
}
</style>
@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{ trans('pharmacy/medicines.medicines_title') }}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/  {{ trans('pharmacy/medicines.edit_breadcrumb_suffix') }}  </span>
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
                <form action="{{route('pharmacist.Medicine.update',$medicine->id)}}" method="post" autocomplete="off" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-6">
                            <label>{{ trans('pharmacy/medicines.medicine_name_label') }}</label>
                            <input type="text" name="name"  value="{{$medicine->name}}" class="form-control @error('name') is-invalid @enderror " required>
                            <div id="emailHelp" class="form-text text-danger">
                                @error('name')
                                    {{$message}}
                                @enderror
                            </div>
                        </div>

                        <div class="col-6">
                            <label>{{ trans('pharmacy/medicines.quantity_label') }}</label>
                            <input type="number" name="quantity"  value="{{$medicine->quantity}}" class="form-control @error('quantity') is-invalid @enderror" required>
                            <div id="emailHelp" class="form-text text-danger">
                                @error('quantity')
                                    {{$message}}
                                @enderror
                            </div>
                        </div>


                       

                    </div>
                    <br>

                    <div class="row">
                        <div class="col-6">
                            <label>{{ trans('pharmacy/medicines.expiration_date_label') }}</label>
                            <input class="form-control fc-datepicker" name="expirationDate" placeholder="{{ trans('pharmacy/medicines.expiration_date_placeholder') }}"
                            value="{{$medicine->expirationDate}}"
                             type="text" required>
                             <div id="emailHelp" class="form-text text-danger">
                                @error('expirationDate')
                                    {{$message}}
                                @enderror
                            </div>
                        </div>

                        <div class="col-6">
                            <label>{{ trans('pharmacy/medicines.category_label') }}</label>
                            <select class="form-control" name="category_id" required>
                                @foreach ($categories as $category)
                                <option
                                value="{{$category->id}}" {{$category->id == $medicine->category_id ? 'selected':"" }}>{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>

                      
                    </div>

                    <br>

                    <div class="row">
                        <div class="col">
                            <label>{{ trans('pharmacy/medicines.description_label') }}</label>
                            <textarea rows="5" cols="10" class="form-control" name="description">{{$medicine->description}}</textarea>
                            <div id="emailHelp" class="form-text text-danger">
                                @error('description')
                                    {{$message}}
                                @enderror
                            </div>
                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <div class="col-2">
                            <label for="medicine_image" class="btn btn-success">{{ trans('pharmacy/medicines.edit_image_button') }}</label>
                             <input class="form-control form-control-lg" id="medicine_image" name='medicine_image' type="file">

                        </div>
                        <div class="col-2">
                           <button class="btn btn-success">{{ trans('pharmacy/medicines.update_data_button') }}</button>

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
    <script src="{{ URL::asset('admin_assets/plugins/jquery-ui/ui/widgets/datepicker.js') }}"></script>
    <script>
        var date = $('.fc-datepicker').datepicker({
            dateFormat: 'yy-mm-dd'
        }).val();
    </script>
    <script src="{{URL::asset('admin_assets/plugins/notify/js/notifIt.js')}}"></script>
    <script src="{{URL::asset('admin_assets/plugins/notify/js/notifit-custom.js')}}"></script>
@endsection