@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fas fa-truck float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.vehicles')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.reports')</li>
    <li class="breadcrumb-item active">@lang('menu.vehicles')</li>
@endsection
@section('content')
    <div class="row" id="multi_period">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('menu.vehicles')
                        @if(checkUserPermission($user_per, 'report-vehicle-export'))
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
                                    <form action="/report/vehicle" method="get">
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
                                                        <a href="{{url('report/vehicle')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                <th>@lang('report.model')</th>
                                <th>@lang('report.brand')</th>
                                <th>@lang('report.manufacturing_year')</th>
                                <th>@lang('report.capacity')</th>
                                <th>@lang('report.frame_number')</th>
                                <th>@lang('report.engine_number')</th>
                                <th>@lang('report.pump_build_in')</th>
                                <th>@lang('report.semi_plate_number')</th>
                                <th>@lang('report.mileage')</th>
                                <th>@lang('report.max_delivery_distance')</th>
                                @foreach($compartments as $compartment)
                                    <th>{{ $compartment->name ?? '' }}</th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $index => $vehicle)
                                <tr>
                                    <td class="td">{{$data->firstItem()+$index}}</td>
                                    <td class="td">{{$vehicle->model ?? ''}}</td>
                                    <td class="td">{{$vehicle->brand ?? ''}}</td>
                                    <td class="td">{{$vehicle->vehicle_made_year ?? ''}}</td>
                                    <td class="td">{{$vehicle->compartments ? $vehicle->compartments->sum('amount') : 0}}</td>
                                    <td class="td">{{$vehicle->frame_number ?? ''}}</td>
                                    <td class="td">{{$vehicle->engine_number ?? ''}}</td>
                                    <td class="td">
                                        @if($vehicle->pump_built_in)
                                            Yes
                                        @else 
                                            No
                                        @endif
                                    </td>
                                    <td class="td">{{$vehicle->semitrailer_plate_number ?? 'N/A'}}</td>
                                    <td class="td">{{$vehicle->mileage ?? ''}}</td>
                                    <td class="td">{{ $vehicle->maximum_delivery_distance ?? '' }}</td>
                                    @foreach($compartments as $compartment)
                                        <td>{{ ($vehicle->id == $compartment->vehicle_id) ? $compartment->amount : '' }}</td>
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
