@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-book float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.bookings')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("/booking")}}">@lang('menu.bookings')</a></li>
    <li class="breadcrumb-item active">Add Booking</li>
@endsection
@section('content')
    @if(checkUserPermission($user_per, 'product-stock-qty-status-read'))
        <div class="row" id="createBooking" v-cloak>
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
                                                <span class="info-box-text" style="white-space: pre-line;"><b>{{ $product->name }}</b></span>
                                                <span class="info-box-text" style="white-space: pre-line;">Physical stock: <b>{{ number_format($product->qty,'2','.',',') }}</b><br>Actual stock: <b>{{ number_format($product->qty + $product->inventory_trackings->sum('qty'),'2','.',',') }}</b><br>Reserve stock: <b>{{ number_format($product->reserve_qty,'2','.',',') }}</b><br>Unassigned Stock For Delivery: <b>{{number_format($product->qty + $product->inventory_trackings->sum('qty') - $product->reserve_qty,'2','.',',')}}</b></span>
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
    @endif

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
                                            <td>{{ number_format($vehicle->compartments->sum('amount'),'2','.',',') }}</td>
                                            @foreach($vehicles->first()->compartments as $index => $compartment)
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

    <div>
        <form action="#" method="post" @submit.prevent="submit">
            @csrf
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
                            <p>The<b style="color:red;">*</b> field are required</p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('booking_date',__('Booking Date'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                    <div class='input-group mb-3 date'>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                        </div>
                                        {!! Form::text('booking_date',null,['class'=>'form-control','required']) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Truck License Plate Number<span style="color: red">*</span></label>
                                    <input type="text" id="truck_license_num" name="truck_license_num" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Location Code<span style="color: red">*</span></label>
                                    <select name="location_code" id="location_code" required class="form-control" style="width: 100%">
                                        <option value="">-- Please Select --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
{{--                                    {!! Form::label('customer_id',__('fleet.selectCustomer'), ['class' => 'form-label']) !!}--}}
                                    <label>Select Customer<span style="color: red">*</span></label>
                                    <div class="col-xs-6">
                                    <select id="customer_id" name="customer_id" required class="form-control customer-select2" v-select2 v-model="customer_id" style="width: 100%" @change='getLocation()'>
                                        @foreach($customers as $customer)
                                            <option value='{{$customer->id}}'>{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Station Name</label>
                                    <input type="text" id="station_name" name="station_name" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Driver Name</label>
                                    <select name="driver_name" id="driver_name" class="form-control">
                                        <option>-- Please Select --</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Distance</label>
                                    <input type="number" id="distance" name="distance" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Fuel for Mission<span style="color: red">*</span></label>
                                    <input type="text" id="fuel_miss" name="fuel_miss" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Mission Allowance<span style="color: red">*</span></label>
                                    <input type="number" id="miss_allow" name="miss_allow" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Allowance Type for Pump<span style="color: red">*</span></label>
                                    <select name="allow_type_pump" id="allow_type_pump" required class="form-control" style="width: 100%">
                                        <option value="">-- Please Select --</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Allowance for Pump<span style="color: red">*</span></label>
                                    <input type="number" name="allow_pump" id="allow_pump" required class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Allowance for City Detour</label>
                                    <input type="number" name="allow_city" id="allow_city" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Secondary Driver Name</label>
                                    <select name="second_driver_name" id="second_driver_name" class="form-control">
                                        <option>Mengly</option>
                                        <option>Saorin</option>
                                        <option>Lyly</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Extra mission allowance for Secondary Driver</label>
                                    <input type="number" name="extra_second_driver" id="extra_second_driver" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Specific Offloading Time</label>
                                    <select name="specific_time" id="specific_time" class="form-control" style="width: 100%">
                                        <option value="">Day Time Offloading</option>
                                        <option value="">Night Time Offloading</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Specific Contact Number</label>
                                    <input type="number" name="specific_num" id="specific_num" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('expected_at',__('Expected Delivery Date'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                    <div class='input-group mb-3 date'>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                        </div>
                                        {!! Form::text('expected_at',null,['class'=>'form-control','required']) !!}
                                    </div>
                                </div>
                            </div> --}}

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status<span style="color: red">*</span></label>
                                    <input type="text" id="status" name="status" value="Pending" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                        
                        {{-- <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tel<span style="color: red">*</span></label>
                                    {!! Form::text('customer_tel', '', ['class'=>'form-control', 'readonly', 'required', 'v-if' => '!customer_id']) !!}
                                    @foreach($customers as $customer)
                                        {!! Form::text('customer_tel', $customer->mobno, ['class'=>'form-control', 'readonly', 'required', 'v-else-if' => 'customer_id == ' . $customer->id]) !!}
                                    @endforeach
                                    {!! Form::text('customer_tel', '', ['class'=>'form-control', 'readonly', 'required', 'v-else']) !!}
                                </div>
                            </div>
                        </div> --}}

                        <h3> Orders</h3>
                            <div class="row">
                            <div class=" col-md-12 table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-success">
                                        <tr>
                                            <th>No</th>
                                            <th>Customer Location - Direction<span style="color: red">*</span></th>
                                            <th>Product<span style="color: red">*</span></th>
                                            <th>Truck - Compartment - Amount<span style="color: red">*</span></th>
                                            <th width="125px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(product_compartment, index) in product_compartments">
                                            <th>@{{ index + 1 }}</th>
                                            <th>@{{ showDirectionLocation(product_compartment.location_id) }}</th>
                                            <th>@{{ products.find(product => product.id == product_compartment.product_id).name }}</th>
                                            <th>@{{ getCompartmentLabel(product_compartment.compartment_id) }}</th>
                                            <th><input type="button" class="btn btn-danger" value="Remove"  style="width: 85px" @click="removeCompartment(index)"></th>
                                        </tr>
                                        <tr v-show="product_compartments.length !== compartments.length">
                                            <td>
                                                @{{ product_compartments.length + 1 }}
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                                                        <select class="form-control location-select2" style="width: 100%;" v-select2 v-model="temp_product_compartment.location_id" name="location_id">
                                                            <option v-for="location in locations" :value="location.id">@{{ location.location_code + ' - ' + location.direction_name }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                                                    <select class="form-control product-select2" style="width: 100%;" v-select2 v-model="temp_product_compartment.product_id" name="product_id">
                                                        <option v-for="product in products" :value="product.id">@{{ product.name }}</option>
                                                    </select>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                                                    <select class="form-control compartment-select2" style="width: 100%;" v-select2 v-model="temp_product_compartment.compartment_id" name="compartment_id">
                                                        <option v-for="compartment in filtered_compartments" :value="compartment.id">@{{ compartment.license_plate + ' - ' + compartment.name + ' - ' +  compartment.amount }}</option>
                                                    </select>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="button" @click="addProductCompartment" form="add-product-compartment" style="width: 100%" class="btn btn-info" value="Add New">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        <br>
                        <div class="blank"></div>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" @click="is_confirm = false;" class="btn btn-info">Save</button>
                                <button type="submit" @click="is_confirm = true;" class="btn btn-success">Confirm</button>
                                <a href="{{ url('booking') }}" type="button" class="btn btn-secondary">Back</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>

@endsection

@section("script")
    <script>
        const url = '{{url('')}}';
        const products = <?php echo json_encode($products) ?>;
        const compartments = <?php echo json_encode($compartments) ?>;
        const stations = <?php echo json_encode($stations) ?>;
        const vehicles = <?php echo json_encode($vehicles) ?>;
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ asset('assets/js/datetimepicker.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/booking/create.js')) }}"></script>
    <script type="text/javascript">
        $('#expected_at, #booking_date').datetimepicker({
            format: 'DD-MM-YYYY HH:mm:ss', sideBySide: true, icons: {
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
