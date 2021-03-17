@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-wrench float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.trip_issues')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('trip_issue')}}">Trip Issue</a></li>
    <li class="breadcrumb-item active">New Trip Issue</li>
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
            <div class="card card-success" id="creatProduct">
                <div class="card-header">
                    <h3 class="card-title">Add Trip Issue</h3>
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
                    <form method="post" id="trip_issue_form" class="form-horizontal" action="{{url('trip_issue\store')}}"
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
                                                    <label class="col-xs-5 control-label">Trip Issue Name</label><b
                                                            style="color: red">*</b>
                                                    <div class="col-xs-6">
                                                        <input type="text" name="name" required class="form-control"
                                                               placeholder="Enter name">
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
                                                        <input type="text" name="name_kh" required class="form-control"
                                                               placeholder="Enter name">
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
                                <input type="file" onchange="uploadImage(event)" data-width="100"
                                       data-height="100" id="icon" name="icon" class="form-control" required
                                       accept=".png, .jpg, .jpeg">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-xs-5 control-label">Noted</label>
                                <textarea class="form-control" name="noted" rows="5"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12 mt-4 mb-4">
                            <button type="submit" id="submitButton" class="btn btn-success">Save</button>
                            <a href="{{url('trip_issue')}}">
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
        function uploadImage(event) {
            var defaultSize = $(event.target).data('size')
            var width = $(event.target).data('width')
            var height = $(event.target).data('height')
            let input = event.target
            var that = this;
            if (input.files && input.files[0]) {
                var img = new Image();
                var size = input.files[0].size / 1024 / 1024
                img.onload = function (e) {
                    if (this.width == width && this.height == height && size < defaultSize) {
                        var reader = new FileReader()
                        reader.onload = (e) => {
                            that.data.image = e.target.result
                            that.error.file = ''
                        };
                        reader.readAsDataURL(input.files[0])
                    } else {
                        $.dialog({
                            title: 'Image Size and Dimensions',
                            content: 'Image size must be less than ' + defaultSize + ' MB <br>And Dimensions: ' + width + 'x' + height + ' px'
                        })
                    }
                };
                img.src = _URL.createObjectURL(input.files[0]);
            }
        }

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