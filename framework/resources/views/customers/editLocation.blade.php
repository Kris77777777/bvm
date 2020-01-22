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
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.6.0/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.6.0/dist/leaflet.js"></script>
    <div class="row">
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
                    {!! Form::open(['url' => 'customers/location/'. $customer_location->id .'/update','method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('name', __('fleet.full_name'), ['class' => 'form-label']) !!}
                                <input type="text" class="form-control" value="{{$customer_location->customer->name}}" disabled>
                                <input type="hidden" value="{{$customer_location->customer->id}}" name="customer_id">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Direction</label><br>
                                <select style="color:black;" class="form-control" name="direction[]" id="seeclt2-directions" multiple="multiple" required>
                                    @foreach($directions as $direction)
                                        <option value="{{$direction->id}}">{{$direction->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('addr', __('Village'), ['class' => 'form-label']) !!}
                                    <input type="text" class="form-control" name="village" value="{{$customer_location->village}}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('comm', __('Commune'), ['class' => 'form-label']) !!}
                                    <input type="text" class="form-control" name="commune" value="{{$customer_location->commune}}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>District</label>
                                    <input type="text" class="form-control" name="district" value="{{$customer_location->district}}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Province</label>
                                    <input type="text" class="form-control" name="province" value="{{$customer_location->province}}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Home Number</label>
                                    <input type="text" name="home_number" class="form-control" value="{{$customer_location->home_number}}">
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

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Longitude</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="longitude" name="longitude" value="{{$customer_location->longitude}}" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Latitude</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="latitude" name="latitude" value="{{$customer_location->latitude}}" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        {!! Form::submit(__('Update'), ['class' => 'btn btn-success']) !!}
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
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
            $('#seeclt2-directions').select2({
                tags: true,
                placeholder: 'Select Direction'
            }).val(<?php echo json_encode($customer_location->directions->pluck('id')) ?>).trigger('change');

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