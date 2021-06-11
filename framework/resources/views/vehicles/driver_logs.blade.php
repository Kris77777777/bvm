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
 <div class="row">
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
                                <div class="card-body table-responsive" style="display: none">
                                    <div class="row form-group">
                                        <div class="col-md-4">
                                            <label for="">Driver</label>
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

                    <table class="table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                        <tr>
                          <th>No</th>
                          <th style="cursor:pointer;"
                            class="{{ getClassSorting('vehicles.license_plate', request('order'), request('sort')) }}"
                            onclick="location.href = '{{ getUrlOrderAndSort('vehicles.license_plate', request('order'), request('sort')) }}';">@lang('fleet.vehicle')</th>
                          <th style="cursor:pointer;"
                              class="{{ getClassSorting('drivers.name', request('order'), request('sort')) }}"
                              onclick="location.href = '{{ getUrlOrderAndSort('drivers.name', request('order'), request('sort')) }}';">@lang('fleet.driver')</th>
                          <th>@lang('fleet.assigned_on')</th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach($data as $index => $row)
                        <tr>
                         <td class="td">{{$data->firstItem() + $index}}</td>
                         <td class="td">{{$row->vehicle->make ?? ''}} - {{$row->vehicle->model ?? ''}} - {{$row->vehicle->license_plate ?? ''}}</td>
                         <td class="td">{{$row->name ?? '' }}</td>
                         <td class="td">{{formatDateTime($row->date)}}</td>
                        </tr>
                      @endforeach
                      </tbody>
                    </table>
                    <br>
                    @include('layouts.paginate')
                </div>
            </div>
        </div>
    </div>
@endsection