@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('customers/'.$customer->id.'/edit#locations-tab')}}">Location</a></li>
    <li class="breadcrumb-item active">Add Customer Location</li>
@endsection
@section('content')
    <link href="{{asset('assets/plugins/leaflet/leaflet.css')}}" rel="stylesheet" type="text/css"/>
    <script src="{{asset('assets/plugins/leaflet/leaflet.js')}}"></script>
    <div class="row" id="createCustomerLocation" v-cloak>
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
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" method="post" @submit.prevent="submit">
                        @csrf
                        @include('customerLocation.form')
                       
                        <div class="row">
                            <div class="col-md-12">
                            <div class="form-group">
                                <label>Logo <span style="color: red">*</span></label>
                                <div class="custom-file">
                                    <input type="file" @change="uploadImageLogo" id="logo" name="logo"
                                           class="form-control" required accept=".png, .jpg, .jpeg">
                                </div>
                            </div>
                            </div>
                        </div>
                      
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div style="background-color: lightsteelblue">&nbsp;
                                    <i class="fa fa-map-o "></i>
                                    <label>Customer Location Address <span style="color: red">*</span></label>
                                    </div>
                                    <div id="leaflet_map" class="rounded-lg" style="height: 500px;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Longitude <span style="color: red">*</span></label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="longitude" name="longitude"
                                               required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Latitude <span style="color: red">*</span></label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="latitude" name="latitude" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success">Save</button>
                            <a href="{{ url('customers/'.$customer->id.'/edit#locations-tab')}}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const url = '{{url('')}}';
        const directions = <?php echo json_encode($directions) ?>;
        const provinces = <?php echo json_encode($provinces) ?>;
        const districts = <?php echo json_encode($districts) ?>;
        const communes = <?php echo json_encode($communes) ?>;
        const villages = <?php echo json_encode($villages) ?>;
        const sub_customers =<?php echo json_encode($sub_customers) ?>;
        const stations = <?php echo json_encode($stations)?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/customer_location/create.js')) }}"></script>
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
        });

        $(".station_select2").select2({
            placeholder: " Select Station",
        });

        $(".province_select2").select2({
            placeholder: " Select Province",
        });

        $(".commune_select2").select2({
            placeholder: " Select Commune",
        });

        $(".district_select2").select2({
            placeholder: " Select District",
        });

        $(".village_select2").select2({
            placeholder: " Select Village",
        });

        $(".direction_select2").select2({
            placeholder: " Select Direction",
        });

        $(".sub_customer_select2").select2({
            placeholder: " Select Sub Customer",
        });
    </script>
@endsection