@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
      <i class="nav-icon fa fa-cube float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.vendors')</h1>
    </div>
@endsection
@section("breadcrumb")
<li class="breadcrumb-item"><a href="{{ route("vendors.index")}}"> @lang('fleet.vendors') </a></li>
<li class="breadcrumb-item active">@lang('fleet.add_vendor')</li>
@endsection
@section('content')
<div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                  <h3 class="card-title">@lang('fleet.create_vendor')</h3>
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
{!! Form::open(['route' => 'vendors.store','files'=>true,'method'=>'post']) !!}
{!! Form::hidden('user_id',Auth::user()->id)!!}
<div class="row">
  <div class="col-md-6">
<div class="form-group">
 {!! Form::label('photo', __('fleet.picture'), ['class' => 'form-label']) !!}
<br>
{{-- {!! Form::file('photo',null,['class' => 'form-control','required']) !!}--}}
    <input type="file" class="form-control" name="photo" accept=".png, .jpg, .jpeg">
</div>
</div>

<div class="col-md-6">
  <div class="form-group">
 {!! Form::label('name',__('fleet.name'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
 {!! Form::text('name',null,['class'=>'form-control','required']) !!}
</div>
</div>

<div class="col-md-6">
  <div class="form-group">
   {!! Form::label('phone',__('fleet.phone'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
   <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text"><i class="fa fa-phone"></i></span></div>
   {!! Form::text('phone',null,['numberOnly' => 'true','minlength'=>"8",'maxlength' => "10",'class'=>'form-control','required']) !!}
  </div>

 </div>
</div>

<div class="col-md-6">
  <div class="form-group">
     {!! Form::label('email',__('Email'), ['class' => 'form-label']) !!}
     <div class="input-group mb-3">
    <div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-envelope"></i></span></div>
     {!! Form::email('email',null,['class'=>'form-control']) !!}
    </div>

  </div>
</div>

<div class="col-md-6">
      <div class="form-group">
        {!! Form::label('type', __('fleet.vendor_type'), ['class' => 'form-label']) !!}<b style="color:red;;">*</b>
        <div id="nothing">
          <select class="form-control" v-select2 required onchange="select_type()" id="type" name="type" style="width: 100%">
            @foreach($vendor_types as $type)
            <option value="{{$type}}">{{$type}}</option>
            @endforeach
          </select>
        </div>
      </div>
</div>

<div class="col-md-6">
      <div class="form-group">
     {!! Form::label('website',__('fleet.website'), ['class' => 'form-label']) !!}
     {!! Form::text('website',null,['class'=>'form-control']) !!}

    </div>
</div>

<div class="col-md-6">
   <div class="form-group">
   {!! Form::label('address1',__('fleet.address1'), ['class' => 'form-label']) !!}<b style="color:red;">*</b>
   <div class="input-group mb-3">
  <div class="input-group-prepend">
  <span class="input-group-text"><i class="fa fa-address-book-o" aria-hidden="true"></i></span></div>
   {!! Form::text('address1',null,['class'=>'form-control','required']) !!}
  </div>

 </div>
</div>

<div class="col-md-6">
  <div class="form-group">
    {!! Form::label('address2',__('fleet.address2'), ['class' => 'form-label']) !!}
    <div class="input-group mb-3">
      <div class="input-group-prepend">
        <span class="input-group-text"><i class="fa fa-address-book-o" aria-hidden="true"></i></span></div>
           {!! Form::text('address2',null,['class'=>'form-control']) !!}
    </div>

  </div>
</div>

<div class="col-md-6">

{{--          <div class="form-group">--}}
{{--           {!! Form::label('city',__('fleet.city'), ['class' => 'form-label']) !!}<b style="color: red">*</b>--}}
{{--           {!! Form::text('city',null,['class'=>'form-control','required']) !!}--}}
{{--         </div>--}}
    <div class="form-group">
        {!! Form::label('province',__('fleet.province'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
        <select id="province" name="province" v-select2 class="form-control" style="width: 100%" required>
            @foreach($provinces as $province )
                <option value="">-</option>
                <option value="{{$province->name}}">{{$province->name}}</option>
            @endforeach
        </select>
    </div>
{{--         <div class="form-group">--}}
{{--           {!! Form::label('province',__('fleet.province'), ['class' => 'form-label']) !!}--}}
{{--           {!! Form::text('province',null,['class'=>'form-control']) !!}--}}
{{--         </div>--}}

  </div>
  <div class="col-md-6">
      <div class="form-group">
   {!! Form::label('note',__('fleet.note'), ['class' => 'form-label']) !!}
   {!! Form::textarea('note',null,['class'=>'form-control','size'=>'30x4']) !!}
   </div>
</div>
</div>
{{--<hr>--}}
{{--<div class="row">--}}
{{--  <div class="form-group col-md-6">--}}
{{--   {!! Form::label('udf1',__('fleet.add_udf'), ['class' => 'col-xs-5 control-label']) !!}--}}
{{--   <div class="row">--}}
{{--     <div class="col-md-8">--}}
{{--      {!! Form::text('udf1', null,['class' => 'form-control']) !!}--}}
{{--     </div>--}}
{{--     <div class="col-md-4">--}}
{{--       <button type="button" class="btn btn-info add_udf"> @lang('fleet.add')</button>--}}
{{--     </div>--}}
{{--   </div>--}}
{{--  </div>--}}
{{--</div>--}}
{{--  <div class="blank"></div>--}}
    <div class="blank"></div>
<div class="row">
<div class="col-md-12">
{!! Form::submit(__('Save'), ['class' => 'btn btn-success']) !!}
    <a href="{{url("vendors")}}"><button type="button" class="btn btn-secondary">Back</button></a>

</div>
</div>
</div>

                </div>

            </div>
        </div>

@endsection

@section("script")
<script>
  function select_type(val){
    var type=$("#type option:selected").text();
    if(type=="Add New"){
      $("#nothing").empty();
      $("#nothing").html('{!! Form::text('type',null,['class' => 'form-control','required']) !!}');
    }
  }
</script>
<script type="text/javascript">
    $("#type").select2({placeholder: 'Select type'});
    $("#province").select2({placeholder: 'Select province'});
  $(".add_udf").click(function () {
    // alert($('#udf').val());
    var field = $('#udf1').val();
    if(field == "" || field == null){
        $.confirm({
            title: 'Message!',
            content: 'Enter field name',
            type: 'orange',
            typeAnimated: true,
            buttons: {
                close: {
                    text: 'close',
                },
            }
        });
    }
    else{
      $(".blank").append('<div class="row"><div class="col-md-8">  <div class="form-group"> <label class="form-label">'+ field.toUpperCase() +'</label> <input type="text" name="udf['+ field +']" class="form-control" placeholder="Enter '+ field +'" required></div></div><div class="col-md-4"> <div class="form-group" style="margin-top: 30px"><button class="btn btn-danger" type="button" onclick="this.parentElement.parentElement.parentElement.remove();">Remove</button> </div></div></div>');
      $('#udf1').val("");
    }
  });
</script>
@endsection