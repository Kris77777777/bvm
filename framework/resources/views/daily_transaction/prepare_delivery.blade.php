@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("/daily_transaction")}}">@lang('menu.daily_transaction')</a></li>
    <li class="breadcrumb-item active">Prepare Delivery</li>
@endsection
@section('content')
    <div id="prepareDelivery">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">
                            Prepare Delivery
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
                                    <label>Direction</label>
                                    <select id="truck" name="direction" class="form-control" required>
                                        <option>National Road 5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Truck</label>
                                    <select id="truck" v-model="truck" class="form-control" required>
                                        <option>T001</option>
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
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr style="background-color: #5cb85c ">
                                            <th>OrderID</th>
                                            <th>Direction</th>
                                            <th>Product</th>
                                            <th>Compartment</th>
                                            <th>Customer</th>
                                            <th>Booking Date</th>
                                            <th>Expected Delivery Date</th>
                                            <th>Select</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>#001</td>
                                            <td>NR6</td>
                                            <td>Oil95</td>
                                            <td>1000L</td>
                                            <td>Dara</td>
                                            <td>9/12/2019</td>
                                            <td>12/12/2019</td>
                                            <td>
                                                <center>
                                                    <input class="form-check-input" type="checkbox">
                                                </center>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <div class="blank"></div>
                        <div class="col-md-12">
                            <button type="button" @click="submit()" class="btn btn-success">Prepare</button>
                            <a href="{{ url('daily_transaction')}}"><button type="button" class="btn btn-secondary">Cancel</button></a>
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
