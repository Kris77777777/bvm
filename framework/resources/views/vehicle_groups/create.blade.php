@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-inbox float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.vehicle_group')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("vehicle_group.index")}}">@lang('fleet.vehicleGroup') </a></li>
    <li class="breadcrumb-item active">@lang('fleet.createGroup')</li>
@endsection
@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.createGroup')</h3>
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
                    <p>The<b style="color:red;">*</b> field are required</p>
                    {!! Form::open(['route' => 'vehicle_group.store','method'=>'post']) !!}
                    {!! Form::hidden('user_id',Auth::user()->id)!!}

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                {!! Form::label('name',__('fleet.groupName'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                {!! Form::text('name',null,['class'=>'form-control','required']) !!}
                            </div>
                        </div>
{{--                        <div class="col-md-6">--}}
{{--                            <div class="form-group">--}}
{{--                                {!! Form::label('description',__('fleet.description'), ['class' => 'form-label']) !!}--}}
{{--                                {!! Form::text('description',null,['class'=>'form-control']) !!}--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    </div>
                    <div class="row">
                        <div class="col-md-12">
{{--                            <div class="form-group">--}}
{{--                                {!! Form::label('note',__('fleet.note'), ['class' => 'form-label']) !!}--}}
{{--                                {!! Form::textarea('note',null,['class'=>'form-control','size'=>'30x3']) !!}--}}
{{--                            </div>--}}
                            <div class="form-group">
                                {!! Form::label('description',__('fleet.description'), ['class' => 'form-label']) !!}
                                {!! Form::textarea('description',null,['class'=>'form-control','size'=>'30x3']) !!}
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-3 mb-3">
                            {!! Form::submit(__('Save'), ['class' => 'btn btn-success']) !!}
                            <a href="{{route("vehicle_group.index")}}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>

    </div>
    </div>

@endsection