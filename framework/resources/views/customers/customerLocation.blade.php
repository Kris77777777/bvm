@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("customers.index")}}">@lang('fleet.customers')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.add_new')</li>
@endsection
@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.12/js/select2.min.js" integrity="sha256-wfVTTtJ2oeqlexBsfa3MmUoB77wDNRPqT1Q1WA2MMn4=" crossorigin="anonymous"></script>
    <link href="{{asset('assets/plugins/leaflet/leaflet.css')}}" rel="stylesheet" type="text/css" />
    <script src="{{asset('assets/plugins/leaflet/leaflet.js')}}"></script>
{{--    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.6.0/dist/leaflet.css" />--}}
{{--    <script src="https://unpkg.com/leaflet@1.6.0/dist/leaflet.js"></script>--}}
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.add_new')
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
                    {!! Form::open(['route' => 'customers.store','method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('fu_name', __('fleet.full_name'), ['class' => 'form-label']) !!}
                                <input type="text" class="form-control" name="full_name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Direction</label><br>
                                <select style="color:black;" class="form-control" id="selectjs" multiple="multiple">
                                    <option selected="selected">Phnom Penh</option>
                                    <option>Kompong Cham</option>
                                    <option selected="selected">Tboung Khmum</option>
                                </select>
                            </div>
                        </div>
                    </div>
                        <div class="portlet light portlet-fit bordered m-t-20">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="icon-map font-red"></i>
                                    <span class="caption-subject font-red bold uppercase">Customer Location Address</span>
                                </div>
                            </div>
                        <div class="portlet-body">
                            <div id="leaflet_map" this.onclick=null style="width: 70%; height: 500px"></div>
                        </div>
                        </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Longitude</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="longitude" name="longitude">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Latitude</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="latitude" name="latitude">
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
    <script type="text/javascript">
    //select2
        const lat = $('#latitude');
        const lng = $('#longitude');

        $(document).ready(function() {
            $('#selectjs').select2({
                tags: true,
                placeholder:'Select Direction'
            });

            lat.on('input', function (e) {
                setLatLng();
            });

            lng.on('input', function (e) {
                setLatLng();
            });
        });

        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });

        const map = L.map('leaflet_map'); // setView([ lat, lng ], zoomLevel)
        let theMarker = null;

        function setLatLng() {
            if (lat.val() && lng.val()) {
                if (theMarker) {
                    map.removeLayer(theMarker);
                    theMarker = null;
                }
                theMarker = L.marker([lat.val(), lng.val()]).addTo(map).bindPopup("<b>You are here</b>");
                map.panTo(new L.LatLng(lat.val(), lng.val()));
            }
        }

        map.setView([11.569170912253048, 104.9077606201172], 12); //Website for tileLayer https://leaflet-extras.github.io/leaflet-providers/preview/

        L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png', {
            maxZoom: 16,
            minZoom: 2,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>, Tiles courtesy of <a href="http://hot.openstreetmap.org/" target="_blank">Humanitarian OpenStreetMap Team</a>'
        }).addTo(map);
        var southWest = L.latLng(85, -180);
        var northEast = L.latLng(-85, 180);
        var bounds = L.latLngBounds(southWest, northEast);
        map.setMaxBounds(bounds);

        map.on('click', function (e) {
            lat.val(e.latlng.lat);
            lng.val(e.latlng.lng);
            setLatLng();
        });;
    </script>
@endsection