@extends('layouts.app')

@section("breadcrumb")
    <li class="breadcrumb-item active">Inspection Question</li>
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
                    <h3 class="card-title">Manage Inspection Question
                        @if(checkUserPermission($user_per, 'inspection-question-create'))
                            <a href="{{url("inspection-question/create")}}" class="btn btn-warning pull-right">Add
                                Inspection Question</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Group</th>
                            <th>Sort</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $key => $list)
                            <tr>
                                <td>{{ $data->firstItem() + $key }}</td>
                                <td>{{ $list->name }}</td>
                                <td>{{ $list->group->name ?? null }}</td>
                                <td>{{ $list->sort }}</td>
                                <td>
                                    @if(checkUserPermissionOr($user_per, ['inspection-question-update', 'inspection-question-delete']))
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-info dropdown-toggle"
                                                    data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                                @if(checkUserPermission($user_per, 'inspection-question-update'))
                                                    <a class="dropdown-item"
                                                       href="{{ url("/inspection-question/".$list->id."/edit") }}"> <span
                                                                aria-hidden="true" class="fa fa-edit"
                                                                style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                                @endif
                                                @if(checkUserPermission($user_per, 'inspection-question-delete'))
                                                    <a class="dropdown-item" data-toggle="modal"
                                                       data-target="#myModal-{{$list->id}}">
                                                        <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span> @lang('fleet.delete')
                                                    </a>
                                                @endif
                                            </div>
                                        </div>

                                        @if(checkUserPermission($user_per, 'inspection-question-delete'))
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
                                                            <form action="{{ url('inspection-question/' . $list->id) }}"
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
                        @empty
                            <tr>
                                <td colspan="999" class="text-center">No Record</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @include('layouts.paginate')
            </div>
        </div>
    </div>
@endsection

@section("script")
@endsection
