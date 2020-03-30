@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('station')}}">Station</a></li>
    <li class="breadcrumb-item active">Edit Station</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card card-warning" id="creatProduct">
                <div class="card-header">
                    <h3 class="card-title">Edit Station</h3>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="info-tab">
                            <form  method="post" class="form-horizontal" action="{{url('station\update')}}" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                {{--"--}}
                                {{--@submit.prevent="submit()--}}
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Code</label>
                                            <div class="col-xs-6">
                                                <input type="text" name="code" value="{{$station->code}}" required class="form-control" placeholder="Station Code">
                                                <input type="hidden" name="id" value="{{$station->id}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Name</label>
                                            <div class="col-xs-6">
                                                <input type="text" name="name" value="{{$station->name}}" class="form-control" placeholder="Station Name" required >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum Storage capacity (L)</label>
                                            <input type="number" class="form-control" value="{{$station->maximum_storage_capacity}}" name="maximum_storage_capacity" required >
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-warning">Save</button>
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
@section("script")
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
@endsection
