@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .custom .nav-link.active {
            background-color:#3CB371 !important;
            color: inherit;
        }
    </style>
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('fleet.vehicle_inspection')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url('/daily-inspection') }}"> @lang('fleet.vehicle_inspection') </a></li>
    <li class="breadcrumb-item active">{{ !checkUserPermission($user_per, 'vehicle-inspection-update') || $data->checked_by || $data->approved_by ? 'Detail' : 'Edit' }} @lang('fleet.vehicle_inspection')</li>
@endsection
@section('content')
    <div class="row" id="editInspection" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">{{ !checkUserPermission($user_per, 'vehicle-inspection-update') || $data->checked_by || $data->approved_by ? 'Detail' : 'Edit' }} @lang('fleet.vehicle_inspection')</h3>
                </div>

                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" @submit.prevent="submit">
                        @include('vehicle-inspection.form')
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                <button type="submit" class="btn btn-success">Save</button>&nbsp;
                                <a href="{{url('vehicle-inspection')}}">
                                    <button type="button" class="btn btn-secondary">Back</button>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                {!! Form::close(); !!}
                @if(!$data->checked_by)
                    <div id="checkedModal" class="modal fade" role="dialog">
                        <div class="modal-dialog">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Checked</h4>
                                    <button type="button" class="close" data-dismiss="modal">
                                        &times;
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>Are you sure you have checked this vehicle inspection?</p>
                                </div>
                                <div class="modal-footer">
                                    <form action="{{ url('vehicle-inspection/checked/' . $data->id) }}"
                                          method="post">
                                        @csrf
                                        <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
                                        <button type="button" class="btn btn-default"
                                                data-dismiss="modal">@lang('fleet.close')</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif(!$data->approved_by)
                    <div id="approveModal" class="modal fade" role="dialog">
                        <div class="modal-dialog">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Approve</h4>
                                    <button type="button" class="close" data-dismiss="modal">
                                        &times;
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>Are you sure you want to approve this vehicle inspection?</p>
                                </div>
                                <div class="modal-footer">
                                    <form action="{{ url('vehicle-inspection/approve/' . $data->id) }}"
                                          method="post">
                                        @csrf
                                        <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
                                        <button type="button" class="btn btn-default"
                                                data-dismiss="modal">@lang('fleet.close')</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const data = <?php echo json_encode($data) ?>;
        const vehicles = <?php echo json_encode($vehicles) ?>;
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/inspection/edit.js')) }}"></script>
    <script>
        $('.select2').select2()
    </script>
@endsection





