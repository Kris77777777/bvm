@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ route("bookings.index")}}">@lang('menu.bookings')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.new_booking')</li>
@endsection
@section('content')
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
                    <div class="alert alert-success hide fade in alert-dismissable" id="msg_s">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
                        <strong>Hurray!</strong> Customer added successfully. Check Dropdown.
                    </div>

                    {!! Form::open(['route' => 'bookings.store','method'=>'post']) !!}
                    {!! Form::hidden('user_id',Auth::user()->id)!!}
                    {!! Form::hidden('status',0)!!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('customer_id',__('fleet.selectCustomer'), ['class' => 'form-label']) !!}
                                <select id="customer_id" name="customer_id" class="form-control" required>
                                    <option value="">1</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Select Location</label>
                                <select class="form-control" name="location">
                                    <option>1</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('pickup',__('Expected Delivery'), ['class' => 'form-label']) !!}
                                <div class='input-group mb-3 date'>
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                    </div>
                                    {!! Form::text('pickup',date("Y-m-d H:i:s"),['class'=>'form-control','required']) !!}

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Select Truck</label>
                                <select class="form-control" name="location">
                                    <option>1</option>
                                </select>
                            </div>
                        </div>
                    </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Compartment</th>
                                        <th>Amount</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>John</td>
                                        <td>Doe</td>
                                        <td>john@example.com</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <input type="button" class="btn btn-success" value="Add Compartment" data-id="" data-toggle="modal" data-target="#myModal">
                        </div>
                        <div id="myModal" class="modal fade" role="dialog">
                            <div class="modal-dialog">
                                <!-- Modal content-->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add Vehicle Compartment</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body" >
                                        <div class="row">
                                            <div class="col-md-12">
                                            <div class="form-group">
                                                    <label>Compartment</label>
                                                <select class="form-control">
                                                    <option>1</option>
                                                </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Driver</label>
                                                    <select class="form-control">
                                                    <option>1</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-success" type="button"
                                                data-id=" " data-recordid ="" >Add</button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                    <div class="blank"></div>
                    <div class="col-md-12">
                        {!! Form::submit(__('fleet.save_booking'), ['class' => 'btn btn-success']) !!}

                    </div>
                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>


@endsection

@section("script")
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ asset('assets/js/datetimepicker.js') }}"></script>

    <script type="text/javascript">


        $('#pickup').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss', sideBySide: true, icons: {
                previous: 'fa fa-arrow-left',
                next: 'fa fa-arrow-right',
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down"
            }
        });


        $(document).ready(function () {

            $("#pickup").on("dp.change", function (e) {
                var to_date = $('#dropoff').data("DateTimePicker").date().format("YYYY-MM-DD HH:mm:ss");
                var from_date = e.date.format("YYYY-MM-DD HH:mm:ss");

                get_driver(from_date, to_date);
                get_vehicle(from_date, to_date);

                $('#dropoff').data("DateTimePicker").minDate(e.date);
            });
        });
    </script>
@endsection
