@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <h1>@lang('menu.stations')</h1>
    </div>
@endsection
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
                        <form method="post" id="station_form" class="form-horizontal" action="{{url('station\store')}}"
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
                                            <label class="col-xs-5 control-label">Station Name</label><b
                                                    style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="name" value="{{old('name')}}"
                                                       class="form-control" placeholder="Enter station name"
                                                       required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="khmer-tab">
                                <div class="row card-body">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Name</label><b
                                                    style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="name_kh" value="{{old('name_kh')}}"
                                                       class="form-control" placeholder="Enter name"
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
                                    <label class="col-xs-5 control-label">Location Code</label><b
                                            style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" value="{{old('code')}}" name="code"
                                               class="form-control" placeholder="Enter location code"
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
                                           name="maximum_storage_capacity" required placeholder="Enter maximum storage capacity">
                                </div>
                            </div>
                            </div>
                            <div class="row">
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
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" id="submitButton" class="btn btn-success">Save</button>
                                    <a href="{{url('station')}}">
                                        <button type="button" class="btn btn-secondary">Back</button>
                                    </a>
                                </div>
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
    <script>
        $(document).ready(function() {
            $('#submitButton').click(function () {
                $(':required:invalid', '#station_form').each(function () {
                    var id = $('.tab-pane').find(':required:invalid').closest('.tab-pane').attr('id');

                    $('a[href="#' + id + '"]').tab('show');
                });
            });
        });
    </script>
@endsection