@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('station')}}">Tanks</a></li>
    <li class="breadcrumb-item active">New Tank</li>
@endsection
@section('extra_css')
    <style>
        .custom .nav-link.active {

            background-color:#3CB371 !important;
            color: white;
        }
    </style>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Add Tank</h3>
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
                                <li class="nav-item"><a class="nav-link active" href="#english-tab"
                                                        data-toggle="tab">English<i
                                                class="fa"></i></a></li>
                                <li class="nav-item"><a class="nav-link" href="#khmer-tab"
                                                        data-toggle="tab">Khmer<i
                                                class="fa"></i></a>
                                </li>
                            </ul>
                        </div>
                    <div class="tab-content">
                        <p>The<b style="color:red;">*</b> field are required</p>
                        <div class="tab-pane active" id="english-tab">
                            <form  method="post" class="form-horizontal" action="{{url('tank\store')}}" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Product by airbag</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" value="{{old('product_by_airbag')}}" name="product_by_airbag" required class="form-control" placeholder="enter product by airbag">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum oil height</label><b style="color:red;">*</b>
                                            <div class="col-xs-6">
                                                <input type="number" value="{{old('maximum_oil_height')}}" id="maximum_oil_height" name="maximum_oil_height" class="form-control" placeholder="enter maximum oil height" required  min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum storage capacity (L)</label><b style="color: red">*</b>
                                            <input type="number" value="{{old('maximum_storage_capacity')}}" id="maximum_storage_capacity" class="form-control" name="maximum_storage_capacity" placeholder="enter maximum storage capacity" required  min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Non recoverable amount (air)</label><b style="color: red">*</b>
                                            <input type="number" id="non_recoverable_amount" value="{{old('non_recoverable_amount')}}" class="form-control" name="non_recoverable_amount" placeholder="enter non recoverable amount" required  min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">The amount of oil in the air (L)</label><b style="color: red">*</b>
{{--                                            <input type="text" value="{{old('the_amount_of_oil_in_the_air')}}" id="the_amount_of_oil_in_the_air" class="form-control" name="the_amount_of_oil_in_the_air" placeholder="enter the amount of oil the air" required >--}}
                                            <input type="number" placeholder="enter the amount of oil the air" required value="{{old('maximum_storage_capacity')}}" id="the_amount_of_oil_in_the_air" class="form-control" name="the_amount_of_oil_in_the_air"  min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">MT (MT)</label><b style="color: red">*</b>
                                            <input type="number" id="mt" value="{{old('mt')}}" class="form-control" name="mt" required placeholder="enter mt"  min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success">Save</button>
                                        <a href="{{url('tank')}}"><button type="button" class="btn btn-secondary">Back</button></a>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane" id="khmer-tab">
                            <form  method="post" class="form-horizontal" action="{{url('tank\store')}}" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Product by airbag</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" value="{{old('product_by_airbag_kh')}}" name="product_by_airbag_kh" required class="form-control" placeholder="enter product by airbag">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum oil height</label><b style="color:red;">*</b>
                                            <div class="col-xs-6">
                                                <input type="number" value="{{old('maximum_oil_height_kh')}}" id="maximum_oil_height_kh" name="maximum_oil_height_kh" class="form-control" placeholder="enter maximum oil height" required  min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum storage capacity (L)</label><b style="color: red">*</b>
                                            <input type="number" value="{{old('maximum_storage_capacity_kh')}}" id="maximum_storage_capacity_kh" class="form-control" name="maximum_storage_capacity_kh" placeholder="enter maximum storage capacity" required  min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Non recoverable amount (air)</label><b style="color: red">*</b>
                                            <input type="number" id="non_recoverable_amount_kh" value="{{old('non_recoverable_amount_kh')}}" class="form-control" name="non_recoverable_amount_kh" placeholder="enter non recoverable amount" required  min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">The amount of oil in the air (L)</label><b style="color: red">*</b>
                                            {{--                                            <input type="text" value="{{old('the_amount_of_oil_in_the_air')}}" id="the_amount_of_oil_in_the_air" class="form-control" name="the_amount_of_oil_in_the_air" placeholder="enter the amount of oil the air" required >--}}
                                            <input type="number" placeholder="enter the amount of oil the air" required value="{{old('maximum_storage_capacity_kh')}}" id="the_amount_of_oil_in_the_air_kh" class="form-control" name="the_amount_of_oil_in_the_air_kh"  min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">MT (MT)</label><b style="color: red">*</b>
                                            <input type="number" id="mt" value="{{old('mt_kh')}}" class="form-control" name="mt_kh" required placeholder="enter mt"  min="0" step="0.01" pattern="^\d+(?:\.\d{1,2})?$">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success">Save</button>
                                        <a href="{{url('tank')}}"><button type="button" class="btn btn-secondary">Back</button></a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection