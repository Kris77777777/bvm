@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cubes float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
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

                {{-- <div class="card-body">
                    <div class="nav-tabs-custom">
                        <ul class="nav nav-pills custom">
                            <li class="nav-item"><a class="nav-link active" href="#info-tab"
                                                    data-toggle="tab"> @lang('fleet.general_info') <i
                                            class="fa"></i></a></li>
                            @if(checkUserPermission($user_per, 'product-inventory-read'))
                                <li class="nav-item"><a class="nav-link" href="#inventory-tracking-tab"
                                                        data-toggle="tab"> Inventory Tracking <i
                                                class="fa"></i></a>
                                </li>
                            @endif
                        </ul>
                    </div>
                    <div class="tab-content">
                        <p>The<b style="color:red;">*</b> field are required</p>
                        <div class="tab-pane active" id="info-tab">
                            <form method="post" class="form-horizontal" action="{{url('product\update')}}"
                                  enctype="multipart/form-data" id="product_form">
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
                                    <div class="tab-pane active" id="english-tab">
                                        <input type="hidden" name="id" value="">
                                        <div class="row card-body">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="col-xs-5 control-label">@lang('fleet.product_name')</label><b
                                                            style="color: red">*</b>
                                                    <div class="col-xs-6">
                                                        <input type="text" class="form-control" name="product_name"
                                                               value="" placeholder="Name" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="khmer-tab">
                                        <div class="row card-body">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="col-xs-5 control-label">@lang('fleet.product_name')</label><b
                                                            style="color: red">*</b>
                                                    <div class="col-xs-5">
                                                        <input type="text" class="form-control" name="product_name_kh"
                                                               value="" placeholder="Name"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    </div>
                                </div>
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">@lang('fleet.price')</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="price" required value="" class="form-control" placeholder="Enter price">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">@lang('fleet.product_code')</label><b
                                                    style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" class="form-control" name="code"
                                                       placeholder="Code" value="" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Image</label>
                                            <input type="file" name="product_image" class="form-control"
                                                   id="product_image" onchange='openFile(event)'
                                                   accept=".png, .jpg, .jpeg"><br>
                                                <img src="#"
                                                     class="img-thumbnail" style='width: 70px;height: 70px;'
                                                     id="show">
                                                <input type="hidden" name="image_hidden"
                                                       value="" id='hidden'>
                                                <img src="{{ asset("img/no-user.jpg")}}" class="img-thumbnail"
                                                     id="show" height="70px" width="70px">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">@lang('fleet.description')</label>
                                            <textarea class="form-control"
                                                      name="product_description"></textarea>
                                        </div>
                                    </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-success"
                                            id="submitButton">Update</button>
                                    <a href="{{url('product')}}">
                                        <button type="button" class="btn btn-secondary">Back</button>
                                    </a>
                                </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane" id="inventory-tracking-tab">
                            <div class="row card-body">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <form action="{{ url('product/balance/store') }}" method="POST"
                                              id="product_inventory">
                                            @csrf
                                            <input type="hidden" name="product_id" value="">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <tbody>
                                                    <tr>
                                                        <th width="350px">Physical Stock</th>
                                                        <td>0.00</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="350px">Stock Booked for Delivery</th>
                                                        <td>0.00</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="350px">Available Stock</th>
                                                        <td>0.00</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="350px">Reserve Stock<b style="color:red;">*</b>
                                                        </th>
                                                        <td>
                                                            <div class="input-group mb-3">
                                                                <input type="number" class="form-control"
                                                                       id="reserve_stock"
                                                                       onkeydown="if (event.keyCode == 13) {event.preventDefault(); saveReserveStock()}"
                                                                       value=""
                                                                       readonly>
                                                                <div class="input-group-prepend"
                                                                        id="button_reserve_stock">
                                                                    <button class="btn btn-warning"
                                                                            type="button"
                                                                            onclick="clickedUpdateReserveStock()">
                                                                        Update
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th width="350px">Physical Stock Adjustment<b
                                                                    style="color:red;">*</b></th>
                                                        <td>
                                                            <input type="number" class="form-control" name="qty"
                                                                    value="{{old('qty')}}" required>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th width="350px">Adjustment Note<b style="color:red;">*</b></th>
                                                        <td>
                                                            <textarea rows="3" class="form-control"
                                                                        value="{{old('note')}}" name="note"
                                                                        required></textarea>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </form>
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-success"
                                                    form="product_inventory">Add New
                                            </button>
                                        </div>
                                        <br>
                                        <br>
                                        <label>Inventory Tracking List</label>
                                        <table class="table" id="data_table">
                                            <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Created Date</th>
                                                <th>Created By</th>
                                                <th>Latest Update</th>
                                                <th>In/Outs Qty</th>
                                                <th>Physical Stock</th>
                                                <th>Actual Stock</th>
                                                <th>Note</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tr>
                                                <td colspan="9999" class="text-center">No record</td>
                                            </tr>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}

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
                            {{-- <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-xs-5 control-label">@lang('fleet.product_code')</label><b style="color: red">*</b>
                                    <div class="col-xs-6">
                                        <input type="text" name="code" value="{{old('code')}}" required class="form-control" placeholder="Enter code" required >
                                    </div>
                                </div>
                            </div> --}}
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
