@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ route("work_order.index")}}"> @lang('fleet.maintenance') </a></li>
    <li class="breadcrumb-item active">@lang('fleet.edit_maintenance')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.edit_maintenance')</h3>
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
                    {!! Form::open(['route' => ['work_order.update',$data->id],'method'=>'PATCH']) !!}
                    {!! Form::hidden('user_id',Auth::user()->id)!!}
                    {!! Form::hidden('id',$data->id)!!}
                    {!! Form::hidden('type','Updated')!!}

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('vehicle_id',__('fleet.vehicle'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <select id="vehicle_id" name="vehicle_id" class="form-control" required>
                                    <option value="">-</option>

                                    @foreach($vehicles as $vehicle)
                                        @if($vehicle->id===$data->vehicle_id)

                                            <option value="{{$vehicle->id}}" selected> {{$vehicle->make}}
                                                - {{$vehicle->model}} - {{$vehicle->license_plate}}</option>
                                        @else
                                            <option value="{{$vehicle->id}}"> {{$vehicle->make}} - {{$vehicle->model}}
                                                - {{$vehicle->license_plate}}</option>
                                        @endif

                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">

                                {!! Form::label('required_by', __('fleet.required_by'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><span
                                                    class="fa fa-calendar"></span></div>
                                    {!! Form::text('required_by',$data->required_by,['class'=>'form-control','required']) !!}
                                </div>
                            </div>
                            <div class="form-group">
                                {!! Form::label('meter',Hyvikk::get('dis_format')." ".__('fleet.reading'), ['class' => 'form-label']) !!}
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">{{Hyvikk::get('dis_format')}}</span></div>
                                    {!! Form::number('meter',$data->meter,['class'=>'form-control']) !!}
                                </div>
                            </div>
                            <div class="form-group">
                                {!! Form::label('note',__('fleet.note'), ['class' => 'form-label']) !!}
                                {!! Form::textarea('note',$data->note,['class'=>'form-control','size'=>'30x4']) !!}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">
                                {!! Form::label('vendor_id',__('fleet.vendor'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <select id="vendor_id" name="vendor_id" class="form-control" required>
                                    <option value="">-</option>
                                    @foreach($vendors as $vendor)
                                        @if($vendor->id===$data->vendor_id)
                                            <option value="{{$vendor->id}}" selected>{{$vendor->name}}</option>
                                        @else
                                            <option value="{{$vendor->id}}">{{$vendor->name}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                {!! Form::label('status',__('fleet.status'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                {!! Form::select('status',["Pending"=>"Pending", "Processing"=>"Processing", "Completed"=>"Completed","Hold"=>"Hold"],$data->status,['class' => 'form-control','required']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('price',__('fleet.price'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend date">
                                        <span class="input-group-text">{{Hyvikk::get('currency')}}</span>
                                    </div>
                                    {!! Form::number('price',$data->price,['class'=>'form-control','required']) !!}
                                </div>
                            </div>

                            <div class="form-group">
                                {!! Form::label('description',__('fleet.description'), ['class' => 'form-label']) !!}
                                {!! Form::textarea('description',$data->description,['class'=>'form-control','size'=>'30x4']) !!}
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::submit(__('fleet.update'), ['class' => 'btn btn-warning']) !!}
                            <a href="{{url("work_order")}}"><button type="button" class="btn btn-secondary">Back</button></a>
                        </div>
                    </div>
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
            $('#vehicle_id').select2({placeholder: 'Select Vehicle'});
            $('#vendor_id').select2({placeholder: 'Select Vendor'});
            $('#required_by').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });
            $('#created_on').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            //Flat green color scheme for iCheck
            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });

        });
    </script>
@endsection





