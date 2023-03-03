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

@section('content')
    @if(checkUserPermission($user_per, 'vehicles-compartments-availability-status-read'))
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
                            <div class="table-responsive">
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
                                            <td>{{ $vehicle->plate_number }}</td>
                                            <td>{{ $vehicle->driver->name ?? null }}</td>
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

                    <div class="row">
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
                                <div class="card-body table-responsive" 
                                    style="@if(request('vehicle') || request('status')) display: block; @else display: none @endif">
                                    <form action="/delivery" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label for="vehicle">Vehicle</label>
                                                <select class="form-control select2-data"
                                                    id="vehicle"
                                                    name="vehicle">
                                                    <option value="">All</option>
                                                    @foreach($all_vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}" @if(request()->vehicle == $vehicle->id) selected @endif>
                                                        {{ $vehicle->plate_number }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="status">Status</label>
                                                <select class="form-control select2-data"
                                                    id="status"
                                                    name="status">
                                                    <option value="">All</option>
                                                    @foreach($states as $status)
                                                    <option value="{{$status['id']}}" @if(request()->status == $status['id']) selected @endif>
                                                        {{ $status['name'] }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-12">
                                                <div class="input-group">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-success" type="submit" title="Search" style="border-radius: 3px">
                                                            <i class="fa fa-search"></i>
                                                            <span>Search</span>
                                                        </button>&nbsp;
                                                        <a href="{{url('delivery')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
                                                            <i class="fa fa-refresh"></i>
                                                            <span>Clear</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <table class="table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>#</th>
                            <th>No</th>
                            <th>ID</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('vehicles.plate_number', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('vehicles.plate_number', request('order'), request('sort')) }}';">@lang('fleet.vehicle')</th>
                            <th>Amount</th>
                            <th>Driver</th>
                            <th>Direction</th>
                            <th>Delivery Date</th>
                            <th>Expect Return Date</th>
                            <th>Total Orders</th>
                            <th>Status</th>
                            @if(checkUserPermissionOr($user_per, ['delivery-read', 'delivery-update', 'delivery-approve', 'delivery-confirm', 'delivery-cancel', 'delivery-start']))
                                <th>Action</th>
                            @endif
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
                                <td class="td">{{ $list->vehicle->vehicle_model ?? null }}</td>
                                <td class="td"><b>{{ number_format($list->orders->sum('amount'),'2','.',',') ?? 0 }}</b> Lites</td>
                                <td class="td">{{ $list->driver->name ?? null }}</td>
                                <td class="td">{{ $list->main_direction->name ?? null }}</td>
                                <td class="td">{{ formatDate($list->delivery_date) }}</td>
                                <td class="td">{{ formatDate($list->expect_return_date) }}</td>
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
                                @endswitch
                                        " class="td">{{ str_replace('_', ' ', $list->status) }}
                                </td>
                                @if(checkUserPermissionOr($user_per, ['delivery-read', 'delivery-update', 'delivery-approve', 'delivery-confirm', 'delivery-cancel', 'delivery-start']))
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
                                                    @if($list->status == 'preparation' || $list->status == 'approved')
                                                        <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                        @lang('fleet.edit')
                                                    @else
                                                        <span class="fa fa-info-circle" aria-hidden="true"
                                                              style="color:#275380"></span>
                                                        @lang('fleet.detail')
                                                    @endif
                                                </a>
                                            @elseif(checkUserPermission($user_per, 'delivery-read'))
                                                @if($list->status != 'preparation' || $list->status != 'approved')
                                                <a href="{{url('delivery/'.$list->id)}}"
                                                    class="dropdown-item">
                                                    <span class="fa fa-info-circle" aria-hidden="true"
                                                        style="color:#275380"></span>
                                                    @lang('fleet.detail')
                                                </a>
                                                @endif
                                            @endif
                                            @if($list->status == 'preparation')
                                                @if(checkUserPermission($user_per, 'delivery-approve'))
                                                    @php
                                                        $maintenance = $list->vehicle->maintenances()->where('state_id', 1)->count();
                                                    @endphp
                                                    @if ($maintenance > 0)
                                                        <a class="dropdown-item" data-toggle="modal" href=""
                                                            data-target="#approve-fail">
                                                        <span class="fa fa-forward text-primary" aria-hidden="true"
                                                                style="font-size:18px"></span>
                                                            @lang('fleet.approve')
                                                        </a>
                                                    @else
                                                        <a class="dropdown-item" data-toggle="modal" href=""
                                                            data-target="#approve-{{$list->id}}">
                                                        <span class="fa fa-check-square-o text-primary" aria-hidden="true"
                                                                style="font-size:18px"></span>
                                                            @lang('fleet.approve')
                                                        </a>
                                                    @endif
                                                @endif
                                            @endif

                                            @if(in_array($list->status, ['approved']))
                                                @if(checkUserPermission($user_per, 'delivery-confirm'))
                                                    <a class="dropdown-item" data-toggle="modal" href=""
                                                    data-target="#myModal-{{$list->id}}">
                                                        <span class="fa fa-check-square-o text-primary" aria-hidden="true" style="font-size:18px"></span>
                                                        @lang('fleet.confirm')
                                                    </a>
                                                @endif
                                            @endif

                                            @if($list->status == 'preparation' || $list->status == 'approved')
                                                @if(checkUserPermission($user_per, 'delivery-cancel'))
                                                    <a class="dropdown-item" data-toggle="modal" href=""
                                                    data-target="#cancelModal-{{$list->id}}">
                                                        <span class="fa fa-ban" aria-hidden="true" style="color: #dd4b39"></span>
                                                        @lang('fleet.cancel')
                                                    </a>
                                                @endif
                                            @endif

                                            @if($list->status == 'confirmed')
                                                @if(checkUserPermission($user_per, 'delivery-confirm'))
                                                    @if (count($data->where('vehicle_id', $list->vehicle_id)->where('status', 'start_delivery')) > 0)
                                                        <a class="dropdown-item" data-toggle="modal" href=""
                                                            data-target="#start-delivery-fail">
                                                            <span class="fa fa-forward text-primary" aria-hidden="true"
                                                            style="font-size:18px"></span>
                                                            @lang('fleet.start') @lang('fleet.delivery')
                                                        </a>
                                                    @else
                                                        <a class="dropdown-item" data-toggle="modal" href=""
                                                            data-target="#start-delivery-{{$list->id}}">
                                                            <span class="fa fa-forward text-primary" aria-hidden="true"
                                                            style="font-size:18px"></span>
                                                            @lang('fleet.start') @lang('fleet.delivery')
                                                        </a>
                                                    @endif
                                                @endif
                                            @endif

                                            @if($list->status == 'start_delivery')
                                                @if(checkUserPermission($user_per, 'delivery-start'))
                                                    <a class="dropdown-item" data-toggle="modal" href=""
                                                       data-target="#complete-{{$list->id}}">
                                                        <span class="fa fa-flag-checkered text-success" 
                                                            aria-hidden="true" style="font-size:18px">
                                                        </span>
                                                        @lang('fleet.complete')
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                    
                                </td>
                                @endif
                            </tr>
                            <tr class="datarow" style="display: none;">
                                <td colspan="20">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr class="table-light">
                                            <th>No</th>
                                            <th>Booking ID</th>
                                            <th>Product</th>
                                            <th>Compartment - Amount</th>
                                            <th>Station</th>
                                            <th>Booking</th>
                                            <th>Expected Delivery Date</th>
                                            <th>Status</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @php($product_ids = [])
                                        @php($compartment_ids = [])
                                        <!-- Blog cancel booking -->
                                        <!-- @foreach($list->status == 'canceled' ? $list->canceled_bookings : $list->bookings as $booking)
                                            @php($product_ids[] = $booking->pivot->product_id)
                                            @php($compartment_ids[] = $list->status == 'canceled' ? $booking->pivot->compartment_id : $booking->pivot->delivery_compartment_id)
                                        @endforeach -->

                                        <!-- @php($products = \App\Model\Product::whereIn('id', $product_ids)->get()->groupBy('id')) -->
                                        @php($compartments = \App\Model\Compartment::whereIn('id', $compartment_ids)->get()->groupBy('id'))
                                        @foreach($list->status == 'canceled' ? $list->canceled_bookings : $list->orders as $booking)
                                            <tr>
                                                <td><b class="small_head">No:</b>&nbsp;
                                                    {{ $loop->iteration }}
                                                </td>
                                                <td><b class="small_head">Booking ID:</b>&nbsp;
                                                    {{ $booking->id }}
                                                </td>
                                                <td><b class="small_head">Product:</b>&nbsp;
                                                    {{ $booking->product->name ?? 'N/A' }}
                                                </td>
                                                <td><b class="small_head">Compartment - Amount:</b>&nbsp;
                                                    {{ $booking->compartment->name ?? '' }} - {{ number_format($booking->amount,'2','.',',') ?? '' }}
                                                </td>
                                                <td><b class="small_head">Customer:</b>&nbsp;
                                                    {{ $booking->location->name ?? '' }}
                                                </td>
                                                <td><b class="small_head">Booking Date:</b>&nbsp;
                                                    {{ $booking->booking ? formatDate($booking->booking->booking_date) : '' }}
                                                </td>
                                                <td><b class="small_head">Expected Delivery Date:</b>&nbsp;
                                                    {{ $booking->booking ? formatDate($booking->booking->expect_delivery_date) : '' }}
                                                </td>
                                                <td>
                                                    @if($booking->status == 'pending')
                                                        <strong>@lang('fleet.pending')</strong>
                                                    @elseif($booking->status == 'in_progress')
                                                        <strong>@lang('fleet.in_progress')</strong>
                                                    @elseif($booking->status == 'arrived')
                                                        <strong>@lang('fleet.arrived')</strong>
                                                    @elseif($booking->status == 'drop_off')
                                                        <strong>@lang('fleet.drop_off')</strong>
                                                    @elseif($booking->status == 'completed')
                                                        <strong>@lang('fleet.completed')</strong>
                                                    @else
                                                        <strong>@lang('fleet.pending')</strong>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>

                            @if(in_array($list->status, ['preparation', 'approved']))
                                @include('delivery.confirm')                                
                                @include('delivery.cancel')
                            @endif

                            @if($list->status == 'preparation')
                                @include('delivery.approve')

                                @include('delivery.cancel')
                                
                                <div id="approve-fail" class="modal fade" role="dialog">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">@lang('fleet.approve')</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <p>@lang('fleet.approve_fail')</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-danger save-cancel" data-dismiss="modal">@lang('fleet.close')</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($list->status == 'confirmed')
                                @include('delivery.start_delivery')
                                <div id="start-delivery-fail" class="modal fade" role="dialog">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">@lang('fleet.start')</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <p>@lang('fleet.start_delivery_fail')</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-danger save-cancel" data-dismiss="modal">@lang('fleet.close')</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($list->status == 'start_delivery')
                                @include('delivery.complete')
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
    $('.select2-data').select2({
        width: '100%'
    })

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
    
@endsection
