@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-wrench float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.trip_issues')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('trip_issue')}}">Trip Issue</a></li>
    <li class="breadcrumb-item active">Edit Trip Issue</li>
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
                    <h3 class="card-title">Edit Trip Issue</h3>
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
                    <form method="post" class="form-horizontal" id="trip_issue_form" action="{{url('trip_issue\update')}}"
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
                                                    <label class="col-xs-5 control-label">Trip Issue Name</label><b
                                                            style="color: red">*</b>
                                                    <div class="col-xs-6">
                                                        <input type="text" name="name" value="{{$trip_issue->name}}"
                                                               required class="form-control"
                                                               placeholder="Enter trip issue name">
                                                        <input type="hidden" name="id" value="{{$trip_issue->id}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="khmer-tab">
                                        <div class="row card-body">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="col-xs-5 control-label">Trip Issue Name</label><b
                                                            style="color: red">*</b>
                                                    <div class="col-xs-6">
                                                        <input type="text" name="name_kh"
                                                               value="{{$trip_issue->name_kh}}" required
                                                               class="form-control" placeholder="Enter trip issue name">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Icon</label><b
                                        style="color: red">*</b>
                                <input type="file" name="icon" class="form-control" id="icon" onchange='openFile(event)'
                                       accept=".png, .jpg, .jpeg"><br>
                                @if($trip_issue->icon != null)
                                    <img src="{{URL::to('./uploads')}}/{{$trip_issue->icon}}" class="img-thumbnail"
                                         style='width: 70px;height: 70px;' id="show">
                                    <input type="hidden" name="old_icon" value="{{$trip_issue->icon}}" id='old_icon'>
                                @else
                                    <img src="{{ asset("img/issue_image.jpg")}}" class="img-thumbnail" id="show"
                                         height="70px" width="70px">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-xs-5 control-label">Noted</label>
                                <textarea class="form-control" name="noted" rows="5">{{$trip_issue->noted}}</textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" id="submitButton" class="btn btn-success">Save</button>
                            <a href="{{url('/trip_issue')}}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section("script")
    <script type="text/javascript">
        var openFile = function (event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function () {
                var dataURL = reader.result;
                var output = document.getElementById('show');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        };

        $(document).ready(function() {
            $('#submitButton').click(function () {
                $(':required:invalid', '#trip_issue_form').each(function () {
                    var id = $('.tab-pane').find(':required:invalid').closest('.tab-pane').attr('id');

                    $('a[href="#' + id + '"]').tab('show');
                });
            });
        });
    </script>
@endsection





