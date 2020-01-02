@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.products')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header with-border">
                    <h3 class="card-title">@lang('fleet.manage_products')
                        <a href="{{url("product/create")}}" class="btn btn-success">
                                @lang('fleet.new_product')
                        </a>
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-responsive display" id="data_table1"
                               style="padding-bottom: 35px; width: 100% !important">
                            <thead class="thead-inverse">
                            <tr>
                                <th>#</th>
                                <th style="width:20% !important;">@lang('fleet.product_image')</th>
                                <th style="width:20% !important;">@lang('fleet.product_name')</th>
                                <th style="width:20% !important;">@lang('fleet.product_code')</th>
                                <th style="width:20% !important;">@lang('fleet.description')</th>
                                <th style="width:20% !important;">@lang('fleet.action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $row)
                                <tr>
                                    <td>{{$row->id}}</td>
                                    <td>
                                    @if($row->image != null)
                                        <img src="{{URL::to('./uploads')}}/{{$row->image}}" style='width: 70px;height: 70px;'>
                                    @else
                                        <img src="{{ asset("img/no-user.jpg")}}" height="70px" width="70px">
                                    @endif
                                    </td>
                                    <td>{{$row->name}}</td>
                                    <td>{{$row->code}}</td>
                                    <td>{{$row->description}}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                                <a class="dropdown-item" href="{{ url("/product/".$row->id."/edit")}}">
                                                    <span aria-hidden="true" class="fa fa-edit" style="color: #f0ad4e;"></span> @lang('fleet.edit')
                                                </a>
                                                <a class="dropdown-item" href="{{url("/product/".$row->id."/destroy")}}" onclick="return confirm('Are your sure to delete your data')">
                                                    <span aria-hidden="true" class="fa fa-edit" style="color:#ff0000;"></span> @lang('fleet.delete')
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section("script")

    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <!-- bootstrap datepicker -->
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
@endsection