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
                    {!! Form::open(['url' => 'customer/location/update','method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('name', __('fleet.full_name'), ['class' => 'form-label']) !!}
                                <input type="text" class="form-control" value="{{$customer_location->customer->name}}" disabled>
                                <input type="hidden" name="customer_id" value="{{$customer_location->customer->id}}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Direction</label><br>
{{--                                <select style="color:black;" class="form-control" name="direction[]" id="select2-directions" multiple="multiple">--}}
{{--                                    @foreach($directions as $direction)--}}
{{--                                        <option value="{{$direction->id}}"--}}
{{--                                                @foreach ($customer_location->directions as $direct)--}}
{{--                                                @if($direct->id==$direction->id)--}}
{{--                                                selected="selected"--}}
{{--                                                @endif--}}
{{--                                                @endforeach>--}}
{{--                                            {{$direction->name}}--}}
{{--                                        </option>--}}
{{--                                    @endforeach--}}
{{--                                </select>--}}
                                <select style="color:black;" class="form-control" name="direction[]" id="select2-directions" multiple="multiple">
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
                                {!! Form::label('addr', __('fleet.address'), ['class' => 'form-label']) !!}
                                <input type="text" class="form-control" name="customerAddress" value="{{$customer_location->address}}">
                                <input type="text" name="hidden" value="{{$customer_location->id}}">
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
                                <input type="text" class="form-control" id="longitude" name="longitude" value="{{$customer_location->longitude}}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Latitude</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="latitude" name="latitude" value="{{$customer_location->latitude}}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        {!! Form::submit(__('Edit'), ['class' => 'btn btn-success']) !!}
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    //select2
    <script src="{{asset('assets/js/customerNameAndDirectionSelect2.js')}}"></script>
    //map
    <script src="{{asset('assets/js/map.js')}}"></script>
    <script type="text/javascript">
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });

        $('#select2-directions').select2({
            tags: true,
            placeholder: 'Select Direction',
            val: <?php echo json_encode($customer_location->directions->pluck('id')) ?>
        })
    </script>
@endsection