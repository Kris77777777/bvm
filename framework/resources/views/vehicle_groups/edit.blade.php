@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-inbox float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.vehicle_group')</h1>
    </div>
@endsection
@section("breadcrumb")
<li class="breadcrumb-item"><a href="{{ route("vehicle_group.index")}}">@lang('fleet.vehicleGroup')</a></li>
<li class="breadcrumb-item active">@lang('fleet.editGroup')</li>
@endsection
@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                  <h3 class="card-title">@lang('fleet.editGroup')</h3>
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
{!! Form::open(['route' => ['vehicle_group.update',$data->id],'method'=>'PATCH']) !!}
{!! Form::hidden('user_id',Auth::user()->id)!!}
{!! Form::hidden('id',$data->id)!!}

<div class="row">
  <div class="col-md-6">


    <div class="form-group">
     {!! Form::label('name',__('fleet.groupName'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
     {!! Form::text('name',$data->name,['class'=>'form-control','required']) !!}

    </div>
  </div>

</div>
    <div class="row">
        <div class="col-md-6">
{{--     <div class="form-group">--}}
{{--       {!! Form::label('note',__('fleet.note'), ['class' => 'form-label']) !!}--}}
{{--       {!! Form::textarea('note',$data->note,['class'=>'form-control','size'=>'30x2']) !!}--}}
{{--    </div>--}}

                <div class="form-group">
                    {!! Form::label('description',__('fleet.description'), ['class' => 'form-label']) !!}
                    {!! Form::textarea('description',$data->description,['class'=>'form-control','size'=>'30x2']) !!}
                </div>

  </div>
{{--    </div>--}}
</div>
<div class="row">
<div class="col-md-12">
{!! Form::submit(__('fleet.update'), ['class' => 'btn btn-success']) !!}
    <a href="{{route("vehicle_group.index")}}"><button type="button" class="btn btn-secondary">Back</button></a>
</div>
</div>
</div>

                </div>

            </div>
        </div>

@endsection
