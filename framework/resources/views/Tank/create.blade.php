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
                            <form  method="post" class="form-horizontal" action="{{url('tank\store')}}" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Product by airbag</label>
                                            <div class="col-xs-6">
                                                <input type="text" name="product_by_airbag" required class="form-control" placeholder="enter product by airbag">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum oil height</label>
                                            <div class="col-xs-6">
                                                <input type="text" name="maximum_oil_height" class="form-control" placeholder="enter maximum oil height" required >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum storage capacity (L)</label>
                                            <input type="text" class="form-control" name="maximum_storage_capacity" placeholder="enter maximum storage capacity" required >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Non recoverable amount (air)</label>
                                            <input type="text" class="form-control" name="non_recoverable_amount" placeholder="enter non recoverable amount" required >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">the amount of oil in the air (L)</label>
                                            <input type="text" class="form-control" name="the_amount_of_oil_in_the_air" placeholder="enter the amount of oil the air" required >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">MT (MT)</label>
                                            <input type="text" class="form-control" name="mt" required placeholder="enter mt">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success">Save</button>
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