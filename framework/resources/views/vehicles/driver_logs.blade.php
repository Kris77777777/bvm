@extends('layouts.app')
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
                    <table class="table" id="data_table">
                      <thead class="thead-inverse">
                        <tr>
                          <th>No</th>
                          <th>@lang('fleet.vehicle')</th>
                          <th>@lang('fleet.driver')</th>
                          <th>@lang('fleet.assigned_on')</th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach($logs as $index => $row)
                        <tr>
                          <td>{{$index+1}}</td>
                          <td>{{$row->vehicle->make ?? ''}} - {{$row->vehicle->model ?? ''}} - {{$row->vehicle->license_plate ?? ''}}</td>
                          <td>{{$row->driver->name ?? '' }}</td>
                          <td>{{date('d-m-Y g:i A',strtotime($row->date))}}</td>
                        </tr>
                      @endforeach
                      </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection