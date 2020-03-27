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
                                    {!! Form::password('password',['class' => 'form-control','required']) !!}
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
                                <label>Customer No</label>
                                <div class="input-group">
                                   <input type="text" class="form-control" required>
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
                        <div class="col-md-12">
                            <b>Delivery Location Address</b>&nbsp;<input type="button" class="btn btn-success" value="Add New">
                            <hr>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-bordered table-striped">
                                <tr class="header">
                                    <th>No</th>
                                    <th>Location Code</th>
                                    <th>Client No</th>
                                    <th>Client No Shortcut</th>
                                    <th>Sub Client</th>
                                    <th>Province</th>
                                    <th>Action</th>
                                </tr>
{{--                                @foreach($products as $key => $product)--}}
                                    <tr>
{{--                                        <td>{{ $products->firstItem() + $key }}</td>--}}
                                        <td>test</td>
                                        <td>test</td>
                                        <td>test</td>
                                        <td>test</td>
                                        <td>test</td>
                                        <td>test</td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-info dropdown-toggle"
                                                        data-toggle="dropdown">
                                                    <i class="fa fa-cog"></i>
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu custom" role="menu">
                                                    <a href="#" class="dropdown-item">
                                                        <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                        Edit
                                                    </a>
                                                    <a class="dropdown-item" data-id="" data-toggle="modal" data-target="#deleteModal">
                                               <span aria-hidden="true" class="fa fa-trash"
                                                     style="color: #dd4b39"></span>
                                                        Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <div id="deleteModal" class="modal fade" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Delete</h4>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure to delete Deliver Location Address?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button id="del_btn" class="btn btn-danger" type="button"
                                                            data-id=""
                                                            data-recordid="">Delete
                                                    </button>
                                                    <button type="button" class="btn btn-default"
                                                            data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
{{--                                @endforeach--}}
                            </table>
                        </div>
{{--                        <div class="col-md-6">--}}
{{--                            <div class="form-group">--}}
{{--                                <label>@lang('fleet.customer_location_address')</label><br>--}}
{{--                                <a href="{{url('customers/location')}}">--}}
{{--                                    <button type="button" class="btn btn-primary">@lang('fleet.add_customer_location')</button>--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success">Save </button>&nbsp;
                            <a href="{{url('customers')}}"><button type="button" class="btn btn-info">Cancel</button></a>
{{--                        {!! Form::submit(__('fleet.add_new'), ['class' => 'btn btn-success']) !!}--}}
                    </div>
{{--                    {!! Form::close() !!}--}}
                </div>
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