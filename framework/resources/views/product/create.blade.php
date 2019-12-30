@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("vehicles.index")}}">@lang('fleet.vehicles')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.addVehicle')</li>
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
                    <h3 class="card-title">@lang('fleet.addVehicle')</h3>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="info-tab">
                            {!! Form::open(['url' => 'product\store','files'=>true, 'method'=>'post','class'=>'form-horizontal','id'=>'accountForm']) !!}
                            <div class="row card-body">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('productName', __('fleet.product_name'), ['class' => 'col-xs-5 control-label']) !!}
                                        <div class="col-xs-6">
                                            {!! Form::text('product_name', null,['class' => 'form-control','required']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('productCode', __('fleet.product_code'), ['class' => 'col-xs-5 control-label']) !!}
                                        <div class="col-xs-6">
                                            {!! Form::text('product_code', null,['class' => 'form-control','required']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        {!! Form::label('description', __('fleet.description'), ['class' => 'form-label']) !!}
                                        {!! Form::textarea('product_description',null,['class' => 'form-control']) !!}
                                    </div>
                                </div>
                                <div class="form-group">
                                    {!! Form::label('image', __('fleet.product_photo'), ['class' => 'form-label']) !!}
                                    {!! Form::file('product_image',null,['class' => 'form-control']) !!}
                                </div>
                                <div class="col-md-12">
                                    {!! Form::submit(__('fleet.saveProduct'), ['class' => 'btn btn-success']) !!}
                                </div>
                                {!! Form::close() !!}
                            </div>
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

    <script type="text/javascript">
        $(".add_udf").click(function () {
            // alert($('#udf').val());
            var field = $('#udf1').val();
            if(field == "" || field == null){
                alert('Enter field name');
            }
            else{
                $(".blank").append('<div class="row"><div class="col-md-8">  <div class="form-group"> <label class="form-label">'+ field.toUpperCase() +'</label> <input type="text" name="udf['+ field +']" class="form-control" placeholder="Enter '+ field +'" required></div></div><div class="col-md-4"> <div class="form-group" style="margin-top: 30px"><button class="btn btn-danger" type="button" onclick="this.parentElement.parentElement.parentElement.remove();">Remove</button> </div></div></div>');
                $('#udf1').val("");
            }
        });
    </script>
@endsection
