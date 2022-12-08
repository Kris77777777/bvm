@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('fleet.vehicle_inspection')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.vehicle_inspection')</li>
@endsection
@section('extra_css')
    <style>
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #007bff00;
            border-color: black;
            padding: 1px 10px;
            color: black;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            margin-right: 5px;
            color: black;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: gray;
        }
    </style>
@endsection

@section('content')
    <div class="row" id="inspection">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.vehicle_inspection')
                        @if(checkUserPermission($user_per, 'vehicle-inspection-create'))
                            <a href="{{url("vehicle-inspection/create")}}" class="btn btn-warning pull-right">
                                <i class="fa fa-plus"></i> @lang('fleet.add') @lang('fleet.vehicle_inspection')</a>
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
                                    style="@if(request('type') || request('from_date') || request('to_date')) display: block; @else display: none @endif">
                                    <form action="/vehicle-inspection" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label for="type">@lang('fleet.inspection_type')</label>
                                                <select id="type" 
                                                        name="type" 
                                                        v-model="type"
                                                        class="form-control">
                                                        <option value=" ">All</option>
                                                        <option value="schedule" @if(request()->type == 'schedule') selected @endif>
                                                            @lang('fleet.schedule_inspection')
                                                        </option>
                                                        <option value="daily" @if(request()->type == 'daily') selected @endif>
                                                            @lang('fleet.daily_inspection')
                                                        </option>
                                                </select>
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
                                                        <a href="{{url('vehicle-inspection')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                            <thead class="thead-inverse">
                            <tr id="tbl_head">
                                <th>@lang('fleet.n_o')</th>
                                <th>@lang('fleet.inspection_type')</th>
                                <th>@lang('fleet.vehicle')</th>
                                <th>@lang('fleet.mileage')</th>
                                <th>@lang('fleet.inspection_date')</th>
                                <th>@lang('fleet.created_by')</th>
                                <th>@lang('fleet.approved_by')</th>
                                <th>@lang('fleet.approved_at')</th>
                                <th>@lang('fleet.status')</th>
                                @if(checkUserPermissionOr($user_per, ['vehicle-inspection-update', 'vehicle-inspection-delete']))
                                <th>@lang('fleet.action')</th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $key => $list)
                                <tr>
                                    <td class="td">{{ $data->firstItem() + $key }}</td>
                                    <td class="td">
                                        @if($list->type == 'schedule')
                                            <strong> @lang('fleet.schedule_inspection') </strong>
                                        @else
                                            <strong> @lang('fleet.daily_inspection') </strong>
                                        @endif
                                    </td>
                                    <td class="td">{{ $list->vehicle->model ?? '' }}</td>
                                    <td class="td">{{ $list->mileage ?? '' }}</td>
                                    <td class="td">{{ formatDateTime($list->inspection_date) ?? null }}</td>
                                    <td class="td">{{ $list->creator->name ?? 'N/A' }}</td>
                                    <td class="td">{{ $list->approver->name ?? 'N/A' }}</td>
                                    <td class="td">{{ $list->approved_at ?formatDateTime($list->approved_at) : 'N/A' }}</td>
                                    <td class="td">
                                        @if(checkUserPermission($user_per, 'vehicle-inspection-approve'))
                                            @if($list->is_approved)
                                                <button disabled="disabled" class="btn btn-info">@lang('fleet.approved')</button>
                                            @else
                                                <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$list->id}}">@lang('fleet.approve')</button>
                                            @endif
                                            @include('vehicle-inspection.approve')
                                        @else 
                                            @if($list->is_approved)
                                                <span class="badge badge-info">@lang('fleet.approved')</span>
                                            @else 
                                                <span class="badge badge-danger">@lang('fleet.pending')</span>
                                            @endif
                                        @endif
                                    </td>
                                    @if(checkUserPermissionOr($user_per, ['vehicle-inspection-update', 'vehicle-inspection-delete']))
                                    <td class="td">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-success dropdown-toggle"
                                                        data-toggle="dropdown">
                                                    <span class="fa fa-gear"></span>
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu custom" role="menu">
                                                    <a href="{{url('vehicle-inspection/'.$list->id.'/edit')}}"
                                                    class="dropdown-item">
                                                        @if(checkUserPermission($user_per, 'vehicle-inspection-update') && !$list->checked_by && !$list->approved_by)
                                                            <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                            @lang('fleet.edit')
                                                        @else
                                                            <span class="fa fa-info-circle" aria-hidden="true"
                                                                style="color:#275380"></span>
                                                            @lang('fleet.detail')
                                                        @endif
                                                    </a>
                                                    @if(checkUserPermission($user_per, 'vehicle-inspection-delete') && isset($list->status) != 'approved')
                                                        <a class="dropdown-item" data-toggle="modal" href=""
                                                        data-target="#myModal-{{$list->id}}">
                                                            <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span> @lang('fleet.delete')
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>

                                            @if(checkUserPermission($user_per, 'vehicle-inspection-delete'))
                                                <div id="myModal-{{$list->id}}" class="modal fade" role="dialog">
                                                    <div class="modal-dialog">
                                                        <!-- Modal content-->
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">@lang('fleet.delete')</h4>
                                                                <button type="button" class="close" data-dismiss="modal">
                                                                    &times;
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.vehilce_inspection')])</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <form action="{{ url('vehicle-inspection/' . $list->id) }}"
                                                                    method="post">
                                                                    @csrf
                                                                    {{ method_field('delete') }}
                                                                    <button class="btn btn-danger" type="sumit"
                                                                            data-submit="">@lang('fleet.delete')</button>
                                                                    <button type="button" class="btn btn-default"
                                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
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
@endsection

@section("script")
    <script>
        var query_string = <?php echo json_encode($query_string) ?>
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/inspection/index.js')) }}"></script>
@endsection
