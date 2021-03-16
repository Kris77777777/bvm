@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fas fa-truck float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.delivery')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item active">Delivery</li>
@endsection

@section('extra_css')
{{--    <link rel="stylesheet" href="{{asset('assets/css/css_table.css')}}" type="text/css">--}}
@endsection

@section('content')
    @if(checkUserPermission($user_per, 'vehicles-&-compartments-availability-status-read'))
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success @if(!request('show_collapsed_vehicle')) collapsed-card @endif">
                    <div class="card-header">
                        <h3 class="card-title">
                            Vehicles & Compartments Availability Status

                            @if(!request('show_all_vehicles'))
                                <a href="{{url()->current() . '?show_collapsed_vehicle=true&show_all_vehicles=true'}}" class="mr-5 btn btn-info">Show Free</a>
                            @else
                                <a href="{{url()->current() . '?show_collapsed_vehicle=true'}}" class="mr-5 btn btn-info">Show All</a>
                            @endif

                            <span class="pull-right" style="cursor: pointer;" data-widget="collapse" data-toggle="tooltip" title="" data-original-title="Collapse">
                                <i class="fa fa-chevron-down"></i></span>
                        </h3>
                    </div>
                    <div class="card-body table-responsive" style="@if(!request('show_collapsed_vehicle')) display: none; @endif">
                        <div class="row">
                            <div class="card-body table-responsive">
                                <table class="table" style="padding-bottom: 25px">
                                    <thead class="thead-inverse">
                                    <tr>
                                        <th>No</th>
                                        <th>Vehicle</th>
                                        <th>Driver</th>
                                        <th>capacity</th>
                                        @foreach($vehicles->first()->compartments ?? [] as $compartment)
                                            <th>Compartment {{ $loop->iteration }}</th>
                                        @endforeach
                                        <th>Availability</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($vehicles as $vehicle)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $vehicle->license_plate }}</td>
                                            <td>{{ $vehicle->driver->driver->name ?? null }}</td>
                                            <td>{{number_format($vehicle->compartments->sum('amount'),'2','.',',') }}</td>
                                            @foreach($vehicles->first()->compartments as $index => $compartment)
                                                <th>
                                                    @if(isset($vehicle->compartments[$index]))
                                                        @if($vehicle->compartments[$index]->is_booked)
                                                            <i class="fa fa-times" style="color: red"></i>
                                                        @endif
                                                        {{number_format($vehicle->compartments[$index]->amount,'2','.',',')}}
                                                    @endif
                                                </th>
                                            @endforeach
                                            <th>
                                                {{-- @if($vehicle->compartments->where('is_booked', 1)->count() && $vehicle->compartments->count() === $vehicle->compartments->where('is_booked', 1)->count())
                                                    <i class="fa fa-lg fa-times" style="color: red"></i>
                                                @else
                                                    <i class="fa fa-lg fa-check" style="color: green"></i>
                                                @endif --}}
                                                <i class="fa fa-lg fa-check" style="color: green"></i>
                                            </th>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Delivery
                        @if(checkUserPermission($user_per, 'delivery-create'))
                        <a href="{{url("delivery/create")}}" class="btn btn-warning pull-right"><i class="fa fa-plus"></i> Add Delivery</a>
                    @endif
                    </h3>
                </div>
                <div class="card-body">

                    <div class="row card-body">
                        <div class="col-md-12">
                            <div class="card card-success collapsed-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        Search
                                        <span class="pull-right" style="cursor: pointer;"
                                                        data-widget="collapse" data-toggle="tooltip" title=""
                                                        data-original-title="Collapse">
                                                    <i class="fa fa-chevron-down"></i></span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" style="display: none">
                                    <div class="row form-group">
                                        <div class="col-md-4">
                                            <label for="">ID</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Truck</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Direction</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mb-2" style="margin-left: 1320px;">
                                        <div class="col-md-12">
                                            <div class="input-group">
                                                <div class="input-group-append">
                                                    <button class="btn btn-success" type="submit" title="Search" style="border-radius: 3px">
                                                        <i class="fa fa-search"></i>
                                                        <span>Search</span>
                                                    </button>&nbsp;
                                                    <a href="{{url('customers')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
                                                        <i class="fa fa-refresh"></i>
                                                        <span>Clear</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="row">
                        <div class="col-md-7"> --}}
                            {{--                            <form action="{{url('delivery')}}" method="get" class="form-inline pull-left">--}}
                            {{--                                <div class="form-group">--}}
                            {{--                                    <label for="sel1">Sort By ID:</label>--}}
                            {{--                                    <input type="hidden" name="search" value="{{ request()->get('search') }}" placeholder="Search">--}}
                            {{--                                    <input type="hidden" name="order" value="{{request('order')}}">--}}
                            {{--                                    <select class="form-control" name="sort" onchange="this.form.submit()">--}}
                            {{--                                        <option value="asc" {{ request()->get('sort') == 'asc' ? 'selected' : '' }}>Ascending</option>--}}
                            {{--                                        <option value="desc"  {{ request()->get('sort') == 'desc' ? 'selected' : '' }}>Descending</option>--}}

                            {{--                                    </select>--}}
                            {{--                                    <input type="hidden" name="page" value="{{request('page')}}">--}}
                            {{--                                </div>--}}
                            {{--                            </form>--}}
                        {{-- </div>
                        <div class="col-md-5" >
                            <form action="{{url('delivery')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="Truck">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="fa fa-search"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('delivery')}}" style="color: white" class="btn btn-danger">
                                            <i class="fa fa-refresh"></i>
                                            <span>Clear</span>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> --}}
                    <br>
                    <table class="tbl-delivery table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>#</th>
                            <th>No</th>
                            <th>ID</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('vehicles.license_plate', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('vehicles.license_plate', request('order'), request('sort')) }}';">Truck</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('directions.name', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('directions.name', request('order'), request('sort')) }}';">Direction</th>
                            <th>Delivery Date & Time</th>
                            <th>Return Date & Time</th>
                            <th>Total Orders</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $key => $list)
                            <tr class="breakrow">
                                <td class="btn_detail td">
                                    <button class='btn btn-sm btn-success'><i class='fa fa-plus'></i></button>
                                </td>
                                <td class="td">{{ $data->firstItem() + $key }}</td>
                                <td class="td">{{ $list->id }}</td>
                                <td class="td">{{ $list->vehicle->license_plate ?? null }}</td>
                                <td class="td">{{ $list->direction->name ?? null }}</td>
                                <td class="td">{{ formatDateTime($list->delivery_date) }}</td>
                                <td class="td">{{ formatDateTime($list->expected_date) }}</td>
                                <td class="td">{{ $list->status == 'canceled' ? $list->canceled_bookings->count() : $list->bookings->count() }}</td>
                                <td style="text-transform: capitalize;
                                @switch ($list->status)
                                @case('preparation')
                                @break
                                @case('confirmed')
                                        color:#3674B3;
                                @case('approved')
                                        color:#3674B3;
                                @case('start_delivery')
                                        color:#3674B3;
                                @break
                                @case('canceled')
                                        color:#FA8072;
                                @break
                                @case('return')
                                @case('arrived_in_parking')
                                        color:#00ad4e;
                                @endswitch
                                        " class="td">{{ str_replace('_', ' ', $list->status) }}</td>
                                <td class="td">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'delivery-update'))
                                                <a href="{{url('delivery/'.$list->id.'/edit')}}"
                                                   class="dropdown-item">
                                                    @if($list->status == 'preparation')
                                                        <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                        @lang('fleet.edit')
                                                    @else
                                                        <span class="fa fa-info-circle" aria-hidden="true"
                                                              style="color:#275380"></span>
                                                        @lang('fleet.detail')
                                                    @endif
                                                </a>
                                            @endif
                                            @if($list->status == 'preparation')
                                                @if(checkUserPermission($user_per, 'delivery-approve'))
                                                    <a class="dropdown-item" data-toggle="modal" href=""
                                                        data-target="#approve-{{$list->id}}">
                                                    <span class="fa fa-check-square-o text-primary" aria-hidden="true"
                                                            style="font-size:18px"></span>
                                                        @lang('fleet.approve')
                                                    </a>
                                                @endif
                                            @endif

                                            
                                            @if(in_array($list->status, ['preparation', 'approved']))
                                                @if(checkUserPermission($user_per, 'delivery-confirm'))
                                                    <a class="dropdown-item" data-toggle="modal" href=""
                                                    data-target="#myModal-{{$list->id}}">
                                                        <span class="fa fa-check-square-o text-primary" aria-hidden="true" style="font-size:18px"></span>
                                                        @lang('fleet.confirm')
                                                    </a>
                                                @endif
                                            @endif

                                            @if($list->status == 'preparation')
                                                @if(checkUserPermission($user_per, 'delivery-cancel'))
                                                    <a class="dropdown-item" data-toggle="modal" href=""
                                                    data-target="#deleteModal-{{$list->id}}">
                                                        <span class="fa fa-ban" aria-hidden="true" style="color: #dd4b39"></span>
                                                        @lang('fleet.cancel')
                                                    </a>
                                                @endif
                                            @endif

                                            @if($list->status == 'confirmed')
                                                <a class="dropdown-item" data-toggle="modal" href=""
                                                    data-target="#start-delivery-{{$list->id}}">
                                                    <span class="fa fa-forward text-primary" aria-hidden="true"
                                                    style="font-size:18px"></span>
                                                    Start Delivery
                                                </a>
                                            @endif

                                            @if(checkUserPermission($user_per, 'delivery-confirm'))
                                                @if($list->status == 'return')
                                                    <a class="dropdown-item" data-toggle="modal" href=""
                                                       data-target="#arrived-in-parking-{{$list->id}}">
                                                        <span class="fa fa-flag-checkered text-success" aria-hidden="true" style="font-size:18px"></span>
                                                        Arrived in Parking
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr class="datarow" style="display: none;">
                                <td colspan="10">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr class="table-light">
                                            <th>No</th>
                                            <th>Booking ID</th>
                                            <th>Product</th>
                                            <th>Compartment - Amount</th>
                                            <th>Customer</th>
                                            <th>Booking</th>
                                            <th>Expected Delivery Date</th>
                                            <th>Status</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @php($product_ids = [])
                                        @php($compartment_ids = [])
                                        @foreach($list->status == 'canceled' ? $list->canceled_bookings : $list->bookings as $booking)
                                            @php($product_ids[] = $booking->pivot->product_id)
                                            @php($compartment_ids[] = $list->status == 'canceled' ? $booking->pivot->compartment_id : $booking->pivot->delivery_compartment_id)
                                        @endforeach
                                        @php($products = \App\Model\Product::whereIn('id', $product_ids)->get()->groupBy('id'))
                                        @php($compartments = \App\Model\Compartment::whereIn('id', $compartment_ids)->get()->groupBy('id'))
                                        @foreach($list->status == 'canceled' ? $list->canceled_bookings : $list->bookings as $booking)
                                            <tr>
                                                <td><b class="small_head">No:</b>&nbsp;
                                                    {{ $loop->iteration }}
                                                </td>
                                                <td><b class="small_head">Booking ID:</b>&nbsp;
                                                    {{ $booking->id }}
                                                </td>
                                                <td><b class="small_head">Product:</b>&nbsp;
                                                    {{ isset($products[$booking->pivot->product_id]) ?  optional($products[$booking->pivot->product_id]->first())->name : null }}
                                                </td>
                                                <td><b class="small_head">Compartment - Amount:</b>&nbsp;
                                                    @if (filled($compartments))
                                                        @php($compartment_id = $list->status == 'canceled' ? $booking->pivot->compartment_id : $booking->pivot->delivery_compartment_id)
                                                        {{ optional(optional($compartments[$compartment_id])->first())->name . ' - ' . number_format(optional(optional($compartments[$compartment_id])->first())->amount,'2','.',',') }}
                                                    @endif
                                                </td>
                                                <td><b class="small_head">Customer:</b>&nbsp;
                                                    {{ $booking->customer->name ?? null }}
                                                </td>
                                                <td><b class="small_head">Booking:</b>&nbsp;
                                                    {{ formatDateTime($booking->created_at) }}
                                                </td>
                                                <td><b class="small_head">Expected Delivery Date:</b>&nbsp;
                                                    {{ formatDateTime($booking->expected_at) }}
                                                </td>
                                                @if($list->status == 'canceled')
                                                    <td style="color: #FA8072"><b class="small_head">Status:</b>&nbsp;Canceled</td>
                                                @else
                                                    <td style="text-transform: capitalize"> <b class="small_head">Status:</b>&nbsp;{{ str_replace('_', ' ', $booking->pivot->status) }}</td>
                                                @endif
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>

                            @if(in_array($list->status, ['preparation', 'approved']))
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

                            @if($list->status == 'preparation')
                                @include('delivery.approve')

                                <div id="deleteModal-{{$list->id}}" class="modal fade" role="dialog">
                                    <div class="modal-dialog">
                                        <!-- Modal content-->
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Cancel Delivery</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are sure to cancel Delivery?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-danger" type="button"
                                                        onclick="cancel_delivery({{$list->id}})">@lang('fleet.cancel')
                                                </button>
                                                <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">@lang('fleet.close')</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($list->status == 'confirmed')
                                <div id="start-delivery-{{$list->id}}" class="modal fade" role="dialog">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Start Delivery</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to start Delivery?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form action="{{ url('delivery/' . $list->id) . '/start_delivery' }}" method="post">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
                                                    <button type="button" class="btn btn-default save-cancel" data-dismiss="modal">@lang('fleet.close')</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($list->status == 'return')
                                <div id="arrived-in-parking-{{$list->id}}" class="modal fade" role="dialog">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Arrived in Parking</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you vehicle arrived in parking?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form action="{{ url('delivery/' . $list->id) . '/arrived_in_parking' }}" method="post">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
                                                    <button type="button" class="btn btn-default save-cancel" data-dismiss="modal">@lang('fleet.close')</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <tr>
                                <td colspan="999" class="text-center">No Record</td>
                            </tr>
                        @endforelse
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
@endsection

