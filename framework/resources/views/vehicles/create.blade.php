@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .nav-tabs-custom > .nav-tabs > li.active {
            border-top-color: #00a65a !important;
        }

        /* The switch - the box around the slider */
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        /* Hide default HTML checkbox */
        .switch input {
            display: none;
        }

        /* The slider */
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
        }

        input:checked + .slider {
            background-color: #2196F3;
        }

        input:focus + .slider {
            box-shadow: 0 0 1px #2196F3;
        }

        input:checked + .slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }

        .custom .nav-link.active {

            background-color: #21bc6c !important;

        }

    </style>
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-truck float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.vehicles')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("vehicles.index")}}">@lang('fleet.vehicles')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.addVehicle')</li>


@endsection
@section('content')
    <div class="row" id="vehicle_create">
        <div class="col-md-12">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.addVehicle')</h3>
                </div>

                <div class="card-body" id="vehicle_create">
                    {{--                    {!! Form::open(['route' => 'vehicles.store','files'=>true, 'method'=>'post','class'=>'form-horizontal','id'=>'vehicle_form']) !!}--}}
                    <form action="#" method="post" @submit.prevent="submit" id="vehicle_form">
                        {!! Form::hidden('user_id',Auth::user()->id) !!}

                        {{-- <div class="nav-tabs-custom">
                            <ul class="nav nav-pills custom">
                                <li class="nav-item"><a class="nav-link active" href="#info-tab"
                                                        data-toggle="tab"> @lang('fleet.general_info') <i
                                                class="fa"></i></a></li>
                                <li class="nav-item"><a class="nav-link" href="#insurance"
                                                        data-toggle="tab"> @lang('fleet.insurance') <i class="fa"></i></a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#compartment"
                                                        data-toggle="tab">Compartment <i class="fa"></i></a>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content">
                            <br>
                            <p>The<b style="color: red">*</b> field are required</p>
                            <div class="tab-pane active" id="info-tab">
                                <form action="#" method="POST" @submit.prevent="submit" id="vehicle_form">
                                {!! Form::hidden('user_id',Auth::user()->id) !!}
                                <div class="card card-success">
                                    <div class="card-header">
                                        <i class="fa fa-globe"></i>&nbsp;&nbsp;<span>Language</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="nav-tabs-custom">
                                            <ul class="nav nav-pills custom">
                                                <li class="nav-item"><a class="nav-link active" href="#english-tab"
                                                                        data-toggle="tab">English<i
                                                                class="fa"></i></a></li>
                                                <li class="nav-item"><a class="nav-link" href="#khmer-tab"
                                                                        data-toggle="tab">Khmer<i
                                                                class="fa"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                        <p>The<b style="color:red;">*</b> field are required</p>
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="english-tab">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            {!! Form::label('model', __('fleet.model'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>
    
                                                            <div class="col-xs-6">
                                                             <input type="text" class="form-control" v-model="data.model" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            {!! Form::label('brand', __('fleet.brands'), ['class' => 'col-xs-5 control-label']) !!}<b style="color:red;">*</b>
                                                            <div class="col-xs-6">
                                                            <input type="text" class="form-control" v-model="data.brand" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="khmer-tab">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            {!! Form::label('model_kh', __('fleet.model'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>
    
                                                            <div class="col-xs-6">
                                                            <input type="text" v-model="data.model_kh" class="form-control" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            {!! Form::label('brand_kh', __('fleet.brands'), ['class' => 'col-xs-5 control-label']) !!}<b style="color:red;">*</b>
                                                            <div class="col-xs-6">
                                                                 <input type="text" v-model="data.brand_kh" class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="insurance">
                                <div class="row card-body">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label class="control-label">Insurance Number<b style="color: red">*</b></label>
                                            <input type="text" name="ins_number" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="documents" class="control-label">@lang('fleet.inc_doc')
                                            </label>
                                            <a href="#" target="_blank"></a>
                                            {!! Form::file('documents',null,['class' => 'form-control']) !!}
                                        </div>
            
                                        <div class="form-group">
                                            <label>Insurance Expiration Date<b style="color: red">*</b></label>
                                            <div class="input-group date">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                                class="fa fa-calendar"></i></span></div>
                                                <input type="text" name="ins_exp_date" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style=" margin-bottom: 20px;">
                                    <div class="form-group" style="margin-top: 15px;">
            
                                        {!! Form::submit(__('Save'), ['class' => 'btn btn-success']) !!}
                                        <a href="{{url("vehicles")}}"><button type="button" class="btn btn-secondary">Back</button></a>
                                    </div>
                                </div>
                                {!! Form::close() !!}
                            </div>
                            <div class="tab-pane " id="compartment">
                                <div class="row card-body">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Vehicle Compartment</label>
                                            <table class="table">
                                                <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Compartment Name</th>
                                                    <th>Capacity</th>
                                                    <th>Booking Status</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Golden</td>
                                                            <td>10</td>
                                                            <td>Booked Free</td>
                                                            <td>
                                                                <a href="#" class="fa fa-edit"></a> |
                                                                <a href="#" class="fa fa-trash" style="color: red"></a>
                                                            </td>
                                                        </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <a href="#">
                                            <button class="btn btn-success"><i class="fa fa-plus-square" style="font-size:18px;"></i>&nbsp;Add New</button></a>
                                    </div>
    
                                </div>
                            </div>
                        </div> --}}

                        

                        {{-- <div class="card card-success"> --}}
                            {{-- <div class="card-header">
                                <i class="fa fa-globe"></i>&nbsp;&nbsp;<span>Language</span>
                            </div>
                            <div class="card-body">
                                <div class="nav-tabs-custom">
                                    <ul class="nav nav-pills custom">
                                        <li class="nav-item"><a class="nav-link active" href="#english-tab"
                                                                data-toggle="tab">English<i
                                                        class="fa"></i></a></li>
                                        <li class="nav-item"><a class="nav-link" href="#khmer-tab"
                                                                data-toggle="tab">Khmer<i
                                                        class="fa"></i></a>
                                        </li>
                                    </ul>
                                </div>
                                <p>The<b style="color:red;">*</b> field are required</p>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="english-tab">
                                        <div class="row card-body">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {!! Form::label('model', __('fleet.model'), ['class' => 'col-xs-5 control-label']) !!}
                                                    <b style="color: red">*</b>

                                                    <div class="col-xs-6"> --}}
                                                        {{--                                                    {!! Form::text('model', null,['class' => 'form-control','required']) !!}--}}
                                                        {{-- <input type="text" class="form-control" required
                                                               v-model="data.model">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {!! Form::label('brand', __('fleet.brands'), ['class' => 'col-xs-5 control-label']) !!}
                                                    <b style="color: red">*</b>
                                                    <div class="col-xs-6"> --}}
                                                        {{--                                                    {!! Form::text('color', null,['class' => 'form-control','required']) !!}--}}
                                                        {{-- <input type="text" class="form-control" v-model="data.brand"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="blank"></div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="khmer-tab">
                                        <div class="row card-body">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {!! Form::label('model_kh', __('fleet.model'), ['class' => 'col-xs-5 control-label']) !!}
                                                    <b style="color: red">*</b>

                                                    <div class="col-xs-6"> --}}
                                                        {{--                                                    {!! Form::text('model_kh', null,['class' => 'form-control','required']) !!}--}}
                                                        {{-- <input type="text" v-model="data.model_kh" class="form-control"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {!! Form::label('color', __('fleet.brands'), ['class' => 'col-xs-5 control-label']) !!}
                                                    <b style="color: red">*</b>
                                                    <div class="col-xs-6"> --}}
                                                        {{--                                                    {!! Form::text('color_kh', null,['class' => 'form-control','required']) !!}--}}
                                                        {{-- <input type="text" class="form-control" required
                                                               v-model="data.brand_kh">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        {{-- </div> --}}

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Vehicle Type <span style="color: red">*</span></label>
                                    <select id="vehicle_type" name="vehicle_type" class="form-control" 
                                            style="width: 100%" required v-model="data.vehicle_type">
                                        <option value="tanker_truck">Tanker Truck</option>
                                        <option value="prime_mover">Prime Mover</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card-body row">
                            {{-- <div class="col-md-6"> --}}
                                {{-- <div class="form-group"> --}}
                                    {{--                                        fleet.make--}}
                                    {{-- {!! Form::label('make', __('fleet.make'), ['class' => 'col-xs-5 control-label']) !!} --}}
                                    {{-- <b style="color: red">*</b> --}}

                                    {{-- <div class="col-xs-6"> --}}
                                        {{--                                    {!! Form::text('make', null,['class' => 'form-control','required']) !!}--}}
                                        {{-- <input type="text" class="form-control" v-model="data.make" required> --}}
                                    {{-- </div> --}}
                                {{-- </div> --}}
                            {{-- </div> --}}
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('type_id', __('fleet.type'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <select name="vehicle_type" id="type_id" v-select2 class="form-control" required
                                                style="width: 100%" v-model="data.vehicle_type">
                                            @foreach($types as $type)
                                                <option value="{{$type->id}}">{{$type->displayname}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('brand', __('fleet.brands'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b style="color: red">*</b>
                                        <input type="text" class="form-control" v-model="data.brand"
                                               required>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('model', __('fleet.model'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b style="color: red">*</b>
                                        <input type="text" class="form-control" required
                                               v-model="data.model">
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('year', __('fleet.vehicle_year'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b
                                            style="color: red">*</b>
                                    <div class="col-xs-6">
                                        {{--                                    {!! Form::number('year', null,['class' => 'form-control','required']) !!}--}}
                                        <input type="number" class="form-control" v-model="data.year" required>
                                    </div>
                                </div>
                            </div>
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    {!! Form::label('int_mileage', __('fleet.intMileage'), ['class' => 'col-xs-5 control-label']) !!}--}}
{{--                                    <b style="color: red">*</b>--}}
{{--                                    <div class="col-xs-6">--}}
{{--                                        --}}{{--                                    {!! Form::number('int_mileage', null,['class' => 'form-control','required']) !!}--}}
{{--                                        <input type="number" class="form-control" v-model="data.int_mileage" required>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Vehicle Registration ID</label>
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="vehicle_registration_id" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Chassis/Frame Number</label>
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="chassis_frame_number" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Engine Number</label>
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="engine_number" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Vehicle Weight</label>
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="number" name="vehicle_weight" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Gross Weight</label>
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="number" name="gross_weight" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('vehicle_calib_date',"Vehicle Calibration Inspection Date", ['class' => 'col-xs-5 control-label required']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            {{--                                        {!! Form::text('reg_exp_date', null,['class' => 'form-control','required']) !!}--}}
                                            <input type="text" id="reg_exp_date" name="register_expiry_date"
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('vehicle_calib_expiry_date',"Vehicle Calibration Inspection Expiry Date", ['class' => 'col-xs-5 control-label required']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            <input type="text" id="reg_ins_exp_date" name="register_inspection_expiry_date"
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('license_plate', __('fleet.licensePlate'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" v-model="data.license_plate" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Maximum Delivery Distance</label>
                                    <b style="color: red">*</b>
                                    <input type="number" v-model="data.maximum_delivery_distance" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('tran_calib_date',"Transportation Calibration Date", ['class' => 'col-xs-5 control-label required']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            <input type="text" id="tran_calib_date" name="transportation_calibration_date"
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('tran_calib_exp_date',"Transportation Calibration Expiry Date", ['class' => 'col-xs-5 control-label required']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            <input type="text" id="tran_calib_exp_date" name="transportation_calibration_exp_date"
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('road_tax_pay_date',"Vehicle Road Tax Payment Date", ['class' => 'col-xs-5 control-label required']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            <input type="text" id="road_tax_pay_date" name="road_tax_payment_date"
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Fuel Transportation Vehicle ID Number</label>
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="fuel_transportation_number" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('fuel_tran_date',"Fuel Vehicle Transportation ID Issue Date", ['class' => 'col-xs-5 control-label required']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            <input type="text" id="fuel_tran_date" name="fuel_tran_veh_date"
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Pump built-in</label><b style="color: red">*</b>
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" id="pump_build_in_1" class="form-check-input" v-model="data.pump_built_in"
                                                   value="1">Yes
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" id="pump_build_in_0" v-model="data.pump_built_in"
                                                   value="0">No
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Servicing Status <span style="color: red">*</span></label>
                                    <select id="servicing_status" name="servicing_status" class="form-control" 
                                            style="width: 100%" required>
                                        <option value="active">Active</option>
                                        <option value="disposed">Disposed</option>
                                    </select>
                                </div>
                            </div>
                            {{--                        <div class="col-md-6">--}}
                            {{--                            <div class="form-group">--}}
                            {{--                                <label>Capacity</label><b style="color: red">*</b>--}}
                            {{--                                <div class="col-xs-6">--}}
                            {{--                                    {!! Form::text('capacity', 0,['class' => 'form-control','readonly']) !!}--}}
                            {{--                                </div>--}}
                            {{--                            </div>--}}
                            {{--                        </div>--}}
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('vehicle_image', __('fleet.vehicleImage'), ['class' => 'col-xs-5 control-label']) !!}
                                    <div class="col-xs-6">
                                        <input type="file" @change="uploadImage" id="vehicle_image" name="vehicle_image"
                                               class="form-control" accept=".png, .jpg, .jpeg">
                                    </div>
                                </div>
                            </div> --}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col-md-6">--}}
{{--                                            {!! Form::label('in_service', __('fleet.service'), ['class' => 'col-xs-5 control-label']) !!}--}}
{{--                                        </div>--}}
{{--                                        <div class="col-ms-6" style="margin-left: -140px">--}}
{{--                                            <label class="switch">--}}
{{--                                                <input type="checkbox" v-model="data.in_service" name="in_service"--}}
{{--                                                       value="1">--}}
{{--                                                <span class="slider round"></span>--}}
{{--                                            </label>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('engine_type', __('fleet.engine'), ['class' => 'col-xs-5 control-label']) !!}
                                    <div class="col-xs-6">
                                        <select class="form-control" id="engine_type" v-select2 name="engine_type"
                                                v-model="data.engine_type">
                                            <option value="Petrol">Petrol</option>
                                            <option value="Diesel">Deisel</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('horse_power', __('fleet.horsePower'), ['class' => 'col-xs-5 control-label']) !!}
                                    <div class="col-xs-6">
                                        <input type="number" v-model="data.horse_power" class="form-control">
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('vin', __('fleet.vin'), ['class' => 'col-xs-5 control-label']) !!}<b
                                            style="color:red;">*</b>
                                    <div class="col-xs-6"> --}}
                                        {{--                                    {!! Form::text('vin', null,['class' => 'form-control','required']) !!}--}}
                                        {{-- <input type="text" v-model="data.vin" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('lic_exp_date',__('fleet.lic_exp_date'), ['class' => 'col-xs-5 control-label required']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div> --}}
                                            {{--                                        {!! Form::text('lic_exp_date', null,['class' => 'form-control','required']) !!}--}}
                                            {{-- <input type="text" name="license_expiry_date" id="lic_exp_date"
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('group_id',__('fleet.selectGroup'), ['class' => 'col-xs-5 control-label']) !!}
                                    <div class="col-xs-6">
                                        <select name="vehicle_group" v-select2 class="form-control"
                                                v-model="data.vehicle_group" id="group_id">
                                            <option value="">@lang('fleet.vehicleGroup')</option>
                                            @foreach($groups as $group)
                                                @if($group->id == 1)
                                                    <option value="{{$group->id}}"
                                                            selected>{{$group->name}}</option>
                                                @else
                                                    <option value="{{$group->id}}">{{$group->name}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div> --}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    {!! Form::label('udf1',__('fleet.add_udf'), ['class' => 'col-xs-5 control-label']) !!}--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col-md-8">--}}
{{--                                            {!! Form::text('udf1', null,['class' => 'form-control']) !!}--}}
{{--                                        </div>--}}
{{--                                        <div class="col-md-4">--}}
{{--                                            <button type="button"--}}
{{--                                                    class="btn btn-info add_udf"> @lang('fleet.add')</button>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}

                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Fuel Consumption</label><b style="color: red">*</b>
                                    <input type="number" v-model="data.fuel_consumption" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Mileage</label><b style="color: red">*</b>
                                    <input type="number" name="mileage" v-model="data.Mileage" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('ins_poli_iss_date',"Insurance Policy Issue Date", ['class' => 'col-xs-5 control-label required']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            <input type="text" id="ins_poli_iss_date" name="ins_policy_issue_date"
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Scheduled Inspection Interval</label><b style="color: red">*</b>
                                    <input type="number" name="inspection_interval" v-model="data.inspection_interval" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Next Scheduled Inspection Mileage</label><b style="color: red">*</b>
                                    <input type="number" name="inspection_mileage" v-model="data.inspection_mileage" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Semitrailer Model</label><b style="color: red">*</b>
                                    <input type="text" name="semitrailer_model" v-model="data.semitrailer_model" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Semitrailer Brand</label><b style="color: red">*</b>
                                    <input type="text" name="semitrailer_brand" v-model="data.semitrailer_brand" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Semitrailer Plate Number</label><b style="color: red">*</b>
                                    <input type="text" name="semitrailer_plate" v-model="data.semitrailer_plate" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('semi_cali_date',"Semitrailer Calibration Date", ['class' => 'col-xs-5 control-label required']) !!}
                                    <div class="col-xs-6">
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            <input type="text" id="semi_cali_date" name="semi_calibra_date"
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('semi_manu_year',"Semitrailer Manufacturing Year", ['class' => 'col-xs-5 control-label required']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            <input type="text" id="semi_manu_year" name="semi_manufac_year"
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    <label>Semitrailer VIN</label>
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="semitrailer_vin" v-model="data.semitrailer_vin" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group">
                                    {!! Form::label('vehicle_refer', __('Vehicle Referance'), ['class' => 'form-label','required']) !!}<span style="color: red">*</span>
                                    <br>
                                    <input type="file" name="icon" class="form-control" accept=".png, .jpg, .jpeg">
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label id="pump_consumtion">Pump Consumption (DO)</label><b style="color: red">*</b>
                                    <input type="number" v-model="data.pump_consumption" class="form-control">
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label>Fuel for Mission</label><b style="color: red">*</b>
                                    <input type="text" v-model="fuel_for_mission" id="fuel_for_mission" class="form-control">
                                </div>
                            </div> --}}
                            <div style=" margin-bottom: 20px;" class="col-md-12" v-show="data.vehicle_type == 'tanker_truck' || data.vehicle_type == 'prime_mover'">
                                <div class="form-group" style="margin-top: 15px;">
                                    <div class="col-xs-6 col-xs-offset-3">
                                        {{--                                    {!! Form::submit(__('Save'), ['class' => 'btn btn-success']) !!}--}}
                                        <button type="submit" id="submitButton" class="btn btn-success">Save</button>
                                        <a href="{{url("vehicles")}}">
                                            <button type="button" class="btn btn-secondary">Back</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    {{--                    {!! Form::close() !!}--}}
                </div>
            </div>
        </div>
    </div>
@endsection

@section("script")
    <script>
        const url = '{{url('')}}';
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <!-- bootstrap datepicker -->
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/vehicle/create.js')) }}"></script>

    <script type="text/javascript">

        $(".add_udf").click(function () {
            // alert($('#udf').val());
            var field = $('#udf1').val();
            if (field == "" || field == null) {
                $.confirm({
                    title: 'Message!',
                    content: 'Please Enter Field Name!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'close',
                        },
                    }
                });
            } else {
                $(".blank").append('<div class="row"><div class="col-md-8">  <div class="form-group"> <label class="form-label">' + field.toUpperCase() + '</label> <input type="text" name="udf[' + field + ']" class="form-control" placeholder="Enter ' + field + '" required></div></div><div class="col-md-4"> <div class="form-group" style="margin-top: 30px"><button class="btn btn-danger" type="button" onclick="this.parentElement.parentElement.parentElement.remove();">Remove</button> </div></div></div>');
                $('#udf1').val("");
            }
        });
        $(".add_udf_kh").click(function () {
            // alert($('#udf').val());
            var field = $('#udf1_kh').val();
            if (field == "" || field == null) {
                $.confirm({
                    title: 'Message!',
                    content: 'Please Enter Field Name!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'close',
                        },
                    }
                });
            } else {
                $(".blank").append('<div class="row"><div class="col-md-8">  <div class="form-group"> <label class="form-label">' + field.toUpperCase() + '</label> <input type="text" name="udf[' + field + ']" class="form-control" placeholder="Enter ' + field + '" required></div></div><div class="col-md-4"> <div class="form-group" style="margin-top: 30px"><button class="btn btn-danger" type="button" onclick="this.parentElement.parentElement.parentElement.remove();">Remove</button> </div></div></div>');
                $('#udf1_kh').val("");
            }
        });

        $(document).ready(function () {
            // $('#group_id_kh').select2({placeholder: "Vehicle Group"});
            // $('#type_id_kh').select2({placeholder: "Select Vehicle Type"});
            $('#group_id').select2({placeholder: "Vehicle Group"});
            $('#type_id').select2({placeholder: "Select Vehicle Type"});
            $('#engine_type').select2({placeholder: "Select Engine Type"});

            $('#reg_exp_date, #lic_exp_date, #reg_ins_exp_date, #tran_calib_date, #tran_calib_exp_date, #road_tax_pay_date, #fuel_tran_date, #ins_poli_iss_date, #semi_manu_year, #semi_cali_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });

            //Flat green color scheme for iCheck
            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });

        });
    </script>
    <script>
        $(document).ready(function () {

            $('#pump_build_in_1').click(function () {
                    $('#pump_consumtion').html("Pump Consumption (DO)");
            });

            $('#pump_build_in_0').click(function () {

                $('#pump_consumtion').html("Pump Consumption  (EA 92)")
            });


            $('#submitButton').click(function () {
                $(':required:invalid', '#vehicle_form').each(function () {
                    var id = $('.tab-pane').find(':required:invalid').closest('.tab-pane').attr('id');

                    $('a[href="#' + id + '"]').tab('show');
                });
            });
        });
    </script>
@endsection
