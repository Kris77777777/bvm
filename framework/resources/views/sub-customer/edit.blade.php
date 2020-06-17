@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('customers/'.$data->customer_id.'/edit#sub-customer-tab')}}">Sub Customer</a></li>
    <li class="breadcrumb-item active">Edit Sub Customer</li>
@endsection
@section('extra_css')
    <style>
        .custom .nav-link.active {

            background-color: #3CB371 !important;
            color: white;
        }
    </style>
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
                    <h3 class="card-title">Edit Sub Customer</h3>
                </div>
                <div class="card-body">
                    <form method="post" class="form-horizontal" action="{{url('/customers/sub-customer/'.$data->id.'/update')}}"
                          enctype="multipart/form-data">
                        @csrf
                        <p>The<b style="color:red;">*</b> field are required</p>
                        <div class="tab-content">
                            <div class="row card-body">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {{--                                {!! Form::label('first_name', __('fleet.firstname'), ['class' => 'form-label']) !!}--}}
                                        <label>Sub Customer Name<h style="color: red">*</h></label>
                                        {!! Form::text('name',$data->name ,['class' => 'form-control','required']) !!}
                                        <input type="hidden" value="{{$data->customer_id}}" name="customer_id">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {{--                                {!! Form::label('phone',__('fleet.phone'), ['class' => 'form-label']) !!}--}}
                                        <label>Phone<h style="color: red">*</h></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                            </div>
                                            {!! Form::number('phone', $data->phone,['class' => 'form-control','required']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {{--                                {!! Form::label('email', __('fleet.email'), ['class' => 'form-label']) !!}--}}
                                        <label>Email<h style="color:red">*</h></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                            </div>
{{--                                            {!! Form::email('email', $data->email,['class' => 'form-control','required']) !!}--}}
                                           <input type="email" name="email" value="{{$data->email}}" required pattern="[a-zA-Z0-9.-_]{1,}@[a-zA-Z.-]{2,}[.]{1}[a-zA-Z]{2,}" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Password</label>&nbsp;<i>(fill this text box if you need to change password)</i>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                            </div>
                                            <input type="password" name="password" id="password" class="form-control">
                                        </div>
                                        <input type="checkbox" onclick="myFunction()">&nbsp;Show Password
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Customer No<h style="color:red">*</h></label>
                                        <div class="input-group">
                                            <input type="text" name="customer_no" class="form-control" value="{{$data->customer_no}}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {{--                                {!! Form::label('address',__('fleet.address'), ['class' => 'form-label']) !!}--}}
                                        <label>Address<h style="color:red">*</h></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
                                            </div>
                                            {!! Form::textarea('address', $data->address,['class' => 'form-control','size'=>'30x2','required']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {{--                                {!! Form::label('gender', __('fleet.gender') , ['class' => 'form-label']) !!}<br>--}}
                                        <label>Gender<h style="color:red">*</h></label><br>
                                        <input type="radio" name="gender" class="flat-red gender" value="male"
                                               @if($data->gender == 'male') checked @endif required> @lang('fleet.male')<br>
                                        <input type="radio" name="gender" class="flat-red gender"
                                               value="female"  @if($data->gender == 'female') checked @endif required> @lang('fleet.female')
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success">Save</button>&nbsp;
                                <a href="{{url('customers/'.$data->customer_id.'/edit#sub-customer-tab')}}">
                                    <button type="button" class="btn btn-secondary">Back</button>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section("script")
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script>
        function myFunction() {
            var x = document.getElementById("password");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>
@endsection
