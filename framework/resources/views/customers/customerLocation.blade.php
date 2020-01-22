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
                                    {!! Form::label('name', __('fleet.full_name'), ['class' => 'form-label']) !!}
                                    <input type="text" value="{{$customers->name}}" class="form-control" disabled>
                                    <input type="hidden" value="{{$customers->id}}" name="customer_id">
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
{{--                                        <select class="form-control" name="direction">--}}
{{--                                            @foreach($directions as $direction)--}}
{{--                                                <option value="{{$direction->id}}">{{$direction->name}}</option>--}}
{{--                                                @endforeach--}}
{{--                                        </select>--}}
                                </div>
                            </div>
                        </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Village</label>
                                        <input type="text" class="form-control" name="village" required placeholder="Village">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('comm', __('Commune'), ['class' => 'form-label']) !!}
                                        <input type="text" class="form-control" name="commune" required placeholder="Commune">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>District</label>
                                        <input type="text" class="form-control" name="district" required placeholder="District">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Province</label>
                                        <input type="text" class="form-control" placeholder="Province" name="province" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Home Number</label>
                                        <input type="text" name="home_number" class="form-control" placeholder="Home Number">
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
                        <div class="col-md-12">
                            {!! Form::submit(__('Add Location'), ['class' => 'btn btn-success']) !!}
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
            });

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