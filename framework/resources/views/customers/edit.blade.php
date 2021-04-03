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
                            <form action="#" @submit.prevent="submit">
                                @include('customers.form')
                                
                                <div class="row">
                                    <div class="col-md-12 mt-3 mb-3" v-if="data.customer_type">
                                        <button type="submit" class="btn btn-success">Save</button>&nbsp;
                                        <a href="{{url('customers')}}">
                                            <button type="button" class="btn btn-secondary">Back</button>
                                        </a>
                                    </div>
                                </div>
                            </form>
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
    <script>
        const categories = <?php echo json_encode($categories) ?>;
        const provinces = <?php echo json_encode($provinces) ?>;
        const districts = <?php echo json_encode($districts) ?>;
        const communes = <?php echo json_encode($communes) ?>;
        const villages = <?php echo json_encode($villages) ?>;
        const data = <?php echo json_encode($data) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/customer/edit.js')) }}"></script>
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