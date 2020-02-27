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
                            <th>Booking ID</th>
                            <th>Customer Name</th>
                            <th>Booking Date & Time</th>
                            <th>Expected Delivery Date & Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($bookings as $booking)
                            <tr>
                                <td>{{$booking->id}}</td>
                                <td>{{$booking->customer->name}}</td>
                                <td>{{$booking->created_at}}</td>
                                <td>{{$booking->expected_at}}</td>
                                <td @if($booking->status=='confirmed')
                                    style=" color:#00ad4e" ;
                                    @endif
                                    @if($booking->status=='pending')
                                    style=" color:#FF884D" ;
                                    @endif
                                    @if($booking->status=='completed')
                                    style=" color:#3674B3" ;
                                    @endif
                                    @if($booking->status=='booked')
                                    style=" color:#9933FF" ;
                                        @endif
                                    @if($booking->status=='cancel')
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
                                            @if($booking->is_quick_booking==0)
                                                <a class="dropdown-item"
                                                   @if($booking->status!='pending') href="{{url('booking/')}}" @endif
                                                   @if($booking =='pending') href="{{url('booking/'.$booking->id.'/quickbooking')}}"
                                                   @endif
                                                   @if($booking->status!='pending')
                                                   style="
                                                   color: currentColor;
                                                   cursor: not-allowed;
                                                   opacity: 0.5;
                                                   text-decoration: none;"
                                                        @endif>
                                                    <span aria-hidden="true" class="fa fa-edit" style="color: #f0ad4e;">
                                                    </span>
                                                    @lang('fleet.edit')
                                                </a>
                                            @endif
                                            @if($booking->is_quick_booking==1)
                                                <a @if($booking->status!='pending')href="{{url('booking/')}}" @endif
                                                @if($booking== 'pending')href="{{url('booking/'.$booking->id.'/quickbooking')}}"
                                                   @endif
                                                   class="dropdown-item"
                                                   @if($booking->status!='pending')
                                                   style="
                                                           color: currentColor;
                                                           cursor: not-allowed;
                                                           opacity: 0.5;
                                                           text-decoration: none;"
                                                        @endif>
                                                    <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                    @lang('fleet.edit')
                                                </a>
                                            @endif
                                            <a class="dropdown-item" data-id="{{$booking->id}}" data-toggle="modal"
                                               data-target="#detailBooking">
                                                <span class="fa fa-info-circle" aria-hidden="true"
                                                      style="color:#275380"></span> @lang('fleet.detail')
                                            </a>
                                            <a class="dropdown-item" data-id="{{$booking->id}}" data-toggle="modal"
                                               data-target="#myModal"
                                               @if($booking->status!='pending' || $booking->customer_location_id ==null || $booking->driver_id ==null)
                                               style="display:none;"
                                                    @endif
                                            >
                                                <span class="fa fa-check-square-o" aria-hidden="true"
                                                      style="color: DodgerBlue;font-size:18px"></span>
                                                @lang('fleet.confirm')
                                            </a>
                                            <a class="dropdown-item" data-id="{{$booking->id}}" data-toggle="modal"
                                               @if($booking->status=='pending') data-target="#deleteModal" @endif
                                               @if($booking->status!='pending')
                                               style="
                                                   color: currentColor;
                                                   cursor: not-allowed;
                                                   opacity: 0.5;
                                                   text-decoration: none;"
                                                    @endif>
                                                <span class="fa fa-ban" aria-hidden="true"
                                                      style="color: #dd4b39"></span> @lang('fleet.cancel')
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
{{--Confirm Booking Model                            --}}
                            <div id="myModal" class="modal fade" role="dialog">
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
                                            <button id="confirm_booking" class="btn btn-danger" type="button"
                                                    data-id="{{$booking->id}}" data-recordid="{{$booking->id}}">Yes
                                            </button>
                                            <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">@lang('fleet.close')</button>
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
    <!-- Modal detail-->
    <div class="modal fade" role="dialog" id="detailBooking">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.booking_detail')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="tab-content">
                                <!-- tab1-->
                                <div class="tab-pane active" id="info-tab">

                                    <table class="table table-hover">

                                        <tbody id="bodyDetail">

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="tbl_product">
                        <div class="col-md-12">
                            <table class="table">
                                <thead class="table-primary">
                                <tr>
                                    <th>Product</th>
                                    <th>Amount</th>
                                </tr>
                                </thead>
                                <tbody id="tbody1">

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table">
                                <thead class="table-primary">
                                <tr>
                                    <th>Compartment</th>
                                    <th>Product</th>
                                </tr>
                                </thead>
                                <tbody id="tbody">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-dismiss="modal">@lang('fleet.close')</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->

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

    {{--    confirm booking--}}

        $('#confirm_booking').on('click', function () {
            var bookingID = $(this).data('recordid');
            var token = $(this).data('token');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/booking/' + bookingID + '/confirm',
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
@endsection