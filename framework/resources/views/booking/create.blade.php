@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("booking/index")}}">@lang('menu.bookings')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.new_booking')</li>
@endsection
@section('content')
    <div id="createCompartment">
    <div class="row" >
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.new_booking')
                    </h3>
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
                    <div class="alert alert-success hide fade in alert-dismissable" id="msg_s">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
                        <strong>Hurray!</strong> Customer added successfully. Check Dropdown.
                    </div>
{{--                    {!! Form::open(['url' => 'booking/store','method'=>'post']) !!}--}}
{{--                    {!! Form::hidden('user_id',Auth::user()->id)!!}--}}
{{--                    {!! Form::hidden('status',0)!!}--}}

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('customer_id',__('fleet.selectCustomer'), ['class' => 'form-label']) !!}
                                <select id="customer_id" name="customer_id" class="form-control" v-model="customer_id" @change='getLocation()' required>
                                       <option v-for="customer in customers"  :value='customer.id' >@{{ customer.name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Select Location</label>
                                <select id="customer_location_id" name="customer_location_id"  class="form-control" v-model="customer_location_id" @change="getTruck()" required>
                                    <option v-for='location in locations' :value='location.id'>@{{ location.village }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('expected_at',__('Expected Delivery'), ['class' => 'form-label']) !!}
                                <div class='input-group mb-3 date'>
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                    </div>
                                    {!! Form::text('expected_at',date("Y-m-d H:i:s"),['class'=>'form-control','required']) !!}
{{--                                    <input type="text" class="form-control datepicker" placeholder="Select Date"/>--}}
{{--                                    <input class="form-control" v-model="expected_delivery" id="expected_delivery" name="expected_delivery"  placeholder="MM/DD/YYYY" type="text"/>--}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Select Truck</label>
                                <select class="form-control" id="driver_license_plate" name="driver_id" v-model="selected_driver_index" @change="getAvailableCompartment()" required>
                                    <option v-for='(driver,index) in drivers' :value='index'>@{{driver.license_plate }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control" rows="3" name="description" v-model="description"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Compartment</th>
                                        <th>Product</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody >
                                        <tr  v-for="(compartment, index) in product_and_compartment_ids">
                                            <th>@{{ compartment.compartment_name }}</th>
                                            <th>@{{ compartment.product_name }}</th>
                                            <th><input type="button" class="btn btn-danger" value="Remove" @click="removeCompartment(index)"></th>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <input type="button" class="btn btn-success" value="Add Compartment" data-id="" data-toggle="modal" data-target="#myModal">
                        </div>
                        <br>
                    <div class="blank"></div>
                    <div class="col-md-12">
                        <button type="button" @click="submit()" class="btn btn-success">Save Booking</button>
{{--                        {!! Form::submit(__('fleet.save_booking'), ['class' => 'btn btn-success']) !!}--}}
                    </div>
{{--                    {!! Form::close() !!}--}}
                </div>
            </div>
        </div>
    </div>
    <div id="myModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Vehicle Compartment</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Compartment</label>
                                <select class="form-control" v-model="selected_compartment_index" required>
                                    <option v-for="(compartment, index) in compartments" :value="index">@{{compartment.name }}--@{{compartment.amount }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Product</label>
                                <select class="form-control" v-model="selected_product_index" required>
                                    <option v-for="(product, index) in products" :value="index">@{{product.name}}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success" type="button"
                            data-id=" " data-recordid ="" @click="submitCompartment()">Add</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                </div>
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
    <script src="{{ asset('assets/js/datetimepicker.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/booking/create.js')) }}"></script>
{{--    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/js/bootstrap-datepicker.min.js"></script>--}}
{{--    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/css/bootstrap-datepicker3.css"/>--}}

{{--    <script>--}}
{{--        $(document).ready(function(){--}}
{{--            var date_input=$('input[name="expected_delivery"]'); //our date input has the name "date"--}}
{{--            var container=$('.bootstrap-iso form').length>0 ? $('.bootstrap-iso form').parent() : "body";--}}
{{--            date_input.datepicker({--}}
{{--                format: 'mm/dd/yyyy',--}}
{{--                container: container,--}}
{{--                todayHighlight: true,--}}
{{--                autoclose: true,--}}
{{--            })--}}
{{--        })--}}
{{--    </script>--}}
    <script type="text/javascript">
        $('#expected_at').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss', sideBySide: true, icons: {
                previous: 'fa fa-arrow-left',
                next: 'fa fa-arrow-right',
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down"
            }
        });
    </script>
@endsection
