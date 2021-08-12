@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fas fa-people-carry float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.drivers')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.reports')</li>
    <li class="breadcrumb-item active">@lang('menu.drivers')</li>
@endsection
@section('content')
    <div class="row" id="single_period">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('menu.drivers')
                        @if(checkUserPermission($user_per, 'report-driver-export'))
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
                                    style="@if (request('run_date')) display: block; @else display: none @endif">
                                    <form action="/report/driver" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-12">
                                                <label>
                                                    @lang('report.run_date')
                                                </label>
                                                <date-picker
                                                    v-model="run_date"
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
                                                        <a href="{{url('report/driver')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                <th>@lang('report.driver_name')</th>
                                <th>@lang('report.phone_number')</th>
                                <th>@lang('report.assigned_truck')</th>
                                <th>@lang('report.capacity')</th>
                                <th>@lang('report.employee_start_date')</th>
                                <th>@lang('report.employee_status')</th>
                                <th>@lang('report.license_expiry_date')</th>
                                <th>@lang('report.date_passed_due')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $index => $driver)
                                <tr>
                                <td class="td">{{$data->firstItem()+$index}}</td>
                                <td class="td">{{$driver->name ?? ''}}</td>
                                <td class="td">{{$driver->phone_number ?? ''}}</td>
                                <td class="td">{{$driver->vehicle->model ?? ''}}</td>
                                <td class="td">{{$driver->vehicle ? $driver->vehicle->compartments->sum('amount') : 0}}</td>
                                <td class="td">{{formatDate($driver->created_at) ?? ''}}</td>
                                <td class="td">
                                        @if($driver->status)
                                            @lang('fleet.in_service')
                                        @else 
                                            @lang('fleet.resigned')
                                        @endif
                                </td>
                                <td class="td">{{ formatDate($driver->license_expiry_date) ?? null }}</td>
                                <td class="td">
                                        @if(request('run_date'))
                                            @if(Carbon\Carbon::parse(request('run_date'))->gt(Carbon\Carbon::parse($driver->license_expiry_date)))
                                                {{ Carbon\Carbon::parse(request('run_date'))->diffInDays($driver->license_expiry_date) }}
                                            @else
                                                - {{ Carbon\Carbon::parse(request('run_date'))->diffInDays($driver->license_expiry_date) }}
                                            @endif
                                        @endif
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
    <script src="{{ url('framework/public'.mix('dist/js/report/single_period.js')) }}"></script>
@endsection
