@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cubes float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.maintenance_type')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('maintenance_type')}}">Maintenance Edit</a></li>
    <li class="breadcrumb-item active">Edit Maintenance</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success" >
                <div class="card-header">
                    <h3 class="card-title">Edit Maintenance</h3>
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
                    <div class="tab-content">
                        <div class="tab-pane active" id="info-tab">
                            <p>The<b style="color:red;">*</b> field are required</p>
                            <form  method="post" class="form-horizontal" action="{{url('maintenance_type\update')}}" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Name</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="name" value="{{$maintenance_type->name}}" required class="form-control" placeholder="enter trip issue name">
                                                <input type="hidden" name="id" value="{{$maintenance_type->id}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Logo</label>
                                            <input type="file" name="icon" class="form-control" id="icon" onchange='openFile(event)' required  accept=".png, .jpg, .jpeg"><br>
                                            @if($maintenance_type->icon != null)
                                                <img src="{{URL::to('./uploads')}}/{{$maintenance_type->icon}}" class="img-thumbnail" style='width: 70px;height: 70px;' id="show">
                                                <input type="hidden" name="old_icon" value="{{$maintenance_type->icon}}" id='old_icon'>
                                            @else
                                                <img src="{{ asset("img/issue_image.jpg")}}" class="img-thumbnail" id ="show" height="70px" width="70px">
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Description</label>
                                            <textarea class="form-control" name="description" rows="5">{{$maintenance_type->description}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success">Save</button>
                                        <a href="{{url('#')}}"><button type="button" class="btn btn-secondary">Back</button></a>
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
        var openFile = function(event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function(){
                var dataURL = reader.result;
                var output = document.getElementById('show');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        };
    </script>
@endsection