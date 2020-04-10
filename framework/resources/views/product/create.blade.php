@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('product')}}">@lang('fleet.products')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.newProduct')</li>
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
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <div class="tab-content">
                        <div class="tab-pane active" id="info-tab">
                            <form  method="post" class="form-horizontal" action="{{url('product\store')}}" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                @include('product.form')
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section("script")
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/product/create.js')) }}"></script>
@endsection
