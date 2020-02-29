@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.daily_transaction')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.booked_trucks')
{{--                        <a href="{{url("#")}}" class="btn btn-success"> @lang('fleet.new_booking')</a>--}}
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" id="data_table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>No</th>
                            <th>Truck</th>
                            <th>Total</th>
                            <th>Available</th>
                            <th>Direction</th>
                            <th>Orders</th>
                            <th>Delivery Date & Time</th>
                            <th>Return Date & Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        {{$i=1}}
                        @foreach($bookings as $booking)
                            @if($booking->driver!=null && $booking->driver->driver_vehicle !=null && $booking->driver->driver_vehicle->vehicle!=null)
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$booking->driver->driver_vehicle->vehicle->license_plate}}</td>
                                <td>{{$booking->driver->driver_vehicle->vehicle->license_plate}}</td>
                                <td>{{$booking->driver->driver_vehicle->vehicle->color}}</td>
                                @if($booking->is_quick_booking==1)
                                    <td>Quick Booking</td>
                                @else
                                    <td>Booking By Truck</td>
                                @endif
{{--                                <td>--}}
{{--                                    <div class="btn-group">--}}
{{--                                        <button type="button" class="btn btn-info dropdown-toggle"--}}
{{--                                                data-toggle="dropdown">--}}
{{--                                            <span class="fa fa-gear"></span>--}}
{{--                                            <span class="sr-only">Toggle Dropdown</span>--}}
{{--                                        </button>--}}
{{--                                        <div class="dropdown-menu custom" role="menu">--}}
{{--                                            @if($booking->is_quick_booking==0)--}}
{{--                                                <a class="dropdown-item"--}}
{{--                                                   href="{{ url("booking/".$booking->id."/edit")}}">--}}
{{--                                                    <span aria-hidden="true"--}}
{{--                                                          class="fa fa-edit"--}}
{{--                                                          style="color: #f0ad4e;">--}}
{{--                                                    </span>--}}
{{--                                                    @lang('fleet.edit')--}}
{{--                                                </a>--}}
{{--                                            @endif--}}
{{--                                            @if($booking->is_quick_booking==1)--}}
{{--                                                <a href="{{url('booking/'.$booking->id.'/quickbooking')}}" class="dropdown-item">--}}
{{--                                                    <span class="fa fa-edit" style="color:#f0ad4e"></span>--}}
{{--                                                    Quick Booking--}}
{{--                                                </a>--}}
{{--                                            @endif--}}
{{--                                            <a class="dropdown-item" data-id="{{$booking->id}}" data-toggle="modal"--}}
{{--                                               data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"--}}
{{--                                                                            style="color: #dd4b39"></span> @lang('fleet.delete')--}}
{{--                                            </a>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    {!! Form::open(['url' => 'booking/'.$booking->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$booking->id]) !!}--}}

{{--                                    {!! Form::hidden("id",$booking->id) !!}--}}

{{--                                    {!! Form::close() !!}--}}
{{--                                </td>--}}
                            </tr>
                            @endif
                        @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="myModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.delete')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p>@lang('fleet.confirm_delete')</p>
                </div>
                <div class="modal-footer">
                    <button id="del_btn" class="btn btn-danger" type="button"
                            data-submit="">@lang('fleet.delete')</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
@endsection
@section("script")
    <script type="text/javascript">
        $("#del_btn").on("click", function () {
            var id = $(this).data("submit");
            $("#form_" + id).submit();
        });
        $('#myModal').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;
            $("#del_btn").attr("data-submit", id);
        });
    </script>
@endsection