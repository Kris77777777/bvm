
@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('station')}}">Tanks</a></li>
    <li class="breadcrumb-item active">New Tank</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Add Tank</h3>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="info-tab">
                            <form  method="post" class="form-horizontal" action="{{url('tank\update')}}" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Product by airbag</label>
                                            <div class="col-xs-6">
                                                <input type="text" name="product_by_airbag" value="{{$tank->product_by_airbag}}" required class="form-control" placeholder="enter product by airbag">
                                                <input type="hidden" name="id" value="{{$tank->id}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum oil height</label>
                                            <div class="col-xs-6">
                                                <input type="text" name="maximum_oil_height" value="{{$tank->maximum_oil_height}}" class="form-control" placeholder="enter maximum oil height" required >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum storage capacity (L)</label>
                                            <input type="text" class="form-control" value="{{$tank->maximum_storage_capacity}}" name="maximum_storage_capacity" required >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Non recoverable amount (air)</label>
                                            <input type="text" class="form-control" name="non_recoverable_amount" value="{{$tank->non_recoverable_amount}}" required >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">the amount of oil in the air (L)</label>
                                            <input type="text" class="form-control" name="the_amount_of_oil_in_the_air" required value="{{$tank->the_amount_of_oil_in_the_air}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">MT (MT)</label>
                                            <input type="text" class="form-control" name="mt" required value="{{$tank->mt}}">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success">Update</button>
                                        <a href="{{url('station')}}"><button type="button" class="btn">Cancel</button></a>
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