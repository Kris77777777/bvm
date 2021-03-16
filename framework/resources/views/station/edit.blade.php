@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-fire float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.stations')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('station')}}">Station</a></li>
    <li class="breadcrumb-item active">Edit Station</li>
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
    <div class="row" id="EditStation">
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
                    <form action="{{url('station/update')}}" method="POST">
                        @csrf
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
                                <div class="tab-content">
                                    <div class="tab-pane active" id="english-tab">
                                        <p>The<b style="color:red;">*</b> field are required</p>
                                        <div class="row card-body">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="col-xs-5 control-label">Station Name</label><b
                                                            style="color: red">*</b>
                                                    <div class="col-xs-6">
                                                        <input type="text" name="name" value="{{$station->name}}"
                                                               class="form-control" placeholder="Enter station name"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="khmer-tab">
                                        <p>The<b style="color:red;">*</b> field are required</p>
                                        <div class="row card-body">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="col-xs-5 control-label">Station Name</label><b
                                                        style="color: red">*</b>
                                                <div class="col-xs-6">
                                                    <input type="text" name="name_kh" value="{{$station->name_kh}}"
                                                           class="form-control" placeholder="Enter station name"
                                                           required>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-xs-5 control-label">Location Code</label><b style="color: red">*</b>
                                <div class="col-xs-6">
                                    <input type="text" name="code" value="{{$station->code}}" required
                                           class="form-control" placeholder="Enter location code">
                                    <input type="hidden" name="id" value="{{$station->id}}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-xs-5 control-label">Maximum Storage capacity (L)</label><b
                                        style="color: red">*</b>
                                <input type="number" id="maximum_storage_capacity" class="form-control"
                                       name="maximum_storage_capacity" value="{{$station->maximum_storage_capacity}}"
                                       required>
                            </div>
                        </div>
                            </div>
                            <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Station Type</label>
                                <select v-select2 multiple :data-id="id" name="station_type_id[]"
                                        v-model="station_type_id" class="form-control select2-station_type" required>
                                    @foreach($station_types as $station_type)
                                        <option value="{{$station_type->id}}"
                                                @if(in_array($station_type->id, $station->station_types->pluck('id')->toArray())) selected @endif>{{$station_type->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                            </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success">Save</button>
                            <a href="{{url('station')}}">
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
@section('script')
    <script>
        $(".select2-station_type")
            .select2({placeholder: 'Select Maintenance Types'})
            .on('select2:unselect', function (e) {
                maintenance_vue.removeMaintenanceType($(this).data('id'), e.params.data.id);
            });
    </script>
@endsection