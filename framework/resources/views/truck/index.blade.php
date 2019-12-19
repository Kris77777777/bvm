@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.bookings')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header with-border">
                    <div class="row">
                        <div class="col-md-12">
                            <div style="float: left"><h3 class="card-title">@lang('fleet.manage_trucks')</h3></div>
                            <div class="pull-right" style="float: right">
                                <a href="{{route("truck.create")}}">
                                    <button class="btn btn-success">
                                        <i class="fa fa-plus"></i>
                                        @lang('fleet.new_truck')
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-responsive display" id="data_table1"
                               style="padding-bottom: 35px; width: 100% !important">
                            <thead class="thead-inverse">
                            <tr>

                                <th style="width:8% !important">@lang('fleet.customer')</th>
                                <th style="width:8% !important">@lang('fleet.vehicle')</th>
                                <th style="width:8% !important">@lang('fleet.pickup_addr')</th>
                                <th style="width:8% !important">@lang('fleet.dropoff_addr')</th>
                                <th style="width:8% !important">@lang('fleet.pickup')</th>
                                <th style="width:8% !important">@lang('fleet.dropoff')</th>
                                <th style="width:8% !important">@lang('fleet.passengers')</th>
                                <th style="width:8% !important">@lang('fleet.journey_status')</th>
                                <th style="width:8% !important">@lang('fleet.amount')</th>
                                <th style="width:8% !important">@lang('fleet.action')</th>
                                <th style="width:8% !important">@lang('fleet.confirm')</th>
                                <th style="width:8% !important;">@lang('fleet.reject')</th>
                            </tr>
                            </thead>
                            <tbody>



                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section("script")

    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <!-- bootstrap datepicker -->
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function () {

            $('#date').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

        });
    </script>
    <script type="text/javascript">
        $(document).on("click", ".open-AddBookDialog", function () {
            // alert($(this).data('base_km_1'));
            // window.open("{{route('bookings.index')}}/?type="+$(this).data('vehicle-type'));

            // const query = new URLSearchParams(window.location.search);
            // query.append("type", "true");

            // window.location.search = 'type='+$(".fleet #type").val( type );

            var booking_id = $(this).data('booking-id');

            $(".fleet #bookingId").val(booking_id);

            var user_id = $(this).data('user-id');
            $(".fleet #userId").val(user_id);

            var customer_id = $(this).data('customer-id');
            $(".fleet #customerId").val(customer_id);

            var vehicle_id = $(this).data('vehicle-id');
            $(".fleet #vehicleId").val(vehicle_id);

            var type = $(this).data('vehicle-type');
            $(".fleet #type").val(type);

            $(".fleet #mileage").val($(this).data('base-mileage'));
            $(".fleet #total").val($(this).data('base-fare'));

            $(".fleet #base_km_1").val($(this).data('base_km_1'));
            $(".fleet #base_fare_1").val($(this).data('base_fare_1'));
            $(".fleet #wait_time_1").val($(this).data('wait_time_1'));
            $(".fleet #std_fare_1").val($(this).data('std_fare_1'));
            $(".fleet #base_km_2").val($(this).data('base_km_2'));
            $(".fleet #base_fare_2").val($(this).data('base_fare_2'));
            $(".fleet #wait_time_2").val($(this).data('wait_time_2'));
            $(".fleet #std_fare_2").val($(this).data('std_fare_2'));
            $(".fleet #base_km_3").val($(this).data('base_km_3'));
            $(".fleet #base_fare_3").val($(this).data('base_fare_3'));
            $(".fleet #wait_time_3").val($(this).data('wait_time_3'));
            $(".fleet #std_fare_3").val($(this).data('std_fare_3'));

        });

        $("#del_btn").on("click", function () {
            var id = $(this).data("submit");
            $("#book_" + id).submit();
        });

        $('#myModal').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;
            $("#del_btn").attr("data-submit", id);
        });
    </script>

    <!-- testing total-->
    <script type="text/javascript" language="javascript">
        $(".sum").change(function () {
            // alert($("#base_km_1").val());
            // alert($('.vtype').data('base_km_1'));
            // console.log($("#type").val());


            var day = $("#day").find(":selected").val();
            if (day == 1) {
                var base_km = $("#base_km_1").val();
                var base_fare = $("#base_fare_1").val();
                var wait_time = $("#wait_time_1").val();
                var std_fare = $("#std_fare_1").val();
                if (parseInt($("#mileage").val()) <= parseInt(base_km)) {

                    var total = parseInt(base_fare) + (parseInt($("#waiting_time").val()) * parseInt(wait_time));
                } else {
                    var sum = parseInt($("#mileage").val() - base_km) * parseInt(std_fare);
                    var total = parseInt(base_fare) + parseInt(sum) + (parseInt($("#waiting_time").val()) * parseInt(wait_time));
                }
            }

            if (day == 2) {
                var base_km = $("#base_km_2").val();
                var base_fare = $("#base_fare_2").val();
                var wait_time = $("#wait_time_2").val();
                var std_fare = $("#std_fare_2").val();
                if (parseInt($("#mileage").val()) <= parseInt(base_km)) {
                    var total = parseInt(base_fare) + (parseInt($("#waiting_time").val()) * parseInt(wait_time));
                } else {
                    var sum = parseInt($("#mileage").val() - base_km) * parseInt(std_fare);
                    var total = parseInt(base_fare) + parseInt(sum) + (parseInt($("#waiting_time").val()) * parseInt(wait_time));
                }
            }

            if (day == 3) {
                var base_km = $("#base_km_3").val();
                var base_fare = $("#base_fare_3").val();
                var wait_time = $("#wait_time_3").val();
                var std_fare = $("#std_fare_3").val();
                if (parseInt($("#mileage").val()) <= parseInt(base_km)) {
                    var total = parseInt(base_fare) + (parseInt($("#waiting_time").val()) * parseInt(wait_time));
                } else {
                    var sum = parseInt($("#mileage").val() - base_km) * parseInt(std_fare);
                    var total = parseInt(base_fare) + parseInt(sum) + (parseInt($("#waiting_time").val()) * parseInt(wait_time));
                }
            }
            $("#total").val(total);

        });
    </script>

@endsection