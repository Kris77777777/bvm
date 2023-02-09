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
                                    style="@if (request('from_date') || request('to_date') || request('status')) display: block; @else display: none @endif">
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
                                            <div class="col-md-6">
                                                <label for="status">@lang('fleet.status')</label>
                                                <select id="status" name="status" v-model="status" class="form-control">
                                                    <option value=" ">All</option>
                                                    @foreach($states as $status)
                                                        <option value="{{strtolower(str_replace(' ', '_', $status['name']))}}" @if(request()->status == strtolower(str_replace(' ', '_', $status['name']))) selected @endif>
                                                            {{ $status['name'] }}
                                                        </option>
                                                    @endforeach
                                                    <option value="completed" @if(request()->status == 'completed') selected @endif>
                                                        Completed
                                                    </option>
                                                </select>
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
                            <thead class="thead-inverse" id="tbl_head">
                                <tr>
                                    <th>No</th>
                                    <th>@lang('report.date')</th>
                                    <th>@lang('report.truck')</th>
                                    <th>@lang('report.station_name')</th>
                                    <th>@lang('report.location_code')</th>
                                    @foreach($products as $product)
                                    <th><strong>{{ $product->name ?? '' }}</strong> @lang('report.delivery_amount')</th>
                                    @endforeach
                                    <th>@lang('report.remark_description')</th>
                                    <th>@lang('fleet.status')</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $index => $delivery)
                                <tr>
                                    <td class="td">{{$data->firstItem()+$index}}</td>
                                    <td class="td">{{formatDate($delivery->delivery_date) ?? null }}</td>
                                    <td class="td">{{$delivery->vehicle->vehicle_model ?? 'N/A' }}</td>
                                    <td class="td">
                                        @foreach($delivery->orders->unique('customer_location_id') as $order)
                                            <p>{{ $order->customer->name ?? '' }}</p>
                                        @endforeach
                                    </td>
                                    <td class="td">
                                        @foreach($delivery->orders->unique('customer_location_id') as $order)
                                            <p>{{ $order->location->location_code ?? 'N/A' }}</p>
                                        @endforeach
                                    </td>
                                    @foreach($products as $product)
                                        @php
                                            $total = 0;
                                            foreach ($delivery->orders as $order) {
                                                if ($order->product_id == $product->id) {
                                                    $total += $order->amount;
                                                }
                                            }
                                        @endphp
                                        <td>{{ $total }}</td>
                                    @endforeach
                                    <td class="td">{{$delivery->description ?? 'N/A' }}</td>
                                    <td style="text-transform: capitalize;
                                        @switch ($delivery->status)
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
                                            " class="td">{{ str_replace('_', ' ', $delivery->status) }}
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
    <script src="{{ url('framework/public'.mix('dist/js/report/delivery.js')) }}"></script>
@endsection
