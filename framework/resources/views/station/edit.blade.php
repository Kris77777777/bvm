@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('station')}}">Station</a></li>
    <li class="breadcrumb-item active">Edit Station</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Edit Station</h3>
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
                    <div class="tab-content">
                        <div class="tab-pane active" id="info-tab">
                            <p>The<b style="color:red;">*</b> field are required</p>
                            <form  method="post" class="form-horizontal" action="{{url('station\update')}}" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Code</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="code" value="{{$station->code}}" required class="form-control" placeholder="enter station code">
                                                <input type="hidden" name="id" value="{{$station->id}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Name</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="name" value="{{$station->name}}" class="form-control" placeholder="enter station name" required >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum Storage capacity (L)</label><b style="color: red">*</b>
                                            <input type="text" id="maximum_storage_capacity" class="form-control" name="maximum_storage_capacity"  value="{{$station->maximum_storage_capacity}}" required >
                                            @error('maximum_storage_capacity')
                                            <p style="color: red">*{{ $message }}(This field can input only number)</p>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success">Save</button>
                                        <a href="{{url('station')}}"><button type="button" class="btn btn-secondary">Back</button></a>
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