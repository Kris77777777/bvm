@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("customers.index")}}">@lang('fleet.customers')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.add_new')</li>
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
                    {!! Form::open(['route' => 'customers.store','method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('first_name', __('fleet.firstname'), ['class' => 'form-label']) !!}
                                {!! Form::text('first_name', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('last_name', __('fleet.lastname'), ['class' => 'form-label']) !!}
                                {!! Form::text('last_name', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('phone',__('fleet.phone'), ['class' => 'form-label']) !!}
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                    </div>
                                    {!! Form::number('phone', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('email', __('fleet.email'), ['class' => 'form-label']) !!}
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                    </div>
                                    {!! Form::email('email', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('password',__('fleet.password'), ['class' => 'form-label']) !!}
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                    </div>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Customer No</label>
                                <div class="input-group">
                                    <input type="text" name="customer_no" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('address',__('fleet.address'), ['class' => 'form-label']) !!}
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
                                    </div>
                                    {!! Form::textarea('address', null,['class' => 'form-control','size'=>'30x2']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('gender', __('fleet.gender') , ['class' => 'form-label']) !!}<br>
                                <input type="radio" name="gender" class="flat-red gender" value="1"
                                       checked> @lang('fleet.male')<br>
                                <input type="radio" name="gender" class="flat-red gender"
                                       value="0"> @lang('fleet.female')
                            </div>
                        </div>
                        </table>
                    </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success">Save</button>&nbsp;
                            <a href="{{url('customers')}}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                </div>
{{--                <div class="col-md-12">--}}
{{--                    <button type="submit" class="btn btn-success">Save</button>&nbsp;--}}
{{--                                            {!! Form::submit(__('fleet.add_new'), ['class' => 'btn btn-success']) !!}--}}
{{--                    <a href="{{url('customers')}}">--}}
{{--                        <button type="button" class="btn btn-info">Cancel</button>--}}
{{--                    </a>--}}
{{--                </div>--}}
{{--                <br>--}}
                                    {!! Form::close() !!}
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });
    </script>
@endsection