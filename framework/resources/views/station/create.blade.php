@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-fire float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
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
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Premise Type<h style="color:red">*</h></label>
                                        <select name="premise_type" id="premise_type" class="form-control" style="width: 100%" required>
                                        <option value="">-- Please Select --</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Maximum DO Storage</label>
                                        <input type="number" name="max_storage" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>DO Storage Type<h style="color:red">*</h></label><br>
                                        <input type="radio" name="storage_type" class="flat-red" value="1"
                                               checked required> Underground&nbsp;
                                        <input type="radio" name="storage_type" class="flat-red"
                                               value="0" required> Floated
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Maximum EA92 Storage</label>
                                        <input type="number" name="maximum_ea_storage" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>EA92 Storage Type<h style="color:red">*</h></label><br>
                                        <input type="radio" name="ea_storage_type" class="flat-red" value="1"
                                               checked required> Underground&nbsp;
                                        <input type="radio" name="ea_storage_type" class="flat-red"
                                               value="0" required> Floated
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Maximum EA95 Storage</label>
                                        <input type="number" name="max_ea_storage" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>EA95 Storage Type<h style="color:red">*</h></label><br>
                                        <input type="radio" name="ea_type" class="flat-red" value="1"
                                               checked required> Underground&nbsp;
                                        <input type="radio" name="ea_type" class="flat-red"
                                               value="0" required> Floated
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Division Code<h style="color:red">*</h></label>
                                        <input type="number" name="division_code" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Distance<h style="color:red">*</h></label>
                                        <input type="number" name="distance" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Customer ID<h style="color:red">*</h></label>
                                        <input type="text" name="customer_id" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Station Contact Number<h style="color:red">*</h></label>
                                        <input type="number" name="station_num" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Route</label>
                                        <select name="route" id="route" class="form-control" style="width: 100%">
                                        <option value="">-- Please Select --</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Mission Allowances<h style="color:red">*</h></label>
                                        <input type="number" name="mission_allow" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mt-3">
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
    <script type="text/javascript">
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });
    </script>
@endsection