@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .custom .nav-link.active {
            background-color:#3CB371 !important;
            color: inherit;
        }
    </style>
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("/prepare_delivery")}}">Prepare Delivery</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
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
                                        <td>{{ $vehicle->compartments->sum('amount') }}</td>
                                        @foreach($vehicles_availability->first()->compartments as $index => $compartment)
                                            <th>
                                                @if(isset($vehicle->compartments[$index]))
                                                    @if($vehicle->compartments[$index]->is_booked)
                                                        <i class="fa fa-times" style="color: red"></i>
                                                    @endif
                                                    {{$vehicle->compartments[$index]->amount}}
                                                @endif
                                            </th>
                                        @endforeach
                                        <th>
                                            @if($vehicle->compartments->where('is_booked', 1)->count() && $vehicle->compartments->count() === $vehicle->compartments->where('is_booked', 1)->count())
                                                <i class="fa fa-lg fa-times" style="color: red"></i>
                                            @else
                                                <i class="fa fa-lg fa-check" style="color: green"></i>
                                            @endif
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

    <div id="EditPrepareDelivery" v-cloak>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">
                            Edit Prepare Delivery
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

                        <div class="nav-tabs-custom">
                            <ul class="nav nav-pills custom">
                                <li class="nav-item"><a class="nav-link active" href="#info-tab"
                                                        data-toggle="tab"> @lang('fleet.general_info') <i
                                                class="fa"></i></a></li>
                                <li class="nav-item"><a class="nav-link" href="#tracking-tab"
                                                        data-toggle="tab"> Tracking <i
                                                class="fa"></i></a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#issue-tab"
                                                        data-toggle="tab"> <span class="badge badge-danger">{{ $data->issues->count() }}</span>  Issues <i
                                                class="fa"></i></a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#feedback-tab"
                                                        data-toggle="tab"> <span class="badge badge-danger">{{ $data->feedbacks->count() }}</span>  Feedback <i
                                                class="fa"></i></a>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content">
                            <div class="tab-pane active" id="info-tab">
                                <p>The<b style="color:red;">*</b> field are required</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Direction</label><b style="color: red">*</b>
                                            <select v-model="data.direction_id" v-select2
                                                    class="form-control direction-select2" required>
                                                @foreach($directions as $direction)
                                                    <option value="{{ $direction['id'] }}">{{ $direction['name'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Truck</label><b style="color: red">*</b>
                                            <select v-model="data.vehicle_id" v-select2
                                                    class="form-control truck-select2" required
                                                    :readonly="selected_booking_compartments.length">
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
                                            {!! Form::label('deliveryDate',__('Delivery Date & Time'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                            <div class='input-group mb-3 date'>
                                                <div class="input-group-prepend">
                                                        <span class="input-group-text"> <span
                                                                    class="fa fa-calendar"></span></span>
                                                </div>
                                                {!! Form::text('deliveryDate', $data->delivery_date,['class'=>'form-control','required', $data->status == 'preparation' ? '' : 'disabled']) !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            {!! Form::label('expectedDate',__('Expected Return Date & Time'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                            <div class='input-group mb-3 date'>
                                                <div class="input-group-prepend">
                                                        <span class="input-group-text"> <span
                                                                    class="fa fa-calendar"></span></span>
                                                </div>
                                                {!! Form::text('expectedDate', $data->expected_date,['class'=>'form-control','required', $data->status == 'preparation' ? '' : 'disabled']) !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if($data->status == 'preparation')
                                    <div class="row">
                                    <h3> Add Compartments to Truck</h3>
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
                                            <tr v-for="(booking_compartment, index) in filtered_booking_compartments">
                                                <td>@{{ index + 1 }}</td>
                                                <td>@{{ booking_compartment.booking_id }}</td>
                                                <td>@{{ booking_compartment.direction }}</td>
                                                <td>@{{ booking_compartment.product_name }}</td>
                                                <td>@{{ booking_compartment.compartment_name + ' - ' +
                                                    booking_compartment.compartment_amount }}
                                                </td>
                                                <td>@{{ booking_compartment.customer_name }}</td>
                                                <td>@{{ booking_compartment.booking_date }}</td>
                                                <td>@{{ booking_compartment.booking_expected_at }}</td>
                                                <td style="text-transform: capitalize">@{{ _.replace(booking_compartment.status, '_', ' ') }}</td>
                                                <td>
                                                    <button class="btn btn-success" type="button"
                                                            @click="selectCompartment(index)"
                                                            v-if="data.vehicle_id || vehicles.find(vehicle => vehicle.id == booking_compartment.vehicle_id)">
                                                        Select
                                                    </button>
                                                </td>
                                            </tr>

                                            <tr v-show="!filtered_booking_compartments.length">
                                                <td colspan="9999" class="text-center">No record</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @endif

                                <div class="row" v-if="data.vehicle_id">
                                    <h3> Compartments - @{{ selected_track_info.license_plate }}</h3>
                                    <div class="col-md-12 table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="table-success">
                                            <tr>
                                                <th>No</th>
                                                <th>Compartment</th>
                                                <th>Amount</th>
                                                {{--                                        <th>Selected</th>--}}
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="(compartment, index) in selected_track_info.compartments">
                                                <td>@{{ index + 1 }}</td>
                                                <td>@{{ compartment.name }}</td>
                                                <td>@{{ compartment.amount }}</td>
                                                {{--                                        <td>@{{ compartment.is_selected ? 'Selected' : 'Not yet select' }}</td>--}}
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row" v-if="selected_booking_compartments.length">
                                    <h3> Selected Orders</h3>
                                    <div class="col-md-12 table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="table-success">
                                            <tr>
                                                @if($data->status != 'preparation')
                                                    <th>#</th>
                                                @endif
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
                                                <template v-for="(booking_compartment, index) in selected_booking_compartments">
                                                    <tr class="breakrow">
                                                        @if($data->status != 'preparation')
                                                            <td class="btn_detail">
                                                                <button class='btn btn-sm btn-info'><i class='fa fa-plus'></i></button>
                                                            </td>
                                                        @endif
                                                        <td>@{{ index + 1 }}</td>
                                                        <td>@{{ booking_compartment.booking_id }}</td>
                                                        <td>@{{ booking_compartment.direction }}</td>
                                                        <td>@{{ booking_compartment.product_name }}</td>
                                                        <td>@{{ booking_compartment.compartment_name + ' - ' +
                                                            booking_compartment.compartment_amount }}
                                                        </td>
                                                        <td>@{{ booking_compartment.customer_name }}</td>
                                                        <td>@{{ booking_compartment.booking_date }}</td>
                                                        <td>@{{ booking_compartment.booking_expected_at }}</td>
                                                        <td :style="{'text-transform': 'capitalize', 'color': getSaleOrderColor(booking_compartment.status)}">@{{ _.replace(booking_compartment.status, '_', ' ') }}</td>
                                                        <td>
                                                            @if($data->status == 'preparation')
                                                                <button class="btn btn-danger"
                                                                        @click="removeSelectCompartment(index)">Remove
                                                                </button>
                                                            @else
                                                                <div class="btn-group" v-if="booking_compartment.status == 'arrived' || booking_compartment.status == 'in_progress' || booking_compartment.status == 'approaching'  || booking_compartment.status == 'discharged'">
                                                                    <button type="button" class="btn btn-info dropdown-toggle"
                                                                            data-toggle="dropdown">
                                                                        <span class="fa fa-gear"></span>
                                                                        <span class="sr-only">Toggle Dropdown</span>
                                                                    </button>
                                                                    <div class="dropdown-menu custom" role="menu">
                                                                        <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#approaching-modal-' + booking_compartment.id" v-if="booking_compartment.status == 'in_progress'">
                                                                            <span class="fa fa-crosshairs" style="color: #269abc"></span>
                                                                            Approaching
                                                                        </a>
                                                                        <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#arrive-modal-' + booking_compartment.id" v-if="booking_compartment.status == 'in_progress' || booking_compartment.status == 'approaching'">
                                                                            <span class="fa fa-flag-checkered" style="color: #269abc"></span>
                                                                            Arrive
                                                                        </a>
                                                                        <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#discharge-modal-' + booking_compartment.id" v-if="booking_compartment.status == 'arrived'">
                                                                            <span class="fa fa-share" style="color: #00ad4e"></span>
                                                                            Discharge
                                                                        </a>
                                                                        <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#complete-modal-' + booking_compartment.id" v-if="booking_compartment.status == 'discharged'">
                                                                            <span class="fa fa-check" style="color: #00ad4e"></span>
                                                                            Complete
                                                                        </a>
                                                                    </div>
                                                                </div>

                                                                <div :id="'approaching-modal-' + booking_compartment.id" class="modal fade" role="dialog">
                                                                    <div class="modal-dialog modal-lg">
                                                                        <!-- Modal content-->
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Sale Order Approaching customer's location</h4>
                                                                                <button type="button" class="close" data-dismiss="modal">&times;
                                                                                </button>
                                                                            </div>
                                                                            <form :action="'{{ url('/sale_orders') }}/' + booking_compartment.id + '/approaching'" method="POST">
                                                                                <div class="modal-body">
                                                                                    <p>Are sure sale order Approaching(30min/30km) customer's location?</p>
                                                                                    <div class="form-group">
                                                                                        <div class="row">
                                                                                            <label class="col-md-2" for="">Note</label>
                                                                                            <textarea class="form-control col-md-10" name="note" row="3" style="resize: vertical;" placeholder="Note"></textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    @csrf
                                                                                    <button class="btn btn-primary" type="submit">@lang('fleet.confirm')
                                                                                    </button>
                                                                                    <button type="button" class="btn btn-default"
                                                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div :id="'arrive-modal-' + booking_compartment.id" class="modal fade" role="dialog">
                                                                    <div class="modal-dialog">
                                                                        <!-- Modal content-->
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Sale Order Arrive</h4>
                                                                                <button type="button" class="close" data-dismiss="modal">&times;
                                                                                </button>
                                                                            </div>
                                                                            <form :action="'{{ url('/sale_orders') }}/' + booking_compartment.id + '/arrive'" method="POST">
                                                                                <div class="modal-body">
                                                                                    <p>Are sure sale order arrived at customer location?</p>
                                                                                    <div class="form-group">
                                                                                        <div class="row">
                                                                                            <label class="col-md-2" for="">Note</label>
                                                                                            <textarea class="form-control col-md-10" name="note" row="3" style="resize: vertical;" placeholder="Note"></textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    @csrf
                                                                                    <button class="btn btn-primary" type="submit">@lang('fleet.confirm')
                                                                                    </button>
                                                                                    <button type="button" class="btn btn-default"
                                                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div :id="'discharge-modal-' + booking_compartment.id" class="modal fade" role="dialog">
                                                                    <div class="modal-dialog">
                                                                        <!-- Modal content-->
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Vehicle Discharge</h4>
                                                                                <button type="button" class="close" data-dismiss="modal">&times;
                                                                                </button>
                                                                            </div>
                                                                            <form :action="'{{ url('/sale_orders') }}/' + booking_compartment.id + '/discharge'" method="POST">
                                                                                <div class="modal-body">
                                                                                    <p>Are sure vehicle discharge from customer location?</p>
                                                                                    <div class="form-group">
                                                                                        <div class="row">
                                                                                            <label class="col-md-2" for="">Note</label>
                                                                                            <textarea class="form-control col-md-10" name="note" row="3" style="resize: vertical;" placeholder="Note"></textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    @csrf
                                                                                    <button class="btn btn-primary" type="submit">@lang('fleet.confirm')
                                                                                    </button>
                                                                                    <button type="button" class="btn btn-default"
                                                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div :id="'complete-modal-' + booking_compartment.id" class="modal fade" role="dialog">
                                                                    <div class="modal-dialog">
                                                                        <!-- Modal content-->
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Complete</h4>
                                                                                <button type="button" class="close" data-dismiss="modal">&times;
                                                                                </button>
                                                                            </div>
                                                                            <form :action="'{{ url('/sale_orders') }}/' + booking_compartment.id + '/complete'" method="POST">
                                                                                <div class="modal-body">
                                                                                    <p>Are sure sale order is completed?</p>
                                                                                    <div class="form-group">
                                                                                        <div class="row">
                                                                                            <label class="col-md-2" for="">Note</label>
                                                                                            <textarea class="form-control col-md-10" name="note" row="3" style="resize: vertical;" placeholder="Note"></textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    @csrf
                                                                                    <button class="btn btn-primary" type="submit">@lang('fleet.confirm')
                                                                                    </button>
                                                                                    <button type="button" class="btn btn-default"
                                                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @if($data->status != 'preparation')
                                                        <tr class="datarow" style="display: none;">
                                                            <td colspan="20">
                                                                <h4>Sale Order Tracking</h4>
                                                                <hr>
                                                                <div class="table-responsive">
                                                                    <table class="table table-borderless">
                                                                        <tbody>
                                                                            <tr v-for="tracking in booking_compartment.trackings">
                                                                                <th width="300px">@{{ tracking.created_at }}</th>
                                                                                <td width="400px">
                                                                                    <b>
                                                                                        @{{  tracking.user ? tracking.user : 'System'}}
                                                                                    </b>
                                                                                    <span v-html="tracking.message"></span>
                                                                                </td>
                                                                                <td>
                                                                                    <div class="row">
                                                                                        <div style="width: 40px">
                                                                                            <b v-if="tracking.note">Note:</b>
                                                                                        </div>
                                                                                        <span style="white-space: pre-line;" v-if="tracking.note">@{{ tracking.note }}</span>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            {!! Form::label('note', __('fleet.description'), ['class' => 'form-label']) !!}
                                            <textarea class="form-control" name="description"
                                                      v-model="data.description" rows="5"
                                                      style="resize: vertical" {{$data->status == 'preparation' ? '' : 'disabled'}}></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="blank"></div>
                                <div class="col-md-12">
                                    @if($data->status == 'preparation')
                                        <button type="button" @click="submit()" class="btn btn-success">Submit</button>
                                    @endif

                                    <a href="{{ url('prepare_delivery')}}">
                                        <button type="button" class="btn btn-secondary">Back</button>
                                    </a>
                                </div>
                            </div>

                            <div class="tab-pane" id="tracking-tab">
                                <div class="row card-body">
                                    <div class="col-md-12">
                                        <h4>Delivery Tracking</h4>
                                        <div class="table-responsive">
                                            <table class="table">
                                                <tbody>
                                                @foreach($trackings as $tracking)
                                                    <tr>
                                                        <th width="300px">{{ $tracking->created_at }}</th>
                                                        <td>
                                                            <b>
                                                                {{$tracking->user->name ?? 'System'}}
                                                            </b>
                                                            {!!   $tracking->message !!}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane" id="issue-tab">
                                <div class="row card-body">
                                    <div class="col-md-12">
                                        <div class="pb-4">
                                            <h4>Issues
                                                <a href="#" data-target="#addIssueModal" data-toggle="modal" class="btn btn-primary">New Issue</a>
                                                <div id="addIssueModal" class="modal fade" role="dialog">
                                                    <div class="modal-dialog">
                                                        <!-- Modal content-->
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">New Issues</h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;
                                                                </button>
                                                            </div>
                                                            <form action="{{ url('issue/prepare_delivery/' . $data->id) }}" method="POST">
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <label class="col-md-12" for="">Select One Trip Issue</label>
                                                                        @foreach($trip_issues as $trip_issue)
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <input type="radio" name="trip_issue_id" class="flat-red" value="{{$trip_issue->id}}" @if($loop->index == 0) required @endif> <img src="{{ url('uploads/' . $trip_issue->icon) }}" style="width: 32px; height: 32px;"> {{ $trip_issue->name }} &nbsp; &nbsp; &nbsp;
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>

                                                                    <div class="form-group mt-2">
                                                                        <div class="row">
                                                                            <label class="col-md-12" for="">Note</label>
                                                                            <textarea class="form-control col-md-12" name="note" row="5" style="resize: vertical;" placeholder="Note"></textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    @csrf
                                                                    <button class="btn btn-success" type="submit">@lang('fleet.save')
                                                                    </button>
                                                                    <button type="button" class="btn btn-default"
                                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </h4>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table" id="data_table">
                                                <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Issue</th>
                                                    <th>Note</th>
                                                    <th>Created By</th>
                                                    <th>Date</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($data->issues as $index => $issue)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            @if($issue->trip_issue)
                                                                <img src="{{ url('uploads/' . $issue->trip_issue->icon) }}" style="width: 32px; height: 32px;"> {{ $issue->trip_issue->name }}
                                                            @endif
                                                        </td>
                                                        <td>{{ $issue->note }}</td>
                                                        <td>{{ $issue->user->name ?? null }}</td>
                                                        <td>{{ $issue->created_at }}</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane" id="feedback-tab">
                                <div class="row card-body">
                                    <div class="col-md-12">
                                        <h4>Feedback
                                            <a href="#" data-target="#addFeedbackModal" data-toggle="modal" class="btn btn-primary">New Feedback</a>
                                            <div id="addFeedbackModal" class="modal fade" role="dialog">
                                                <div class="modal-dialog">
                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">New Feedback</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;
                                                            </button>
                                                        </div>
                                                        <form action="{{ url('feedback/prepare_delivery/' . $data->id) }}" method="POST">
                                                            <div class="modal-body">
                                                                <div class="form-group mt-2">
                                                                    <div class="row">
                                                                        <textarea class="form-control col-md-12" name="feedback" row="3" style="resize: vertical;" placeholder="Feedback"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                @csrf
                                                                <button class="btn btn-success" type="submit">@lang('fleet.save')
                                                                </button>
                                                                <button type="button" class="btn btn-default"
                                                                        data-dismiss="modal">@lang('fleet.close')</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </h4>
                                        <div class="table-responsive">
                                            <table class="table" id="data_table">
                                                <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Feeback</th>
                                                    <th>Created By</th>
                                                    <th>Date</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($data->feedbacks as $index => $feedback)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $feedback->feedback }}</td>
                                                        <td>{{ $feedback->user->name ?? null }}</td>
                                                        <td>{{ $feedback->created_at }}</td>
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
        const booking_compartments = <?php echo json_encode($booking_compartments) ?>;
        const selected_booking_compartments = <?php echo json_encode($selected_booking_compartments) ?>;
        const vehicles = <?php echo json_encode($vehicles) ?>;
        const data = <?php echo json_encode($data) ?>;
        let editPrepareDeliver;
    </script>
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

        $('.truck-select2').select2({
            'placeholder': ' Select Truck',
            allowClear: true
        }).on('select2:unselect', function (e) {
            editPrepareDeliver.data.vehicle_id = null;
        });

        $('.direction-select2').select2({
            'placeholder': ' Select Direction',
            allowClear: true
        }).on('select2:unselect', function (e) {
            editPrepareDeliver.data.direction_id = null;
        });

        $(document).ready(function () {
            $(".btn_detail button").click(async function () {
                await $(this).parent('.btn_detail').parent('.breakrow').nextUntil('.breakrow').slideToggle(200);
                if ($(this).parent('.btn_detail').hasClass('active')) {
                    $(this).html(`<i class='fa fa-plus'></i>`);
                } else {
                    $(this).html(`<i class='fa fa-minus'></i>`);
                }
                $(this).parent('.btn_detail').toggleClass('active');
            });

            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });
        });
    </script>
@endsection
