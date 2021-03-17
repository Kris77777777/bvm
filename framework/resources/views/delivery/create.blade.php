@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fas fa-truck float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.delivery')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("/delivery")}}">Delivery</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
    @if(checkUserPermission($user_per, 'vehicles-&-compartments-availability-status-read'))
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success @if(!request('show_collapsed_vehicle')) collapsed-card @endif">
                    <div class="card-header">
                        <h3 class="card-title">
                            Vehicles & Compartments Availability Status

                            @if(!request('show_all_vehicles'))
                                <a href="{{url()->current() . '?show_collapsed_vehicle=true&show_all_vehicles=true'}}" class="mr-5 btn btn-info">Show Free</a>
                            @else
                                <a href="{{url()->current() . '?show_collapsed_vehicle=true'}}" class="mr-5 btn btn-info">Show All</a>
                            @endif

                            <span class="pull-right" style="cursor: pointer;" data-widget="collapse" data-toggle="tooltip" title="" data-original-title="Collapse">
                                <i class="fa fa-chevron-down"></i></span>
                        </h3>
                    </div>
                    <div class="card-body table-responsive" style="@if(!request('show_collapsed_vehicle')) display: none; @endif">
                        <div class="row">
                            <div class="card-body table-responsive">
                                <table class="table" style="padding-bottom: 25px">
                                    <thead class="thead-inverse">
                                    <tr>
                                        <th>No</th>
                                        <th>Vehicle</th>
                                        <th>Driver</th>
                                        <th>capacity</th>
                                        @foreach($vehicles_availability->first()->compartments ?? [] as $compartment)
                                            <th>Compartment {{ $loop->iteration }}</th>
                                        @endforeach
                                        <th>Availability</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($vehicles_availability as $vehicle)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $vehicle->license_plate }}</td>
                                            <td>{{ $vehicle->driver->driver->name ?? null }}</td>
                                            <td>{{ number_format($vehicle->compartments->sum('amount'),'2','.',',') }}</td>
                                            @foreach($vehicles_availability->first()->compartments as $index => $compartment)
                                                <th>
                                                    @if(isset($vehicle->compartments[$index]))
                                                        @if($vehicle->compartments[$index]->is_booked)
                                                            <i class="fa fa-times" style="color: red"></i>
                                                        @endif
                                                        {{number_format($vehicle->compartments[$index]->amount,'2','.',',')}}
                                                    @endif
                                                </th>
                                            @endforeach
                                            <th>
                                                {{-- @if($vehicle->compartments->where('is_booked', 1)->count() && $vehicle->compartments->count() === $vehicle->compartments->where('is_booked', 1)->count())
                                                    <i class="fa fa-lg fa-times" style="color: red"></i>
                                                @else
                                                    <i class="fa fa-lg fa-check" style="color: green"></i>
                                                @endif --}}
                                                <i class="fa fa-lg fa-check" style="color: green"></i>
                                            </th>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div id="CreateDelivery" v-cloak>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">
                            Create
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
                            <p>The<b style="color:red;">*</b> field are required</p>
                            <form action="#" method="post" @submit.prevent="submit">
                                @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Direction</label><b style="color: red">*</b>
                                    <select name="direction_id" v-model="data.direction_id" v-select2 class="form-control direction-select2" required>
                                        @foreach($directions as $direction)
                                            <option value="{{ $direction['id'] }}">{{ $direction['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Truck</label><b style="color: red">*</b>
                                    <select v-model="data.vehicle_id" v-select2 class="form-control truck-select2" name="vehicle_id"
                                           required :readonly="selected_orders.length">
                                        @foreach($vehicles as $vehicle)
                                            <option value="{{ $vehicle['id'] }}">{{ $vehicle['license_plate'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Second Driver</label>
                                            <select v-model="data.second_driver" v-select2 class="form-control second_driver-select2" name="second_driver">
                                                @foreach($drivers as $driver)
                                                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Customs Card</label><b style="color: red">*</b>
                                        <input type="text" v-model="data.customs_card" class="form-control" required>
                                    </div>
                                </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Seal Number</label>
                                    <input type="text" class='form-control' v-model="data.seal_number">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('deliveryDate',__('Delivery Date & Time'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                    <div class='input-group mb-3 date'>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                        </div>
                                        {!! Form::text('deliveryDate',null,['class'=>'form-control','required']) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Warehouse Export Card</label><b style="color: red">*</b>
                                    <input type="text" class="form-control" required v-model="data.warehouse_export_card">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('expected_completed_delivery_date',__('Expected completed delivery Date & Time'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                        <div class='input-group mb-3 date'>
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                            </div>
                                            {!! Form::text('expected_completed_delivery_date',null,['class'=>'form-control','required']) !!}
                                        </div>
                                    </div>
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            {!! Form::label('expectedDate',__('Expected Return Date & Time'), ['class' => 'form-label']) !!}<b style="color:red;">*</b>
                                            <div class='input-group mb-3 date'>
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                                </div>
                                                {!! Form::text('expectedDate',null,['class'=>'form-control','required']) !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-success">
                                    <tr>
                                        <th>No</th>
                                        <th>OrderID</th>
                                        <th>Direction</th>
                                        <th>Product</th>
                                        <th>Compartment</th>
                                        <th>Customer</th>
                                        <th>Booking Date</th>
                                        <th>Expected Delivery Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(order, index) in filtered_orders">
                                        <td>@{{ index + 1 }}</td>
                                        <td>@{{ order.booking_id }}</td>
                                        <td>@{{ order.direction }}</td>
                                        <td>@{{ order.product_name }}</td>
                                        <td>@{{ order.compartment_name + ' - ' +
                                            order.compartment_amount }}
                                        </td>
                                        <td>@{{ order.customer_name }}</td>
                                        <td>@{{ order.booking_date }}</td>
                                        <td>@{{ order.booking_expected_at }}</td>
                                        <td style="text-transform: capitalize">@{{ _.replace(order.status, '_', ' ') }}</td>
                                        <td>
                                            <button class="btn btn-success" type="button" @click="selectCompartment(index)"
                                                    v-if="data.vehicle_id || vehicles.find(vehicle => vehicle.id == order.vehicle_id)">
                                                Select
                                            </button>
                                        </td>
                                    </tr>

                                    <tr v-show="!filtered_orders.length">
                                        <td colspan="9999" class="text-center">No record</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row" v-if="data.vehicle_id">
                            <h3> Compartments - @{{ selected_track_info.license_plate }}</h3>
                            <div class="col-md-12 table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-success">
                                    <tr>
                                        <th>No</th>
                                        <th>Compartment</th>
                                        <th>Amount</th>
                                        {{--                                            <th>Selected</th>--}}
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(compartment, index) in selected_track_info.compartments">
                                        <td>@{{ index + 1 }}</td>
                                        <td>@{{ compartment.name }}</td>
                                        <td>@{{ compartment.amount }}</td>
                                        {{--                                            <td>@{{ compartment.is_selected ? 'Selected' : 'Not yet select' }}</td>--}}
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row" v-if="selected_orders.length">
                            <h3> Selected Orders</h3>
                            <div class="col-md-12 table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-success">
                                    <tr>
                                        <th>No</th>
                                        <th>OrderID</th>
                                        <th>Direction</th>
                                        <th>Product</th>
                                        <th>Compartment</th>
                                        <th>Customer</th>
                                        <th>Booking Date</th>
                                        <th>Expected Delivery Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(order, index) in selected_orders">
                                        <td>@{{ index + 1 }}</td>
                                        <td>@{{ order.booking_id }}</td>
                                        <td>@{{ order.direction }}</td>
                                        <td>@{{ order.product_name }}</td>
                                        <td>@{{ order.compartment_name + ' - ' +
                                            order.compartment_amount }}
                                        </td>
                                        <td>@{{ order.customer_name }}</td>
                                        <td>@{{ order.booking_date }}</td>
                                        <td>@{{ order.booking_expected_at }}</td>
                                        <td style="text-transform: capitalize">@{{ _.replace(order.status, '_', ' ') }}</td>
                                        <td>
                                            <button class="btn btn-danger" @click="removeSelectCompartment(index)">
                                                Remove
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    {!! Form::label('note', __('fleet.description'), ['class' => 'form-label']) !!}
                                    <textarea class="form-control" name="description" v-model="data.description"
                                              rows="5" style="resize: vertical"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="blank"></div>
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                <button type="submit" class="btn btn-success">Save</button>
                                <a href="{{ url('delivery')}}">
                                    <button type="button" class="btn btn-secondary">Back</button>
                                </a>
                            </div>
                        </div>
                            </form>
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
    <script>
        const orders = <?php echo json_encode($orders) ?>;
        const vehicles = <?php echo json_encode($vehicles) ?>;
        let createPrepareDeliver;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/delivery/create.js')) }}"></script>
    <script type="text/javascript">
       $('#expected_completed_delivery_date').datetimepicker({
            format: 'DD-MM-YYYY HH:mm:ss', sideBySide: true, icons: {
                previous: 'fa fa-arrow-left',
                next: 'fa fa-arrow-right',
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down"
            }
        });
        $('#deliveryDate').datetimepicker({
            format: 'DD-MM-YYYY HH:mm:ss', sideBySide: true, icons: {
                previous: 'fa fa-arrow-left',
                next: 'fa fa-arrow-right',
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down"
            }
        });
        $('#expectedDate').datetimepicker({
            format: 'DD-MM-YYYY HH:mm:ss', sideBySide: true, icons: {
                previous: 'fa fa-arrow-left',
                next: 'fa fa-arrow-right',
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down"
            }
        });

        $('.second_driver-select2').select2({
            'placeholder': ' Select Second Driver',
            allowClear: true
        }).on('select2:unselect', function (e) {
            createPrepareDeliver.data.second_driver = null;
        });

        $('.truck-select2').select2({
            'placeholder': ' Select Truck',
            allowClear: true
        }).on('select2:unselect', function (e) {
            createPrepareDeliver.data.vehicle_id = null;
        });

        $('.direction-select2').select2({
            'placeholder': ' Select Direction',
            allowClear: true
        }).on('select2:unselect', function (e) {
            createPrepareDeliver.data.direction_id = null;
        });
    </script>
@endsection
