@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cubes float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.maintenance_type')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('maintenance_type')}}">Maintenance Type</a></li>
    <li class="breadcrumb-item active">New Maintenance Type</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Add Maintenance Type</h3>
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
                            <form  method="post" class="form-horizontal" action="{{url('maintenance_type')}}" enctype="multipart/form-data">
                                {{ csrf_field() }}
{{--                                <input type="hidden" value="{{$maintenance->id}}" name="maintenance_id">--}}
                                <div class="row card-body">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Name</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="name" required 
                                                        class="form-control" placeholder="Name"
                                                        value="{{ old('name') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Icon</label>
                                            <input type="file" onchange="uploadImage(event)" data-width="100" data-height="100"  id="icon" name="icon" class="form-control"  accept=".png, .jpg, .jpeg">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Description</label>
                                            <textarea class="form-control" name="description" rows="5"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-success">Save</button>
                                        <a href="{{url('maintenance_type')}}"><button type="button" class="btn btn-secondary">Back</button></a>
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
        function uploadImage(event){
            var defaultSize =  $(event.target).data('size')
            var width =  $(event.target).data('width')
            var height =  $(event.target).data('height')
            let input = event.target
            var that = this;
            if (input.files && input.files[0]) {
                var img = new Image();
                var size= input.files[0].size/1024/1024
                img.onload = function(e) {
                    if (this.width == width && this.height == height && size < defaultSize) {
                        var reader = new FileReader()
                        reader.onload = (e) => {
                            that.data.image = e.target.result
                            that.error.file = ''
                        };
                        reader.readAsDataURL(input.files[0])
                    }else {
                        $.dialog({
                            title: 'Image Size and Dimensions',
                            content: 'Image size must be less than '+ defaultSize +' MB <br>And Dimensions: ' + width + 'x' + height + ' px'
                        })
                    }
                };
                img.src = _URL.createObjectURL(input.files[0]);
            }
        }
    </script>
@endsection