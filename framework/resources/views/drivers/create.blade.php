@extends('layouts.app')
@section('extra_css')
    <!-- bootstrap datepicker -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
{{--    <style type="text/css">--}}
{{--        .select2-selection {--}}
{{--            height: 38px !important;--}}
{{--        }--}}
{{--    </style>--}}
@endsection
@section("page-tile")
    <div class="page-title">
        <h1>@lang('menu.drivers')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("drivers.index")}}">@lang('fleet.drivers')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.addDriver')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header with-border">
                    <h3 class="card-title">@lang('fleet.addDriver')</h3>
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
                    {!! Form::open(['route' => 'drivers.store','files'=>true,'method'=>'post']) !!}
                    {!! Form::hidden('is_active',0) !!}
                    {!! Form::hidden('is_available',0) !!}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
{{--                                {!! Form::label('first_name', __('fleet.firstname'), ['class' => 'form-label required','autofocus']) !!}--}}
                                <label>First Name<span style="color: red">*</span></label>
                                {!! Form::text('first_name', null,['class' => 'form-control','required','autofocus']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('middle_name', __('fleet.middlename'), ['class' => 'form-label']) !!}
                                {!! Form::text('middle_name', null,['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
{{--                                {!! Form::label('last_name', __('fleet.lastname'), ['class' => 'form-label required']) !!}--}}
                                <label>Last Name<h style="color: red">*</h></label>
                                {!! Form::text('last_name', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
{{--                                {!! Form::label('vehicle_id',__('fleet.assign_vehicle'), ['class' => 'form-label required']) !!}--}}
                                <label>Assign Vehicle</label>
                                <select id="vehicle_id" v-select2 name="vehicle_id" class="form-control">
                                    <option></option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{$vehicle->id}}">{{$vehicle->make}}
                                            -{{$vehicle->model}}
                                            -{{$vehicle->license_plate}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
{{--                                {!! Form::label('address', __('fleet.address'), ['class' => 'form-label required']) !!}--}}
                                <label>Address<h style="color: red">*</h></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
                                    </div>
                                    {!! Form::text('address', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
{{--                                {!! Form::label('email', __('fleet.email'), ['class' => 'form-label required']) !!}--}}
                                <label>Email</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                    </div>
{{--                                    {!! Form::email('email', null,['class' => 'form-control','required']) !!}--}}
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" pattern="[a-zA-Z0-9.-_]{1,}@[a-zA-Z.-]{2,}[.]{1}[a-zA-Z]{2,}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
{{--                                {!! Form::label('phone', __('fleet.phone'), ['class' => 'form-label required']) !!}--}}
                                <label>Phone<h style="color: red">*</h></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                        {{-- {!! Form::select('phone_code',$phone_code,null,['class' => 'form-control code','required','style'=>'width:80px']) !!} --}}
                                    </div>
                                    {!! Form::text('phone', null,['maxlength'=>"10", 'minlength'=>"8",'numberOnly'=>"true", 'class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
{{--                                {!! Form::label('emp_id', __('fleet.employee_id'), ['class' => 'form-label']) !!}--}}
                                <label>Employee ID<h style="color: red">*</h></label>
                                {!! Form::text('employee_id', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
{{--                                {!! Form::label('contract_number', __('fleet.contract'), ['class' => 'form-label']) !!}--}}
                                <label>Contact Number<h style="color: red">*</h></label>
                                {!! Form::text('contact_number', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
{{--                                {!! Form::label('license_number', __('fleet.licenseNumber'), ['class' => 'form-label required']) !!}--}}
                                <label>License Number<h style="color: red">*</h></label>
                                {!! Form::text('license_number', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('issue_date', __('fleet.issueDate'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('issue_date', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('expiration_date', __('fleet.expirationDate'), ['class' => 'form-label'. 'required']) !!}<b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('expiration_date', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>License Type <span style="color: red">*</span></label>
                                <select id="license_type" v-select2 name="license_type" class="form-control" 
                                        style="width: 100%" required>
                                    <option></option>
                                    <option value="general">General</option>
                                   
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('start_date', __('fleet.join_date'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('start_date', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('end_date', __('fleet.leave_date'), ['class' => 'form-label']) !!}
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('end_date', null,['class' => 'form-control']) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('password', __('fleet.password'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
                                    <input type="password" name="password" class="form-control" required value="{{ old('password') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Confirm Password</label><b style="color: red">*</b>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
                                    <input type="password" name="password_confirmation" class="form-control" required value="{{ old('password_confirmation') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('gender', __('fleet.gender') , ['class' => 'form-label']) !!}<b style="color: red">*</b><br>
                                <input type="radio" name="gender" class="flat-red gender" value="1"
                                       checked required> @lang('fleet.male')<br>
                                <input type="radio" name="gender" class="flat-red gender"
                                       value="0" required> @lang('fleet.female')
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('driver_image', __('fleet.driverImage'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                {{--                                {!! Form::file('driver_image',null,['class' => 'form-control','required']) !!}--}}
                                <input type="file" name="driver_image" class="form-control" accept=".png, .jpg, .jpeg" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('documents', __('fleet.documents'), ['class' => 'form-label']) !!}
                                {{--                                {!! Form::file('documents',null,['class' => 'form-control','required']) !!}--}}
                                <input type="file" class="form-control" name="documents">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('license_image', __('fleet.licenseImage'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                {{--                                {!! Form::file('license_image',null,['class' => 'form-control','required']) !!}--}}
                                <input type="file" name="license_image" class="form-control" accept=".png, .jpg, .jpeg" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Employment Status <span style="color: red">*</span></label>
                                <select id="employment_status" v-select2 name="employment_status" class="form-control" style="width: 100%" required>
                                    <option></option>
                                    <option value="resigned">Resigned</option>
                                    <option value="desmissed">Desmissed</option>
                                </select>
                            </div>
                        </div>                            
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                {!! Form::label('econtact', __('fleet.emergency_details'), ['class' => 'form-label']) !!}
                                {!! Form::textarea('econtact',null,['class' => 'form-control']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="row float-right">
                        <div class="col-md-12">
                            {!! Form::submit(__('Save'), ['class' => 'btn btn-success']) !!}
                            <a href="{{url('drivers')}}">
                                <button type="button" class="btn btn-danger">Back</button>
                            </a>
                        </div>
                    </div>
                        {!! Form::close() !!}
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>

@endsection

@section("script")
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    {{-- <script src="{{asset('assets/js/driver/create.js')}}"></script> --}}
    <script type="text/javascript">
        $(document).ready(function () {
            $('.code').select2();
            $('#vehicle_id').select2({placeholder: 'Select Vehicle'});
            $('#license_type').select2({placeholder: 'Select License Type'});
            $('#employment_status').select2({placeholder: 'Select Employment Status'});
            $("#first_name").focus();
            $('#end_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#expiration_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#issue_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#start_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });

        });

        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        })
    </script>
@endsection
