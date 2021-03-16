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
                    <h3 class="card-title">Manage Roles
                        @if(checkUserPermission($user_per, 'role-create'))
                        <a href="{{ url('roles/create') }}" class="btn btn-warning pull-right"><i class="fa fa-plus"></i> Add Role</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <div class="row">
                        <div class="col-md-7">
                            {{--                            <form action="{{url('roles')}}" method="get" class="form-inline pull-left">--}}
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
                        </div>
                        <div class="col-md-5" >
                            <form action="{{url('roles')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="Role Name">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="fa fa-search"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('roles')}}" style="color: white" class="btn btn-danger">
                                            <i class="fa fa-refresh"></i>
                                            <span>Clear</span>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <br>
                    <table class="table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                        <tr>
                            <th>No</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">Roles</th>
                            <th>Description</th>
                            <th>Status</th><th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $index => $list)
                                <tr>
                                    <td class="td">{{ $data->firstItem() + $index }}</td>
                                    <td class="td">{{ $list->name }}</td>
                                    <td class="td">{{ $list->description}}</td>
                                    <td class="td">{{ $list->enable_status ? 'Active' : 'Inactive' }}</td>
                                    <td class="td">
{{--                                        <div class="btn-group">--}}
{{--                                            <button type="button" class="btn btn-success dropdown-toggle"--}}
{{--                                                    data-toggle="dropdown">--}}
{{--                                                <span class="fa fa-gear"></span>--}}
{{--                                                <span class="sr-only">Toggle Dropdown</span>--}}
{{--                                            </button>--}}
{{--                                            <div class="dropdown-menu custom" role="menu">--}}
{{--                                                @if(checkUserPermission($user_per, 'role-update'))--}}
{{--                                                <a class="dropdown-item" href="{{ url("/roles/".$list->id."/edit") }}"> <span--}}
{{--                                                            aria-hidden="true" class="fa fa-edit"--}}
{{--                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>--}}
{{--                                                @endif--}}
{{--                                                    @if(checkUserPermission($user_per, 'role-delete') && App\Model\Role::find($list->id)->users->isEmpty())--}}
{{--                                                <a class="dropdown-item" data-toggle="modal" href=""--}}
{{--                                                   data-target="#myModal-{{$list->id}}"><span aria-hidden="true" class="fa fa-trash"--}}
{{--                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')--}}
{{--                                                </a>--}}

{{--                                                        @endif--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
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
                                        @if(checkUserPermission($user_per, 'role-delete') && App\Model\Role::find($list->id)->users->isEmpty())
                                            <a class="dropdown-item" data-toggle="modal" href=""
                                               data-target="#myModal-{{$list->id}}"><span aria-hidden="true" class="fa fa-trash"
                                                                                          style="color: #dd4b39"></span>
                                                                                          @lang('fleet.delete')
                                            </a>

                                        @endif

                                        <div id="myModal-{{$list->id}}" class="modal fade" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">@lang('fleet.delete')</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>@lang('fleet.confirm_delete')</p>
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