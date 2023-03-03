@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fas fa-truck float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.delivery')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("/delivery")}}">@lang('fleet.delivery')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.edit') @lang('fleet.delivery')</li>
@endsection
@section('content')
    @if(checkUserPermission($user_per, 'vehicles-compartments-availability-status-read'))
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
                                            <td>{{ $vehicle->plate_number }}</td>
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

    <div id="editDelivery" v-cloak>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">
                            @lang('fleet.edit') @lang('fleet.delivery')
                        </h3>
                    </div>

                    <div class="card-body">
                        <p>The<b style="color:red;">*</b> field are required</p>
                        <form action="#" method="post" @submit.prevent="submit">
                            @csrf
                            
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <a class="nav-link nav-text active" id="nav-info-tab" data-toggle="tab" href="#nav-info" role="tab" aria-controls="nav-info" aria-selected="false">@lang('fleet.general_info')</a>
                                    <a class="nav-link nav-text" id="nav-trip-issue-tab" data-toggle="tab" href="#nav-trip-issue" role="tab" aria-controls="nav-trip-issue" aria-selected="false">@lang('fleet.trip_issue') (<span class="text-danger">{{ count($data->issues) }}</span>)</a>
                                </div>
                            </nav>

                            <div class="tab-content" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-info" role="tabpanel" aria-labelledby="nav-truck-opt-tab">
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            @include('delivery.form')
                                        </div>
                                    </div>

                                    <div class="row" v-if="data.vehicle_id">
                                        <h3> Compartments</h3>
                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bordered">
                                                <thead class="table-success">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Compartment</th>
                                                    <th>Amount</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="(compartment, index) in selected_track_info.compartments">
                                                    <td>@{{ index + 1 }}</td>
                                                    <td>@{{ compartment.name }}</td>
                                                    <td>@{{ Number(compartment.amount).toLocaleString() }}.00</td>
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
                                                    <th>Customer-Station</th>
                                                    <th>Booking Date</th>
                                                    <th>Expected Delivery Date</th>
                                                    <th>Status</th>
                                                    <th v-if="data.status == 'preparation' || data.status == 'approved'">Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="(order, index) in selected_orders">
                                                    <td>@{{ index + 1 }}</td>
                                                    <td>@{{ order.booking_id }}</td>
                                                    <td>@{{ order.direction }}</td>
                                                    <td>@{{ order.product_name }}</td>
                                                    <td>@{{ order.compartment_name + ' - ' +
                                                        Number(order.compartment_amount).toLocaleString() }}.00
                                                    </td>
                                                    <td>@{{ order.customer_name }}-@{{ order.station_name }}</td>
                                                    <td>@{{ order.booking_date }}</td>
                                                    <td>@{{ order.expect_delivery_date }}</td>
                                                    <td style="text-transform: capitalize">@{{ _.replace(order.status, '_', ' ') }}</td>
                                                    <td v-if="data.status == 'preparation' || data.status == 'approved'">
                                                        <button class="btn btn-danger" @click="removeSelectCompartment(index)">
                                                            Remove
                                                        </button>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="nav-trip-issue" role="tabpanel" aria-labelledby="nav-trip-issue-tab">
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Issue Name</th>
                                                            <th>Note</th>
                                                            <th>Created Date</th>
                                                            <th>Driver</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($data->issues as $issue)
                                                        <tr>
                                                            <td>{{ $issue->trip_issue->name ?? '' }}</td>
                                                            <td>{{ $issue->note ?? '' }}</td>
                                                            <td>{{ formatDateTime($issue->created_at) ?? '' }}</td>
                                                            <td>{{ $issue->user->name ?? '' }}</td>
                                                        </tr>
                                                        @empty
                                                        <tr>
                                                            <td colspan="99" class="text-center">No record</td>
                                                        </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="blank"></div>
                            <div class="row">
                                <div class="col-md-12 mt-3 mb-3">
                                    <button type="submit"
                                    v-if="data.status == 'preparation' || data.status == 'approved'"
                                    class="btn btn-success">Save</button>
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
    <script>
        const orders = <?php echo json_encode($orders) ?>;
        const selected_orders = <?php echo json_encode($selected_orders) ?>;
        const vehicles = <?php echo json_encode($vehicles) ?>;
        const data = <?php echo json_encode($data) ?>;
        const drivers = <?php echo json_encode($drivers) ?>;
        const directions = <?php echo json_encode($directions) ?>;
        const products = <?php echo json_encode($products) ?>;
        const bookings = <?php echo json_encode($bookings) ?>;
        let editDelivery;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/delivery/edit.js')) }}"></script>
@endsection
