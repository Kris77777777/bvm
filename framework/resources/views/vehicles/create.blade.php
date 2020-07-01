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
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("vehicles.index")}}">@lang('fleet.vehicles')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.addVehicle')</li>


@endsection
@section('content')
    <div class="row">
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
                                        <div class="row card-body">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {!! Form::label('model', __('fleet.model'), ['class' => 'col-xs-5 control-label']) !!}
                                                    <b style="color: red">*</b>

                                                    <div class="col-xs-6">
                                                        {{--                                                    {!! Form::text('model', null,['class' => 'form-control','required']) !!}--}}
                                                        <input type="text" class="form-control" required
                                                               v-model="data.model">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {!! Form::label('color', __('fleet.color'), ['class' => 'col-xs-5 control-label']) !!}
                                                    <b style="color: red">*</b>
                                                    <div class="col-xs-6">
                                                        {{--                                                    {!! Form::text('color', null,['class' => 'form-control','required']) !!}--}}
                                                        <input type="text" class="form-control" v-model="data.color"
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

                                                    <div class="col-xs-6">
                                                        {{--                                                    {!! Form::text('model_kh', null,['class' => 'form-control','required']) !!}--}}
                                                        <input type="text" v-model="data.model_kh" class="form-control"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    {!! Form::label('color', __('fleet.color'), ['class' => 'col-xs-5 control-label']) !!}
                                                    <b style="color: red">*</b>
                                                    <div class="col-xs-6">
                                                        {{--                                                    {!! Form::text('color_kh', null,['class' => 'form-control','required']) !!}--}}
                                                        <input type="text" class="form-control" required
                                                               v-model="data.color_kh">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {{--                                        fleet.make--}}
                                    {!! Form::label('make', __('Vehicle Plate'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b style="color: red">*</b>

                                    <div class="col-xs-6">
                                        {{--                                    {!! Form::text('make', null,['class' => 'form-control','required']) !!}--}}
                                        <input type="text" class="form-control" v-model="data.make" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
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
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('year', __('fleet.year'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b
                                            style="color: red">*</b>
                                    <div class="col-xs-6">
                                        {{--                                    {!! Form::number('year', null,['class' => 'form-control','required']) !!}--}}
                                        <input type="number" class="form-control" v-model="data.year" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('int_mileage', __('fleet.intMileage'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        {{--                                    {!! Form::number('int_mileage', null,['class' => 'form-control','required']) !!}--}}
                                        <input type="number" class="form-control" v-model="data.int_mileage" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('reg_exp_date',__('fleet.reg_exp_date'), ['class' => 'col-xs-5 control-label required']) !!}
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
                            {{--                        <div class="col-md-6">--}}
                            {{--                            <div class="form-group">--}}
                            {{--                                <label>Capacity</label><b style="color: red">*</b>--}}
                            {{--                                <div class="col-xs-6">--}}
                            {{--                                    {!! Form::text('capacity', 0,['class' => 'form-control','readonly']) !!}--}}
                            {{--                                </div>--}}
                            {{--                            </div>--}}
                            {{--                        </div>--}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('vehicle_image', __('fleet.vehicleImage'), ['class' => 'col-xs-5 control-label']) !!}
                                    <div class="col-xs-6">
                                        {{--                                    <input type="file" @change="uploadImage" id="vehicle_image" name="vehicle_image" accept=".png, .jpg, .jpeg" class="form-control">--}}
                                        <input type="file" @change="uploadImage" id="vehicle_image" name="vehicle_image"
                                               class="form-control" required accept=".png, .jpg, .jpeg">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            {!! Form::label('in_service', __('fleet.service'), ['class' => 'col-xs-5 control-label']) !!}
                                        </div>
                                        <div class="col-ms-6" style="margin-left: -140px">
                                            <label class="switch">
                                                <input type="checkbox" v-model="data.in_service" name="in_service"
                                                       value="1">
                                                <span class="slider round"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('engine_type', __('fleet.engine'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b style="color:red;">*</b>
                                    <div class="col-xs-6">
                                        <select class="form-control" id="engine_type" v-select2 name="engine_type"
                                                v-model="data.engine_type" required>
                                            <option value="Petrol">Petrol</option>
                                            <option value="Diesel">Deisel</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('horse_power', __('fleet.horsePower'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b style="color:red;">*</b>
                                    <div class="col-xs-6">
                                        {{--                                    {!! Form::number('horse_power', null,['class' => 'form-control','required']) !!}--}}
                                        <input type="number" v-model="data.horse_power" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('vin', __('fleet.vin'), ['class' => 'col-xs-5 control-label']) !!}<b
                                            style="color:red;">*</b>
                                    <div class="col-xs-6">
                                        {{--                                    {!! Form::text('vin', null,['class' => 'form-control','required']) !!}--}}
                                        <input type="text" v-model="data.vin" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('license_plate', __('fleet.licensePlate'), ['class' => 'col-xs-5 control-label']) !!}
                                    <b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        {{--                                    {!! Form::text('license_plate', null,['class' => 'form-control','required']) !!}--}}
                                        <input type="text" v-model="data.license_plate" class="form-control" required>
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
                                                            class="fa fa-calendar"></i></span></div>
                                            {{--                                        {!! Form::text('lic_exp_date', null,['class' => 'form-control','required']) !!}--}}
                                            <input type="text" name="license_expiry_date" id="lic_exp_date"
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
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('udf1',__('fleet.add_udf'), ['class' => 'col-xs-5 control-label']) !!}
                                    <div class="row">
                                        <div class="col-md-8">
                                            {!! Form::text('udf1', null,['class' => 'form-control']) !!}
                                        </div>
                                        <div class="col-md-4">
                                            <button type="button"
                                                    class="btn btn-info add_udf"> @lang('fleet.add')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Pump built-in</label><b style="color: red">*</b>
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" id="pump_build_in_1" @click="getMaximum_Delivery_Distance1()" class="form-check-input" v-model="data.pump_built_in"
                                                   :value="1">Yes
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" id="pump_build_in_0" @click="getMaximum_Delivery_Distance0()" v-model="data.pump_built_in"
                                                   :value="0">No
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Fuel for Mission</label><b style="color: red">*</b>
                                    <input type="number" v-model="data.fuel_for_mission" id="fuel_for_mission" class="form-control">
                                </div>
                            </div>
                            <div style=" margin-bottom: 20px;" class="col-md-12">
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
            $('#start_date').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#end_date').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#exp_date').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#lic_exp_date').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#reg_exp_date, #issue_date').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            // $('#issue_date').datepicker({
            //     autoclose: true,
            //     format: 'dd-mm-yyyy'
            // });
            $('#start_date_kh').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#end_date_kh').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#exp_date_kh').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#lic_exp_date_kh').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#reg_exp_date_kh').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#issue_date_kh').datepicker({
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
