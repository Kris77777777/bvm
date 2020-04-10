@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('province')}}">Province</a></li>
    <li class="breadcrumb-item active">New Province</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Add Province</h3>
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
                            <form  method="post" class="form-horizontal" action="{{url('province\store')}}" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Province Code</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="code" required class="form-control" placeholder="enter province code">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Province Name</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="name" required class="form-control" placeholder="enter province name" >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Noted</label>
                                            <textarea class="form-control" name="noted" rows="5"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success">Save</button>
                                        <a href="{{url('province')}}"><button type="button" class="btn btn-secondary">Cancel</button></a>
                                    </div>
                                </div>
                            </form>
                </div>
            </div>
        </div>
    </div>
@endsection