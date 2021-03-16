@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cubes float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.tank')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('station')}}">Tanks</a></li>
    <li class="breadcrumb-item active">Edit Tank</li>
@endsection
@section('extra_css')
    <style>
        .custom .nav-link.active {

            background-color: #3CB371 !important;
            color: white;
        }
    </style>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Edit Tank</h3>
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
                    <form method="post" class="form-horizontal" action="{{url('tank\update')}}"
                          enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="card card-success">
                            <div class="card-header">
                                <i class="fa fa-globe"></i>&nbsp;&nbsp;<span>Language</span>
                            </div>
                            <div class="card-body">
                                <div class="nav-tabs-custom">
                                    <ul class="nav nav-pills custom">
                                        <li class="nav-item"><a class="nav-link active" href="#english-tab"
                                                                data-toggle="tab">English<i
                                                        class="fa"></i></a></li>
                                        <li class="nav-item"><a class="nav-link" href="#khmer-tab"
                                                                data-toggle="tab">Khmer<i
                                                        class="fa"></i></a>
                                        </li>
                                    </ul>
                                </div>
                                <p>The<b style="color:red;">*</b> field are required</p>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="english-tab">
                                        <div class="row card-body">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="col-xs-5 control-label">Product by airbag</label><b
                                                            style="color: red;">*</b>
                                                    <div class="col-xs-6">
                                                        <input type="text" name="product_by_airbag"
                                                               value="{{$tank->product_by_airbag}}" required
                                                               class="form-control"
                                                               placeholder="Enter product by airbag">
                                                        <input type="hidden" name="id" value="{{$tank->id}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="khmer-tab">
                                        <div class="row card-body">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="col-xs-5 control-label">Product by airbag</label><b
                                                            style="color: red;">*</b>
                                                    <div class="col-xs-6">
                                                        <input type="text" name="product_by_airbag_kh"
                                                               value="{{$tank->product_by_airbag_kh}}" required
                                                               class="form-control"
                                                               placeholder="Enter product by airbag">
                                                        <input type="hidden" name="id" value="{{$tank->id}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row card-body">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">Maximum oil height</label><b
                                            style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="number" id="maximum_oil_height"
                                               name="maximum_oil_height"
                                               value="{{$tank->maximum_oil_height}}"
                                               class="form-control"
                                               placeholder="Enter maximum oil height" required min="0"
                                               step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">Maximum storage capacity
                                        (L)</label><b style="color: red"></b>
                                    <input type="number" class="form-control"
                                           value="{{$tank->maximum_storage_capacity}}"
                                           id="maximum_storage_capacity" name="maximum_storage_capacity"
                                           required min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">Non recoverable amount
                                        (air)</label><b style="color: red">*</b>
                                    <input type="number" id="non_recoverable_amount"
                                           class="form-control" name="non_recoverable_amount"
                                           value="{{$tank->non_recoverable_amount}}" required min="0"
                                           step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">The amount of oil in the air
                                        (L)</label><b style="color: red">*</b>
                                    <input type="number" id="the_amount_of_oil_in_the_air"
                                           class="form-control" name="the_amount_of_oil_in_the_air"
                                           required value="{{$tank->the_amount_of_oil_in_the_air}}"
                                           min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">MT (MT)</label><b
                                            style="color: red">*</b>
                                    <input type="number" id="mt" class="form-control" name="mt" required
                                           value="{{$tank->mt}}" min="0" step="0.01"
                                           pattern="^\d+(?:\.\d{1,2})?$">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success">Update</button>
                                <a href="{{url('tank')}}">
                                    <button type="button" class="btn btn-secondary">Back</button>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection