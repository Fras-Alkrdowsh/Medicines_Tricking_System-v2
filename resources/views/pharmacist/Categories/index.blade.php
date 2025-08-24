@extends('admin.layouts.master')
@section('title')
{{ trans('pharmacy/categories.index_page_title') }}@stop
@section('css')
    <link href="{{URL::asset('admin_assets/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection


@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">{{ trans('pharmacy/categories.categories_title') }}</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                    {{ trans('pharmacy/categories.index_breadcrumb_suffix') }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    @include('admin.messages_alert')
    <!-- row opened -->
    <div class="row row-sm">
        <!--div-->
        <div class="col-xl-12">
            <div class="card mg-b-20">
                <div class="card-header pb-0">

                    <a href="{{route('pharmacist.Category.create')}}" class="btn btn-primary" role="button"
                       aria-pressed="true">{{ trans('pharmacy/categories.index_add_new_button') }}</a>
                    

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example-delete" class="table text-md-nowrap">
                            <thead>
                            <tr>
                                <th>{{ trans('pharmacy/categories.index_table_header_hash') }}</th>
                                <th>{{ trans('pharmacy/categories.category_name_label') }}</th>
                                <th>{{ trans('pharmacy/categories.logo_label') }}</th>
                                <th>{{ trans('pharmacy/categories.description_label') }}</th>
                                <th>{{ trans('pharmacy/categories.date_added_label') }}</th>
                                <th>{{ trans('pharmacy/categories.operations_label') }}</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                  
                                    <td><a href="{{route('pharmacist.Category.show',$category->id)}}">{{ $category->name }}</a></td>
                                    <td>
                                        @if($category->image)
                                            <img src="{{URL::asset('admin_assets/img/categories/'.$category->image->path)}}"
                                                 height="50px" width="50px" alt="" >

                                        @else
                                            <img src="{{URL::asset('admin_assets/img/category.jfif')}}" height="50px"
                                                 width="70px" alt="">
                                        @endif
                                    </td>
                                    <td>{{ $category->description }}</td>
                                    <td>{{ $category->created_at->diffForHumans()}}</td>
                                  
                                   
                                    <td>

                                        <div class="dropdown">
                                            <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-outline-primary btn-sm" data-toggle="dropdown" type="button">{{ trans('pharmacy/categories.operations_label') }}<i class="fas fa-caret-down mr-1"></i></button>
                                            <div class="dropdown-menu tx-13">
                                                <a class="dropdown-item" href="{{route('pharmacist.Category.edit',$category->id)}}"><i style="color: #0ba360" class="text-success ti-user"></i>&nbsp;&nbsp;{{ trans('pharmacy/categories.edit_data_action') }}</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete{{$category->id}}"><i   class="text-danger  ti-trash"></i>&nbsp;&nbsp;{{ trans('pharmacy/categories.delete_data_action') }}</a>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                                @include('pharmacist.Categories.delete')
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!--/div-->
    </div>
    <!-- /row -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
    <!--Internal  Notify js -->
    <script src="{{URL::asset('admin_assets/plugins/notify/js/notifIt.js')}}"></script>
    <script src="{{URL::asset('admin_assets/plugins/notify/js/notifit-custom.js')}}"></script>

  


  



@endsection