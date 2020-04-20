@extends('layouts.app')

@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
    <style>
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #007bff00;
            border-color: black;
            padding: 1px 10px;
            color: black;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            margin-right: 5px;
            color: black;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: gray;
        }
    </style>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('/maintenance') }}">Maintenance</a></li>
    <li class="breadcrumb-item active">Add Maintenance</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Manage Maintenance</h3>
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
                    {!! Form::open(['url' => url('/maintenance'), 'method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('vehicle_id',__('fleet.selectVehicle'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                <select id="vehicle_id" name="vehicle_id" class="form-control" required>
                                    <option></option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{$vehicle->id}}" @if(old('vehicle_id') == $vehicle->id) selected @endif>{{$vehicle->license_plate}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>KM Reading</label><b style="color: red">*</b>
                                <div class="input-group">
                                    {!! Form::number('km_reading',null,['class'=>'form-control']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('request_date',__('Request Date'), ['class' => 'form-label']) !!}<b
                                        style="color:red;">*</b>
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('request_date',null,['class'=>'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('truck_broken_date',__('Truck Broken Date'), ['class' => 'form-label']) !!}
                                <b
                                        style="color:red;">*</b>
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('truck_broken_date',null,['class'=>'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('full_payment_date',__('Full Payment Date'), ['class' => 'form-label']) !!}
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('full_payment_date', null,['class'=>'form-control']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('completed_date',__('Completed Date'), ['class' => 'form-label']) !!}
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('completed_date', null,['class'=>'form-control']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('',__('Status'), ['class' => 'form-label']) !!}
                                <select id="status" name="status" class="form-control">
                                    <option value="pending">Pending</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Amount</label>
                                <input type="text" class="form-control" name="amount" readonly>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Noted</label>
                                {!! Form::textarea('note', null,['class' => 'form-control','rows'=>5]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::submit('Add Maintenance', ['class' => 'btn btn-success']) !!}
                            <a href="{{ url('/maintenance') }}">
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
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <!-- bootstrap datepicker -->
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $("#vehicle_id").select2({placeholder: 'Select Vehicle'});
            $('#request_date').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $('#truck_broken_date').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $('#full_payment_date').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $('#completed_date').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd'
            });
        });
    </script>
@endsection

