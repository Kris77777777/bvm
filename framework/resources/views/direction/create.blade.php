@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url("/customers")}}">@lang('fleet.customers')</a></li>
    <li class="breadcrumb-item active">Add Direction</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Add Customer Direction</h3>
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
                    {!! Form::open(['url' => 'direction/add','method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
{{--                                {!! Form::label('name', __('fleet.direction_name'), ['class' => 'form-label']) !!}--}}
                                <label>Direction<h style="color:red">*</h></label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('descript', __('fleet.description'), ['class' => 'form-label']) !!}
                                <input type="text" class="form-control" name="description">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        {!! Form::submit(__('Add Direction'), ['class' => 'btn btn-success']) !!}
                        <a href="{{url("direction")}}"><button type="button" class="btn btn-secondary">Back</button></a>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>

@endsection