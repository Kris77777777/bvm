@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-truck float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.delivery_reports')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.reports')</li>
    <li class="breadcrumb-item active">@lang('fleet.delivery_reports')</li>
@endsection
@section('content')
    <div class="row" id="multi_period">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.delivery_reports')
                        @if(checkUserPermission($user_per, 'report-delivery-export'))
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
                                    <form action="/report/delivery" method="get">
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
                                                        <a href="{{url('report/delivery')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                            @php
                                $all_locations = [];
                                $all_customers = [];
                                foreach ($data as $delivery) {
                                    $count_location = count($delivery->orders->unique('customer_location_id'));
                                    $count_customer = count($delivery->orders->unique('customer'));
                                    $all_locations[] = $count_location;
                                    $all_customers[] = $count_customer;
                                }
                                $max_count_locations = max($all_locations);
                                $max_count_customers = max($all_customers);
                            @endphp
                            <thead class="thead-inverse" id="tbl_head">
                                <tr>
                                    <th width="15">@lang('report.date')</th>
                                    @for ($i = 0; $i < $max_count_locations; $i++)
                                        <th width="15">@lang('report.location_code') ({{ $i + 1 }})</th>
                                    @endfor
                                    <th width="15">@lang('report.truck')</th>
                                    <th width="15">@lang('report.driver')</th>
                                    <th width="15">@lang('report.second_driver')</th>
                                    @for ($i = 0; $i < $max_count_customers; $i++)
                                        <th width="15">@lang('fleet.customer') ({{ $i + 1 }})</th>
                                    @endfor
                                    <th width="15">@lang('fleet.distance')</th>
                                    <th width="15">@lang('report.fuel_for_mission')</th>
                                    <th width="15">@lang('report.mission_allowance')</th>
                                    <th width="15">@lang('report.fuel_for_in_city')</th>
                                    <th width="15">@lang('report.fuel_for_pump')</th>
                                    <th width="15">@lang('report.second_driver_mission_allowance')</th>
                                    @for ($i = 0; $i < $max_count_customers; $i++)
                                        <th width="15">@lang('report.customer_phone_number') ({{ $i + 1 }})</th>
                                    @endfor
                                    <th width="15">@lang('report.delivery_date')</th>
                                    <th width="15">@lang('fleet.expected_delivery_date')</th>
                                    <th width="15">@lang('report.seal_number')</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $index => $delivery)
                                <tr>
                                    <td>{{formatDate($delivery->created_at) ?? null }}</td>
                                    @foreach($delivery->orders->unique('customer_location_id') as $order)
                                        <td><p>{{$order->location->name ?? 'N/A'}}</p></td>
                                    @endforeach
                                    @if (count($delivery->orders->unique('customer_location_id')) < $max_count_locations)
                                        @for ($i = 0; $i < ($max_count_locations - count($delivery->orders->unique('customer_location_id'))); $i++)
                                            <td>N/A</td>
                                        @endfor
                                    @endif
                                    <td>{{$delivery->vehicle->vehicle_model ?? 'N/A' }}</td>
                                    <td>{{$delivery->driver->name ?? 'N/A' }}</td>
                                    <td>{{$delivery->second_driver->name ?? 'N/A' }}</td>
                                    @foreach($delivery->orders->unique('customer') as $order)
                                        <td><p>{{$order->customer->name ?? 'N/A'}}</p></td>
                                    @endforeach
                                    @if (count($delivery->orders->unique('customer')) < $max_count_customers)
                                        @for ($i = 0; $i < ($max_count_customers - count($delivery->orders->unique('customer'))); $i++)
                                            <td>N/A</td>
                                        @endfor
                                    @endif
                                    @php
                                        foreach ($delivery->orders->unique('customer_location_id') as $order) {
                                            if ($order->location->max('distance')) {
                                                $distance = $order->location->max('distance');
                                            }
                                        };
                                    @endphp
                                    <td>{{ $distance }}</td>
                                    <td>{{ $delivery->fuel_for_mission ?? '0' }}</td>
                                    <td>{{ $delivery->mission_allowance ?? '0.00' }}</td>
                                    <td>{{ $delivery->fuel_for_in_city ?? '0' }}</td>
                                    <td>{{ $delivery->fuel_for_pump ?? '0' }}</td>
                                    <td>{{ $delivery->second_driver_mission_allowance ?? '0.00' }}</td>
                                    @foreach($delivery->orders->unique('customer') as $order)
                                        <td><p>{{$order->customer->phone_number ?? 'N/A'}}</p></td>
                                    @endforeach
                                    @if (count($delivery->orders->unique('customer')) < $max_count_customers)
                                        @for ($i = 0; $i < ($max_count_customers - count($delivery->orders->unique('customer'))); $i++)
                                            <td>N/A</td>
                                        @endfor
                                    @endif
                                    <td>{{ formatDate($delivery->delivery_date) ?? 'N/A' }}</td>
                                    <td>{{ $delivery->expect_complete_delivery_date != null ? formatDate($delivery->expect_complete_delivery_date) : 'N/A' }}</td>
                                    <td>{{ $delivery->seal_number != null ? $delivery->seal_number : 'N/A' }}</td>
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