@section("script")
    <script type="text/javascript">
        @if(checkUserPermission($user_per, 'delivery-confirm'))
            function confirm_delivery(id) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '{{url("")}}' + '/delivery/' + id + '/confirm',
                    type: 'POST',
                    data: {id: id},
                    dataType: 'json',
                }).done(function (data) {
                    if (data.success) {
                        $.confirm({
                            title: 'Message!',
                            content: 'Confirm delivery successfully!',
                            type: 'green',
                            typeAnimated: true,
                            buttons: {
                                ok: {
                                    text: 'OK',
                                    btnClass: 'btn-green',
                                    action: function(){
                                        location.reload();
                                    }
                                },
                            }
                        });
                    } else {
                        $.confirm({
                            title: 'Message!',
                            content: data.message,
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'close',
                                },
                            }
                        });
                    }
                }).fail(function (e) {
                    console.log(e);
                    $.confirm({
                        title: 'Message!',
                        content: 'Something went wrong!',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'close',
                            },
                        }
                    });
                });
            }
        @endif

        @if(checkUserPermission($user_per, 'delivery-cancel'))
            function cancel_delivery(id) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '{{url("")}}' + '/delivery/' + id + '/cancel',
                    type: 'POST',
                    data: {id: id},
                    dataType: 'json',
                }).done(function () {
                    $.confirm({
                        title: 'Message!',
                        content: 'Cancel delivery successfully!',
                        type: 'green',
                        typeAnimated: true,
                        buttons: {
                            ok: {
                                text: 'ok',
                                btnClass: 'btn-green',
                                action: function(){
                                    location.reload();
                                }
                            },
                        }
                    });
                }).fail(function (e) {
                    console.log(e);
                    $.confirm({
                        title: 'Message!',
                        content: 'Something went wrong!',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'close',
                            },
                        }
                    });
                });
            }
        @endif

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
    </script>
{{--    <script src="{{ asset('assets/js/javascript_table.js') }}"></script>--}}
@endsection
