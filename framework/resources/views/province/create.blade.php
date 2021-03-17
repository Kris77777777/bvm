@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cubes float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.location_divisions')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('province')}}">Location Division</a></li>
    <li class="breadcrumb-item active">New Location Division</li>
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
                    <h3 class="card-title">Add Location Division</h3>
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
                    <form method="post" id="province_form" class="form-horizontal" action="{{url('province\store')}}"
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
                                <div class="tab-content">
                                    <p>The<b style="color:red;">*</b> field are required</p>
                                    <div class="tab-pane active" id="english-tab">
                                        <div class="row card-body">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="col-xs-5 control-label">Province Name</label><b
                                                            style="color: red">*</b>
                                                    <div class="col-xs-6">
                                                        <input type="text" name="name" required class="form-control"
                                                               placeholder="Enter province name">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="khmer-tab">
                                        <div class="row card-body">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="col-xs-5 control-label">Province Name</label><b
                                                            style="color: red">*</b>
                                                    <div class="col-xs-6">
                                                        <input type="text" name="name_kh" required class="form-control"
                                                               placeholder="Enter province name">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row card-body">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">Province Code</label><b
                                            style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="code" required class="form-control"
                                               placeholder="Enter province code">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">District<span style="color: red">*</span></label>
                                    <select id="district" name="district" class="form-control" 
                                            style="width: 100%" required>
                                        <option value="">-- Please Select District --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">District Code</label><b
                                            style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="district_code" required class="form-control"
                                               placeholder="Enter province code">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">Commune<span style="color: red">*</span></label>
                                    <select id="commune" name="commune" class="form-control" 
                                            style="width: 100%" required>
                                        <option value="">-- Please Select Commune --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">Commune Code</label><b
                                            style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="district_code" required class="form-control"
                                               placeholder="Enter province code">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">Noted</label>
                                    <textarea class="form-control" name="noted" rows="5"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <button type="submit" id="submitButton"class="btn btn-success">Save</button>
                                <a href="{{url('province')}}">
                                    <button type="button" class="btn btn-secondary">Cancel</button>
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
        $(document).ready(function() {
            $('#submitButton').click(function () {
                $(':required:invalid', '#province_form').each(function () {
                    var id = $('.tab-pane').find(':required:invalid').closest('.tab-pane').attr('id');

                    $('a[href="#' + id + '"]').tab('show');
                });
            });
        });
    </script>
@endsection