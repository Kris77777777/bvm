@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.inspection_question_group')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item active">Inspection Question Group</li>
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
                    <h3 class="card-title">Manage Inspection Question Group
                        @if(checkUserPermission($user_per, 'inspection-question-group-create'))
                            <a href="{{url("inspection-question-group/create")}}" class="btn btn-warning pull-right">
                                <i class="fa fa-plus"></i> Add Inspection Question Group</a>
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
                                            <label for="">Name</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Created By</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Approved By</label>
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

                    {{-- <div class="row">
                        <div class="col-md-7"></div>
                        <div class="col-md-5" >
                            <form action="{{url('inspection-question-group')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="Name">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="fa fa-search"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('inspection-question-group')}}" style="color: white" class="btn btn-danger">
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
                                class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">Name</th>
                            <th>Sort</th>
                            <th>Created By</th>
                            <th>Approve By</th>
                            <th>@lang('fleet.approve')</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $key => $list)
                            <tr>
                               <td class="td">{{ $data->firstItem() + $key }}</td>
                               <td class="td">{{ $list->name }}</td>
                               <td class="td">{{ $list->sort }}</td>
                               <td class="td">{{ $list->creator->name ?? 'N/A' }}</td>
                               <td class="td">{{ $list->approver->name ?? 'N/A' }}</td>
                               <td class="td">
                                    @if($list->is_approve)
                                        <button disabled="disabled" class="btn btn-info">Approved</button>
                                    @else
                                        <button class="btn btn-warning"  data-toggle="modal" data-target="#changeStatus{{$list->id}}">Approve</button>
                                    @endif
                                    @include('inspection-question-groups.approve')
                                </td>
                               <td class="td">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                    @if(checkUserPermissionOr($user_per, ['inspection-question-group-update', 'inspection-question-group-delete']))
{{--                                        <div class="btn-group">--}}
{{--                                            <button type="button" class="btn btn-success dropdown-toggle"--}}
{{--                                                    data-toggle="dropdown">--}}
{{--                                                <span class="fa fa-gear"></span>--}}
{{--                                                <span class="sr-only">Toggle Dropdown</span>--}}
{{--                                            </button>--}}
{{--                                            <div class="dropdown-menu custom" role="menu">--}}
{{--                                                @if(checkUserPermission($user_per, 'inspection-question-group-update'))--}}
{{--                                                    <a class="dropdown-item"--}}
{{--                                                       href="{{ url("/inspection-question-group/".$list->id."/edit") }}"> <span--}}
{{--                                                                aria-hidden="true" class="fa fa-edit"--}}
{{--                                                                style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>--}}
{{--                                                @endif--}}
{{--                                                @if(checkUserPermission($user_per, 'inspection-question-group-delete'))--}}
{{--                                                    <a class="dropdown-item" data-toggle="modal" href=""--}}
{{--                                                       data-target="#myModal-{{$list->id}}">--}}
{{--                                                        <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span> @lang('fleet.delete')--}}
{{--                                                    </a>--}}
{{--                                                @endif--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
                                       @if(checkUserPermission($user_per, 'inspection-question-group-update'))
                                           <a class="dropdown-item" href="{{ url("/inspection-question-group/".$list->id."/edit") }}"> <span
                                                       aria-hidden="true" class="fa fa-edit"
                                                       style="color: #f0ad4e;"></span>
                                                       @lang('fleet.edit')
                                                    </a>
                                       @endif
                                       @if(!$list->is_approve)
                                            @if(checkUserPermission($user_per, 'inspection-question-group-delete'))
                                                <a class="dropdown-item" data-toggle="modal" href=""
                                                    data-target="#myModal-{{$list->id}}">
                                                    <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span>
                                                    @lang('fleet.delete')
                                                </a>
                                            @endif
                                        @endif

                                        @if(checkUserPermission($user_per, 'inspection-question-group-delete'))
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
                                                            <form action="{{ url('inspection-question-group/' . $list->id) }}"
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
