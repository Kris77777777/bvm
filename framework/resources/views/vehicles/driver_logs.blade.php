@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-history float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.driver_logs')</h1>
    </div>
@endsection
@section("breadcrumb")
<li class="breadcrumb-item"><a href="{{ route("vehicles.index")}}">@lang('fleet.vehicles')</a></li>
<li class="breadcrumb-item active">@lang('fleet.driver_logs')</li>
@endsection
@section('content')
 <div class="row" id="driver-log">
        <div class="col-md-12">
            <div class="card card-success">
                 <div class="card-header">
              <h3 class="card-title">@lang('fleet.driver_logs')</h3>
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
                                                    <i class="fa fa-chevron-down"></i></span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" 
                                    style="@if(request('name') || request('from_date') || request('to_date')) display: block; @else display: none @endif">
                                    <form action="/driver-logs" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label for="name">@lang('fleet.driver')</label>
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
                                                        <a href="{{url('driver-logs')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                    <th>@lang('fleet.driver')</th>
                                    <th>@lang('fleet.vehicle')</th>
                                    <th style="cursor:pointer;"
                                        class="{{ getClassSorting('date', request('order'), request('sort')) }}"
                                        onclick="location.href = '{{ getUrlOrderAndSort('date', request('order'), request('sort')) }}';">@lang('fleet.date')
                                    </th>
                                    <th>@lang('fleet.description')</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $index => $row)
                                <tr>
                                    <td class="td">{{$data->firstItem() + $index}}</td>
                                    <td class="td">{{ $row->driver->name ?? '' }}</td>
                                    <td class="td">{{ $row->vehicle->model ?? '' }} - {{ $row->vehicle->plate_number ?? '' }}</td>
                                    <td class="td">{{formatDateTime($row->date)}}</td>                                
                                    <td class="td">{{$row->description ?? '' }}</td>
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
    <script src="{{ url('framework/public'.mix('dist/js/driver_log/index.js')) }}"></script>
@endsection