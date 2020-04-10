@extends('layouts.app')
@section("breadcrumb")
<li class="breadcrumb-item">{{ link_to_route('vehicle-types.index', __('fleet.vehicle_types'))}}</li>
<li class="breadcrumb-item active">@lang('fleet.add_vehicle_type')</li>
@endsection
@section('content')

<div class="row">
        <div class="col-md-12">
           <div class="card card-success">
                 <div class="card-header">
              <h3 class="card-title">@lang('fleet.add_vehicle_type')</h3>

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
{!! Form::open(['route' => 'vehicle-types.store','method'=>'post']) !!}
<div class="row">
 <div class="form-group col-md-4">
 {!! Form::label('type', __('fleet.vehicle_type'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
 {!! Form::text('type', null,['class' => 'form-control','required']) !!}
 </div>


</div>
    <div class="row">
        <div class="form-group col-md-4">
            {!! Form::submit(__('fleet.save'), ['class' => 'btn btn-success']) !!}
            <a href="{{route("vehicle-types.index")}}"><button type="button" class="btn btn-secondary">Back</button></a>
        </div>
    </div>
</div>
<div class="card-footer">
{{--<div class="row">--}}
{{--<div class="form-group col-md-4">--}}
{{--{!! Form::submit(__('fleet.save'), ['class' => 'btn btn-success']) !!}--}}
{{--    <a href="{{route("vehicle-types.index")}}"><button type="button" class="btn btn-cancel">Back</button></a>--}}
{{--</div>--}}
{{--</div>--}}
</div>
{!! Form::close() !!}


            </div>
        </div>
    </div>
    @endsection
