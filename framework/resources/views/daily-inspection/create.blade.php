@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.daily_inspection')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('/daily-inspection') }}">Daily Inspection</a></li>
    <li class="breadcrumb-item active">Add Daily Inspection</li>
@endsection

@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Manage Daily Inspection</h3>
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
                    <p>The<b style="color:red;">*</b> field are required</p>
                    {!! Form::open(['url' => url('/daily-inspection'), 'method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Inspection Type <span style="color: red">*</span></label>
                                <select id="inspection_type" name="inspection_type" class="form-control" 
                                        style="width: 100%" required v-model="data.inspection_type">
                                        <option value="">-- Please Select --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('ins_date',"Inspection Date", ['class' => 'form-label']) !!}
                                <b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('ins_date', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Vehicle <span style="color: red">*</span></label>
                                <select id="customer_type" name="customer_type" class="form-control" 
                                        style="width: 100%" required v-model="data.customer_type">
                                    <option value="">-- Please Select --</option>
                                </select>
                            </div>
                        </div>
                        {{-- <div class="col-md-12">
                            <div class="form-group">
                                {!! Form::label('vehicle_id',__('fleet.selectVehicle'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <select id="vehicle_id" name="vehicle_id" class="form-control select2-vehicle" required>
                                    <option value=""></option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{$vehicle->id}}"
                                                @if(old('vehicle_id') == $vehicle->id) selected @endif>{{$vehicle->license_plate}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}
{{--                        <div class="col-md-6">--}}
{{--                            <div class="form-group">--}}
{{--                                <label>Registration Number</label><b style="color: red">*</b>--}}
{{--                                <div class="input-group">--}}
{{--                                    {!! Form::text('registration_number',old('registration_number'),['class'=>'form-control', 'required']) !!}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-6">--}}
{{--                            <div class="form-group">--}}
{{--                                <label>Meter Reading Outgoing (km)</label><b style="color: red">*</b>--}}
{{--                                <div class="input-group">--}}
{{--                                    {!! Form::number('meter_reading_outgoing', old('meter_reading_outgoing'),['class'=>'form-control', 'required']) !!}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-6">--}}
{{--                            <div class="form-group">--}}
{{--                                <label>Meter Reading Incoming (km)</label><b style="color: red">*</b>--}}
{{--                                <div class="input-group">--}}
{{--                                    {!! Form::number('meter_reading_incoming', old('meter_reading_incoming'),['class'=>'form-control', 'required']) !!}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Note</label>
                                <div class="input-group">
                                    {!! Form::textarea('note',null,['class'=>'form-control', 'rows' => 5, 'style' => 'resize: vertical;']) !!}
                                </div>
                            </div>
                        </div>

                        @foreach($questions as $question)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <p>{{ $question->name }}</p>
                                    <input type="radio" name="question_ids[{{$question->id}}]" class="flat-red" value="1" @if(old("question_ids." . $question->id) === "1") checked @endif> Yes &nbsp; &nbsp; &nbsp;
                                    <input type="radio" name="question_ids[{{$question->id}}]" class="flat-red" value="0" @if(old("question_ids." . $question->id) === "0") checked @endif> No &nbsp; &nbsp; &nbsp;
                                    <input type="text" name="question_notes[{{$question->id}}]" value="{{old("question_notes." . $question->id)}}" style="width: 300px; margin-top:5px;">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-3">
                            {!! Form::submit('Add Daily Inspection', ['class' => 'btn btn-success']) !!}&nbsp
                            <a href="{{ url('/daily-inspection') }}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $(".select2-vehicle").select2({placeholder: 'Select Vehicle'});

            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });
        });

        $('#ins_date').datepicker({
            todayHighlight: true,
            autoclose: true,
            format: 'dd-mm-yyyy'
        });

        <?php if(session()->has('warning')): ?>
        $.confirm({
            title: 'Message!',
            content: 'Please select at least one  ' +
                'check box below!',
            type: 'orange',
            typeAnimated: true,
            buttons: {
                close: {
                    text: 'close',
                },
            }
        });
        <?php (session()->forget('warning')); ?>
        <?php endif; ?>
    </script>
@endsection

