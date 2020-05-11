@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('station')}}">Station</a></li>
    <li class="breadcrumb-item active">New Station</li>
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
                    <h3 class="card-title">Add Station</h3>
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
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <div class="tab-content">
                        <div class="tab-pane active" id="english-tab">
                            <form method="post" class="form-horizontal" action="{{url('station\store')}}"
                                  enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Code</label><b
                                                    style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" value="{{old('code')}}" name="code"
                                                       class="form-control" placeholder="enter station code"
                                                       required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Name</label><b
                                                    style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="name" value="{{old('name')}}"
                                                       class="form-control" placeholder="enter station name"
                                                       required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum Storage capacity
                                                (L)</label><b style="color: red">*</b>
                                            <input type="number" value="{{old('maximum_storage_capacity')}}"
                                                   id="maximum_storage_capacity" class="form-control"
                                                   name="maximum_storage_capacity" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Station Type</label>
                                            <select v-select2 multiple :data-id="id" name="station_type_id[]"
                                                    class="form-control select2-station_type" required>
                                                @foreach($station_types as $station_type)
                                                    <option value="{{$station_type->id}}">{{$station_type->name}}</option>
                                                @endforeach
                                            </select>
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
                        <div class="tab-pane" id="khmer-tab">
                            <form method="post" class="form-horizontal" action="{{url('station\store')}}"
                                  enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Code</label><b
                                                    style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" value="{{old('code_kh')}}" name="code_kh"
                                                       class="form-control" placeholder="enter station code"
                                                       required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Name</label><b
                                                    style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="name_kh" value="{{old('name_kh')}}"
                                                       class="form-control" placeholder="enter station name"
                                                       required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum Storage capacity
                                                (L)</label><b style="color: red">*</b>
                                            <input type="number" value="{{old('maximum_storage_capacity_kh')}}"
                                                   id="maximum_storage_capacity" class="form-control"
                                                   name="maximum_storage_capacity_kh" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Station Type</label>
                                            <select v-select2 multiple :data-id="id_kh" name="station_type_id_kh[]"
                                                    class="form-control select2-station_type_kh" required
                                                    style="width: 100%">
                                                @foreach($station_types as $station_type)
                                                    <option value="{{$station_type->id}}">{{$station_type->name}}</option>
                                                @endforeach
                                            </select>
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
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(".select2-station_type_kh")
            .select2({placeholder: 'Select Maintenance Types'})
            .on('select2:unselect', function (e) {
                maintenance_vue.removeMaintenanceType($(this).data('id_kh'), e.params.data.id);
            });
        $(".select2-station_type")
            .select2({placeholder: 'Select Maintenance Types'})
            .on('select2:unselect', function (e) {
                maintenance_vue.removeMaintenanceType($(this).data('id'), e.params.data.id);
            });
    </script>
@endsection