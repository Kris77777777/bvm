@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-book float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.bookings')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.booking')</li>
@endsection

@section('content')
    
    @include('bookings.head_status')

    <div class="row" id="booking">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.booking')
                        @if(checkUserPermission($user_per, 'booking-create'))
                            <a href="{{url("booking/create")}}" class="btn btn-warning pull-right">
                                <i class="fa fa-plus"></i> @lang('fleet.add') @lang('fleet.booking')</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-success collapsed-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        Search
                                        <span class="pull-right" 
                                            style="cursor: pointer;"
                                            data-widget="collapse" data-toggle="tooltip" title=""
                                            data-original-title="Collapse">
                                            <i class="fa fa-chevron-down"></i>
                                        </span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" 
                                    style="@if(request('name') || request('from_date') || request('to_date') || request('approved_by') || request('question_group')) display: block; @else display: none @endif">
                                    <form action="/booking" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label for="name">@lang('fleet.name')</label>
                                                <input type="text" 
                                                        id="name" 
                                                        name="name" 
                                                        placeholder="Search by name"
                                                        v-model="name"
                                                        value="{{ request()->name }}" 
                                                        class="form-control"/>
                                            </div>
                                            <div class="col-md-6">
                                                <label>
                                                    From Date - To Date
                                                </label>
                                                <date-picker
                                                    v-model="daterange"
                                                    value-type="YYYY-MM-DD"
                                                    range
                                                ></date-picker>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-12">
                                                <div class="input-group">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-success" 
                                                            type="button"
                                                            @click="filter"
                                                            style="border-radius: 3px">
                                                            <i class="fa fa-search"></i>
                                                            <span>Search</span>
                                                        </button>&nbsp;
                                                        <a href="{{url('booking')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" style="padding-bottom: 25px">
                            <thead class="thead-inverse">
                                <tr id="tbl_head">
                                    <th>@lang('fleet.n_o')</th>
                                    <th>@lang('fleet.customer')</th>
                                    <th>@lang('fleet.vehicle')</th>
                                    <th>@lang('fleet.booking_date')</th>
                                    <th>@lang('fleet.expected_delivery_date')</th>
                                    <th>@lang('fleet.created_by')</th>
                                    <th>@lang('fleet.approved_by')</th>
                                    <th>@lang('fleet.approve')</th>
                                    @if(checkUserPermissionOr($user_per, ['booking-read', 'booking-update', 'booking-delete']))
                                    <th>@lang('fleet.action')</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $key => $list)
                                <tr>
                                    <td class="td">{{ $data->firstItem() + $key }}</td>
                                    <td class="td">{{ $list->customer->name ?? 'N/A' }}</td>
                                    <td class="td">{{ $list->vehicle->vehicle_model ?? 'N/A' }}</td>
                                    <td class="td">{{ $list->booking_date ?? 'N/A' }}</td>
                                    <td class="td">{{ $list->expect_delivery_date ?? 'N/A' }}</td>
                                    <td class="td">{{ $list->creator->name ?? 'N/A' }}</td>
                                    <td class="td">{{ $list->approver->name ?? 'N/A' }}</td>
                                    <td class="td">
                                        @if(checkUserPermission($user_per, 'booking-approve'))
                                            @if($list->status == 'approved')
                                                <button disabled="disabled" class="btn btn-info">@lang('fleet.approved')</button>
                                            @elseif($list->status == 'cancelled')
                                                <span class="text-danger bold">{{ ucfirst($list->status) }}</span>
                                            @else
                                                @php
                                                    $maintenance = $list->vehicle->maintenances()->where('state_id', 1)->count();
                                                @endphp
                                                @if ($maintenance > 0)
                                                    <button class="btn btn-warning"  data-toggle="modal" data-target="#approve-fail">@lang('fleet.approve')</button>
                                                @else
                                                    <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$list->id}}">@lang('fleet.approve')</button>
                                                @endif
                                            @endif
                                            @include('bookings.approve')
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
                                        @else 
                                            @if($list->status == 'approved')
                                                <span class="badge badge-info">@lang('fleet.approved')</span>
                                            @elseif($list->status == 'cancelled')
                                                <span class="text-danger bold">{{ ucfirst($list->status) }}</span>
                                            @else 
                                                <span class="badge badge-warning">@lang('fleet.pending')</span>
                                            @endif
                                        @endif
                                    </td>
                                @if(checkUserPermissionOr($user_per, ['booking-read', 'booking-update', 'booking-delete']))
                                <td class="td">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success dropdown-toggle"
                                                    data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                                    @if(checkUserPermission($user_per, 'booking-update'))
                                                        <a class="dropdown-item" href="{{ url("/booking/".$list->id."/edit") }}">
                                                            @if ($list->startedDelivery() || $list->status == 'cancelled')
                                                                <span class="fa fa-info-circle" aria-hidden="true" style="color:#275380"></span>
                                                                @lang('fleet.detail')
                                                            @else
                                                                <span aria-hidden="true" class="fa fa-edit" style="color: #f0ad4e;"></span>
                                                                @lang('fleet.edit')
                                                            @endif
                                                        </a>
                                                    @elseif(checkUserPermission($user_per, 'booking-read'))
                                                        <a class="dropdown-item" href="{{ url("/booking/".$list->id) }}">
                                                            <span class="fa fa-info-circle" aria-hidden="true"
                                                            style="color:#275380"></span>
                                                            @lang('fleet.detail')                                                        
                                                        </a>
                                                    @endif
                                                    @if(checkUserPermission($user_per, 'booking-cancel') && $list->status != 'cancelled' && !$list->startedDelivery())
                                                        <a class="dropdown-item" 
                                                            data-toggle="modal" 
                                                            href="#"
                                                            data-target="#cancel{{$list->id}}">
                                                            <span aria-hidden="true" class="fa fa-ban" style="color: #dd4b39"></span>
                                                            @lang('fleet.cancel')
                                                        </a>
                                                    @endif
                                                    @if(checkUserPermission($user_per, 'booking-delete') && $list->status == 'pending')
                                                        <a class="dropdown-item" 
                                                            data-toggle="modal" 
                                                            href="#"
                                                            data-target="#myModal_{{$list->id}}">
                                                            <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span>
                                                            @lang('fleet.delete')
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            @include('bookings.delete')
                                            @include('bookings.cancel')
                                        </td>
                                        @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="999" class="text-center">No Record</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <br>
                    @include('layouts.paginate')
                </div>
            </div>
        </div>
    </div>
@endsection

@section("script")
    <script>
        var query_string = <?php echo json_encode($query_string) ?>
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/booking/index.js')) }}"></script>
    <script>
        $('.select2').select2({
            width: '100%'
        })
    </script>
@endsection
