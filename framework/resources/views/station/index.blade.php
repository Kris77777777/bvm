@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-fire float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.stations')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.station')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.station')
                        @if(checkUserPermission($user_per, 'station-create'))
                            <a href="{{url("station/create")}}" class="btn btn-warning pull-right">
                            <i class="fa fa-plus"></i> @lang('fleet.add') @lang('fleet.station')
                            </a>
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
                                                    <i class="fa fa-chevron-down"></i></span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" 
                                    style="@if(request('name') || request('location_code')) display: block; @else display: none @endif">
                                    <form action="/station" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label for="name">@lang('fleet.name')</label>
                                                <input type="text" 
                                                        id="name" 
                                                        name="name" 
                                                        placeholder="Search by name"
                                                        value="{{ request()->name }}" 
                                                        class="form-control"/>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="location_code">@lang('fleet.location_code')</label>
                                                <input type="text" 
                                                        id="location_code" 
                                                        name="location_code" 
                                                        placeholder="Search by location code"
                                                        value="{{ request()->location_code }}" 
                                                        class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-12">
                                                <div class="input-group">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-success" type="submit" title="Search" style="border-radius: 3px">
                                                            <i class="fa fa-search"></i>
                                                            <span>Search</span>
                                                        </button>&nbsp;
                                                        <a href="{{url('station')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                <th style="cursor:pointer;"
                                    class="{{ getClassSorting('code', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('code', request('order'), request('sort')) }}';">Location Code</th>
                                <th style="cursor:pointer;"
                                    class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">Station Name</th>
                                <th>@lang('fleet.customer')</th>
                                <th>@lang('fleet.distance')</th>
                                <th>@lang('fleet.station_type')</th>
                                <th>@lang('fleet.route')</th>
                                <th>@lang('fleet.booking_status')</th>
                                <th>@lang('fleet.created_by')</th>
                                <th>@lang('fleet.approved_by')</th>
                                <th>@lang('fleet.approved_at')</th>
                                <th>@lang('fleet.approve')</th>
                                @if(checkUserPermissionOr($user_per, ['station-update', 'station-delete']))
                                <th>@lang('fleet.action')</th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $index => $station)
                                <tr>
                                <td class="td">{{$data->firstItem()+$index}}</td>
                                <td class="td">{{$station->location_code}}</td>
                                <td class="td">{{$station->name}}</td>
                                <td class="td">{{$station->customer->name ?? ''}}</td>
                                <td class="td">{{$station->distance}}</td>
                                <td class="td">{{$station->station_type->name ?? ''}}</td>
                                <td class="td">{{$station->route->name ?? ''}}</td>
                                <td class="td">
                                        @if($station->orders_count > 0)
                                            <span class="badge badge-success">@lang('fleet.booked')<span>
                                        @else 
                                            <span class="badge badge-info">@lang('fleet.available')<span>
                                        @endif
                                </td>
                                <td class="td">{{$station->creator->name ?? 'N/A'}}</td>
                                <td class="td">{{$station->approver->name ?? 'N/A'}}</td>
                                <td class="td">{{ formatDateTime($station->created_at) ?? null }}</td>
                                <td class="td">
                                        @if(checkUserPermission($user_per, 'station-create'))
                                            @if($station->status == 'approved')
                                                <button disabled="disabled" class="btn btn-info">@lang('fleet.approved')</button>
                                            @else
                                                <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$station->id}}">@lang('fleet.approve')</button>
                                            @endif
                                        @else 
                                            @if($station->status == 'approved')
                                                <span class="badge badge-info">@lang('fleet.approved')</span>
                                            @else
                                                <span class="badge badge-warning">@lang('fleet.pending')</span>
                                            @endif
                                        @endif
                                        @include('station.approve')
                                    </td>
                                @if(checkUserPermissionOr($user_per, ['station-update', 'station-delete']))
                                <td class="td">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success dropdown-toggle"
                                                    data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                    @if(checkUserPermission($user_per, 'station-update'))
                                        <a class="dropdown-item" href="{{ url("/station/".$station->id."/edit")}}"><span
                                                    aria-hidden="true"
                                                    class="fa fa-edit"
                                                    style="color: #f0ad4e;"></span>
                                                    @lang('fleet.edit')
                                        </a>
                                    @endif
                                    @if(checkUserPermission($user_per, 'station-delete'))
                                            @if($station->orders_count == 0 && $station->status != 'approved')
                                        <a class="dropdown-item" href="" data-id="{{$station->id}}" data-toggle="modal"
                                            data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"
                                                                        style="color: #dd4b39"></span>
                                                                        @lang('fleet.delete')
                                        </a>
                                        @endif
                                    @endif

                                        {!! Form::open(['url' => 'station/'.$station->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$station->id]) !!}

                                        {!! Form::hidden("id",$station->id) !!}

                                        {!! Form::close() !!}
                                            </div>
                                        </div>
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

    <!-- Modal -->
    <div id="myModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.delete')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.station')])</p>
                </div>
                <div class="modal-footer">
                    <button id="del_btn" class="btn btn-danger" type="button"
                            data-submit="">@lang('fleet.delete')</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
@endsection
@section("script")
    <script type="text/javascript">
        $("#del_btn").on("click", function () {
            var id = $(this).data("submit");
            $("#form_" + id).submit();
        });
        $('#myModal').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;
            $("#del_btn").attr("data-submit", id);
        });
    </script>
@endsection
