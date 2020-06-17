@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url("vehicles")}}">vehicle</a></li>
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
                    <h3 class="card-title">Add Vehicle Compartment</h3>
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
                    {!! Form::open(['url' => 'vehicle/vehicle-compartment/add','method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('name', __('Name'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('name', __('License Plate'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <input type="text" class="form-control" value="{{$vehicleIds->license_plate}}" disabled>
                                <input type="hidden" name="vehicleId" value="{{$vehicleIds->id}}">
{{--                                <select class="form-control" id="select2-vehicleId" name="vehicleId" required>--}}
{{--                                    <option selected="selected" disabled>choose vehicle model</option>--}}
{{--                                    @foreach($vehicleIds as $vehicleId)--}}
{{--                                        <option value="{{$vehicleId->id}}">{{$vehicleId->model}}</option>--}}
{{--                                    @endforeach--}}
{{--                                </select>--}}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('id', __('Capacity'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <input type="number" class="form-control" name="capacity" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        {!! Form::submit(__('Add'), ['class' => 'btn btn-success']) !!}
                        <a href="{{url("vehicles")}}"><button type="button" class="btn btn-secondary">Back</button></a>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.12/js/select2.min.js"
            integrity="sha256-wfVTTtJ2oeqlexBsfa3MmUoB77wDNRPqT1Q1WA2MMn4=" crossorigin="anonymous"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $('#select2-vehicleId').select2({
                tags: true,
                placeholder: 'Select Direction'
            });
        });
    </script>
@endsection