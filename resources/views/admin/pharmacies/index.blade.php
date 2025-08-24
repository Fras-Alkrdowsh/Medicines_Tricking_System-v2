@extends('admin.layouts.master')
@section('title')
{{ trans('admin/pharmacies.index_title') }}@stop
@section('css')
    <link href="{{URL::asset('admin_assets/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection


@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">{{ trans('admin/pharmacies.pharmacies') }}</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                    {{ trans('admin/pharmacies.index_breadcrumb') }}</span>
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

                    <a href="{{route('admin.Pharmacies.create')}}" class="btn btn-primary" role="button"
                       aria-pressed="true">{{ trans('admin/pharmacies.index_add_new_button') }}</a>
                    

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example-delete" class="table text-md-nowrap">
                            <thead>
                            <tr>
                                <th>{{ trans('admin/pharmacies.disable_pharmacy_table_header_hash') }}</th>
                                <th>{{ trans('admin/pharmacies.name_label') }}</th>
                                <th>{{ trans('admin/pharmacies.logo_label') }}</th>
                                <th>{{ trans('admin/pharmacies.email_label') }}</th>
                                <th>{{ trans('admin/pharmacies.phone_label') }}</th>
                                <th>{{ trans('admin/pharmacies.location_label') }}</th>
                                <th>{{ trans('admin/pharmacies.status_label') }}</th>
                                <th>{{ trans('admin/pharmacies.certificate_id_label') }}</th>
                                <th>{{ trans('admin/pharmacies.operations_label') }}</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($pharmacies as $pharmacy)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                  
                                    <td>{{ $pharmacy->name }}</td>
                                    <td>
                                        @if($pharmacy->image)
                                            <img src="{{Url::asset('admin_assets/img/pharmacys/'.$pharmacy->image->path)}}"
                                                 height="30px" width="30px" alt="" >

                                        @else
                                            <img src="{{URL::asset('admin_assets/img/pharmacy.jfif')}}" height="50px"
                                                 width="50px" alt="">
                                        @endif
                                    </td>
                                    <td>{{ $pharmacy->email }}</td>
                                    <td>{{ $pharmacy->Phone}}</td>
                                    <td>{{ $pharmacy->address}}</td>
                                    {{-- <td>
                                        @foreach($pharmacy->doctorappointments as $appointment)
                                            {{$appointment->name}}
                                        @endforeach
                                    </td> --}}
                                    <td>
                                        <div
                                            class="dot-label bg-{{$pharmacy->status == 'enable' ? 'success':'danger'}} ml-1"></div>
                                        {{$pharmacy->status == 'enable' ? trans('admin/pharmacies.enabled_status') : trans('admin/pharmacies.disabled_status')}}
                                    </td>

                                    <td>{{ $pharmacy->certificateId }}</td>

                                    <td>

                                        <div class="dropdown">
                                            <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-outline-primary btn-sm" data-toggle="dropdown" type="button">{{ trans('admin/pharmacies.operations_label') }}<i class="fas fa-caret-down mr-1"></i></button>
                                            <div class="dropdown-menu tx-13">
                                                <a class="dropdown-item" href="{{route('admin.Pharmacies.edit',$pharmacy->id)}}"><i style="color: #0ba360" class="text-success ti-user"></i>&nbsp;&nbsp;{{ trans('admin/pharmacies.actions_edit_data') }}</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#update_status{{$pharmacy->id}}"><i   class="text-warning ti-back-right"></i>&nbsp;&nbsp;{{ trans('admin/pharmacies.actions_change_status') }}</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#update_password{{$pharmacy->id}}"><i   class="text-primary ti-key"></i>&nbsp;&nbsp;{{ trans('admin/pharmacies.actions_change_password') }}</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete{{$pharmacy->id}}"><i   class="text-danger  ti-trash"></i>&nbsp;&nbsp;{{ trans('admin/pharmacies.actions_delete_data') }}</a>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                                @include('admin.pharmacies.delete')
                                @include('admin.pharmacies.update_password')
                                @include('admin.pharmacies.update_status') 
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