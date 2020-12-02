@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('customers/'.$customer_location->customer_id.'/edit#locations-tab')}}">Location</a></li>
    <li class="breadcrumb-item active">Edit Customer Location</li>
@endsection
@section('content')
    <link href="{{asset('assets/plugins/leaflet/leaflet.css')}}" rel="stylesheet" type="text/css"/>
    <script src="{{asset('assets/plugins/leaflet/leaflet.js')}}"></script>
    <div class="row" id="editCustomerLocation" v-cloak>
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
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" method="post" @submit.prevent="submit">
                        @csrf
                        @include('customerLocation.form')
                        <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Logo</label>
                                <div class="custom-file">
                                    <input type="file" @change="uploadImageLogo" id="logo"
                                           name="logo" class="form-control" onchange='openFile(event)' @if(!$customer_location->logo) required @endif accept=".png, .jpg, .jpeg"><br>
                                </div>
                                @if($customer_location->logo != null)
                                    <img src="{{URL::to('./uploads')}}/{{$customer_location->logo}}" class="img-thumbnail" style='width: 70px;height: 70px;' id="show">
                                    <input type="hidden" name="image_hidden" v-model="oldImage">
                                @else
                                    <img src="{{ asset("img/no-user.jpg")}}" class="img-thumbnail" id ="show" height="70px" width="70px">
                                @endif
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
                                    <div style="background-color: lightsteelblue">&nbsp;
                                        <i class="fa fa-map-o font-red"></i>
                                        <label>Customer Location Address<span style="color: red">*</span></label>
                                    </div>
                                    <div id="leaflet_map" class="rounded-lg" style="width: 100%; height: 500px;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Longitude<span style="color: red">*</span></label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="longitude" value="{{$customer_location->longitude}}" name="longitude" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Latitude<span style="color: red">*</span></label>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" id="latitude" value="{{$customer_location->latitude}}" name="latitude" data-vv-as="Latitude" v-validate="'required'">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            {{--                            <input type="button" class="btn btn-success" value="save"  @click="test">--}}
                            <button type="submit" class="btn btn-success">Update</button>
                            <a href="{{ url('customers/'.$customer_location->customer_id.'/edit#locations-tab')}}">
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
        var openFile = function(event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function(){
                var dataURL = reader.result;
                var output = document.getElementById('show');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        };

        const url = '{{url('')}}';
        const sub_customers=<?php echo json_encode($sub_customers)?>;
        const customer_location = <?php echo json_encode($customer_location) ?>;
        const stations = <?php echo json_encode($stations) ?>;
        const provinces = <?php echo json_encode($provinces) ?>;
        const districts = <?php echo json_encode($districts) ?>;
        const communes = <?php echo json_encode($communes) ?>;
        const villages = <?php echo json_encode($villages) ?>;
        const directions = <?php echo json_encode($directions) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/customer_location/edit.js')) }}"></script>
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

        $(".sub_customer_select2").select2({
            placeholder: " Select Sub Customer",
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
    </script>
@endsection