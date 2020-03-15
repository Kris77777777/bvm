@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">Prepare Delivery</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Manage Prepare Delivery
                        <a href="{{ url('prepare_deliveries/create') }}" class="btn btn-success">Prepare Delivery</a>
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table">
                        <thead class="thead-inverse">
                            <tr>
                                <th>#</th>
                                <th>Truck</th>
                                <th>Total</th>
                                <th>Available</th>
                                <th>Direction</th>
                                <th>Orders</th>
                                <th>Delivery Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $row)
                                @php
                                    try {
                                        $compartments = $row->driver->driver_vehicle->vehicle->compartments->sum('amount');
                                        $available_compartments = $row
                                                                    ->driver
                                                                    ->driver_vehicle
                                                                    ->vehicle
                                                                    ->compartments()
                                                                    ->where(function ($query) {
                                                                        $query->where('is_booked', 0)
                                                                            ->orWhereNull('is_booked');
                                                                    })
                                                                    ->sum('amount');
                                    } catch (Exception $e)
                                    {
                                        $compartments = 0;
                                        $available_compartments = 0;
                                    }
                                    $orders = '';
                                @endphp
                                @foreach($row->bookings as $booking)
                                    @php $orders .= '#' . sprintf("%06d", $booking->id) @endphp
                                    @if(!$loop->last)
                                        @php $orders .= ', ' @endphp
                                    @endif
                                @endforeach
                                <tr>
                                    <td>{{$row->id}}</td>
                                    <td>{{$row->driver->name ?? ''}}</td>
                                    <td>{{$compartments}}</td>
                                    <td>{{$available_compartments}}</td>
                                    <td>{{$row->direction->name ?? ''}}</td>
                                    <td>{{$orders}}</td>
                                    <td>{{$row->delivery_date}}</td>
                                    <td>{{$row->return_date}}</td>
                                    <td style="text-transform: capitalize">{{$row->status}}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-info dropdown-toggle"
                                                    data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                                <a class="dropdown-item" href="{{ url("/prepare_deliveries/".$row->id."/edit") }}"> <span
                                                            aria-hidden="true" class="fa fa-edit"
                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                                <a class="dropdown-item" style="cursor: pointer" data-id="{{$row->id}}" data-toggle="modal"
                                                   data-target="#myModal"><span aria-hidden="true" class="fa fa-trash"
                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    {!! Form::open(['url' => 'prepare_deliveries/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

                                    {!! Form::hidden("id",$row->id) !!}

                                    {!! Form::close() !!}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $data->links() }}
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
            </div>
        </div>
    </div>
@endsection

@section('script')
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