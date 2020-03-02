@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("/booking")}}">@lang('menu.bookings')</a></li>
    <li class="breadcrumb-item active">Prepare Delivery</li>
@endsection
@section('content')
    <div id="prepareDelivery">
        <div class="row">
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
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Select Truck</label>
                                    <select id="truck" name="truck" class="form-control"
                                            @change='getDirection()' required>
                                        <option v-for="truck in trucks">@{{truck}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Select Location</label>
                                    <select id="direction" v-model="direction" class="form-control" required>
                                        <option></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('deliveryDate',__('Delivery Date & Time'), ['class' => 'form-label']) !!}
                                    <div class='input-group mb-3 date'>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                        </div>
                                        {!! Form::text('deliveryDate',date("Y-m-d H:i:s"),['class'=>'form-control','required']) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('expectedDate',__('Expected Return Date & Time'), ['class' => 'form-label']) !!}
                                    <div class='input-group mb-3 date'>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                        </div>
                                        {!! Form::text('expectedDate',date("Y-m-d H:i:s"),['class'=>'form-control','required']) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Select Orders</label>
                                    <select v-model="order" class="form-control">
                                        <option></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="comment">Description</label>
                                    <textarea class="form-control" rows="5" v-model="description"
                                              name="description"></textarea>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="blank"></div>
                        <div class="col-md-12">
                            <button type="button" @click="submit()" class="btn btn-success">Save Booking</button>
                        </div>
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
    <script src="{{ url('framework/public'.mix('dist/js/booking/prepare_delivery.js')) }}"></script>
    <script type="text/javascript">
        $('#deliveryDate').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss', sideBySide: true, icons: {
                previous: 'fa fa-arrow-left',
                next: 'fa fa-arrow-right',
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down"
            }
        });
        $('#expectedDate').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss', sideBySide: true, icons: {
                previous: 'fa fa-arrow-left',
                next: 'fa fa-arrow-right',
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down"
            }
        });
    </script>
@endsection
