@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-key float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i> 
        <h1>
            @lang('menu.roles')
        </h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">Roles</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Roles
                        @if(checkUserPermission($user_per, 'role-create'))
                        <a href="{{ url('roles/create') }}" class="btn btn-warning pull-right"><i class="fa fa-plus"></i> Add Role</a>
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
                                    style="@if(request('name')) display: block; @else display: none @endif">
                                    <form action="/roles" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-12">
                                                <label for="name">@lang('fleet.name')</label>
                                                <input type="text" 
                                                        id="name" 
                                                        name="name" 
                                                        placeholder="Search by name"
                                                        value="{{ request()->name }}" 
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
                                                        <a href="{{url('roles')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                    class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">@lang('fleet.name')</th>
                                <th>@lang('fleet.description')</th>
                                <th>@lang('fleet.status')</th>
                                <th>@lang('fleet.created_by')</th>
                                <th>@lang('fleet.created_at')</th>
                                <th>@lang('fleet.approved_by')</th>
                                <th>@lang('fleet.approve')</th>
                                @if(checkUserPermissionOr($user_per, ['role-update', 'role-delete']))
                                <th>@lang('fleet.action')</th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $index => $list)
                                    <tr>
                                        <td class="td">{{ $data->firstItem() + $index }}</td>
                                        <td class="td">{{ $list->name }}</td>
                                        <td class="td">{{ $list->description}}</td>
                                        <td class="td">{{ $list->enable_status ? 'Active' : 'Inactive' }}</td>
                                        <td class="td">{{ $list->creator->name ?? 'N/A'}}</td>
                                        <td class="td">{{ formatDateTime($list->created_at) ?? null }}</td>
                                        <td class="td">{{ $list->approver->name ?? 'N/A'}}</td>
                                        <td class="td">
                                            @if(checkUserPermission($user_per, 'role-approve'))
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
                                            @include('roles.approve')
                                        </td>
                                        @if(checkUserPermissionOr($user_per, ['role-update', 'role-delete']))
                                        <td class="td">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-success dropdown-toggle"
                                                        data-toggle="dropdown">
                                                    <span class="fa fa-gear"></span>
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'role-update'))
                                                <a class="dropdown-item" href="{{ url("/roles/".$list->id."/edit") }}"> <span
                                                            aria-hidden="true" class="fa fa-edit"
                                                            style="color: #f0ad4e;"></span>
                                                            @lang('fleet.edit')
                                                        </a>
                                            @endif
                                            @if(checkUserPermission($user_per, 'role-delete') && $list->status != 'approved' && App\Model\Role::find($list->id)->users->isEmpty())
                                                <a class="dropdown-item" data-toggle="modal" href=""
                                                data-target="#myModal-{{$list->id}}">
                                                <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span>
                                                        @lang('fleet.delete')
                                                </a>
                                            @endif
                                            </div>

                                            <div id="myModal-{{$list->id}}" class="modal fade" role="dialog">
                                                <div class="modal-dialog">
                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">@lang('fleet.delete')</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.role')])</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <form action="{{ url('roles/' . $list->id) }}" method="post">
                                                                @csrf
                                                                {{ method_field('delete') }}
                                                                <button class="btn btn-danger" type="sumit"
                                                                        data-submit="">@lang('fleet.delete')</button>
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                                                            </form>
                                                        </div>
                                                    </div>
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
@endsection