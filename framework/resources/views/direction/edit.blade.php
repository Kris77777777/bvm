@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-road float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.customer_route')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url("direction")}}">Route</a></li>
    <li class="breadcrumb-item active">Edit Route</li>
@endsection
@section('extra_css')
    <style>
        .custom .nav-link.active {

            background-color:#3CB371 !important;
            color: inherit;
        }
    </style>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Update Customer Route</h3>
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

                    <div class="nav-tabs-custom">
                        <ul class="nav nav-pills custom">
                            <li class="nav-item"><a class="nav-link active" href="#info-tab"
                                                    data-toggle="tab"> @lang('fleet.general_info') <i
                                            class="fa"></i></a></li>
                            <li class="nav-item"><a class="nav-link" href="#locations-tab"
                                                    data-toggle="tab"> Locations <i
                                            class="fa"></i></a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content">
                        <br>
                        <div class="tab-pane active" id="info-tab">
                            <p>The<b style="color:red;">*</b> field are required</p>
                            {!! Form::open(['url' => 'direction/update','method'=>'post']) !!}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Route<h style="color:red">*</h></label>
                                        <input type="hidden" value="{{$direction->id}}" name="id">
                                        <input type="text" class="form-control" name="name" value="{{$direction->name}}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('descript', __('fleet.description'), ['class' => 'form-label']) !!}
                                        <input type="text" class="form-control" name="description" value="{{$direction->description}}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                {!! Form::submit(__('Update'), ['class' => 'btn btn-success']) !!}
                                <a href="{{url("direction")}}"><button type="button" class="btn btn-secondary">Back</button></a>
                            </div>
                            {!! Form::close() !!}
                        </div>

                        <div class="tab-pane" id="locations-tab">
                            <table class="table" id="data_table">
                                <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Customer</th>
                                    <th>Location Code</th>
                                    <th>Client No</th>
                                    <th>Client No Shortcut</th>
                                    <th>KM</th>
                                    <th>Sub Client</th>
                                    <th>Province</th>
                                    <th width="250px">Address</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($customer_locations as $index => $location)
                                    <tr>
                                        <td>{{$index+1}}</td>
                                        <td>
                                            @if($location->customer)
                                                <a href="{{ url('customers/'.$location->customer->id . '/edit') }}">
                                                    {{ $location->customer->name }}
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{$location->location_code}} </td>
                                        <td>{{$location->client_no}}</td>
                                        <td>{{$location->client_no_shortcut}}</td>
                                        <td>{{$location->km ?? null}}</td>
                                        <td>{{$location->sub_client ?? null }}</td>
                                        <td>{{$location->province->name ?? null}}</td>
                                        <td>{{$location->address ?? null}}</td>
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

@endsection