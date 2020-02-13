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
                            <th>No</th>
                            <th>Booking ID</th>
                            <th>Customer Name</th>
                            <th>Booking Date & Time</th>
                            <th>Expected Delivery Date & Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        {{$i=1}}
                        @foreach($bookings as $booking)
                            <tr>
                                <th>{{$i++}}</th>
                                <th>{{$booking->id}}</th>
                                <th>{{$booking->customer->name}}</th>
                                <td>{{$booking->created_at}}</td>
                                <td>{{$booking->expected_at}}</td>
                                @if($booking->is_quick_booking==1)
                                    <th>Quick Booking</th>
                                @else
                                    <th>Booking By Truck</th>
                                @endif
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
                                                   href="{{ url("booking/".$booking->id."/edit")}}">
                                                    <span aria-hidden="true"
                                                          class="fa fa-edit"
                                                          style="color: #f0ad4e;">
                                                    </span>
                                                    @lang('fleet.edit')
                                                </a>
                                            @endif
                                            @if($booking->is_quick_booking==1)
                                                <a href="{{url('booking/'.$booking->id.'/quickbooking')}}" class="dropdown-item">
                                                    <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                    Quick Booking
                                                </a>
                                            @endif
                                            <a class="dropdown-item" data-id="{{$booking->id}}" data-toggle="modal"
                                               data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"
                                                                            style="color: #dd4b39"></span> @lang('fleet.delete')
                                            </a>
                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'direction/'.$booking->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$booking->id]) !!}

                                    {!! Form::hidden("id",$booking->id) !!}

                                    {!! Form::close() !!}
                                </td>
                            </tr>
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