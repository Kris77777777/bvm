@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url("/product")}}">@lang('fleet.products')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.addProducts')</li>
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
            <div class="card card-success" id="creatProduct">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.addVehicle')</h3>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="info-tab">
                            <form method="post" class="form-horizontal" action="{{url('product\update')}}"
                                  enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <input type="hidden" name="id" value="{{$product->id}}" required>
                                <div class="row card-body">
                                    <p>The<b style="color:red;">*</b> field are required</p>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">@lang('fleet.product_name')</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" class="form-control" name="product_name" value="{{$product->name}}" placeholder="Name" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">@lang('fleet.product_code')</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" class="form-control" name="product_code"
                                                       placeholder="Code" value="{{$product->code}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">@lang('fleet.description')</label><b style="color: red">*</b>
                                            <textarea class="form-control" name="product_description"required>{{$product->description}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <td>
                                            <input type="file" name="product_image" class="form-control" id="product_image" onchange='openFile(event)'>
                                            @if($product->image != null)
                                                <img src="{{URL::to('./uploads')}}/{{$product->image}}" class="img-thumbnail" style='width: 70px;height: 70px;' id="show">
                                                <input type="hidden" name="image_hidden" value="{{$product->image}}" id='hidden'>
                                            @else 
                                                <img src="{{ asset("img/no-user.jpg")}}" class="img-thumbnail" id ="show" height="70px" width="70px">
                                            @endif
                                        </td>
                                    </div>
                                    <div class="col-md-12"></div>
                                    <br>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success" id="submit">@lang(('fleet.saveProduct'))</button>
                                        <a href="{{url('product')}}"><button type="button" class="btn btn-secondary">Back</button></a>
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
 //   function check(){
 //    var showed=document.getElementById('show').src;
 //    var path="http://localhost/BVM/bvm-backend/img/no-user.jpg"
 //    if(showed==path){
 //     alert('test');
 //    }
 //    else{
 //        var a= document.getElementById('show').src;
 //        document.getElementById('hidden').src=a;
 //    }
 // }
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/product/create.js')) }}"></script>
@endsection
