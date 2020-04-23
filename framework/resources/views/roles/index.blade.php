@extends('layouts.app')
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
                        <a href="{{ url('roles/create') }}" class="btn btn-warning pull-right">Add Role</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table">
                        <thead class="thead-inverse">
                        <tr>
                            <th>No</th>
                            <th>Roles</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $index => $list)
                                <tr>
                                    <td>{{ $data->firstItem() + $index }}</td>
                                    <td>{{ $list->name }}</td>
                                    <td>{{ $list->description }}</td>
                                    <td>{{ $list->enable_status ? 'Active' : 'Inactive' }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-info dropdown-toggle"
                                                    data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                                @if(checkUserPermission($user_per, 'role-update'))
                                                <a class="dropdown-item" href="{{ url("/roles/".$list->id."/edit") }}"> <span
                                                            aria-hidden="true" class="fa fa-edit"
                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                                @endif
                                                    @if(checkUserPermission($user_per, 'role-delete'))
                                                <a class="dropdown-item" data-toggle="modal"
                                                   data-target="#myModal-{{$list->id}}"><span aria-hidden="true" class="fa fa-trash"
                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                                        @endif
                                            </div>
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

                <div style="margin-left:auto; margin-right: 10px;">
                    <div class="pagination">
                        {{ $data->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection