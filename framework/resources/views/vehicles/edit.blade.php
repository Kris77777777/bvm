@extends('layouts.app')
@section('extra_css')
    <style type="text/css">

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

            background-color:#00ca6d !important;
            color: white;
        }
    </style>
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("vehicles.index")}}">@lang('fleet.vehicles')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.edit_vehicle')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.edit_vehicle')</h3>
                </div>

                <div class="card-body">
                    @if (count($errors) > 0)
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="nav-tabs-custom">
                        <ul class="nav nav-pills custom">
                            <li class="nav-item"><a class="nav-link active" href="#info-tab"
                                                    data-toggle="tab"> @lang('fleet.general_info') <i
                                            class="fa"></i></a></li>
                            <li class="nav-item"><a class="nav-link" href="#insurance"
                                                    data-toggle="tab"> @lang('fleet.insurance') <i class="fa"></i></a>
                            </li>
{{--                            <li class="nav-item"><a class="nav-link" href="#acq-tab"--}}
{{--                                                    data-toggle="tab"> @lang('fleet.purchase_info') <i--}}
{{--                                            class="fa"></i></a></li>--}}
{{--                            <li class="nav-item"><a class="nav-link" href="#driver"--}}
{{--                                                    data-toggle="tab"> @lang('fleet.assign_driver') <i--}}
{{--                                            class="fa"></i></a></li>--}}

                            <li class="nav-item"><a class="nav-link" href="#compartment"
                                                    data-toggle="tab">Compartment <i class="fa"></i></a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content">
                        <br>
                        <p>The<b style="color:red;">*</b> field are required</p>
                        <div class="tab-pane active" id="info-tab">
{{--                            {!! Form::open(['route' =>['vehicles.update',$vehicle->id],'files'=>true, 'method'=>'PATCH','class'=>'form-horizontal','id'=>'accountForm1']) !!}--}}
                            <form action="#" method="POST" @submit.prevent="submit" id="vehicle_form">
                            {!! Form::hidden('user_id',Auth::user()->id) !!}
                            {!! Form::hidden('id',$vehicle->id) !!}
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
{{--                                                            {!! Form::text('model', $vehicle->model,['class' => 'form-control','required']) !!}--}}
                                                         <input type="text" class="form-control" v-model="data.model" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        {!! Form::label('color', __('fleet.color'), ['class' => 'col-xs-5 control-label']) !!}<b style="color:red;">*</b>
                                                        <div class="col-xs-6">
{{--                                                            {!! Form::text('color', $vehicle->color,['class' => 'form-control','required']) !!}--}}
                                                        <input type="text" class="form-control" v-model="data.color" required>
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
{{--                                                            {!! Form::text('model_kh', $vehicle->model_kh,['class' => 'form-control','required']) !!}--}}
                                                        <input type="text" v-model="data.model_kh" class="form-control" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        {!! Form::label('color_kh', __('fleet.color'), ['class' => 'col-xs-5 control-label']) !!}<b style="color:red;">*</b>
                                                        <div class="col-xs-6">
{{--                                                            {!! Form::text('color_kh', $vehicle->color_kh,['class' => 'form-control','required']) !!}--}}
                                                             <input type="text" v-model="data.color_kh" class="form-control" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row card-body">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('make', __('fleet.make'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>

                                        <div class="col-xs-6">
{{--                                            {!! Form::text('make', $vehicle->make,['class' => 'form-control','required']) !!}--}}
                                             <input type="text" class="form-control" v-model="data.make" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        {!! Form::label('type', __('fleet.type'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>


                                        <div class="col-xs-6">
                                            <select id="type_id" name="type_id" v-select2 v-model="data.type_id" class="form-control" required >
                                                @foreach($types as $type)
                                                    <option value="{{$type->id}}"
                                                            @if($vehicle->type_id == $type->id) selected @endif>{{$type->displayname}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        {!! Form::label('year', __('fleet.year'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>
                                        <div class="col-xs-6">
{{--                                            {!! Form::number('year', $vehicle->year,['class' => 'form-control','required']) !!}--}}
                                            <input type="text" v-model="data.year" class="form-control" required>
                                        </div>
                                    </div>

{{--                                    <div class="form-group">--}}
{{--                                        {!! Form::label('int_mileage', __('fleet.intMileage'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>--}}
{{--                                        <div class="col-xs-6">--}}
{{--                                            {!! Form::text('int_mileage', $vehicle->int_mileage,['class' => 'form-control','required']) !!}--}}
{{--                                         <input type="text" class="form-control" v-model="data.int_mileage" required>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}

                                    <div class="form-group">
                                        {!! Form::label('reg_exp_date',__('fleet.reg_exp_date'), ['class' => 'col-xs-5 control-label required']) !!}<b style="color: red">*</b>
                                        <div class="col-xs-6">
                                            <div class="input-group date">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                                class="fa fa-calendar"></i></span></div>
{{--                                                {!! Form::text('reg_exp_date', formatDate($vehicle->reg_exp_date),['class' => 'form-control','required']) !!}--}}
                                                    <input type="text" value="{{formatDate($vehicle->reg_exp_date)}}" id="reg_exp_date" required class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Capacity</label><b style="color: red">*</b>
                                        <div class="col-xs-6">
                                            <input type="text" name="capacity" v-model="data.capacity" class="form-control" value="{{ optional($vehicle->compartments)->sum('amount') }}" readonly>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        {!! Form::label('vehicle_image', __('fleet.vehicleImage'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>
                                        <br>
                                            <input type="file" name="vehicle_image" class="form-control" accept=".png, .jpg, .jpeg" @change="uploadImage" onchange="openFileVehicleImage(event)"><br>
{{--                                        @if($vehicle->vehicle_image != null)--}}
{{--                                            --}}{{--                                            <a href="{{ asset('uploads/'.$vehicle->vehicle_image) }}" target="_blank"--}}
{{--                                            --}}{{--                                               class="col-xs-3 control-label">View</a>--}}
{{--                                            <img src="{{asset('uploads/'.$vehicle->vehicle_image)}}" class="img-thumbnail show_vehicle_image" style='width: 70px;height: 70px;'>--}}
{{--                                        @else--}}
{{--                                            <img src="{{ asset("img/no-user.jpg")}}" class="img-thumbnail show_vehicle_image"--}}
{{--                                                 id="show" height="70px" width="70px">--}}
{{--                                        @endif--}}

                                        @if($vehicle->vehicle_image != null)
                                            <img src="{{URL::to('./uploads')}}/{{$vehicle->vehicle_image}}"
                                                 class="img-thumbnail" style='width: 70px;height: 70px;'
                                                 id="show_vehicle_image">
                                        @else
                                            <img src="{{ asset("img/no-user.jpg")}}" class="img-thumbnail"
                                                 id="show_vehicle_image" height="70px" width="70px">
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('engine_type', __('fleet.engine'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>
                                        <div class="col-xs-6">
{{--                                            {!! Form::select('engine_type',["Petrol"=>"Petrol","Diesel"=>"Diesel"],$vehicle->engine_type,['class' => 'form-control','required']) !!}--}}
                                        <select class="form-control" v-select2 v-model="data.engine_type" id="engine_type">
                                            <option value="Petrol">Petrol</option>
                                            <option value="Diesel">Diesel</option>
                                        </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        {!! Form::label('horse_power', __('fleet.horsePower'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>
                                        <div class="col-xs-6">
{{--                                            {!! Form::text('horse_power', $vehicle->horse_power,['class' => 'form-control','required']) !!}--}}
                                            <input type="text" v-model="data.horse_power" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        {!! Form::label('vin', __('fleet.vin'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>
                                        <div class="col-xs-6">
{{--                                            {!! Form::text('vin', $vehicle->vin,['class' => 'form-control','required']) !!}--}}
                                            <input type="text" v-model="data.vin" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        {!! Form::label('license_plate', __('fleet.licensePlate'), ['class' => 'col-xs-5 control-label']) !!}<b style="color: red">*</b>
                                        <div class="col-xs-6">
{{--                                            {!! Form::text('license_plate', $vehicle->license_plate,['class' => 'form-control','required']) !!}--}}
                                            <input type="text" v-model="data.license_plate" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        {!! Form::label('lic_exp_date',__('fleet.lic_exp_date'), ['class' => 'col-xs-5 control-label required']) !!}<b style="color: red">*</b>
                                        <div class="col-xs-6">
                                            <div class="input-group date">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                                class="fa fa-calendar"></i></span></div>
{{--                                                {!! Form::text('lic_exp_date', formatDate($vehicle->lic_exp_date),['class' => 'form-control','required']) !!}--}}
                                               <input type="text" value="{{formatDate($vehicle->lic_exp_date)}}" id="lic_exp_date" required class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        {!! Form::label('group_id',__('fleet.selectGroup'), ['class' => 'col-xs-5 control-label']) !!}
                                        <div class="col-xs-6">
                                            <select id="group_id" v-select2 name="group_id" v-model="data.group_id" class="form-control">
                                                <option value="">@lang('fleet.vehicleGroup')</option>
                                                @foreach($groups as $group)
                                                    @if($group->id == $vehicle->group_id)
                                                        <option value="{{$group->id}}"
                                                                selected>{{$group->name}}</option>
                                                    @else
                                                        <option value="{{$group->id}}">{{$group->name}}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
{{--                                    <hr>--}}
{{--                                    <div class="form-group">--}}
{{--                                        {!! Form::label('udf1',__('fleet.add_udf'), ['class' => 'col-xs-5 control-label']) !!}--}}
{{--                                        <div class="row">--}}
{{--                                            <div class="col-md-8">--}}
{{--                                                {!! Form::text('udf1', null,['class' => 'form-control']) !!}--}}
{{--                                            </div>--}}
{{--                                            <div class="col-md-4">--}}
{{--                                                <button type="button" class="btn btn-info add_udf"> @lang('fleet.add')</button>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="blank"></div>--}}
{{--                                    @if($udfs != null)--}}
{{--                                        @foreach($udfs as $key => $value)--}}
{{--                                            <div class="row">--}}
{{--                                                <div class="col-md-8">--}}
{{--                                                    <div class="form-group"><label--}}
{{--                                                                class="form-label text-uppercase">{{$key}}</label>--}}
{{--                                                        <input type="text" name="udf[{{$key}}]" class="form-control"--}}
{{--                                                               required value="{{$value}}"></div>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-md-4">--}}
{{--                                                    <div class="form-group" style="margin-top: 30px">--}}
{{--                                                        <button class="btn btn-danger" type="button"--}}
{{--                                                                onclick="this.parentElement.parentElement.parentElement.remove();">--}}
{{--                                                            Remove--}}
{{--                                                        </button>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        @endforeach--}}
{{--                                    @endif--}}
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Maximum Delivery Distance</label><b style="color: red">*</b>
                                        <input type="number" v-model="data.maximum_delivery_distance" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Fuel Consumption</label><b style="color: red">*</b>
                                        <input type="number" v-model="data.fuel_consumption" class="form-control">
                                    </div>
                                </div>
                                </div>
                                <div class="row">
                                <div class="col-md-6">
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
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label id="pump_consumtion">Pump Consumption (DO)</label><b style="color: red">*</b>
                                        <input type="number" v-model="data.pump_consumption" class="form-control">
                                    </div>
                                </div>
                                </div>
                                <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Fuel for Mission</label><b style="color: red">*</b>
                                        <input type="text" v-model="fuel_for_mission" id="fuel_for_mission" class="form-control">
                                    </div>
                                </div>
                                </div>
                            </div>
                            <div style=" margin-bottom: 20px;">
                                <div class="form-group" style="margin-top: 15px;">
                                    <div class="col-xs-6 col-xs-offset-3">
                                        <button type="submit" id="submitButton" class="btn btn-success">Update</button>
                                        <a href="{{url("vehicles")}}"><button type="button" class="btn btn-secondary">Back</button></a>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>

                        <div class="tab-pane " id="insurance">
                            {!! Form::open(['url' => 'store_insurance','files'=>true, 'method'=>'post','class'=>'form-horizontal','id'=>'accountForm']) !!}
                            {!! Form::hidden('user_id',Auth::user()->id) !!}
                            {!! Form::hidden('vehicle_id',$vehicle->id) !!}
                            <div class="row card-body">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        {!! Form::label('insurance_number', __('fleet.insuranceNumber'), ['class' => 'control-label']) !!}<b style="color: red">*</b>

                                        {!! Form::text('insurance_number', $vehicle->getMeta('ins_number'),['class' => 'form-control','required']) !!}


                                    </div>
                                    <div class="form-group">
                                        <label for="documents" class="control-label">@lang('fleet.inc_doc')
                                        </label>
                                        @if($vehicle->getMeta('documents') != null)
                                            <a href="{{ url('uploads/'.$vehicle->getMeta('documents')) }}"
                                               target="_blank">View</a>
                                        @endif

                                        {!! Form::file('documents',null,['class' => 'form-control']) !!}

                                    </div>

                                    <div class="form-group">
                                        {!! Form::label('exp_date', __('fleet.inc_expirationDate'), ['class' => 'control-label required']) !!}<b style="color: red">*</b>

                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            {!! Form::text('exp_date', $vehicle->getMeta('ins_exp_date'),['class' => 'form-control','required']) !!}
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
{{--                        <div class="tab-pane " id="acq-tab">--}}
{{--                            <div class="alert alert-success hide fade in alert-dismissable" id="msg_acq">--}}
{{--                                <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>--}}

{{--                                <strong>Hurray!</strong> Expense added successfully.--}}
{{--                            </div>--}}
{{--                            <div class="row card-body">--}}
{{--                                <div class="col-md-12">--}}
{{--                                    <div class="card card-success">--}}
{{--                                        <div class="card-header">--}}
{{--                                            <h3 class="card-title">@lang('fleet.acquisition') @lang('fleet.add')</h3>--}}
{{--                                        </div>--}}
{{--                                        <div class="card-body">--}}

{{--                                            {!! Form::open(['route' => 'acquisition.store','method'=>'post','class'=>'form-inline','id'=>'add_form']) !!}--}}
{{--                                            {!! Form::hidden('user_id',Auth::user()->id) !!}--}}
{{--                                            {!! Form::hidden('vehicle_id',$vehicle->id)  !!}--}}
{{--                                            <div class="form-group" style="margin-right: 10px;">--}}
{{--                                                {!! Form::label('exp_name', __('fleet.expenseType'), ['class' => 'form-label']) !!}<b style="color:red;">*</b>--}}
{{--                                                {!! Form::text('exp_name',  null,['class'=>'form-control','required']); !!}--}}
{{--                                            </div>--}}
{{--                                            <div class="form-group"></div>--}}
{{--                                            <div class="form-group" style="margin-right: 10px;">--}}
{{--                                                {!! Form::label('exp_amount', __('fleet.expenseAmount'), ['class' => 'form-label']) !!}<b style="color: red">*</b>--}}
{{--                                                <div class="input-group" style="margin-right: 10px;">--}}
{{--                                                    <div class="input-group-prepend">--}}
{{--                                                        <span class="input-group-text">{{Hyvikk::get('currency')}}</span>--}}
{{--                                                    </div>--}}
{{--                                                    {!! Form::number('exp_amount',null,['class'=>'form-control','required']); !!}--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                            <div class="form-group"></div>--}}
{{--                                            <button type="submit" class="btn btn-success">@lang('fleet.add')</button>--}}
{{--                                            {!! Form::close() !!}--}}

{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row card-body">--}}
{{--                                <div class="col-md-12">--}}
{{--                                    <div class="card card-info">--}}
{{--                                        <div class="card-header">--}}
{{--                                            <h3 class="card-title">@lang('fleet.acquisition')--}}
{{--                                                :<strong>{{ $vehicle->make }} {{ $vehicle->model }} {{ $vehicle->license_plate }}</strong>--}}

{{--                                            </h3>--}}
{{--                                        </div>--}}
{{--                                        <div class="card-body" id="acq_table">--}}
{{--                                            <div class="row">--}}
{{--                                                <div class="col-md-12 table-responsive">--}}

{{--                                                    @php($value = unserialize($vehicle->getMeta('purchase_info')))--}}


{{--                                                    <table class="table">--}}
{{--                                                        <thead>--}}
{{--                                                        <th>@lang('fleet.expenseType')</th>--}}
{{--                                                        <th>@lang('fleet.expenseAmount')</th>--}}
{{--                                                        <th>@lang('fleet.action')</th>--}}

{{--                                                        </thead>--}}

{{--                                                        <tbody id="hvk">--}}
{{--                                                        @if($value != null)--}}
{{--                                                            @php($i=0)--}}
{{--                                                            @foreach($value as $key=>$row)--}}

{{--                                                                <tr>--}}

{{--                                                                    @php($i+=$row['exp_amount'])--}}

{{--                                                                    <td>{{$row['exp_name']}}</td>--}}
{{--                                                                    <td>{{$row['exp_amount']}}</td>--}}
{{--                                                                    <td>--}}
{{--                                                                        {!! Form::open(['route' =>['acquisition.destroy',$vehicle->id],'method'=>'DELETE','class'=>'form-horizontal']) !!}--}}
{{--                                                                        {!! Form::hidden("vid",$vehicle->id) !!}--}}
{{--                                                                        {!! Form::hidden("key",$key) !!}--}}
{{--                                                                        <button type="button"--}}
{{--                                                                                class="btn btn-danger del_info"--}}
{{--                                                                                data-vehicle="{{$vehicle->id}}"--}}
{{--                                                                                data-key="{{$key}}">--}}
{{--                                                                            <span class="fa fa-times"></span>--}}
{{--                                                                        </button>--}}
{{--                                                                        {!! Form::close() !!}--}}

{{--                                                                    </td>--}}

{{--                                                                </tr>--}}
{{--                                                            @endforeach--}}

{{--                                                            <tr>--}}
{{--                                                                <td><strong>@lang('fleet.total')</strong></td>--}}
{{--                                                                <td><strong>{{$i}}</strong></td>--}}
{{--                                                                <td></td>--}}
{{--                                                            </tr>--}}
{{--                                                        @endif--}}
{{--                                                        </tbody>--}}
{{--                                                    </table>--}}
{{--                                                </div>--}}

{{--                                            </div>--}}

{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                        </div>--}}

{{--                        <div class="tab-pane " id="driver">--}}
{{--                            <div class="card-body">--}}
{{--                                {!! Form::open(['url' => 'assignDriver', 'method'=>'post','class'=>'form-horizontal','id'=>'driverForm']) !!}--}}

{{--                                {!! Form::hidden('vehicle_id',$vehicle->id) !!}--}}
{{--                                <div class="row">--}}
{{--                                <div class="col-md-12">--}}
{{--                                    <div class="form-group">--}}
{{--                                        {!! Form::label('driver_id',__('fleet.selectDriver'), ['class' => 'form-label']) !!}<b style="color: red">*</b>--}}

{{--                                        <select id="driver_id" v-select2 name="driver_id" class="form-control" style="width: 100%;" required>--}}
{{--                                            @foreach($drivers as $driver)--}}
{{--                                                @if($vehicle->getMeta('driver_id') == $driver->id)--}}
{{--                                                    <option value="{{$driver->id}}"--}}
{{--                                                            selected>{{$driver->name}}@if($driver->getMeta('is_active') != 1)--}}
{{--                                                            ( @lang('fleet.in_active') ) @endif</option>--}}
{{--                                                @else--}}
{{--                                                    <option value="{{$driver->id}}">{{$driver->name}} @if($driver->getMeta('is_active') != 1)--}}
{{--                                                            (@lang('fleet.in_active')) @endif </option>--}}
{{--                                                @endif--}}
{{--                                            @endforeach--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                </div>--}}

{{--                                <div class="col-md-6" style=" margin-bottom: 20px;">--}}
{{--                                    <div class="form-group" style="margin-top: 15px;">--}}
{{--                                        <div class="col-xs-6 col-xs-offset-3">--}}
{{--                                            {!! Form::submit(__('Save'), ['class' => 'btn btn-success']) !!}--}}
{{--                                            <a href="{{url("vehicles")}}"><button type="button" class="btn btn-secondary">Back</button></a>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        {!! Form::close() !!}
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
                                                @foreach($compartments->compartments as $index => $compartment)
                                                    <tr>
                                                        <td>{{$index+1}}</td>
                                                        <td>{{$compartment->name}}</td>
                                                        <td>{{$compartment->amount}} Lite &nbsp</td>
                                                        <td>{{$compartment->is_booked ? 'Booked' : 'Free'}}</td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <button type="button" class="btn btn-success dropdown-toggle"
                                                                        data-toggle="dropdown">
                                                                    <span class="fa fa-gear"></span>
                                                                    <span class="sr-only">Toggle Dropdown</span>
                                                                </button>
                                                                <div class="dropdown-menu custom" role="menu">
                                                                    <a class="dropdown-item"
                                                                       href="{{ url('vehicle/compartment/'.$compartment->id.'/edit') }}"><span
                                                                                aria-hidden="true"
                                                                                class="fa fa-edit"
                                                                                style="color: #f0ad4e;"></span> @lang('fleet.edit')
                                                                    </a>
                                                                    <a class="dropdown-item" href="#" data-id="{{$compartment->id}}" data-toggle="modal"
                                                                       data-target="#myModal{{$compartment->id}}"><span class="fa fa-trash" aria-hidden="true"
                                                                                                    style="color: #dd4b39"></span> @lang('fleet.delete')
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div id="myModal{{$compartment->id}}" class="modal fade" role="dialog">
                                                                <div class="modal-dialog">
                                                                    <!-- Modal content-->
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">@lang('fleet.delete')</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                        <div class="modal-body" >
                                                                            <p>@lang('fleet.confirm_delete')</p>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button id="delete_btn" class="btn btn-danger delete-btn" type="button" onclick="deleteCompartment({{$compartment->id}})" data-dismiss="modal">
                                                                                @lang('fleet.delete')
                                                                            </button>
                                                                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="{{ url('vehicle/'.$vehicle->id.'/compartment')}}">
                                        <button class="btn btn-success"><i class="fa fa-plus-square" style="font-size:18px;"></i>&nbsp;Add New</button></a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>



    <!-- Modal -->
@endsection

@section("script")
    <script>
        const url = '{{url('')}}';
    </script>
    <script>
    const vehicles = @json($vehicle);
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/vehicle/edit.js')) }}"></script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <!-- bootstrap datepicker -->
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script type="text/javascript">
        $(".add_udf").click(function () {
            // alert($('#udf').val());
            var field = $('#udf1').val();
            if (field == "" || field == null) {
                // alert('Enter field name');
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
    </script>
    <script type="text/javascript">
        $(document).ready(function () {
            $('#group_id').select2({placeholder: "Vehicle Group"});
            $('#type_id').select2({placeholder: "Select Vehicle Type"});
            $('#engine_type').select2({placeholder: "Select Engine Type"});
            @if(isset($_GET['tab']) && $_GET['tab']!="")
            $('.nav-pills a[href="#{{$_GET['tab']}}"]').tab('show')
            @endif
            $('#driver_id').select2({
               placeholder:'Select Driver'
            });
            $('#start_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });
            $('#end_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#exp_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#lic_exp_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#reg_exp_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#issue_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $(document).on("click", ".del_info", function (e) {
                var hvk = confirm("Are you sure?");
                if (hvk == true) {
                    var vid = $(this).data("vehicle");
                    var key = $(this).data('key');
                    var action = "{{ route('acquisition.index')}}/" + vid;
                    $.ajax({
                        type: "POST",
                        url: action,
                        data: "_method=DELETE&_token=" + window.Laravel.csrfToken + "&key=" + key + "&vehicle_id=" + vid,
                        success: function (data) {
                            $("#acq_table").empty();
                            $("#acq_table").html(data);
                            new PNotify({
                                title: 'Deleted!',
                                text: '@lang("fleet.deleted")',
                                type: 'wanring'
                            })
                        }
                        ,
                        dataType: "HTML",
                    });
                }
            });
            $("#add_form").on("submit", function (e) {
                $.ajax({
                    type: "POST",
                    url: $(this).attr("action"),
                    data: $(this).serialize(),
                    success: function (data) {
                        $("#acq_table").empty();
                        $("#acq_table").html(data);
                        new PNotify({
                            title: 'Success!',
                            text: '@lang("fleet.exp_add")',
                            type: 'success'
                        });
                    },
                    dataType: "HTML"
                });
                e.preventDefault();
            });
            $("#accountForm").on("submit", function (e) {

                $.ajax({
                    type: "POST",
                    url: $("#accountForm").attr("action"),
                    data: new FormData(this),
                    mimeType: 'multipart/form-data',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: new PNotify({
                        title: 'Success!',
                        text: '@lang("fleet.ins_add")',
                        type: 'success'
                    }),
                    dataType: "json",
                });
                e.preventDefault();
            });
            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });

        });

        function deleteCompartment(id)
        {
            $.ajax({
                headers:{
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}'+'/vehicle/compartment/'+ id + '/delete',
                type: 'POST',
                data: {id : id},
                dataType: 'json',

            }).done(function() {
                location.reload();
            }).fail(function() {
                location.reload();
            });
        }

        var openFileVehicleImage=function (event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function () {
                var dataURL = reader.result;
                var output = document.getElementById('show_vehicle_image');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        }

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
