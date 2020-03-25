@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.bookings')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.manage_bookings')
                        <a href="{{url("booking/create")}}" class="btn btn-success"> @lang('fleet.new_booking')</a>
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" id="data_table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>#</th>
                            <th>No</th>
                            <th>Booking ID</th>
                            <th>Customer Name</th>
                            <th>Booking Date & Time</th>
                            <th>Expected Delivery Date & Time</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($bookings as $index => $booking)
                            <tr class="breakrow">
                                <td class="btn_detail"></td>
                                <td>{{$index+1}}</td>
                                <td>{{$booking->id}}</td>
                                <td>{{$booking->customer->name ?? null}}</td>
                                <td>{{$booking->created_at}}</td>
                                <td>{{$booking->expected_at}}</td>
                                <td>{{$booking->is_quick_booking ? 'Quick Booking' : 'Truck Booking'}}</td>
                                <td @if($booking->status=='confirmed')
                                    style=" color:#00ad4e" ;
                                    @endif
                                    @if($booking->status=='pending')
                                    style=" color:#FF884D" ;
                                    @endif
                                    @if($booking->status=='completed')
                                    style=" color:#3674B3" ;
                                    @endif
                                    @if($booking->status=='canceled')
                                    style=" color:#FA8072" ;
                                        @endif
                                >{{$booking->status}}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            <a href="{{url($booking->is_quick_booking ? 'booking/'.$booking->id.'/quickbooking' : 'booking/'.$booking->id.'/edit')}}" class="dropdown-item">
                                                @if($booking->status == 'pending')
                                                    <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                    @lang('fleet.edit')
                                                @else
                                                    <span class="fa fa-info-circle" aria-hidden="true"style="color:#275380"></span>
                                                    @lang('fleet.detail')
                                                @endif
                                            </a>
                                            @if($booking->status == 'confirmed')
                                                <a class="dropdown-item" href="{{url('booking/print_booking/')}}" title="@lang('fleet.print')" style="margin-bottom: 5px;"><i class="fa fa-print"></i> @lang('fleet.print')</a>
                                            @endif
                                            @if($booking->status == 'pending' || $booking->can_confirm != 1)
                                                <a class="dropdown-item" data-id="{{$booking->id}}" data-toggle="modal" data-target="#myModal-{{$booking->id}}">
                                                    <span class="fa fa-check-square-o" aria-hidden="true" style="color: DodgerBlue;font-size:18px"></span>
                                                    @lang('fleet.confirm')
                                                </a>
                                            @endif

                                            @if($booking->status == 'pending')
                                                <a class="dropdown-item" data-id="{{$booking->id}}" data-toggle="modal" data-target="#deleteModal">
                                                    <span class="fa fa-ban" aria-hidden="true" style="color: #dd4b39"></span>
                                                    @lang('fleet.cancel')
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr class="datarow">
                                <td colspan="8">
                                    <div class="row" style="background-color: lightgray">
                                        <div class="col-md-1" style="border:1px solid black;border-bottom: none"><b>No</b></div>
                                        <div class="col-md-3" style="border:1px solid black;border-left: none;border-bottom: none"><b>Customer</b></div>
                                        <div class="col-md-3" style="border:1px solid black;border-left: none;border-bottom: none"><b>Tel</b></div>
                                        <div class="col-md-3" style="border:1px solid black;border-left: none;border-bottom: none"><b>Expected Delivery</b></div>
                                        <div class="col-md-2" style="border:1px solid black;border-left: none;border-bottom: none"><b>Status</b></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-1" style="border:1px solid black">{{$index+1}}</div>
                                        <div class="col-md-3" style="border:1px solid black;border-left: none">{{$booking->customer->name ?? null}}</div>
                                        <div class="col-md-3" style="border:1px solid black;border-left: none"> {{$booking->customer->mobno ?? null}}</div>
                                        <div class="col-md-3" style="border:1px solid black;border-left: none">{{$booking->expected_at}}</div>
                                        <div class="col-md-2" style="border:1px solid black;border-left: none">{{$booking->status}}</div>
                                    </div>
                                    <br>
                                    <h5>- Sale Orders</h5>
                                    <div class="row" style="background-color: lightblue">
                                        <div class="col-md-1" style="border:1px solid black;border-bottom: none">No</div>
                                        <div class="col-md-4" style="border:1px solid black;border-left: none;border-bottom: none">Location</div>
                                        <div class="col-md-3" style="border:1px solid black;border-left: none;border-bottom: none">Product</div>
                                        <div class="col-md-4" style="border:1px solid black;border-left: none;border-bottom: none">Truck - Compartment - Amount</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-1" style="border:1px solid black">test</div>
                                        <div class="col-md-4" style="border:1px solid black;border-left: none">test</div>
                                        <div class="col-md-3" style="border:1px solid black;border-left: none">test</div>
                                        <div class="col-md-4" style="border:1px solid black;border-left: none">test</div>
                                    </div>
                                </td>
                            </tr>
                                {{--Confirm Booking Model                            --}}
                            <div id="myModal-{{$booking->id}}" class="modal fade" role="dialog">
                                <div class="modal-dialog">
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Confirm Booking</h4>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Do you want to confirm Booking?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button id="confirm_booking" class="btn btn-danger" type="button" onclick="confirm_booking({{$booking->id}})">Yes</button>
                                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
{{--cancel Booking Model                            --}}
                            <div id="deleteModal" class="modal fade" role="dialog">
                                <div class="modal-dialog">
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">@lang('fleet.cancel_booking')</h4>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <p>@lang('fleet.confirm_cancel')</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button id="del_btn" class="btn btn-danger" type="button"
                                                    data-id="{{$booking->id}}"
                                                    data-recordid="{{$booking->id}}">@lang('fleet.cancel')
                                            </button>
                                            <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">@lang('fleet.close')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section("script")
    <script type="text/javascript">
        const url = '{{url('')}}';
        $('#detailBooking').on('show.bs.modal', function (e) {
            var bookingId = e.relatedTarget.dataset.id;
            $.ajax({
                url: url + '/booking/' + bookingId + '/detail',
                method: "GET",
                dataType: "JSON",
                success: function (data) {
                    $("#tbody1").empty();
                    $("#tbody").empty();
                    $("#bodyDetail").empty();
                    $('#customer_name').val('');
                    $('#location').val('');
                    $('#expected_at').val('');
                    $('#truck').val('');
                    $('#status').val('');
                    var obj = data.data.compartments;
                    var pro = data.data.products;
                    if (data.data.driver != null) {
                        $('#truck').val(data.data.driver.driver_vehicle.vehicle.license_plate);
                    }
                    if (data.data.customer.name != null) {
                        $('#customer_name').val(data.data.customer.name);
                    }
                    if (data.data.customer_location != null) {
                        $('#location').val(data.data.customer_location.village);
                    }
                    if (data.data.expected_at != null) {
                        $('#expected_at').val(data.data.expected_at);
                    }
                    if (data.data.status != null) {
                        $('#status').val(data.data.status);
                    }

                    var tr1 = "<tr><th>Customer</th><td>" + data.data.customer.name + "</td></tr>";
                    if (data.data.customer_location != null) {
                        var tr2 = "<tr><th>Location</th><td>" + data.data.customer_location.village + "</td></tr>";
                    }
                    var tr3 = "<tr><th>Expected Delivery</th><td>" + data.data.expected_at + "</td></tr>";
                    if (data.data.driver != null) {
                        var tr4 = "<tr><th>Truck</th><td>" + data.data.driver.driver_vehicle.vehicle.license_plate + "</td></tr>";
                    }
                    var tr5 = "<tr><th>Status</th><td>" + data.data.status + "</td></tr>";
                    $("#bodyDetail").append(tr1 + tr2 + tr3 + tr4 + tr5);
                    for (var i = 0; i < obj.length; i++) {
                        var tr = "<tr>";
                        var td1 = "<td>" + obj[i]["name"] + "</td>";
                        var td2 = "<td>" + pro[i]["name"] + "</td></tr>";
                        $("#tbody").append(tr + td1 + td2);

                    }
                    if (data.data.is_quick_booking == 0) {
                        $('#tbl_product').hide();
                    } else {
                        var quick_booking_product = data.data.quick_booking_products;
                        for (var i = 0; i < quick_booking_product.length; i++) {
                            var tr1 = "<tr>";
                            var td3 = "<td>" + quick_booking_product[i]["name"] + "</td>";
                            var td4 = "<td>" + quick_booking_product[i].pivot["amount"] + "</td></tr>"
                            $("#tbody1").append(tr1 + td3 + td4);
                            $('#tbl_product').show();
                        }
                    }
                }
            })
        });

        function confirm_booking(booking_id) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/booking/' + booking_id + '/confirm',
                type: 'POST',
                data: {id: booking_id},
                dataType: 'json',
            }).done(function (data) {
                if(data.success) {
                    alert('Confirm booking successfully.');
                    location.reload();
                } else {
                    alert(data.message)
                }
            }).fail(function (e) {
                console.log(e);
                alert("Someting weng wrong");
            });
        }

        $('#del_btn').on('click', function () {
            var bookingID = $(this).data('recordid');
            var token = $(this).data('token');
            $('#deleteModal').hide();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/booking/' + bookingID + '/cancel',
                type: 'POST',
                data: {id: bookingID},
                dataType: 'json',
            }).done(function () {
                alert("Success.");
                location.reload();
            }).fail(function () {
                location.reload();
            });
        });
    </script>
    <script>
        $(document).ready(function(){
            $(".datarow").hide();
            $(".btn_detail").html("<i class='fa fa-angle-down'></i>");
            $(".breakrow").click(function(){
                $(this).nextUntil('.breakrow').slideToggle(200);

            });
        });


    </script>
@endsection