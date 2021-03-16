@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .custom .nav-link.active {
            background-color: #3CB371 !important;
            color: inherit;
        }
    </style>
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-wrench float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.discharge')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url("/discharge")}}">Discharge</a></li>
    <li class="breadcrumb-item active">Edit Discharge</li>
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
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Edit Discharge</h3>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane active">
                            <form  method="post" class="form-horizontal" id="should_and_should_not_do_form" action="{{url('discharge\update')}}" enctype="multipart/form-data">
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
                                        <p>The<b style="color:red;">*</b> field are required</p>
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="english-tab">
                                                <input type="hidden" name="id" value="{{$data->id}}">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="col-xs-5 control-label">Description</label><b style="color: red">*</b>
                                                        <div class="col-xs-6">
                                                            <input type="text" name="description" value="{{$data->description}}" required class="form-control" placeholder="Enter Description">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="khmer-tab">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="col-xs-5 control-label">Description</label><b style="color: red">*</b>
                                                            <div class="col-xs-6">
                                                                <input type="text" name="description_kh" value="{{$data->description_kh}}" required class="form-control" placeholder="Enter Description">
                                                            </div>
                                                        </div>
                                                    </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <label>Image</label>
                                        <input type="file" name="image" class="form-control"
                                               id="image" onchange='openFile(event)'
                                               accept=".png, .jpg, .jpeg"><br>
                                        @if($data->image != null)
                                            <img src="{{URL::to('./uploads')}}/{{$data->image}}"
                                                 class="img-thumbnail" style='width: 70px;height: 70px;'
                                                 id="show">
                                            <input type="hidden" name="image_hidden"
                                                   value="{{$data->image}}" id='hidden'>
                                        @else
                                            <img src="{{ asset("img/no-user.jpg")}}" class="img-thumbnail"
                                                 id="show" height="70px" width="70px">
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Type</label><b style="color: red">*</b>
                                            <select name="type" id="type" class="form-control" required>
                                                <option value="should_do" @if($data->type == "should_do") selected @endif>- Should Do</option>
                                                <option value="should_not_do" @if($data->type == "should_not_do") selected @endif>- Should Not Do</option>
                                            </select>
                                            {{-- <input type="text" name="type" class="form-control" value="{{$data->type}}" required> --}}
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success" id="submitButton">Save</button>
                                        <a href="{{url('discharge')}}"><button type="button" class="btn btn-secondary">Back</button></a>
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

    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('#submitButton').click(function () {
                $(':required:invalid', '#should_and_should_not_do_form').each(function () {
                    var id = $('.tab-pane').find(':required:invalid').closest('.tab-pane').attr('id');

                    $('a[href="#' + id + '"]').tab('show');
                });
            });
        });
    </script>
@endsection
