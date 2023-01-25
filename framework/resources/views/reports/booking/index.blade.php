@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-book float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.bookings')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.reports')</li>
    <li class="breadcrumb-item active">@lang('menu.bookings')</li>
@endsection
@section('content')
    <div class="row" id="multi_period">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('menu.bookings')
                        @if(checkUserPermission($user_per, 'report-booking-export'))
                            <button class="btn btn-warning pull-right" 
                                type="button"
                                @click="export_excel"
                                style="border-radius: 3px">
                                <i class="fa fa-file-excel-o"></i>&nbsp;
                                <span>@lang('report.export_excel')</span>
                            </button>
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
                                        <span class="pull-right" style="cursor: pointer;"
                                                data-widget="collapse" data-toggle="tooltip" title=""
                                                data-original-title="Collapse">
                                            <i class="fa fa-chevron-down"></i>
                                        </span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" 
                                    style="@if (request('from_date') || request('to_date')) display: block; @else display: none @endif">
                                    <form action="/report/booking" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label>
                                                    @lang('report.from_date')
                                                </label>
                                                <date-picker
                                                    v-model="from_date"
                                                    value-type="YYYY-MM-DD"
                                                    format="DD-MM-YY"
                                                ></date-picker>
                                            </div>
                                            <div class="col-md-6">
                                                <label>
                                                    @lang('report.to_date')
                                                </label>
                                                <date-picker
                                                    v-model="to_date"
                                                    value-type="YYYY-MM-DD"
                                                    format="DD-MM-YY"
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
                                                        <a href="{{url('report/booking')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                            <thead class="thead-inverse" id="tbl_head">
                                <tr>
                                    <th width="3%">No</th>
                                    <th width="8%">@lang('fleet.booking_id')</th>
                                    <th width="13%">@lang('report.truck')</th>
                                    <th width="10%">@lang('report.booking_date')</th>
                                    <th width="10%">@lang('report.cancellation_date')</th>
                                    <th width="20%">@lang('report.customer_name')</th>
                                    <th width="17%">@lang('report.customer_location_code')</th>
                                    @foreach($products as $product)
                                    <th>@lang('fleet.total') <strong>{{ $product->name ?? '' }}</strong></th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $order)
                                <tr>
                                    <td class="td">{{ $data->firstItem()+$index}}</td>
                                    <td class="td" colspan="6">
                                        <table class="table">
                                            @foreach($bookings->where('booking_date', $order->booking->booking_date) as $booking)
                                                <tr>
                                                    <td width="9%">{{ $booking ? $booking->id : '' }}</td>
                                                    <td width="16%">{{ $booking ? $booking->vehicle->vehicle_compartment : '' }}</td>
                                                    <td width="13%">{{ formatDate($booking->booking_date ?? '') }}</td>
                                                    <td width="13%">{{ formatDateTime($booking->cancelled_date ?? '') }}</td>
                                                    <td width="25%">
                                                        @foreach($booking->orders->unique('customer_location_id') as $order)
                                                            <p>{{ $order->customer->name ?? '' }}</p>
                                                        @endforeach
                                                    </td>
                                                    <td width="19%">
                                                        @foreach($booking->orders->unique('customer_location_id') as $order)
                                                            <p>{{ $order->location->location_code ?? 'N/A' }}</p>
                                                        @endforeach
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    </td>
                                    @foreach($products as $product)
                                        <td>
                                        @php
                                            $volumns = App\Model\Order::whereHas('booking', function($q) use($order, $product) {
                                                $q->whereDate('booking_date', $order->booking->booking_date);
                                            })
                                            ->where('product_id', $product->id)->get();
                                        @endphp
                                        {{ $volumns->sum('amount') ?? 0 }}
                                        </td>
                                    @endforeach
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
@section('script')
    <script>
        var query_string = <?php echo json_encode($query_string) ?>
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/report/multi_period.js')) }}"></script>
@endsection