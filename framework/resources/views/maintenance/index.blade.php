@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cogs float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.maintenances')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.maintenance')</li>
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
    <link rel="stylesheet" href="{{asset('assets/css/css_table.css')}}" type="text/css">
@endsection

@section('content')
    <div class="row" id="maintenance">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.maintenance')
                        @if(checkUserPermission($user_per, 'maintenance-create'))
                            <a href="{{url("maintenance/create")}}" class="btn btn-warning pull-right">
                                <i class="fa fa-plus"></i>@lang('fleet.add') @lang('fleet.maintenance')</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body">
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
                                    style="@if(request('plate_number') || request('from_date') || request('to_date')) display: block; @else display: none @endif">
                                    <form action="/maintenance" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label for="plate_number">Plate Number</label>
                                                <input type="text" 
                                                        id="plate_number" 
                                                        v-model="plate_number"
                                                        name="plate_number" 
                                                        placeholder="Search by plate number"
                                                        value="{{ request()->plate_number }}" 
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
                                                            type="button" title="Search" 
                                                            @click="filter"
                                                            style="border-radius: 3px">
                                                            <i class="fa fa-search"></i>
                                                            <span>Search</span>
                                                        </button>&nbsp;
                                                        <a href="{{url('maintenance')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                        <table class="tbl-maintenance table table-bordered table-striped" style="padding-bottom: 25px">
                            <thead class="thead-inverse">
                            <tr id="tbl_head">
                                <th>#</th>
                                <th>No</th>
                                <th style="cursor:pointer;"
                                    class="{{ getClassSorting('vehicles.plate_number', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('vehicles.plate_number', request('order'), request('sort')) }}';">Vehicle</th>
                                <th>Repair Issue</th>
                                <th>Broken Date</th>
                                <th>Requested Date</th>
                                <th width="125px">Total Expense</th>
                                <th>Status</th>
                                <th>@lang('fleet.created_by')</th>
                                <th>@lang('fleet.approved_by')</th>
                                <th>@lang('fleet.approve')</th>
                                @if(checkUserPermissionOr($user_per, ['maintenance-update', 'maintenance-delete']))
                                <th>@lang('fleet.action')</th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $key => $list)
                                <tr class="breakrow">
                                    <td class="btn_detail td">
                                        <button class='btn btn-sm btn-success'><i class='fa fa-plus'></i></button>
                                    </td>
                                    <td class="td">{{ $data->firstItem() + $key }}</td>
                                    <td class="td">{{ $list->vehicle->plate_number ?? 'N/A' }}</td>
                                    <td class="td">{{ $list->repair_issue->title ?? '' }}</td>
                                    <td class="td">{{ $list->truck_broken_date == '0000-00-00' ? null :formatDate($list->truck_broken_date) }}</td>
                                    <td class="td">{{ $list->request_date == '0000-00-00' ? null : formatDate($list->request_date) }}</td>
                                    <td class="td">{{ number_format($list->maintenance_vendors->sum('total_amount'),'2','.',',') }} ៛</td>
                                    <td>
                                        @if($list->state_id == 1) 
                                            <span class="badge badge-warning">{{ $list->state->name }}</span>
                                        @else 
                                            <span class="badge badge-success">{{ $list->state->name }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $list->creator->name ?? 'N\A' }}</td>
                                    <td>{{ $list->approver->name ?? 'N\A' }}</td>
                                    <td class="td">
                                        @if(checkUserPermission($user_per, 'maintenance-approve'))
                                            @if($list->status == 'approved')
                                                <button disabled="disabled" class="btn btn-info">@lang('fleet.approved')</button>
                                            @else
                                                <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$list->id}}">@lang('fleet.approve')</button>
                                            @endif
                                        @else 
                                            @if($list->status == 'approved')
                                                <span class="badge badge-info">@lang('fleet.approved')</span>
                                            @else
                                                <span class="badge badge-warning">@lang('fleet.pending')</span>
                                            @endif
                                        @endif
                                        @include('maintenance.approve')
                                    </td>
                                    @if(checkUserPermissionOr($user_per, ['maintenance-update', 'maintenance-delete']))
                                    <td class="td">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success dropdown-toggle"
                                                    data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermissionOr($user_per, ['maintenance-update', 'maintenance-delete']))
                                                    @if(checkUserPermission($user_per, 'maintenance-update'))
                                                        <a class="dropdown-item" href="{{ url("/maintenance/".$list->id."/edit") }}"> <span
                                                                    aria-hidden="true" class="fa fa-edit"
                                                                    style="color: #f0ad4e;"></span>
                                                                    @lang('fleet.edit')</a>
                                                    @endif
                                                    @if(checkUserPermission($user_per, 'maintenance-delete') && $list->status == 'pending')
                                                        <a class="dropdown-item" href="" data-toggle="modal"
                                                        data-target="#myModal-{{$list->id}}">
                                                            <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span>
                                                            @lang('fleet.delete')
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>

                                            @if(checkUserPermission($user_per, 'maintenance-delete'))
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
                                                                <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.maintenance')])</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <form action="{{ url('maintenance/' . $list->id) }}"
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
                                    </td>
                                    @endif
                                </tr>
                                <tr class="datarow" style="display: none;">
                                    <td colspan="20">
                                        <table class="table table-striped">
                                            <thead>
                                            <tr class="table-light">
                                                <th>No</th>
                                                <th>Vendor</th>
                                                <th>Note</th>
                                                <th>Unit Cost</th>
                                                <th>Number of Unit(s)</th>
                                                <th>Expense</th>
                                                <th>Reference</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @forelse ($list->maintenance_vendors as $maintenance_vendor)
                                                <tr>
                                                    <td><b class="small_head"></b>&nbsp;{{ $loop->iteration }}</td>
                                                    <td><b class="small_head"></b>&nbsp;{{ $maintenance_vendor->vendor->name ?? 'N/A' }}</td>
                                                    <td><b class="small_head"></b>&nbsp;{{ $maintenance_vendor->note }}</td>                                                
                                                    <td><b class="small_head"></b>&nbsp;{{ number_format($maintenance_vendor->unit_cost,'2','.',',') }} ៛</td>
                                                    <td><b class="small_head"></b>&nbsp;{{ $maintenance_vendor->number_of_unit }}</td>
                                                    <td><b class="small_head"></b>&nbsp;{{ number_format($maintenance_vendor->total_amount,'2','.',',') }} ៛</td>
                                                    <td>
                                                        <div class="row"><b class="small_head">Reference:</b>&nbsp;
                                                            <a href="{{ $maintenance_vendor->reference }}" target="_blank">Click Here</a>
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

@section("script")
    <script>
        var query_string = <?php echo json_encode($query_string) ?>
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/maintenance/index.js')) }}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $(".btn_detail button").click(async function () {
                await $(this).parent('.btn_detail').parent('.breakrow').nextUntil('.breakrow').slideToggle(200);
                if ($(this).parent('.btn_detail').hasClass('active')) {
                    $(this).html(`<i class='fa fa-plus'></i>`);
                } else {
                    $(this).html(`<i class='fa fa-minus'></i>`);
                }
                $(this).parent('.btn_detail').toggleClass('active');
            });
        });
    </script>
@endsection
