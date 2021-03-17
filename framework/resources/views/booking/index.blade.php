@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-book float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.bookings')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.bookings')</li>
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
                    <h3 class="card-title">@lang('fleet.manage_bookings')
                        @if(checkUserPermission($user_per, 'booking-create'))
                            <a href="{{url("booking/create")}}"
                               class="btn btn-warning pull-right"><i class="fa fa-plus"></i> @lang('fleet.new_booking')</a>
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
                                            <label for="">Booking ID</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Customer Name</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Phone Number</label>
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
{{--                            <form action="{{url('booking')}}" method="get" class="form-inline pull-left">--}}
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
                            <form action="{{url('booking')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="Search">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="fa fa-search"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('booking')}}" style="color: white" class="btn btn-danger">
                                            <i class="fa fa-refresh"></i>
                                            <span>Clear</span>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> --}}
                    <br>
                    <table class="tbl-booking table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>#</th>
                            <th>No</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('id', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('id', request('order'), request('sort')) }}';">
                                Booking ID
                            </th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('customers.name', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('customers.name', request('order'), request('sort')) }}';">Customer Name</th>
                            <th>Phone Number</th>
                            <th>Booking Date & Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($bookings as $index => $booking)
                            <tr class="breakrow">
                                <td class="btn_detail td">
                                    <button class='btn btn-sm btn-success'><i class='fa fa-plus'></i></button>
                                </td>
                                <td class="td">{{$bookings->firstItem()+$index}}</td>
                                <td class="td">{{$booking->id}}</td>
                                <td class="td">{{$booking->customer->name ?? null}}</td>
                                <td>012 345 678</td>
                                <td class="td">{{formatDateTime($booking->created_at)}}</td>
                                <td style="text-transform: capitalize;
                                @switch ($booking->status)
                                @case('pending')
                                @break
                                @case('approved')
                                @case('confirmed')
                                        color:#3674B3;
                                @break
                                @case('canceled')
                                        color:#FA8072;
                                @break
                                @case('completed')
                                        color:#00ad4e;
                                @endswitch
                                        " class="td">{{ str_replace('_', ' ', $booking->status) }}</td>
                                <td class="td">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'booking-update'))
                                                <a href="{{url('booking/'.$booking->id.'/edit')}}"
                                                   class="dropdown-item">
                                                    @if($booking->status == 'pending')
                                                        <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                        @lang('fleet.edit')
                                                    @else
                                                        <span class="fa fa-info-circle" aria-hidden="true"
                                                              style="color:#275380"></span>
                                                        @lang('fleet.detail')
                                                    @endif
                                                </a>
                                            @endif
                                            @if($booking->status == 'confirmed')
                                                <a class="dropdown-item" href="{{url('booking/print_booking/')}}"
                                                   title="@lang('fleet.print')" style="margin-bottom: 5px;"><i
                                                            class="fa fa-print"></i> @lang('fleet.print')</a>
                                            @endif

                                            @if($booking->can_confirm && in_array($booking->status, ['pending', 'approved']) && checkUserPermission($user_per, 'booking-confirm'))
                                                <a class="dropdown-item" data-id="{{$booking->id}}"
                                                   data-toggle="modal" data-target="#myModal-{{$booking->id}}">
                                                    <span class="fa fa-check-square-o" aria-hidden="true" href="#"
                                                          style="color: #1e90ff;font-size:18px"></span>
                                                    @lang('fleet.confirm')
                                                </a>
                                            @endif

                                            @if($booking->status == 'pending')
                                                @if($booking->can_confirm && checkUserPermission($user_per, 'booking-approve'))
                                                    <a class="dropdown-item" href="" data-toggle="modal"
                                                       data-target="#approveModal-{{$booking->id}}">
                                                    <span class="fa fa-check-square-o" aria-hidden="true"
                                                          style="color: #1e90ff;font-size:18px"></span>
                                                        @lang('fleet.approve')
                                                    </a>
                                                @endif
                                                @if(checkUserPermission($user_per, 'booking-cancel'))
                                                    <a class="dropdown-item" href="" data-toggle="modal"
                                                       data-target="#cancelModal-{{$booking->id}}">
                                                        <span class="fa fa-ban" aria-hidden="true"
                                                              style="color: #dd4b39"></span>
                                                        @lang('fleet.cancel')
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <tr class="datarow" style="display: none;">
                                <td colspan="9">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr class="table-light">
                                            <th>No</th>
                                            <th>Direction</th>
                                            <th>Customer Location Code</th>
                                            <th>Product</th>
                                            <th>Compartment - Amount</th>
                                            <th>Status</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($booking->compartments as $compartment)
                                            @php($customer_location = \App\Model\CustomerLocation::with('direction')->find($compartment->pivot->customer_location_id))
                                            @php($product = \App\Model\Product::find($compartment->pivot->product_id))
                                            <tr>
                                                <td><b class="small_head">No:</b>&nbsp{{ $loop->iteration }}</td>
                                                <td><b class="small_head">Direction:</b>&nbsp{{ $customer_location->direction->name ?? null }}</td>
                                                <td><b class="small_head">Customer Locatioin Code:</b>&nbsp
                                                    @if(isset($customer_location))
                                                        <a target="_blank" href="{{url('customers/location/' . $customer_location->id . '/edit')}}">
                                                            {{ $customer_location->location_code }}
                                                        </a>
                                                    @endif
                                                </td>
                                                <td><b class="small_head">Product:</b>&nbsp{{ $product->name ?? null }}</td>
                                                <td><b class="small_head">Compartment - Amount:</b>&nbsp{{ $compartment->name . ' - ' . $compartment->amount }}</td>
                                                <td style="text-transform: capitalize"><b class="small_head">Status</b>&nbsp{{ str_replace('_', ' ', $compartment->pivot->status) }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>

                            @if($booking->can_confirm && in_array($booking->status, ['pending', 'approved']) && checkUserPermission($user_per, 'booking-confirm'))
                                <div id="myModal-{{$booking->id}}" class="modal fade" role="dialog">
                                    <div class="modal-dialog">
                                        <!-- Modal content-->
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Confirm Booking</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Do you want to confirm Booking?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button id="confirm_booking" class="btn btn-danger" type="button"
                                                        onclick="confirm_booking({{$booking->id}})">Yes
                                                </button>
                                                <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">@lang('fleet.close')</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($booking->status == 'pending')
                                @if($booking->can_confirm && checkUserPermission($user_per, 'booking-approve'))
                                    <div id="approveModal-{{$booking->id}}" class="modal fade" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">@lang('fleet.approve') Booking</h4>
                                                    <button type="button" class="close" data-dismiss="modal">&times;
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are sure to approve booking?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button id="del_btn" class="btn btn-danger" type="button"
                                                            onclick="approve_booking({{$booking->id}})">Yes
                                                    </button>
                                                    <button type="button" class="btn btn-default"
                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if(checkUserPermission($user_per, 'booking-cancel'))
                                    <div id="cancelModal-{{$booking->id}}" class="modal fade" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">@lang('fleet.cancel_booking')</h4>
                                                    <button type="button" class="close" data-dismiss="modal">&times;
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>@lang('fleet.confirm_cancel')</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button id="del_btn" class="btn btn-danger" type="button"
                                                            onclick="cancel_booking({{$booking->id}})">Yes
                                                    </button>
                                                    <button type="button" class="btn btn-default"
                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @empty
                            <tr>
                                <td colspan="999" class="text-center">No Record</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                    <br>
                    <div style="margin-left:auto;" class="pull-right">
                        <div class="pagination">
                            {{ $bookings->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section("script")
    <script type="text/javascript">
        const url = '{{url('')}}';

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
                if (data.success) {
                    $.confirm({
                        title: 'Message!',
                        content: 'Confirm booking successfully!',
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
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: data.message,
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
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
                            text: 'Close',
                        },
                    }
                });
            });
        }

        function approve_booking(booking_id) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/booking/' + booking_id + '/approve',
                type: 'POST',
                data: {id: booking_id},
                dataType: 'json',
            }).done(function (data) {
                if (data.success) {
                    $.confirm({
                        title: 'Message!',
                        content: 'Approved booking successfully!',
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
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: data.message,
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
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
                            text: 'Close',
                        },
                    }
                });
            });
        }

        function cancel_booking(id) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/booking/' + id + '/cancel',
                type: 'POST',
                data: {id: id},
                dataType: 'json',
            }).done(function () {
                $.confirm({
                    title: 'Message!',
                    content: 'Cancel booking successfully!',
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
            }).fail(function () {
                $.confirm({
                    title: 'Message!',
                    content:'Could not Cancel booking!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
            });
        }       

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
