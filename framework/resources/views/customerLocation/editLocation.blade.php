@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("customers.index")}}">@lang('fleet.customers')</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.12/js/select2.min.js"
            integrity="sha256-wfVTTtJ2oeqlexBsfa3MmUoB77wDNRPqT1Q1WA2MMn4=" crossorigin="anonymous"></script>
    <link href="{{asset('assets/plugins/leaflet/leaflet.css')}}" rel="stylesheet" type="text/css"/>
    <script src="{{asset('assets/plugins/leaflet/leaflet.js')}}"></script>
    {{--    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.6.0/dist/leaflet.css" />--}}
    {{--    <script src="https://unpkg.com/leaflet@1.6.0/dist/leaflet.js"></script>--}}
    <div class="row" id="createCustomerLocation">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Edit Customer Location</h3>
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
                    <form action="#" method="post" @submit.prevent="submit">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Location Code</label>
                                    <input type="text" class="form-control" v-model="data.location_code"  disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Client No</label>
                                    <input type="text" class="form-control" name="client_no"
                                           v-model="data.client_no"
                                           placeholder="Enter Client No">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Number of Location</label>
                                    <input type="number" class="form-control" name="number_of_location" data-vv-as="Number of Location" v-model="data.number_of_location"  placeholder="Enter Number of Location" v-validate="'required'">
                                    <span class="help-block" style="color:red">@{{ errors.first('number_of_location') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Client No Shortcut</label>
                                    <input type="text" class="form-control" name="client_no_shortcut" data-vv-as="Client No Shortcut" v-validate="'required'" v-model="data.client_no_shortcut"  placeholder="Enter Client No Shortcut">
                                    <span class="help-block" style="color:red">@{{ errors.first('client_no_shortcut') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Station Code</label>
                                    <select class="form-control " data-vv-as="Station Code" v-validate="'required'" v-model="data.station_id"
                                            data-drop-right="true"
                                            data-label="left"
                                            data-width="100%" id="station_id" name="station_id">
                                        <option value="" disabled>Choose Station Code</option>
                                        <option value="1">test</option>
                                    </select>
                                    <span class="help-block" style="color:red">@{{ errors.first('station_id') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Province Code</label><br>
                                    <select class="form-control " data-vv-as="Province Code" v-validate="'required'" v-model="data.province_id"
                                            data-drop-right="true"
                                            data-label="left"
                                            data-width="100%" id="province_id" name="province_id">
                                        <option value="" disabled>Choose Province Code</option>
                                        <option :value="1">test</option>
                                    </select>
                                    <span class="help-block" style="color:red">@{{ errors.first('province_id') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Delivery Location No</label>
                                    <input type="text" class="form-control"  name="delivery_location_no" data-vv-as="Delivery Location No" v-model="data.delivery_location_no"  placeholder="Enter Number of Location" v-validate="'required'">
                                    <span class="help-block" style="color:red">@{{ errors.first('delivery_location_no') }}</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Sub Client</label>
                                    <input type="text" class="form-control" v-model="data.sub_client" name="sub_client" data-vv-as="Sub Client" v-validate="'required'"  placeholder="Enter Client No Shortcut">
                                    <span class="help-block" style="color:red">@{{ errors.first('sub_client') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Street No</label>
                                    <input type="text" class="form-control" v-model="data.street_no"  placeholder="Enter Number of Location">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Village</label>
                                    <input type="text" class="form-control" v-model="data.village" name="village" data-vv-as="Village" v-validate="'required'" placeholder="Village">
                                    <span class="help-block" style="color:red">@{{ errors.first('village') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>District</label>
                                    <input type="text" class="form-control" v-model="data.district" data-vv-as="District" name="district" placeholder="Enter District" v-validate="'required'">
                                    <span class="help-block" style="color:red">@{{ errors.first('district') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Commune</label>
                                    <input type="text" class="form-control" v-model="data.commune" name="commune" data-vv-as="Commune" v-validate="'required'"  placeholder="Enter Commune">
                                    <span class="help-block" style="color:red">@{{ errors.first('commune') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>KM</label>
                                    <input type="number" class="form-control" v-model="data.km" data-vv-as="KM" v-validate="'required'" name="km" placeholder="Enter KM">
                                    <span class="help-block" style="color:red">@{{ errors.first('km') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Contact No</label>
                                    <input type="number" class="form-control" v-model="data.contact_no" name="contact_no" data-vv-as="Contact No" v-validate="'required'" placeholder="Enter Contact No">
                                    <span class="help-block" style="color:red">@{{ errors.first('contact_no') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nature of Truck Delivery</label>
                                    <input type="text" class="form-control" v-model="data.nature_of_truck_delivery" name="nature_of_truck_delivery" data-vv-as="Nature of Truck Delivery" v-validate="'required'"  placeholder="Enter Natuer of Truck Delivery">
                                    <span class="help-block" style="color:red">@{{ errors.first('nature_of_truck_delivery') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" class="form-control" v-model="data.address" name="address" data-vv-as="Address" v-validate="'required'" placeholder="Enter Address">
                                    <span class="help-block" style="color:red">@{{ errors.first('address') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Logo</label>
                                    <div class="custom-file">
                                        <input type="file"
                                               @change="uploadImageLogo" id="logo" name="logo" class="form-control" data-vv-as="Logo" v-validate="'required'">
                                        <span class="help-block" style="color:red">@{{ errors.first('logo') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <i class="icon-map font-red"></i>
                                    <label>Customer Location Address</label><br>
                                    <div id="leaflet_map" class="rounded-lg" style="width: 80%; height: 500px;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Longitude</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="longitude" name="longitude" data-vv-as="Longitude">
                                    </div>
                                    {{--                                        <span class="help-block" style="color:red">@{{ errors.first('longitude') }}</span>--}}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Latitude</label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="latitude" name="latitude" data-vv-as="Latitude">
                                    </div>
                                    {{--                                        <span class="help-block" style="color:red">@{{ errors.first('latitude') }}</span>--}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            {{--                            <input type="button" class="btn btn-success" value="save"  @click="test">--}}
                            <button type="submit" class="btn btn-success">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')

    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/customer_location/create.js')) }}"></script>
    <script src="{{asset('assets/js/map.js')}}"></script>
    <script type="text/javascript">
        const url = '{{url('')}}';
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });

        $(document).ready(function () {
            lat.on('input', function (e) {
                setLatLng();
            });

            lng.on('input', function (e) {
                setLatLng();
            });

            $('#customer_id').select2({
                tags: true
            });
        });
    </script>
@endsection





{{--@extends('layouts.app')--}}
{{--@section("breadcrumb")--}}
{{--    <li class="breadcrumb-item"><a href="{{ route("customers.index")}}">@lang('fleet.customers')</a></li>--}}
{{--    <li class="breadcrumb-item active">@lang('fleet.add_new')</li>--}}
{{--@endsection--}}
{{--@section('content')--}}
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.12/js/select2.min.js"--}}
{{--            integrity="sha256-wfVTTtJ2oeqlexBsfa3MmUoB77wDNRPqT1Q1WA2MMn4=" crossorigin="anonymous"></script>--}}
{{--    <link href="{{asset('assets/plugins/leaflet/leaflet.css')}}" rel="stylesheet" type="text/css"/>--}}
{{--    <script src="{{asset('assets/plugins/leaflet/leaflet.js')}}"></script>--}}
{{--        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.6.0/dist/leaflet.css" />--}}
{{--        <script src="https://unpkg.com/leaflet@1.6.0/dist/leaflet.js"></script>--}}
{{--    <div class="row">--}}
{{--        <div class="col-md-12">--}}
{{--            <div class="card card-success">--}}
{{--                <div class="card-header">--}}
{{--                    <h3 class="card-title">Edit Customer Location</h3>--}}
{{--                </div>--}}
{{--                <div class="card-body">--}}
{{--                    @if (count($errors) > 0)--}}
{{--                        <div class="alert alert-danger">--}}
{{--                            <ul>--}}
{{--                                @foreach ($errors->all() as $error)--}}
{{--                                    <li>{{ $error }}</li>--}}
{{--                                @endforeach--}}
{{--                            </ul>--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                    {!! Form::open(['url' => 'customers/location/'. $customer_location->id .'/update','method'=>'post']) !!}--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-md-6">--}}
{{--                            <div class="form-group">--}}
{{--                                {!! Form::label('name', __('fleet.full_name'), ['class' => 'form-label']) !!}--}}
{{--                                <input type="text" class="form-control" value="{{$customer_location->customer->name}}" disabled>--}}
{{--                                <input type="hidden" value="{{$customer_location->customer->id}}" name="customer_id">--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-6">--}}
{{--                            <div class="form-group">--}}
{{--                                <label>Direction</label><br>--}}
{{--                                <select style="color:black;" class="form-control" name="direction_id" id="direction_id" required>--}}
{{--                                    <option value="">Select Direction</option>--}}
{{--                                    @foreach($directions as $direction)--}}
{{--                                        <option value="{{$direction->id}}" {{ $direction->id == $customer_location->direction_id ? 'selected' : '' }}>{{$direction->name}}</option>--}}
{{--                                    @endforeach--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    {!! Form::label('addr', __('Village'), ['class' => 'form-label']) !!}--}}
{{--                                    <input type="text" class="form-control" name="village" value="{{$customer_location->village}}" required>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    {!! Form::label('comm', __('Commune'), ['class' => 'form-label']) !!}--}}
{{--                                    <input type="text" class="form-control" name="commune" value="{{$customer_location->commune}}" required>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>District</label>--}}
{{--                                    <input type="text" class="form-control" name="district" value="{{$customer_location->district}}" required>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Province</label>--}}
{{--                                    <input type="text" class="form-control" name="province" value="{{$customer_location->province}}" required>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Home Number</label>--}}
{{--                                    <input type="text" name="home_number" class="form-control" value="{{$customer_location->home_number}}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-md-12">--}}
{{--                            <div class="form-group">--}}
{{--                                <i class="icon-map font-red"></i>--}}
{{--                                <label>Customer Location Address</label><br>--}}
{{--                                <div id="leaflet_map" class="rounded-lg" style="width: 80%; height: 500px;"></div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="col-md-6">--}}
{{--                        <div class="form-group">--}}
{{--                            <label>Longitude</label>--}}
{{--                            <div class="input-group mb-3">--}}
{{--                                <input type="text" class="form-control" id="longitude" name="longitude" value="{{$customer_location->longitude}}" required>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="col-md-6">--}}
{{--                        <div class="form-group">--}}
{{--                            <label>Latitude</label>--}}
{{--                            <div class="input-group mb-3">--}}
{{--                                <input type="text" class="form-control" id="latitude" name="latitude" value="{{$customer_location->latitude}}" required>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="col-md-12">--}}
{{--                        {!! Form::submit(__('Update'), ['class' => 'btn btn-success']) !!}--}}
{{--                    </div>--}}
{{--                    {!! Form::close() !!}--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--@endsection--}}

{{--@section('script')--}}
{{--    <script src="{{asset('assets/js/map.js')}}"></script>--}}
{{--    <script type="text/javascript">--}}
{{--        //Flat red color scheme for iCheck--}}
{{--        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({--}}
{{--            checkboxClass: 'icheckbox_flat-green',--}}
{{--            radioClass: 'iradio_flat-green'--}}
{{--        });--}}

{{--        $(document).ready(function () {--}}
{{--            lat.on('input', function (e) {--}}
{{--                setLatLng();--}}
{{--            });--}}

{{--            lng.on('input', function (e) {--}}
{{--                setLatLng();--}}
{{--            });--}}

{{--            $('#customer_id').select2({--}}
{{--                tags: true--}}
{{--            });--}}
{{--        });--}}
{{--    </script>--}}
{{--@endsection--}}