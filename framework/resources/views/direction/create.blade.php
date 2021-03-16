@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-road float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.customer_route')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url("/direction")}}">Route</a></li>
    <li class="breadcrumb-item active">Add Route</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Add Customer Route</h3>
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
                    {!! Form::open(['url' => 'direction/add','method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
{{--                                {!! Form::label('name', __('fleet.direction_name'), ['class' => 'form-label']) !!}--}}
                                <label>Route<h style="color:red">*</h></label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('descript', __('fleet.description'), ['class' => 'form-label']) !!}
                                <input type="text" class="form-control" name="description">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Region<h style="color:red">*</h></label>
                                <input type="text" class="form-control" name="Region" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Main Road<h style="color:red">*</h></label>
                                <select name="main_road" id="main_road" class="form-control" style="width: 100%" required>
                                <option value="">-- Please Select --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mt-3 mb-3">
                            {!! Form::submit(__('Add Route'), ['class' => 'btn btn-success']) !!}
                            <a href="{{url("direction")}}"><button type="button" class="btn btn-secondary">Back</button></a>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>

@endsection