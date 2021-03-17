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
        <i class="nav-icon fas fa-people-carry float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.drivers')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("drivers.index")}}">@lang('fleet.drivers')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.edit_driver')</li>

@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.edit_driver')</h3>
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
                    {!! Form::open(['route' => ['drivers.update',$driver->id],'files'=>true,'method'=>'PATCH']) !!}
                    {!! Form::hidden('id',$driver->id) !!}
                    {!! Form::hidden('edit',"1") !!}
                    {!! Form::hidden('detail_id',$driver->getMeta('id')) !!}
                    {!! Form::hidden('user_id',Auth::user()->id) !!}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('first_name', __('fleet.firstname'), ['class' => 'form-label required']) !!}<b style="color: red">*</b>
                                {!! Form::text('first_name', $driver->getMeta('first_name'),['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('middle_name', __('fleet.middlename'), ['class' => 'form-label']) !!}
                                {!! Form::text('middle_name', $driver->getMeta('middle_name'),['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('last_name', __('fleet.lastname'), ['class' => 'form-label required']) !!}<b style="color: red">*</b>
                                {!! Form::text('last_name', $driver->getMeta('last_name'),['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('vehicle_id',__('fleet.assign_vehicle'), ['class' => 'form-label']) !!}
                                <select id="vehicle_id" name="vehicle_id" class="form-control">
                                    <option value="">@lang('fleet.selectVehicle')</option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{$vehicle->id}}"
                                                @if($driver->vehicle_id == $vehicle->id) selected @endif>{{$vehicle->make}}
                                            -{{$vehicle->model}}-{{$vehicle->license_plate}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('address', __('fleet.address'), ['class' => 'form-label required']) !!}<b style="color: red">*</b>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
                                    </div>
                                    {!! Form::text('address', $driver->getMeta('address'),['class' => 'form-control','required']) !!}
                                </div>

                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('email', __('fleet.email'), ['class' => 'form-label']) !!}
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-envelope"></i></span></div>
{{--                                    {!! Form::email('email', $driver->email,['class' => 'form-control','required']) !!}--}}
                               <input type="email" name="email" value="{{$driver->email}}" class="form-control" pattern="[a-zA-Z0-9.-_]{1,}@[a-zA-Z.-]{2,}[.]{1}[a-zA-Z]{2,}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('phone', __('fleet.phone'), ['class' => 'form-label required']) !!}<b style="color: red">*</b>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                    </div>
                                    {!! Form::number('phone', $driver->phone_number,['maxlength'=>"10", 'minlength'=>"8",'numberOnly'=>"true",'class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('employee_id', __('fleet.employee_id'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                {!! Form::text('employee_id', $driver->getMeta('emp_id'),['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('contact_number', __('fleet.contract'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                {!! Form::text('contact_number', $driver->getMeta('contract_number'),['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('license_number', __('fleet.licenseNumber'), ['class' => 'form-label required']) !!}<b style="color: red">*</b>
                                {!! Form::text('license_number', $driver->getMeta('license_number'),['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('issue_date', __('fleet.issueDate'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('issue_date', formatDate($driver->getMeta('issue_date')),['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('expiration_date', __('fleet.expirationDate'), ['class' => 'form-label required']) !!}<b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('expiration_date', formatDate($driver->getMeta('exp_date')),['class' => 'form-control','required']) !!}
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
                                    <option value="general" @if($driver->license_type == "general") selected @endif>General</option>
                                    
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('start_date', __('fleet.join_date'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('start_date', formatDate($driver->getMeta('start_date')),['class' => 'form-control']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('end_date', __('fleet.leave_date'), ['class' => 'form-label']) !!}
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text">
                                            <i class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('end_date', formatDate($driver->getMeta('end_date')),['class' => 'form-control']) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('driver_image', __('fleet.driverImage'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
{{--                                {!! Form::file('driver_image',null,['class' => 'form-control','required']) !!}--}}
                                 <input type="file" name="driver_image" class="form-control" accept=".png, .jpg, .jpeg" onchange="openFileDriverImage(event)"><br>
                                @if($driver->getMeta('driver_image') != null)
                                    {{--                                    <a href="{{ asset('uploads/'.$driver->getMeta('driver_image')) }}" target="_blank">View</a>--}}
                                    <img src="{{asset('uploads/'.$driver->getMeta('driver_image'))}}"  class="img-thumbnail" style='width: 70px;height: 70px;' id="show_driver_image">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('documents', __('fleet.documents'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                {{--                                {!! Form::file('documents',null,['class' => 'form-control','required']) !!}--}}
                                <input type="file" name="documents" class="form-control" onchange='openFileDocument(event)'><br>
                                @if($driver->getMeta('documents') != null)
                                    {{--                                    <a href="{{ asset('uploads/'.$driver->getMeta('documents')) }}"--}}
                                    {{--                                       target="_blank">View</a>--}}
                                    <img src="{{asset('uploads/'.$driver->getMeta('documents'))}}"  class="img-thumbnail" style='width: 70px;height: 70px;' id="show_document">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('license_image', __('fleet.licenseImage'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                {{--                                {!! Form::file('license_image',null,['class' => 'form-control','required']) !!}--}}
                                <input type="file" name="license_image" class="form-control" accept=".png, .jpg, .jpeg" onchange='openFile(event)'><br>
                                @if($driver->getMeta('license_image') != null)
                                    {{--                                    <a href="{{ asset('uploads/'.$driver->getMeta('license_image')) }}" target="_blank">View</a>--}}
                                    <img src="{{asset('uploads/'.$driver->getMeta('license_image'))}}"  class="img-thumbnail" style='width: 70px;height: 70px;' id="show">
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('gender', __('fleet.gender') , ['class' => 'form-label']) !!}<b style="color: red">*</b><br>
                                <input type="radio" name="gender" class="flat-red gender" value="1"
                                        @if($driver->getMeta('gender')== 1) checked @endif required> @lang('fleet.male')&nbsp;
                                <input type="radio" name="gender" class="flat-red gender" value="0"
                                        @if($driver->getMeta('gender')== 0) checked @endif required> @lang('fleet.female')
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Employment Status <span style="color: red">*</span></label>
                                <select id="employment_status" v-select2 name="employment_status" class="form-control" style="width: 100%" required>
                                    <option></option>
                                    <option value="resigned">Resigned</option>
                                    <option value="desmissed">Desmissed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('econtact', __('fleet.emergency_details'), ['class' => 'form-label']) !!}
                                {!! Form::textarea('econtact',$driver->getMeta('econtact'),['class' => 'form-control', 'rows' => '1']) !!}
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::submit(__('fleet.update'), ['class' => 'btn btn-success']) !!}
                            <a href="{{route("drivers.index")}}" class="btn btn-secondary">@lang('fleet.back')</a>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>

@endsection

@section("script")
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <!-- bootstrap datepicker -->
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $('.code').select2();
            $('#vehicle_id').select2();
            $('#license_type').select2({placeholder: 'Select License Type'});
            $('#employment_status').select2({placeholder: 'Select Employment Status'});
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

            //Flat green color scheme for iCheck
            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });

        });

        var openFile = function (event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function () {
                var dataURL = reader.result;
                var output = document.getElementById('show');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        };
        var openFileDocument=function (event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function () {
                var dataURL = reader.result;
                var output = document.getElementById('show_document');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        }
        var openFileDriverImage=function (event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function () {
                var dataURL = reader.result;
                var output = document.getElementById('show_driver_image');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        }
    </script>
@endsection
