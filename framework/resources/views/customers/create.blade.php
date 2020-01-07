@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("customers.index")}}">@lang('fleet.customers')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.add_new')</li>
@endsection
@section('content')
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
                                {!! Form::label('gender', __('fleet.gender') , ['class' => 'form-label']) !!}<br>
                                <input type="radio" name="gender" class="flat-red gender" value="1"
                                       checked> @lang('fleet.male')<br>
                                <input type="radio" name="gender" class="flat-red gender"
                                       value="0"> @lang('fleet.female')
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="row">
                                    {!! Form::label('location', __('fleet.delivery_location_address') , ['class' => 'form-label']) !!}
                                    <i class="fa fa-plus-circle" data-toggle="modal" data-target="#myModal"
                                       aria-hidden="true"
                                       style="padding-left: 10px;padding-top: 5px;font-size:20px;"></i>
                                </div>
                                <br>
                                <textarea class="form-control" rows="5" name="deliveryLocationAddress" id="deliveryLocationAddress" ></textarea>
                            </div>
                        </div>
                    </div>
                    <!-- Modal for add delivery location -->
                    <div class="modal fade" id="myModal" role="dialog">
                        <div class="modal-dialog">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header" style="background-color: limegreen">
                                    <span>Delivery Location Address</span>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <label>Village</label>
                                        <input type="text" class="form-control required" name="village" id="village">
                                    </div>
                                    <div class="row">
                                        <label>province</label>
                                        <input type="text" class="form-control" name="province" id="province" required>
                                    </div>
                                    <div class="row">
                                        <label>District</label>
                                        <input type="text" class="form-control" name="district" id="district" required>
                                    </div>
                                    <div class="row">
                                        <label>Home Numbers</label>
                                        <input type="text" class="form-control" name="home_number" id="home_number">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" onclick="add()" class="btn btn-default"  data-dismiss="modal">Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        {!! Form::submit(__('fleet.add_new'), ['class' => 'btn btn-success']) !!}
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        })
        function add() {
           var village=document.getElementById('village').value;
           var province= document.getElementById('province').value;
           var district=document.getElementById('district').value;
           var home_number= document.getElementById('home_number').value;
           // document.getElementById('deliveryLocationAddress').value=village+" , "+province+" , "+district+" , "+home_number;
            var location=document.getElementById('deliveryLocationAddress').value;
            if(location !=''){
               var loc=document.getElementById('deliveryLocationAddress').value;
              var delivery= document.getElementById('deliveryLocationAddress').value=village+" , "+province+" , "+district+" , "+home_number;
              document.getElementById('deliveryLocationAddress').value=loc+"/"+delivery;
          }
          else{
              document.getElementById('deliveryLocationAddress').value=village+" , "+province+" , "+district+" , "+home_number;
        }
        }
    </script>
@endsection