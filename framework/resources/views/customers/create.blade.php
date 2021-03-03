@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <h1>@lang('menu.customers')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("customers.index")}}">@lang('fleet.customers')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.add_new')</li>
@endsection
@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.6.0/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.6.0/dist/leaflet.js"></script>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.add_new')
                    </h3>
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
                    {!! Form::open(['route' => 'customers.store','files'=>true,'method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>First Name<h style="color: red">*</h></label>
                                {!! Form::text('first_name', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Last Name<h style="color: red">*</h></label>
                                {!! Form::text('last_name', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Phone<h style="color: red">*</h></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                    </div>
                                    {!! Form::text('phone', null, ['maxlength'=>"10", 'minlength'=>"8",'numberOnly'=>"true",'class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Email<h style="color:red">*</h></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                    </div>
                                  <input type="email" class="form-control" pattern="[a-zA-Z0-9.-_]{1,}@[a-zA-Z.-]{2,}[.]{1}[a-zA-Z]{2,}" 
                                        name="email" required value="{{ old('email') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Password<h style="color:red">*</h></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                    </div>
                                    <input type="password" name="password" class="form-control" required value="{{ old('password') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                        <div class="form-group">
                            <label>Confirm Password</label><b style="color: red">*</b>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
                                <input type="password" name="password_confirmation" class="form-control" required value="{{ old('password_confirmation') }}">
                            </div>
                        </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Customer No<h style="color:red">*</h></label>
                                <div class="input-group">
                                    <input type="text" name="customer_no" class="form-control" required value="{{ old('customer_no') }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Contract Number<h style="color:red">*</h></label>
                                <div class="input-group">
                                    {!! Form::text('contract_number', null,['class' => 'form-control']) !!}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('id_image','ID Card', ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <input type="file" name="id_image" class="form-control" accept=".png, .jpg, .jpeg">
                            </div>
                        </div>
                      
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('contract_expriy_date',"Contract Expriy Date", ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('contract_expriy_date', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('id_issued_date', __('fleet.issueDate'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('id_issued_date', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {!! Form::label('id_expiry_date', __('fleet.expirationDate'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('id_expiry_date', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Credit Term<h style="color: red">*</h></label>
                                {!! Form::text('credit_term', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Credit Limit<h style="color: red">*</h></label>
                                {!! Form::text('credit_limit', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
{{--                                {!! Form::label('gender', __('fleet.gender') , ['class' => 'form-label']) !!}<br>--}}
                                <label>Gender<h style="color:red">*</h></label><br>
                                <input type="radio" name="gender" class="flat-red gender" value="1"
                                       checked required> @lang('fleet.male')&nbsp;
                                <input type="radio" name="gender" class="flat-red gender"
                                       value="0" required> @lang('fleet.female')
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Address<h style="color:red">*</h></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
                                    </div>
                                    {!! Form::textarea('address', null,['class' => 'form-control','size'=>'30x4','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>BIlling Address<h style="color:red">*</h></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
                                    </div>
                                    {!! Form::textarea('billing_address', null,['class' => 'form-control','size'=>'30x4','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success">Save</button>&nbsp;
                            <a href="{{url('customers')}}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script type="text/javascript">
        $('#id_issued_date, #id_expiry_date, #contract_expriy_date').datepicker({
            todayHighlight: true,
            autoclose: true,
            format: 'dd-mm-yyyy'
        });
        
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });
    </script>
@endsection