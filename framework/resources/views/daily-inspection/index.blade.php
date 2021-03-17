@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.daily_inspection')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item active">Daily Inspection</li>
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
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Manage Daily Inspection
                        @if(checkUserPermission($user_per, 'daily-inspection-create'))
                            <a href="{{url("daily-inspection/create")}}" class="btn btn-warning pull-right">
                                <i class="fa fa-plus"></i> Add Daily Inspection</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">

                    <div class="row card-body">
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
                                            <label for="">Vehicle</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Created By</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Checked By</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-4">
                                            <label for="">Approved By</label>
                                            <input type="text" class="form-control">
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

                    {{-- <div class="row">
                        <div class="col-md-7"> --}}
                            {{--                            <form action="{{url('daily-inspection')}}" method="get" class="form-inline pull-left">--}}
                            {{--                                <div class="form-group">--}}
                            {{--                                    <label for="sel1">Sort By ID:</label>--}}
                            {{--                                    <input type="hidden" name="search" value="{{ request()->get('search') }}" placeholder="Search">--}}
                            {{--                                    <input type="hidden" name="order" value="{{request('order')}}">--}}
                            {{--                                    <select class="form-control" name="sort" onchange="this.form.submit()">--}}
                            {{--                                        <option value="asc" {{ request()->get('sort') == 'asc' ? 'selected' : '' }}>Ascending</option>--}}
                            {{--                                        <option value="desc"  {{ request()->get('sort') == 'desc' ? 'selected' : '' }}>Descending</option>--}}

                            {{--                                    </select>--}}
                            {{--                                    <input type="hidden" name="page" value="{{request('page')}}">--}}
                            {{--                                </div>--}}
                            {{--                            </form>--}}
                        {{-- </div>
                        <div class="col-md-5">
                            <form action="{{url('daily-inspection')}}" method="GET" class="form-inline pull-right"
                                  id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search"
                                           value="{{ request()->get('search') }}" placeholder="Vehicle">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="fa fa-search"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('daily-inspection')}}" style="color: white"
                                           class="btn btn-danger">
                                            <i class="fa fa-refresh"></i>
                                            <span>Clear</span>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> --}}
                    <br>
                    <table class="table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr id="tbl_head">
                            <th>No</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('vehicles.license_plate', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('vehicles.license_plate', request('order'), request('sort')) }}';">
                                Vehicle
                            </th>
                            {{--                            <th>Registration Number</th>--}}
                            {{--                            <th>Meter Reading Outgoing</th>--}}
                            {{--                            <th>Meter Reading Incoming</th>--}}
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('users.name', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('users.name', request('order'), request('sort')) }}';">
                                Created By
                            </th>
                            <th>Created Date</th>
                            <th>Checked By</th>
                            <th>Checked Date</th>
                            <th>Approved By</th>
                            <th>Approved Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $key => $list)
                            <tr>
                                <td class="td">{{ $data->firstItem() + $key }}</td>
                                <td class="td">{{ $list->vehicle->license_plate ?? null }}</td>
                                {{--                               <td class="td">{{ $list->registration_number }}</td>--}}
                                {{--                               <td class="td">{{number_format($list->meter_reading_outgoing,'2','.',',') }}</td>--}}
                                {{--                               <td class="td">{{ number_format($list->meter_reading_incoming,'2','.',',') }}</td>--}}
                                <td class="td">{{ $list->creator->name ?? 'N/A' }}</td>
                                <td class="td">{{ formatDate($list->created_at) }}</td>
                                <td class="td">{{ $list->checker->name ?? 'N/A' }}</td>
                                <td class="td">{{ $list->checked_at ? formatDateTime($list->checked_at): 'N/A' }}</td>
                                <td class="td">{{ $list->approver->name ?? 'N/A' }}</td>
                                <td class="td">{{ $list->approved_at ? formatDateTime($list->approved_at) : 'N/A' }}</td>
                                <td class="td" style="color:
                                @if($list->status == 'approved')
                                        #00ad4e
                                @elseif($list->status == 'completed')
                                        #3674B3
                                @elseif($list->status == 'pending')
                                        #f0ad4e
                                @elseif($list->approved_by)
                                        #00ad4e
                                @elseif($list->checked_by)
                                        #3674B3
                                @else
                                        #f0ad4e
                                @endif
                                        ">

                                    @if($list->status)
                                        @if($list->status == 'pending')
                                            Pending
                                        @elseif($list->status == 'approved')
                                            Approved
                                        @elseif($list->status == 'rejected')
                                            Rejected
                                            @elseif($list->status == 'checked')
                                            Checked
                                        @else
                                            Completed
                                        @endif
                                    @else
                                            {{ $list->approved_by ? 'Approved' : ($list->checked_by ? 'Checked' : 'Pending') }}
                                        @endif
                                </td>
                                <td class="td">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermissionOr($user_per, ['daily-inspection-update', 'daily-inspection-delete']))
                                        {{--                                        <div class="btn-group">--}}
                                        {{--                                            <button type="button" class="btn btn-success dropdown-toggle"--}}
                                        {{--                                                    data-toggle="dropdown">--}}
                                        {{--                                                <span class="fa fa-gear"></span>--}}
                                        {{--                                                <span class="sr-only">Toggle Dropdown</span>--}}
                                        {{--                                            </button>--}}
                                        {{--                                            <div class="dropdown-menu custom" role="menu">--}}
                                        {{--                                                <a href="{{url('daily-inspection/'.$list->id.'/edit')}}"--}}
                                        {{--                                                   class="dropdown-item">--}}
                                        {{--                                                    @if(checkUserPermission($user_per, 'daily-inspection-update') && !$list->checked_by && !$list->approved_by)--}}
                                        {{--                                                        <span class="fa fa-edit" style="color:#f0ad4e"></span>--}}
                                        {{--                                                        @lang('fleet.edit')--}}
                                        {{--                                                    @else--}}
                                        {{--                                                        <span class="fa fa-info-circle" aria-hidden="true"--}}
                                        {{--                                                              style="color:#275380"></span>--}}
                                        {{--                                                        @lang('fleet.detail')--}}
                                        {{--                                                    @endif--}}
                                        {{--                                                </a>--}}
                                        {{--                                                @if(checkUserPermission($user_per, 'daily-inspection-delete'))--}}
                                        {{--                                                    <a class="dropdown-item" data-toggle="modal" href=""--}}
                                        {{--                                                       data-target="#myModal-{{$list->id}}">--}}
                                        {{--                                                        <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span> @lang('fleet.delete')--}}
                                        {{--                                                    </a>--}}
                                        {{--                                                @endif--}}
                                        {{--                                            </div>--}}
                                        {{--                                        </div>--}}
                                                <a class="dropdown-item" href="{{url('daily-inspection/'.$list->id.'/edit')}}">
                                                    @if(checkUserPermission($user_per, 'daily-inspection-update') && !$list->checked_by && !$list->approved_by)
                                                        <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                        @lang('fleet.edit')
                                                    @else
                                                        <span class="fa fa-info-circle" aria-hidden="true"
                                                            style="color:#275380"></span>
                                                            @lang('fleet.edit')
                                                    @endif
                                                </a>
                                                @if(checkUserPermission($user_per, 'daily-inspection-delete') && isset($list->status) != 'approved')
                                                    <a class="dropdown-item" data-toggle="modal" href=""
                                                    data-target="#myModal-{{$list->id}}">
                                                        <span aria-hidden="true" class="fa fa-trash"
                                                            style="color: #dd4b39"></span>
                                                            @lang('fleet.delete')
                                                    </a>
                                                @endif
                                                @if(checkUserPermission($user_per, 'daily-inspection-delete') && isset($list->status) != "approved")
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
                                                                    <p>@lang('fleet.confirm_delete')</p>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <form action="{{ url('daily-inspection/' . $list->id) }}"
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
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="999" class="text-center">No Record</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                    <br>
                    @include('layouts.paginate')
                </div>
            </div>
        </div>
    </div>
@endsection

@section("script")
@endsection
