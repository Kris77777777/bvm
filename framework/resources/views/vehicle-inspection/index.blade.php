@extends('layouts.app')

@section("breadcrumb")
    <li class="breadcrumb-item active">Vehicle Inspection</li>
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
                    <h3 class="card-title">Manage Vehicle Inspection
                        @if(checkUserPermission($user_per, 'vehicle-inspection-create'))
                            <a href="{{url("vehicle-inspection/create")}}" class="btn btn-warning pull-right">Add
                                Vehicle Inspection</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>No</th>
                            <th>Vehicle</th>
                            <th>Registration Number</th>
                            <th>Meter Reading Outgoing</th>
                            <th>Meter Reading Incoming</th>
                            <th>Created By</th>
                            <th>Created Date</th>
                            <th>Checked By</th>
                            <th>Checked Date</th>
                            <th>Approved By</th>
                            <th>Approved Date</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $key => $list)
                            <tr>
                                <td>{{ $data->firstItem() + $key }}</td>
                                <td>{{ $list->vehicle->license_plate ?? null }}</td>
                                <td>{{ $list->registration_number }}</td>
                                <td>{{ $list->meter_reading_outgoing }}</td>
                                <td>{{ $list->meter_reading_incoming }}</td>
                                <td>{{ $list->creator->name ?? 'N/A' }}</td>
                                <td>{{ $list->created_at }}</td>
                                <td>{{ $list->checker->name ?? 'N/A' }}</td>
                                <td>{{ $list->checked_at ?? 'N/A' }}</td>
                                <td>{{ $list->approver->name ?? 'N/A' }}</td>
                                <td>{{ $list->approved_at ?? 'N/A' }}</td>
                                <td>
                                    @if(checkUserPermissionOr($user_per, ['vehicle-inspection-update', 'vehicle-inspection-delete', 'vehicle-inspection-checked', 'vehicle-inspection-approve']))
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-info dropdown-toggle"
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
                                                @if(checkUserPermission($user_per, 'vehicle-inspection-delete'))
                                                    <a class="dropdown-item" data-toggle="modal"
                                                       data-target="#myModal-{{$list->id}}">
                                                        <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span> @lang('fleet.delete')
                                                    </a>
                                                @endif
                                                @if(!$list->checked_by && checkUserPermission($user_per, 'vehicle-inspection-checked'))
                                                    <a class="dropdown-item" data-toggle="modal"
                                                       data-target="#checkModal-{{$list->id}}">
                                                        <span aria-hidden="true" class="fa fa-check" style="color: #00ad4e"></span>Checked
                                                    </a>
                                                @endif
                                                @if(!$list->approved_by && checkUserPermission($user_per, 'vehicle-inspection-approve'))
                                                    <a class="dropdown-item" data-toggle="modal"
                                                       data-target="#approveModal-{{$list->id}}">
                                                        <span aria-hidden="true" class="fa fa-check-square-o" style="color: #00ad4e"></span>Approve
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
                                                            <p>@lang('fleet.confirm_delete')</p>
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
                                        @if(!$list->checked_by)
                                            <div id="checkModal-{{$list->id}}" class="modal fade" role="dialog">
                                                <div class="modal-dialog">
                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Checked</h4>
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                &times;
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Are you sure you have checked this vehicle inspection?</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <form action="{{ url('vehicle-inspection/checked/' . $list->id) }}"
                                                                  method="post">
                                                                @csrf
                                                                <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
                                                                <button type="button" class="btn btn-default"
                                                                        data-dismiss="modal">@lang('fleet.close')</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if(!$list->approved_by)
                                            <div id="approveModal-{{$list->id}}" class="modal fade" role="dialog">
                                                <div class="modal-dialog">
                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Approve</h4>
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                &times;
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Are you sure you want to approve this vehicle inspection?</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <form action="{{ url('vehicle-inspection/approve/' . $list->id) }}"
                                                                  method="post">
                                                                @csrf
                                                                <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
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
