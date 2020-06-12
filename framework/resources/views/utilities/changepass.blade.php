@extends('layouts.app')
@section("breadcrumb")
<li class="breadcrumb-item active">@lang('fleet.change_details')</li>

@endsection
@section('content')


<div class="row">
<div class="col-md-12">
<div class="card card-success">
                <div class="card-header">
                  <h3 class="card-title">@lang('fleet.change_details') : <strong>{{ $user_data->name}}</strong></h3></div>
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
<input type="hidden" value="{{request()->get('error')}}" id="error">
{{--{{$error}}--}}
{!! Form::open(array("url"=>"change-details/".$user_data->id,'files'=>true))!!}
<input type="hidden" name="id" value="{{ $user_data->id}}">
<div class="row">
<div class="col-md-6">
<div class="form-group">
{!! Form::label('name',__('fleet.name'),['class'=>"form-label"]) !!}
{!! Form::text('name',$user_data->name,['class'=>"form-control",'required']) !!}
</div>
</div>
<div class="col-md-6">
<div class="form-group">
{!! Form::label('email',__('fleet.email'),['class'=>"form-label"]) !!}
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text"><i class="fa fa-envelope"></i></span></div>
{!! Form::email('email',$user_data->email,['class'=>"form-control",'required']) !!}
</div>
</div>
</div>
<div class="col-md-6">
 <div class="form-group">
 {!! Form::label('image', __('fleet.picture'), ['class' => 'form-label']) !!}
@if($user_data->user_type == "D" && $user_data->getMeta('driver_image') != null)
@if(starts_with($user_data->getMeta('driver_image'),'http'))
@php($src = $user_data->getMeta('driver_image'))
@else
@php($src=url('uploads/'.$user_data->getMeta('driver_image')))
@endif
<a href="{{ $src }}" target="_blank">View</a>

@elseif($user_data->user_type != "D" && $user_data->getMeta('profile_image') != null)
<a href="{{ asset('uploads/'.$user_data->getMeta('profile_image')) }}" target="_blank">View
</a>
@elseif($user_data->user_type == "C" && $user_data->getMeta('profile_pic') != null)
@if(starts_with($user_data->getMeta('profile_pic'),'http'))
@php($src = $user_data->getMeta('profile_pic'))
@else
@php($src=url('uploads/'.$user_data->getMeta('profile_pic')))
@endif
<a href="{{ $src }}" target="_blank">View
</a>
@endif
<br>
 {!! Form::file('image',null,['class' => 'form-control']) !!}
 </div>
</div>
<div class="col-md-6">
<div class="form-group">
{!! Form::label('language',__('fleet.language'),['class'=>"form-label"]) !!}
<select id='language' name='language' class="form-control" required>
<option value="">-</option>
@if(Auth::user()->getMeta('language')!= null)
@php ($language = Auth::user()->getMeta('language'))
@else
@php($language = Hyvikk::get("language"))
@endif
@foreach($languages as $lang)
@php($l = explode('-',$lang))
@if($language == $lang)

<option value="{{$lang}}" selected> {{$l[0]}}</option>
@else
<option value="{{$lang}}" > {{$l[0]}} </option>
@endif

@endforeach
 </select>
</div>
</div>
<div class="form-group">

<input type="submit" id="submit_form" class="form-control btn btn-success"  value="@lang('fleet.change_details')" />
</div>
</div>
{!! Form::close()!!}

</div>
</div>
</div>
</div>

<div class="row">
<div class="col-md-12">
<div class="card card-success">
                <div class="card-header">
                  <h3 class="card-title">@lang('fleet.change_password') : <strong>{{ Auth::user()->name}}</strong> </h3></div>
<div class="card-body">
    @if (session('password_error'))
        <input type="hidden" value=" {{ session('password_error') }}" id="password_error">
    @endif
{!! Form::open(array("url"=>"changepassword/".Auth::user()->id))!!}
<input type="hidden" name="id" value="{{ Auth::user()->id}}">
<div class="row">
<div class="col-md-6">
<div class="form-group">
{!! Form::label('password',__('fleet.password'),['class'=>"form-label"]) !!}
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text"><i class="fa fa-lock"></i></span></div>
<input type="password" name="password" class="form-control" required>
</div>

</div>
</div>
</div>
<div class="row">
	<div class="col-md-3">
<div class="form-group">

<input type="submit"  class="form-control btn btn-success"  value="@lang('fleet.change_password')" />
</div>
{!! Form::close()!!}
</div>
</div>
</div>
</div>
</div>
</div>

@endsection
@section('script')
    <script type="text/javascript">
        $("#submit_form").on("click", function () {
            var error= document.getElementById('error').value;
            if(error) {
                $.confirm({
                    title: 'Message!',
                    content: error,
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
            }
        });
        var status= document.getElementById('password_error').value;
        if(status) {
            $.confirm({
                title: 'Message!',
                content: status,
                type: 'orange',
                typeAnimated: true,
                buttons: {
                    close: {
                        text: 'Close',
                    },
                }
            });
        }
    </script>
@endsection