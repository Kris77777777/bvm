@extends('layouts.app')
@section("breadcrumb")
<li class="breadcrumb-item">{{ link_to_route('vehicle-types.index', __('fleet.vehicle_types'))}}</li>
<li class="breadcrumb-item active">@lang('fleet.edit_vehicle_type')</li>
@endsection
@section('content')

<div class="row">
        <div class="col-md-12">
          <div class="card card-success">
                 <div class="card-header">
              <h3 class="card-title">@lang('fleet.edit_vehicle_type')</h3>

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
{!! Form::open(['route' => ['vehicle-types.update',$vehicle_type->id],'method'=>'PATCH']) !!}
{!! Form::hidden('id',$vehicle_type->id) !!}
{!! Form::hidden('old_type',strtolower(str_replace(' ','',$vehicle_type->type))) !!}
<div class="row">
 <div class="form-group col-md-4">
 {!! Form::label('type',  __('fleet.vehicle_type'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
 {!! Form::text('type', $vehicle_type->type,['class' => 'form-control','required']) !!}
 </div>
</div>
<div class="form-group">
{!! Form::submit(__('fleet.update'), ['class' => 'btn btn-success']) !!}
    <a href="{{route("vehicle-types.index")}}"><button type="button" class="btn btn-secondary">Back</button></a>
</div>
{!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>

    @endsection