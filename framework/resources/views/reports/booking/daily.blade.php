@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-calendar-plus-o float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.daily_bookings')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.reports')</li>
    <li class="breadcrumb-item active">@lang('menu.daily_bookings')</li>
@endsection
@section('content')
    <div class="row" id="multi_period">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('menu.daily_bookings')
                        @if(checkUserPermission($user_per, 'report-daily-booking-export'))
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
                                    <form action="/report/daily_booking" method="get">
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
                                                        <a href="{{url('report/daily_booking')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                    <th>No</th>
                                    <th>@lang('report.booking_date')</th>
                                    <th>@lang('report.truck')</th>
                                    <th>@lang('report.capacity')</th>
                                    <th>@lang('report.customer_name')</th>
                                    <th>@lang('report.customer_location_code')</th>
                                    <th>@lang('report.distance_km')</th>
                                    @foreach($products as $product)
                                        <th>{{ $product->name }}</th>
                                    @endforeach
                                    <th>@lang('report.move_to_delivery')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $booking)
                                <tr>
                                    <td class="td">{{$data->firstItem()+$index}}</td>
                                    <td class="td">{{ formatDate($booking->booking_date ?? '') }}</td>
                                    <td class="td">{{ $booking->vehicle->model ?? 'N/A' }}</td>
                                    <td class="td">{{ $booking->orders->sum('amount') ?? 0 }}</td>
                                    {{-- @php
                                        $location_ids = $booking->orders->unique('customer_location_id')->pluck('customer_location_id');
                                        $location = App\Model\Station::whereIn('id', $location_ids)->orderBy('distance', 'desc')->first();
                                        $customer_name = $booking->orders->where('customer_location_id', $location->id)->first()->customer->name;
                                    @endphp
                                    <td class="td">{{$customer_name ?? 'N/A'}}</td>
                                    <td class="td">{{$location->location_code ?? 'N/A'}}</td> --}}
                                    {{-- <td class="td" colspan="2">
                                        <table class="table">
                                            @foreach($booking->orders as $order)
                                            <tr>
                                                <td width="50%">{{ $order->customer->name ?? '' }}</td>
                                                <td>{{ $order->location->location_code ?? 'N/A' }}</td>
                                            </tr>
                                            @endforeach
                                        </table>
                                    </td> --}}
                                    <td class="td">
                                        @foreach($booking->orders->unique('customer_location_id') as $order)
                                            <p>{{ $order->customer->name ?? '' }}</p>
                                        @endforeach
                                    </td>
                                    <td class="td">
                                        @foreach($booking->orders->unique('customer_location_id') as $order)
                                            <p>{{ $order->location->location_code ?? 'N/A' }}</p>
                                        @endforeach
                                    </td>
                                    <td class="td">
                                    @php
                                        $distances = App\Model\Order::whereHas('booking', function($q) use($booking) {
                                            $q->whereDate('booking_date', $booking->booking_date);
                                        })
                                        ->with('location')
                                        ->get()
                                        ->map(function($order) {
                                            return $order->location->distance ?? 0;
                                        });
                                    @endphp
                                    {{$distances->unique()->sum()}}
                                    </td>
                                    @foreach($products as $product)
                                        <td>
                                        @php
                                            $volumns = App\Model\Order::whereHas('booking', function($q) use($booking, $product) {
                                                $q->whereDate('booking_date', $booking->booking_date);
                                            })
                                            ->where('product_id', $product->id)->get();
                                        @endphp

                                        {{ $volumns->sum('amount') ?? 0 }}
                                        </td>
                                    @endforeach
                                    <td>
                                        @php
                                        $delivery_ids = App\Model\Order::whereHas('booking', function($q) use($booking) {
                                                $q->whereDate('booking_date', $booking->booking_date);
                                            })->get()
                                            ->map(function($order) {
                                                return $order->delivery_id ? true : false;
                                            })->toArray();
                                        @endphp
                                        {{(in_array(true, $delivery_ids)) ? 'Yes' : 'No'}}
                                    </td>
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
