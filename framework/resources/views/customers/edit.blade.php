@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-card float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.customers')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("customers.index")}}">@lang('fleet.customers')</a></li>
    <li class="breadcrumb-item active"> @lang('fleet.edit_customer')</li>
@endsection
@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
    <style>
        .custom .nav-link.active {

            background-color:#3CB371 !important;
            color: inherit;
        }
    </style>
@endsection
@section('content')
    <div class="row" id="editCustomer">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.edit_customer')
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

                    <div class="nav-tabs-ustom">
                        <ul class="nav nav-pills custom">
                            <li class="nav-item"><a class="nav-link active" href="#info-tab"
                                                    data-toggle="tab"> @lang('fleet.general_info') <i
                                            class="fa"></i></a></li>
                            <li class="nav-item"><a class="nav-link" href="#sub-customer-tab"
                                                    data-toggle="tab">Sub Customer<i
                                            class="fa"></i></a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#locations-tab"
                                                    data-toggle="tab"> Locations <i
                                            class="fa"></i></a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content">
                        <br>
                        <div class="tab-pane active" id="info-tab">
                            <p>The<b style="color:red;">*</b> field are required</p>
                            {!! Form::open(['route' => ['customers.update',$data->id],'files'=>true,'method'=>'patch'])  !!}
                            {!! Form::hidden('id',$data->id) !!}
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
{{--                                        {!! Form::label('first_name', __('fleet.firstname'), ['class' => 'form-label']) !!}--}}
                                        <label>First Name<h style="color: red">*</h></label>
                                        <input type="text" name="first_name" value="{{$data->getMeta('first_name')}}"
                                               class="form-control" required>
                                        {{--                                {!! Form::text('first_name', $data->getMeta('first_name'),['class' => 'form-control','required']) !!}--}}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
{{--                                        {!! Form::label('last_name', __('fleet.lastname'), ['class' => 'form-label']) !!}--}}
                                        <label>Last Name<h style="color: red">*</h></label>
                                        <input type="text" name="last_name" value="{{$data->getMeta('last_name')}}"
                                               class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
{{--                                        {!! Form::label('phone',__('fleet.phone'), ['class' => 'form-label']) !!}--}}
                                        <label>Phone<h style="color: red">*</h></label>
                                        <div class=" input-group mb-3">
                                            <div class="input-group-prepend date">
                                                <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                            </div>
                                            <input type="text" name="phone" value="{{$data->phone_number}}"
                                                    numberOnly="true" maxlength="10" minlength="8"
                                                    class="form-control" required>
                                            {{--                                    {!! Form::number('phone', $data->getMeta('mobno'),['class' => 'form-control','required']) !!}--}}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
{{--                                        {!! Form::label('email', __('fleet.email'), ['class' => 'form-label']) !!}--}}
                                        <label>Email<h style="color: red">*</h></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                            </div>
                                            <input type="email" value="{{$data->email}}" name="email"
                                                   class="form-control" pattern="[a-zA-Z0-9.-_]{1,}@[a-zA-Z.-]{2,}[.]{1}[a-zA-Z]{2,}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Customer No<h style="color: red">*</h></label>
                                        <div class="input-group">
                                            <input type="text" name="customer_no" class="form-control" value="{{$data->customer_no}}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Contract Number<h style="color:red">*</h></label>
                                        <div class="input-group">
                                            {!! Form::text('contract_number', $data->contract_number, ['class' => 'form-control']) !!}
                                        </div>
                                    </div>
                                </div>
        
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('driver_image','ID Card', ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                        <input type="file" name="id_image" class="form-control" accept=".png, .jpg, .jpeg" onchange="openFileIDImage(event)"><br>
                                        @if($data->id_image != null)
                                            <img src="{{asset('uploads/'.$data->id_image)}}"  class="img-thumbnail" style='width: 70px;height: 70px;' id="show_id_image">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('contract_expriy_date',"Contract Expriy Date", ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            {!! Form::text('contract_expriy_date', formatDate($data->contract_expriy_date), ['class' => 'form-control','required']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('id_issued_date', __('fleet.issueDate'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            {!! Form::text('id_issued_date', formatDate($data->id_issued_date), ['class' => 'form-control','required']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        {!! Form::label('id_expiry_date', __('fleet.expirationDate'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                        <div class="input-group date">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fa fa-calendar"></i></span></div>
                                            {!! Form::text('id_expiry_date', formatDate($data->id_expiry_date), ['class' => 'form-control','required']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Credit Term<h style="color: red">*</h></label>
                                        {!! Form::text('credit_term', $data->credit_term,['class' => 'form-control','required']) !!}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Credit Limit<h style="color: red">*</h></label>
                                        {!! Form::text('credit_limit', $data->credit_limit,['class' => 'form-control','required']) !!}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Address<h style="color: red">*</h></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                            class="fa fa-address-book-o"></i></span>
                                            </div>
                                            <textarea class="form-control" rows="4"
                                                      name="address" required>{{$data->getMeta('address')}}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Billing Address<h style="color: red">*</h></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
                                            </div>
                                            <textarea class="form-control"
                                                        rows="4" name="address" required>{{ $data->billing_address}}
                                            </textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Gender<h style="color: red">*</h></label>
                                        <br>
                                        <input type="radio" name="gender" class="flat-red gender" value="1"
                                               @if($data->gender == 1) checked @endif required> @lang('fleet.male')&nbsp;

                                        <input type="radio" name="gender" class="flat-red gender" value="0"
                                               @if($data->gender == 0) checked @endif required> @lang('fleet.female')
                                    </div>
                                </div>
                            </div>
                            {!! Form::submit(__('Update'), ['class' => 'btn btn-success','id'=>'submit']) !!}

                            <a href="{{url('customers')}}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                            {!! Form::close() !!}
                        </div>

                        <div class="tab-pane" id="locations-tab">
                            <table class="table table-bordered table-responsive-stack" style="padding-bottom: 25px">
                                <thead class="thead-inverse" id="tbl_head">
                                    <tr>
                                        <th>No</th>
                                        <th>Location Code</th>
                                        <th>Customer No</th>
                                        <th>Customer No Shortcut</th>
                                        <th>Sub Client</th>
                                        <th>Logo</th>
                                        <th>Province</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($customerLocations as $index => $location)
                                        <tr>
                                            <td  class="td">{{$index+1}}</td>
                                            <td  class="td">{{$location->location_code}} </td>
                                            <td  class="td">{{$location->client_no}}</td>
                                            <td  class="td">{{$location->client_no_shortcut}}</td>
                                            <td  class="td">
                                                {{$location->sub_customer ? $location->sub_customer->name : null}}
                                            </td>
                                            <td  class="td">
                                                @if($location->logo != null)
                                                    <img src="{{URL::to('./uploads')}}/{{$location->logo}}"
                                                         style='width: 70px;height: 70px;'>
                                                @else
                                                    <img src="{{ asset("img/no-user.jpg")}}" height="70px" width="70px">
                                                @endif
                                            </td>
                                            <td  class="td">{{$location->province->name ?? null}}</td>
                                            <td  class="td"><a href="{{url('/customers/location/'.$location->id.'/edit')}}" ​>
                                                    <i id="edit" class="fa fa-edit" style="font-size:18px;"></i></a>
                                                <i>|</i>&nbsp;
                                                <a data-id="{{$location->id}}" data-toggle="modal" href="#"
                                                   data-target="#myModal{{$location->id}}">
                                                    <i class="fa fa-trash" aria-hidden="true"
                                                       style="color: #dd4b39;font-size:18px"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <div id="myModal{{$location->id}}" class="modal fade" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">@lang('fleet.delete')</h4>
                                                        <button type="button" class="close" data-dismiss="modal">
                                                            &times;
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>@lang('fleet.confirm_delete')</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button id="btn_delete" class="btn btn-danger delete-btn"
                                                                type="button"
                                                                data-id="{{$location->id}}"
                                                                data-recordid="{{$location->id}}">@lang('fleet.delete')
                                                        </button>
                                                        <button type="button" class="btn btn-default"
                                                                data-dismiss="modal">@lang('fleet.close')</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <tr>
                                            <td colspan="999" class="text-center">No Record</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

{{--                            <a href="{{ url('main/'.$data->id.'/location')}}" class="btn btn-success">--}}
                            <a href="{{ url('customers/'.$data->id.'/location')}}" class="btn btn-success">
                            <i class="fa fa-plus-square" style="font-size:18px;"></i> Add New
                            </a>
                        </div>

                        <div class="tab-pane" id="sub-customer-tab">
                            <table class="table table-bordered table-responsive-stack" style="padding-bottom: 25px">
                                <thead class="thead-inverse" id="tbl_head">
                                <tr>
                                    <th></th>
                                    <th>No</th>
                                    <th>Sub Customer Name</th>
{{--                                    <th>Sub Customer Location</th>--}}
                                    <th>Sub Customer No</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($sub_customers as $index => $sub_customer)
                                    <tr class="breakrow">
                                        <td class="btn_detail td">
                                            <button class='btn btn-sm btn-success'><i class='fa fa-plus'></i></button>
                                        </td>
                                        <td class="td">{{$index+1}}</td>
                                        <td class="td">{{$sub_customer->name ?? null}} </td>
{{--                                        <td>--}}
{{--                                            @foreach($sub_customer->customer_locations as $sub_cus_location)--}}
{{--                                            {{$sub_cus_location->location_code}}--}}
{{--                                            @endforeach--}}
{{--                                        </td>--}}
                                        <td class="td">{{$sub_customer->customer_no ?? null}}</td>
                                        <td class="td"><a href="{{url('/customers/sub-customer/'.$sub_customer->id.'/edit')}}" ​>
                                                <i id="edit" class="fa fa-edit" style="font-size:18px;"></i></a>
                                            <i>|</i>&nbsp;
                                            <a data-id="{{$sub_customer->id}}" data-toggle="modal"  href="#"
                                               data-target="#sub_customer_Modal{{$sub_customer->id}}">
                                                <i class="fa fa-trash" aria-hidden="true"
                                                   style="color: #dd4b39;font-size:18px"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr class="datarow" style="display: none;">
                                        <td colspan="5">
                                            <table class="table table-bordered table-info">
                                                <thead>
                                                <tr class="table-light">
                                                    <th width="30px">No</th>
                                                    <th width="250px">Location Code</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @forelse($sub_customer->customer_locations as $index => $sub_cus_location)
                                                    <tr>
                                                    <td class="td">{{$index+1}}</td>
                                                    <td class="td"> {{$sub_cus_location->location_code}}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="999" class="text-center">No Record</td>
                                                    </tr>
                                                @endforelse

                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    <div id="sub_customer_Modal{{$sub_customer->id}}" class="modal fade" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">@lang('fleet.delete')</h4>
                                                    <button type="button" class="close" data-dismiss="modal">
                                                        &times;
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>@lang('fleet.confirm_delete')</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button id="delete-btn_sub_customer" class="btn btn-danger delete-btn_sub_customer"
                                                            type="button"
                                                            data-id="{{$sub_customer->id}}"
                                                            data-recordid="{{$sub_customer->id}}">@lang('fleet.delete')
                                                    </button>
                                                    <button type="button" class="btn btn-default"
                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="999" class="text-center">No Record</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>

                            {{--                            <a href="{{ url('main/'.$data->id.'/location')}}" class="btn btn-success">--}}
                            <a href="{{ url('customers/'.$data->id.'/sub-customer')}}" class="btn btn-success">
                                <i class="fa fa-plus-square" style="font-size:18px;"></i> Add New
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script type="text/javascript">
        $('#id_issued_date, #id_expiry_date, #contract_expriy_date').datepicker({
            todayHighlight: true,
            autoclose: true,
            format: 'dd-mm-yyyy'
        });

        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });
        $(".delete-btn").on('click', function () {
            var recordID = $(this).data('recordid');
            $("#myModal" + recordID).hide();
            var token = $(this).data('token');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/customers/location/' + recordID + '/delete',
                type: 'POST',
                data: {id: recordID},
                dataType: 'json',
            }).done(function () {
                location.reload();
            }).fail(function () {
                location.reload();
            });
        });

        $(".delete-btn_sub_customer").on('click', function () {
            var recordID = $(this).data('recordid');
            $("#sub_customer_Modal" + recordID).hide();
            var token = $(this).data('token');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/customers/sub-customer/' + recordID + '/delete',
                type: 'POST',
                data: {id: recordID},
                dataType: 'json',
            }).done(function () {
                location.reload();
            }).fail(function () {
                location.reload();
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function () {
            $(".btn_detail button").click(async function () {
                await $(this).parent('.btn_detail').parent('.breakrow').nextUntil('.breakrow').slideToggle(200);
                if ($(this).parent('.btn_detail').hasClass('active')) {
                    $(this).html(`<i class='fa fa-plus'></i>`);
                } else {
                    $(this).html(`<i class='fa fa-minus'></i>`);
                }
                $(this).parent('.btn_detail').toggleClass('active');
            });
        });
        var openFileIDImage=function (event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function () {
                var dataURL = reader.result;
                var output = document.getElementById('show_id_image');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        }
    </script>
@endsection