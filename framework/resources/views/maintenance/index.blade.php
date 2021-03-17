@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cogs float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.maintenance')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item active">Maintenance</li>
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
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Manage Maintenance
                        @if(checkUserPermission($user_per, 'maintenance-create'))
                            <a href="{{url("maintenance/create")}}" class="btn btn-warning pull-right"><i class="fa fa-plus"></i> Add
                                Maintenance</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body">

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
                                            <label for="">Requested By</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Created By</label>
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
                        <div class="col-md-7"></div>
                        <div class="col-md-5" >
                            <form action="{{url('maintenance')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="Vehicle">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="fa fa-search"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('maintenance')}}" style="color: white" class="btn btn-danger">
                                            <i class="fa fa-refresh"></i>
                                            <span>Clear</span>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> --}}
                    <br>
                    <table class="tbl-maintenance table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr id="tbl_head">
                            <th>#</th>
                            <th>No</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('vehicles.license_plate', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('vehicles.license_plate', request('order'), request('sort')) }}';">Vehicle</th>
                            <th>Broken Date</th>
                            <th>Requested Date</th>
                            <th>Requested By</th>
                            <th>Completed Date</th>
                            <th width="125px">Amount ($)</th>
                            <th>Status</th>
                            <th>@lang('Created By')</th>
                            <th>@lang('Approved By')</th>
                            <th>@lang('fleet.approve')</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $key => $list)
                            <tr class="breakrow">
                                <td class="btn_detail td">
                                    <button class='btn btn-sm btn-success'><i class='fa fa-plus'></i></button>
                                </td>
                                <td class="td">{{ $data->firstItem() + $key }}</td>
                                <td class="td">{{ $list->vehicle->license_plate ?? 'N/A' }}</td>
                                <td class="td">{{ $list->truck_broken_date == '0000-00-00' ? null :formatDate($list->truck_broken_date) }}</td>
                                <td class="td">{{ $list->request_date == '0000-00-00' ? null : formatDate($list->request_date) }}</td>
                                <td style="text-transform: capitalize;" class="td">{{ $list->creator->name ?? null }}</td>
                                <td class="td">{{ $list->completed_date == '0000-00-00' ? null :formatDate($list->completed_date) }}</td>
                                <td class="td">{{ number_format($list->maintenance_vendors->sum('amount'),'2','.',',') }}</td>
                                <td style="text-transform: capitalize; @if($list->status=='completed')color:#00ad4e;@endif" class="td">{{ $list->status == 'pending' ? 'Under Maintenance' : $list->status }}</td>
                                <td>{{ $list->creator->name ?? 'N\A' }}</td>
                                <td>{{ $list->approver->name ?? 'N\A' }}</td>
                                <td class="td">
                                    @if($list->is_approve)
                                        <button disabled="disabled" class="btn btn-info">Approved</button>
                                    @else
                                        <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$list->id}}">Approve</button>
                                    @endif
                                    @include('maintenance.approve')
                                </td>
                                <td class="td">
{{--                                    @if(checkUserPermissionOr($user_per, ['maintenance-update', 'maintenance-delete']))--}}
{{--                                        <div class="btn-group">--}}
{{--                                            <button type="button" class="btn btn-success dropdown-toggle"--}}
{{--                                                    data-toggle="dropdown">--}}
{{--                                                <span class="fa fa-gear"></span>--}}
{{--                                                <span class="sr-only">Toggle Dropdown</span>--}}
{{--                                            </button>--}}
{{--                                            <div class="dropdown-menu custom" role="menu">--}}
{{--                                                @if(checkUserPermission($user_per, 'maintenance-update'))--}}
{{--                                                    <a class="dropdown-item"--}}
{{--                                                       href="{{ url("/maintenance/".$list->id."/edit") }}"> <span--}}
{{--                                                                aria-hidden="true" class="fa fa-edit"--}}
{{--                                                                style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>--}}
{{--                                                @endif--}}
{{--                                                @if(checkUserPermission($user_per, 'maintenance-delete'))--}}
{{--                                                    <a class="dropdown-item" href="" data-toggle="modal"--}}
{{--                                                       data-target="#myModal-{{$list->id}}">--}}
{{--                                                        <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span> @lang('fleet.delete')--}}
{{--                                                    </a>--}}
{{--                                                @endif--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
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
                                                @if(!$list->is_approve)
                                                    @if(checkUserPermission($user_per, 'maintenance-delete'))
                                                        <a class="dropdown-item" href="" data-toggle="modal"
                                                        data-target="#myModal-{{$list->id}}">
                                                            <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span>
                                                            @lang('fleet.delete')
                                                        </a>
                                                    @endif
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
                                                            <p>@lang('fleet.confirm_delete')</p>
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
                            </tr>
                            <tr class="datarow" style="display: none;">
                                <td colspan="10">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr class="table-light">
                                            <th width="30px">No</th>
                                            <th width="250px">Vendor</th>
                                            <th width="125px">Amount ($)</th>
                                            <th width="350px">Note</th>
                                            <th>Reference</th>
                                            <th width="185px">Status</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse ($list->maintenance_vendors as $maintenance_vendor)
                                            <tr>
                                                <td><b class="small_head">No:</b>&nbsp;{{ $loop->iteration }}</td>
                                                <td><b class="small_head">Vendor:</b>&nbsp;{{ $maintenance_vendor->vendor->name ?? 'N/A' }}</td>
                                                <td><b class="small_head">Amount:</b>&nbsp;{{ number_format($maintenance_vendor->amount,'2','.',',') }}</td>
                                                <td><b class="small_head">Note:</b>&nbsp;{{ $maintenance_vendor->note }}</td>
                                                <td>
                                                    <div class="row"><b class="small_head">Reference:</b>&nbsp;
                                                        @foreach($maintenance_vendor->maintenance_vendor_files as $file)
                                                            <div class="rounded-left rounded-right"
                                                                 style="background: rgb(233, 236, 239); margin-right: 2px; margin-top: 2px;">
                                                                <a href="{{ $file->url }}" style="margin: 0 2px"
                                                                   download="{{ $file->file_name }}"
                                                                   title="{{ $file->file_name }}">
                                                                    {{ $file->file_name }}
                                                                </a>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td><b class="small_head">Status:</b>&nbsp;{{ $maintenance_vendor->status == 'pending' ? 'Under Maintenance' : $maintenance_vendor->status }}</td>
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
                    <br>
                    @include('layouts.paginate')
                </div>
            </div>
        </div>
    </div>
@endsection

@section("script")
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
{{--    <script src="{{ asset('assets/js/javascript_table.js') }}"></script>--}}
@endsection
