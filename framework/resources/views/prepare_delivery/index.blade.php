@extends('layouts.app')

@section("breadcrumb")
    <li class="breadcrumb-item active">Prepare Delivery</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Prepare Delivery
                        <a href="{{url("prepare_delivery/create")}}" class="btn btn-success">Add New</a>
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>#</th>
                            <th>No</th>
                            <th>ID</th>
                            <th>Truck</th>
                            <th>Direction</th>
                            <th>Delivery Date & Time</th>
                            <th>Return Date & Time</th>
                            <th>Total Orders</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data as $key => $list)
                            <tr class="breakrow">
                                <td class="btn_detail"></td>
                                <td>{{ $data->firstItem() + $key }}</td>
                                <td>{{ $list->id }}</td>
                                <td>{{ $list->vehicle->license_plate }}</td>
                                <td>{{ $list->direction->name }}</td>
                                <td>{{ formatDateTime($list->delivery_date) }}</td>
                                <td>{{ formatDateTime($list->expected_date) }}</td>
                                <td>{{ $list->bookings->count() }}</td>
                                <td style="text-transform: capitalize;
                                @switch ($list->status)
                                @case('preparation')
                                @break
                                @case('confirmed')
                                        color:#3674B3;
                                @break
                                @case('start_delivery')
                                        color:#3674B3;
                                @break
                                @case('canceled')
                                        color:#FA8072;
                                @break
                                @case('completed')
                                        color:#00ad4e;
                                @endswitch
                                        ">{{ str_replace('_', ' ', $list->status) }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            <a href="{{url('prepare_delivery/'.$list->id.'/edit')}}"
                                               class="dropdown-item">
                                                <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                @lang('fleet.edit')
                                            </a>
                                            @if($list->status == 'preparation')
                                                <a class="dropdown-item" data-toggle="modal"
                                                   data-target="#myModal-{{$list->id}}">
                                                    <span class="fa fa-check-square-o" aria-hidden="true"
                                                          style="color: DodgerBlue;font-size:18px"></span>
                                                    @lang('fleet.confirm')
                                                </a>
                                                <a class="dropdown-item" data-id="{{$list->id}}" data-toggle="modal"
                                                   data-target="#deleteModal">
                                                    <span class="fa fa-ban" aria-hidden="true"
                                                          style="color: #dd4b39"></span>
                                                    @lang('fleet.cancel')
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr class="datarow">
                                <td colspan="9">
                                    <div class="row" style="background-color: lightgray">
                                        <div class="col-md-1" style="border:1px solid black;border-bottom: none">
                                            <b>No</b></div>
                                        <div class="col-md-1"
                                             style="border:1px solid black;border-left: none;border-bottom: none"><b>Booking
                                                ID</b>
                                        </div>
                                        <div class="col-md-1"
                                             style="border:1px solid black;border-left: none;border-bottom: none"><b>Product</b>
                                        </div>
                                        <div class="col-md-3"
                                             style="border:1px solid black;border-left: none;border-bottom: none"><b>Compartment
                                                - Amount</b>
                                        </div>
                                        <div class="col-md-2"
                                             style="border:1px solid black;border-left: none;border-bottom: none"><b>Customer</b>
                                        </div>
                                        <div class="col-md-2"
                                             style="border:1px solid black;border-left: none;border-bottom: none"><b>Booking
                                                Date</b></div>
                                        <div class="col-md-2"
                                             style="border:1px solid black;border-left: none;border-bottom: none"><b>Expected
                                                Delivery Date</b></div>
                                    </div>
                                    @php($product_ids = [])
                                    @php($compartment_ids = [])
                                    @foreach($list->bookings as $booking)
                                        @php($product_ids[] = $booking->pivot->product_id)
                                        @php($compartment_ids[] = $booking->pivot->prepare_delivery_compartment_id)
                                    @endforeach
                                    @php($products = \App\Model\Product::whereIn('id', $product_ids)->get()->groupBy('id'))
                                    @php($compartments = \App\Model\Compartment::whereIn('id', $compartment_ids)->get()->groupBy('id'))
                                    {{--{{ dd($list->bookings) }}--}}
                                    @foreach($list->bookings as $booking)
                                        <div class="row">
                                            <div class="col-md-1" style="border:1px solid black">
                                                {{ $loop->iteration }}
                                            </div>
                                            <div class="col-md-1" style="border:1px solid black;border-left: none">
                                                {{ $booking->id }}
                                            </div>
                                            <div class="col-md-1" style="border:1px solid black;border-left: none">
                                                {{ optional(optional($products[$booking->pivot->product_id])->first())->name }}
                                            </div>
                                            <div class="col-md-3" style="border:1px solid black;border-left: none">
                                                @if (filled($compartments))
                                                    {{ optional(optional($compartments[$booking->pivot->prepare_delivery_compartment_id])->first())->name . ' - ' . optional(optional($compartments[$booking->pivot->prepare_delivery_compartment_id])->first())->amount }}
                                                @endif
                                            </div>
                                            <div class="col-md-2" style="border:1px solid black;border-left: none">
                                                {{ $booking->customer->name ?? null }}
                                            </div>
                                            <div class="col-md-2" style="border:1px solid black;border-left: none">
                                                {{ $booking->created_at }}
                                            </div>
                                            <div class="col-md-2" style="border:1px solid black;border-left: none">
                                                {{ $booking->expected_at }}
                                            </div>
                                        </div>
                                    @endforeach
                                </td>
                            </tr>

                            @if($list->status == 'preparation')
                                <div id="myModal-{{$list->id}}" class="modal fade" role="dialog">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Confirm Delivery</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Do you want to confirm Delivery?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-danger" type="button"
                                                        onclick="confirm_delivery({{$list->id}})">Yes
                                                </button>
                                                <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">@lang('fleet.close')</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="margin-left:auto; margin-right: 10px;">
                    <div class="pagination">
                        {{ $data->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="deleteModal" class="modal fade" role="dialog">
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
        function confirm_delivery(id) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/prepare_delivery/' + id + '/confirm',
                type: 'POST',
                data: {id: id},
                dataType: 'json',
            }).done(function (data) {
                if (data.success) {
                    alert('Confirm delivery successfully.');
                    location.reload();
                } else {
                    alert(data.message)
                }
            }).fail(function (e) {
                console.log(e);
                alert("Someting weng wrong");
            });
        }

        $("#del_btn").on("click", function () {
            var id = $(this).data("submit");
            $("#form_" + id).submit();
        });
        $('#deleteModal').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;
            $("#del_btn").attr("data-submit", id);
        });

        $(document).ready(function () {
            $(".datarow").hide();
            $(".btn_detail").html("<i class='fa fa-angle-down'></i>");
            $(".breakrow").click(function () {
                $(this).nextUntil('.breakrow').slideToggle(200);
            });
        });
    </script>
@endsection
