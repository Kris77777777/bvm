@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <h1>@lang('menu.products')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('product')}}">@lang('fleet.products')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.newProduct')</li>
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
                    <h3 class="card-title">@lang('menu.addProduct')</h3>
                </div>
                <div class="card-body">
                    {{-- <form  method="post" class="form-horizontal" id="product_form" action="{{url('product\store')}}" enctype="multipart/form-data">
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
                                @include('product.form')
                        </div>
                        <div class="tab-pane" id="khmer-tab">
                            <div class="row card-body">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="col-xs-5 control-label">@lang('fleet.product_name')</label><b style="color: red">*</b>
                                        <div class="col-xs-6">
                                            <input type="text" name="name_kh" value="{{old('name_kh')}}" required class="form-control" placeholder="Enter name">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                        </div>
                    </div> --}}
                        <div class="row card-body">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">@lang('fleet.price')</label><b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="price" value="{{old('price')}}" required class="form-control" placeholder="Enter price">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">@lang('fleet.product_code')</label><b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="code" value="{{old('code')}}" required class="form-control" placeholder="Enter code" required >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Image</label>
                                <input type="file" name="image" class="form-control" value="{{old('image')}}"  accept=".png, .jpg, .jpeg">
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">@lang('fleet.description')</label>
                                    <textarea class="form-control" name="description" value="{{old('descript')}}" rows="5" v-model="product.description" ></textarea>
                                </div>
                            </div>
                        <div class="col-md-12 mt-3 mb-3">
                            <button type="submit" class="btn btn-success" id="submitButton">@lang(('fleet.saveProduct'))</button>
                            <a href="{{url('product')}}"><button type="button" class="btn btn-secondary">Back</button></a>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section("script")
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('#submitButton').click(function () {
                $(':required:invalid', '#product_form').each(function () {
                    var id = $('.tab-pane').find(':required:invalid').closest('.tab-pane').attr('id');

                    $('a[href="#' + id + '"]').tab('show');
                });
            });
        });
    </script>
@endsection
