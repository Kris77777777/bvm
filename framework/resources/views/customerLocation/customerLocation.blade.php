@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("customers.index")}}">@lang('fleet.customers')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.add_new')</li>
@endsection
@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.12/js/select2.min.js"
            integrity="sha256-wfVTTtJ2oeqlexBsfa3MmUoB77wDNRPqT1Q1WA2MMn4=" crossorigin="anonymous"></script>
    <link href="{{asset('assets/plugins/leaflet/leaflet.css')}}" rel="stylesheet" type="text/css"/>
    <script src="{{asset('assets/plugins/leaflet/leaflet.js')}}"></script>
    {{--    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.6.0/dist/leaflet.css" />--}}
    {{--    <script src="https://unpkg.com/leaflet@1.6.0/dist/leaflet.js"></script>--}}
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Add Customer Location</h3>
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
                        {!! Form::open(['url' => 'customers/location/add','method'=>'post']) !!}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Location Code</label>
                                        <input type="text" class="form-control" name="location_code" required placeholder="Enter Location Code">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Client No</label>
                                        <input type="text" class="form-control" name="client_no" required placeholder="Enter Client No">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Number of Location</label>
                                        <input type="number" class="form-control" name="number_of_location" required placeholder="Enter Number of Location">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Client No Shortcut</label>
                                        <input type="text" class="form-control" name="client_no_shortcut" required placeholder="Enter Client No Shortcut">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Station Code</label>
                                        <select style="color:black;" class="form-control" name="station_id" required>
                                            <option value="test">test</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Province Code</label><br>
                                        <select style="color:black;" class="form-control" name="province_id" required>
                                            <option value="test">test</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Delivery Location No</label>
                                        <input type="text" class="form-control" name="delivery_location_no" required placeholder="Enter Number of Location">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Sub Client</label>
                                        <input type="text" class="form-control" name="sub_client" required placeholder="Enter Client No Shortcut">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Street No</label>
                                        <input type="text" class="form-control" name="street_no" required placeholder="Enter Number of Location">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Village</label>
                                        <input type="text" class="form-control" name="village" required placeholder="Village">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>District</label>
                                        <input type="text" class="form-control" name="district" required placeholder="Enter District">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('comm', __('Commune'), ['class' => 'form-label']) !!}
                                        <input type="text" class="form-control" name="commune" required placeholder="Enter Commune">
                                    </div>
                                </div>
                            </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>KM</label>
                                            <input type="number" class="form-control" name="km" required placeholder="Enter KM">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Contact No</label>
                                            <input type="number" class="form-control" name="contact_no" required placeholder="Enter Contact No">
                                        </div>
                                    </div>
                                </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nature of Truck Delivery</label>
                                        <input type="text" class="form-control" name="nature_of_truck_delivery" required placeholder="Enter Natuer of Truck Delivery">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Address</label>
                                        <input type="text" class="form-control" name="address"" required placeholder="Enter Address">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Logo</label>
                                        <div class="custom-file">
                                            <input type="file" name="logo" class="form-control">
{{--                                            <input type="file" class="custom-file-input" name="logo">--}}
{{--                                            <label class="custom-file-label" for="customFile"></label>--}}
                                        </div>
                                    </div>
                                </div>
                            </div>
{{--                        <div class="row">--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    {!! Form::label('name', __('fleet.full_name'), ['class' => 'form-label']) !!}--}}
{{--                                    <input type="text" value="{{$customers->name}}" class="form-control" disabled>--}}
{{--                                    <input type="hidden" value="{{$customers->id}}" name="customer_id">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Direction</label><br>--}}
{{--                                    <select style="color:black;" class="form-control" name="direction_id" id="direction_id" required>--}}
{{--                                        <option value="">Select Direction</option>--}}
{{--                                        @foreach($directions as $direction)--}}
{{--                                            <option value="{{$direction->id}}">{{$direction->name}}</option>--}}
{{--                                        @endforeach--}}
{{--                                    </select>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label>Village</label>--}}
{{--                                        <input type="text" class="form-control" name="village" required placeholder="Village">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <div class="form-group">--}}
{{--                                        {!! Form::label('comm', __('Commune'), ['class' => 'form-label']) !!}--}}
{{--                                        <input type="text" class="form-control" name="commune" required placeholder="Commune">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label>District</label>--}}
{{--                                        <input type="text" class="form-control" name="district" required placeholder="District">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label>Province</label>--}}
{{--                                        <input type="text" class="form-control" placeholder="Province" name="province" required>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label>Home Number</label>--}}
{{--                                        <input type="text" name="home_number" class="form-control" placeholder="Home Number">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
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
                                            <input type="text" class="form-control" id="longitude" name="longitude" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Latitude</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" id="latitude" name="latitude" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <div class="col-md-12">
                            {!! Form::submit(__('Add Location'), ['class' => 'btn btn-success']) !!}
                        </div>

                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
@endsection

@section('script')
    <script src="{{asset('assets/js/map.js')}}"></script>
    <script type="text/javascript">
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