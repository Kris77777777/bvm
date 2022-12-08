@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.inspection_question')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.question')</li>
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
                    <h3 class="card-title">@lang('fleet.question')
                        @if(checkUserPermission($user_per, 'inspection-question-create'))
                            <a href="{{url("inspection-question/create")}}" class="btn btn-warning pull-right">
                                <i class="fa fa-plus"></i> @lang('fleet.add') @lang('fleet.question')</a>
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
                                        <span class="pull-right" 
                                            style="cursor: pointer;"
                                            data-widget="collapse" data-toggle="tooltip" title=""
                                            data-original-title="Collapse">
                                            <i class="fa fa-chevron-down"></i>
                                        </span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" 
                                    style="@if(request('name') || request('approved_by') || request('question_group')) display: block; @else display: none @endif">
                                    <form action="/inspection-question" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-4">
                                                <label for="name">@lang('fleet.name')</label>
                                                <input type="text" 
                                                        id="name" 
                                                        name="name" 
                                                        placeholder="Search by name"
                                                        value="{{ request()->name }}" 
                                                        class="form-control"/>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="approved_by">@lang('fleet.approved_by')</label>
                                                <select class="form-control select2"
                                                    id="approved_by"
                                                    name="approved_by">
                                                    <option value="">All</option>
                                                    @foreach($users as $user)
                                                    <option value="{{$user->id}}" @if(request()->approved_by == $user->id) selected @endif>
                                                        {{ $user->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="question_group">@lang('fleet.question_group')</label>
                                                <select class="form-control select2"
                                                    id="question_group"
                                                    name="question_group">
                                                    <option value="">All</option>
                                                    @foreach($groups as $group)
                                                    <option value="{{$group->id}}" @if(request()->question_group == $group->id) selected @endif>
                                                        {{ $group->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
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
                                                        <a href="{{url('inspection-question')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                    <th style="cursor:pointer;"
                                        class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                        onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">Name</th>
                                    <th>@lang('fleet.question_group')</th>
                                    <th>@lang('fleet.sort')</th>
                                    <th>@lang('fleet.created_by')</th>
                                    <th>@lang('fleet.approved_by')</th>
                                    <th>@lang('fleet.approve')</th>
                                    @if(checkUserPermissionOr($user_per, ['inspection-question-update', 'inspection-question-delete']))
                                    <th>@lang('fleet.action')</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $key => $list)
                                <tr>
                                <td class="td">{{ $data->firstItem() + $key }}</td>
                                <td class="td">{{ $list->name }}</td>
                                <td class="td">{{ $list->group->name ?? null }}</td>
                                <td class="td">{{ $list->sort }}</td>
                                <td class="td">{{ $list->creator->name ?? 'N/A' }}</td>
                                <td class="td">{{ $list->approver->name ?? 'N/A' }}</td>
                                <td class="td">
                                    @if(checkUserPermission($user_per, 'inspection-question-approve'))
                                        @if($list->is_approve)
                                            <button disabled="disabled" class="btn btn-info">@lang('fleet.approved')</button>
                                        @else
                                            <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$list->id}}">@lang('fleet.approve')</button>
                                        @endif
                                    @else 
                                        @if($list->is_approve)
                                            <span class="badge badge-info">@lang('fleet.approved')</span>
                                        @else
                                            <span class="badge badge-warning">@lang('fleet.pending')</span>
                                        @endif
                                    @endif
                                    @include('inspection-questions.approve')
                                </td>
                                @if(checkUserPermissionOr($user_per, ['inspection-question-update', 'inspection-question-delete']))
                                <td class="td">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success dropdown-toggle"
                                                    data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                                @if(checkUserPermission($user_per, 'inspection-question-update'))
                                                    <a class="dropdown-item" href="{{ url("/inspection-question/".$list->id."/edit") }}"> <span
                                                                aria-hidden="true" class="fa fa-edit"
                                                                style="color: #f0ad4e;"></span>
                                                                @lang('fleet.edit')</a>
                                                @endif
                                                @if(!$list->is_approve)
                                                        @if(checkUserPermission($user_per, 'inspection-question-delete'))
                                                            <a class="dropdown-item" 
                                                                data-toggle="modal" 
                                                                href="#"
                                                                data-target="#myModal_{{$list->id}}">
                                                                <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span>
                                                                @lang('fleet.delete')
                                                            </a>
                                                        @endif
                                                    @endif
                                                @endif
                                            </div>
                                        </div>

                                        @include('inspection-questions.delete')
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
        $('.select2').select2({
            width: '100%'
        })
    </script>
@endsection
