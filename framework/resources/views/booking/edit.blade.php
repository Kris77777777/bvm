@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .custom .nav-link.active {
            background-color: #3CB371 !important;
            color: inherit;
        }
    </style>
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("/booking")}}">@lang('menu.bookings')</a></li>
    <li class="breadcrumb-item active">Edit Booking</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success collapsed-card">
                <div class="card-header">
                    <h3 class="card-title">
                        Products Stock Qty Status
                        <span class="pull-right" style="cursor: pointer;" data-widget="collapse" data-toggle="tooltip" title="" data-original-title="Collapse">
                            <i class="fa fa-chevron-down"></i></span>
                    </h3>
                </div>
                <div class="card-body table-responsive" style="display: none;">
                    <div class="row">
                        @foreach($products as $product)
                            <div class="col-lg-4 col-xs-6">
                                <a href="{{ url('product/'. $product->id . '/edit') }}" style="color:black">
                                    <div class="info-box" style="background: #ebecec">
                                        <img src="{{ $product->image ? url('./uploads') . '/' .$product->image : asset("img/no-user.jpg")}}" alt="" style="width: 134px; height: 130px">
                                        <div class="info-box-content">
                                            <span class="info-box-text"><b>{{ $product->name }}</b></span>
                                            <span class="info-box-text">Physical stock: <b>{{ $product->qty }}</b><br>Actual stock: <b>{{ $product->qty + $product->inventory_trackings->sum('qty') }}</b><br>Reserve stock: <b>{{ $product->reserve_qty }}</b><br>Unassigned Stock For Delivery: <b>{{$product->qty + $product->inventory_trackings->sum('qty') - $product->reserve_qty}}</b></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                                    @foreach($vehicles->first()->compartments ?? [] as $compartment)
                                        <th>Compartment {{ $loop->iteration }}</th>
                                    @endforeach
                                    <th>Availability</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($vehicles as $vehicle)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $vehicle->license_plate }}</td>
                                        <td>{{ $vehicle->driver->driver->name ?? null }}</td>
                                        <td>{{ $vehicle->compartments->sum('amount') }}</td>
                                        @foreach($vehicles->first()->compartments as $index => $compartment)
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

    <div id="editBooking" v-cloak>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Edit Booking</h3>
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
                            <p>The<b style="color:red;">*</b> field are required</p>
                        <div class="nav-tabs-custom">
                            <ul class="nav nav-pills custom">
                                <li class="nav-item"><a class="nav-link active" href="#edit"
                                                        data-toggle="tab"> @lang('fleet.general_info') <i
                                                class="fa"></i></a></li>
                                <li class="nav-item"><a class="nav-link" href="#tracking-tab"
                                                        data-toggle="tab"> Tracking <i
                                                class="fa"></i></a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#issue-tab"
                                                        data-toggle="tab"> Issues <i
                                                class="fa"></i></a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="#feedback-tab"
                                                        data-toggle="tab"> Feedback <i
                                                class="fa"></i></a>
                                </li>
                            </ul>
                            <br>
                            <div class="tab-content">
                                <div class="tab-pane active" id="edit">
                                    <form action="#" method="post" @submit.prevent="submit">
                                        @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
{{--                                                {!! Form::label('customer',__('fleet.selectCustomer'), ['class' => 'form-label']) !!}--}}
                                              <label>Select Customer<span style="color: red">*</span></label>
                                                <input type="text" class="form-control"
                                                       value='{{$booking->customer->name ?? null}}'
                                                       readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Tel<span style="color: red">*</span></label>
                                                {!! Form::text('customer_tel', $booking->customer->mobno ?? null, ['class'=>'form-control', 'readonly', 'required']) !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                {!! Form::label('expected_at',__('Expected Delivery'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                                <div class='input-group mb-3 date'>
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"> <span
                                                                    class="fa fa-calendar"></span></span>
                                                    </div>
                                                    <input type="text" id="expected_at" name="expected_at"
                                                           value="{{$booking->expected_at}}"
                                                           class="form-control" {{ $booking->status != 'pending' ? 'readonly' : '' }}>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
{{--                                                {!! Form::label('status', 'Status', ['class' => 'form-label']) !!}--}}
                                                <label>Status<span style="color: red">*</span></label>
                                                <input type="text" id="status" name="status"
                                                       value="{{ ucwords($booking->status) }}" class="form-control"
                                                       readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <h3> Sale Orders</h3>
                                    <div class="row">
                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bordered">
                                                <thead class="table-success">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Customer Location - Direction<span style="color: red">*</span></th>
                                                    <th>Product<span style="color: red">*</span></th>
                                                    <th>Truck - Compartment - Amount<span style="color: red">*</span></th>
                                                    <th>Delivery Status</th>
                                                    @if($booking->status == 'pending')
                                                        <th width="125px">Action</th>
                                                    @endif
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="(product_compartment, index) in product_compartments">
                                                    <th>@{{ index + 1 }}</th>
                                                    <th>@{{ showDirectionLocation(product_compartment.location_id) }}</th>
                                                    <th>@{{ products.find(product => product.id ==
                                                        product_compartment.product_id).name }}
                                                    </th>
                                                    <th>@{{ getCompartmentLabel(product_compartment.compartment_id) }}</th>
                                                    <th style="text-transform: capitalize;">@{{ _.replace(product_compartment.status, '_', ' ') || 'Pending' }}</th>
                                                    @if($booking->status == 'pending')
                                                        <th><input type="button" class="btn btn-danger" value="Remove"
                                                                   style="width: 85px"
                                                                   @click="removeCompartment(index)"></th>
                                                    @endif
                                                </tr>
                                                @if($booking->status == 'pending')
                                                    <tr v-show="product_compartments.length !== compartments.length">
                                                        <td>
                                                            @{{ product_compartments.length + 1 }}
                                                        </td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                                                                <select class="form-control location-select2"
                                                                        style="width: 100%;"
                                                                        v-select2
                                                                        v-model="temp_product_compartment.location_id">
                                                                    <option v-for="location in locations"
                                                                            :value="location.id">@{{ location.location_code + ' - ' + location.direction_name }}
                                                                    </option>
                                                                </select>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                                                                <select class="form-control product-select2"
                                                                        style="width: 100%;"
                                                                        v-select2
                                                                        v-model="temp_product_compartment.product_id">
                                                                    <option v-for="product in products"
                                                                            :value="product.id">@{{
                                                                        product.name }}
                                                                    </option>
                                                                </select>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                                                                <select class="form-control compartment-select2"
                                                                        style="width: 100%;"
                                                                        v-select2
                                                                        v-model="temp_product_compartment.compartment_id">
                                                                    <option v-for="compartment in filtered_compartments"
                                                                            :value="compartment.id">@{{
                                                                        compartment.license_plate + ' - ' +
                                                                        compartment.name + ' - ' + compartment.amount }}
                                                                    </option>
                                                                </select>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>Pending</td>
                                                        <td>
                                                            <input type="button" @click="addProductCompartment"
                                                                   form="add-product-compartment" style="width: 85px"
                                                                   class="btn btn-info" value="Add New">
                                                        </td>
                                                    </tr>
                                                @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    @if($booking->status == 'pending')
                                        <br>
                                        <div class="blank"></div>
                                        <div class="col-md-12">
                                            <button type="submit" @click="is_confirm = false;"
                                                    class="btn btn-info">Save
                                            </button>
                                            <button type="submit" @click="is_confirm = true;"
                                                    class="btn btn-success">Confirm
                                            </button>
                                            <a href="{{ url('booking') }}" type="button" class="btn btn-secondary">Back</a>
                                        </div>
                                    @endif
                                    </form>
                                </div>

                                <div class="tab-pane" id="tracking-tab">
                                    <div class="row card-body">
                                        <div class="col-md-12">
                                            <h4>Booking Tracking</h4>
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
                                            <h4>Issues</h4>
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <tbody>
                                                    <tr>
                                                        <th width="300px">2020-03-19 14:44:33</th>
                                                        <td>
                                                            <b>
                                                                Admin
                                                            </b>
                                                            update status
                                                            to <b style="text-transform: capitalize">confirm order</b>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane" id="feedback-tab">
                                    <div class="row card-body">
                                        <div class="col-md-12">
                                            <h4>Feedback</h4>
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <tbody>
                                                    <tr>
                                                        <th width="300px">2020-03-19 14:44:33</th>
                                                        <td>
                                                            <b>
                                                                Admin
                                                            </b>
                                                            update status
                                                            to <b style="text-transform: capitalize">confirm order</b>
                                                        </td>
                                                    </tr>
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
    </div>

        @endsection

        @section("script")
            <script>
                const url = '{{url('')}}';
                const booking = <?php echo json_encode($booking->only('id', 'exected_at', 'is_quick_booking', 'description', 'customer_location_id')) ?>;
                const products = <?php echo json_encode($products) ?>;
                const locations = <?php echo json_encode($locations) ?>;
                const compartments = <?php echo json_encode($compartments) ?>;
                const product_compartments = <?php echo json_encode($product_compartments) ?>;
            </script>
            <script src="{{ asset('assets/js/moment.js') }}"></script>
            <script src="{{ asset('assets/js/datetimepicker.js') }}"></script>
            <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
            <script src="{{ url('framework/public'. mix('dist/js/booking/edit.js')) }}"></script>
            <script type="text/javascript">
                $('#expected_at').datetimepicker({
                    format: 'YYYY-MM-DD HH:mm:ss', sideBySide: true, icons: {
                        previous: 'fa fa-arrow-left',
                        next: 'fa fa-arrow-right',
                        up: "fa fa-arrow-up",
                        down: "fa fa-arrow-down"
                    }
                });

                $(".customer-select2").select2({
                    placeholder: " Select Customer"
                });

                $(".product-select2").select2({
                    placeholder: " Select Product",
                });

                $(".compartment-select2").select2({
                    placeholder: " Select Compartment",
                });

                $(".location-select2").select2({
                    placeholder: " Select Location",
                });

                $(document).on('focus', '.select2.select2-container', function (e) {
                    // only open on original attempt - close focus event should not fire open
                    if (e.originalEvent && $(this).find(".select2-selection--single").length > 0) {
                        $(this).siblings('select').select2('open');
                    }
                });
            </script>
@endsection
