@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("/prepare_deliveries")}}">Prepare Delivery</a></li>
    <li class="breadcrumb-item active">Edit</li>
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
                                    <label>Truck</label>
                                    {!! Form::text('track_name', $prepare_delivery->driver->driver_vehicle->vehicle->license_plate ?? '',['class'=>'form-control', 'readonly']) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Available Amount</label>
                                    {!! Form::text('available_amount', 0, ['class'=>'form-control', 'readonly', 'v-model' => 'available_amount']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('deliveryDate', 'Delivery Date & Time', ['class' => 'form-label']) !!}
                                    <div class='input-group mb-3 date'>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                        </div>
                                        {!! Form::text('deliveryDate', $prepare_delivery->delivery_date,['class'=>'form-control','required']) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('expectedDate', 'Expected Return Date & Time', ['class' => 'form-label']) !!}
                                    <div class='input-group mb-3 date'>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                        </div>
                                        {!! Form::text('expectedDate', $prepare_delivery->return_date,['class'=>'form-control','required']) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Select Bookings</label>
                                    <select v-model="prepare_delivery_booking_ids" multiple="multiple" class="bookings-select2 form-control">
                                        <option v-for="booking in filtered_bookings" :value="booking.id">@{{ booking.booking_code }}</option>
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
        @php
            try {
                $available_amount = $prepare_delivery
                                            ->driver
                                            ->driver_vehicle
                                            ->vehicle
                                            ->compartments()
                                            ->where(function ($query) {
                                                $query->where('is_booked', 0)
                                                    ->orWhereNull('is_booked');
                                            })
                                            ->sum('amount');
            } catch (Exception $e)
            {
                $available_amount = 0;
            }
        @endphp
        const available_amount = {{$available_amount}};
        const compartments = <?php echo json_encode($compartments) ?>;
        const bookings = <?php echo json_encode($bookings) ?>;
        const prepare_delivery_booking_ids = <?php echo json_encode($prepare_delivery_booking_ids) ?>;
        let editPrepareDeliver;
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ asset('assets/js/datetimepicker.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/prepare_delivery/edit.js')) }}"></script>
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

        $(".bookings-select2").select2({
            placeholder: " Select Bookings",
        }).on('select2:unselect', function (e) {
            editPrepareDeliver.removeBooking(e.params.data.id)
        });
    </script>
@endsection
