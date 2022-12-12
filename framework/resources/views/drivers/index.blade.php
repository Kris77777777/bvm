@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .mybtn1 {
            padding-top: 4px;
            padding-right: 8px;
            padding-bottom: 4px;
            padding-left: 8px;
        }
    </style>
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fas fa-people-carry float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>
            @lang('menu.drivers')
        </h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.drivers')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.driver') &nbsp;
                        @if(checkUserPermission($user_per, 'driver-create'))
                        <a href="{{ route('drivers.create')}}" class="btn btn-warning pull-right"><i class="fa fa-plus"></i> 
                            @lang('fleet.add') @lang('fleet.driver')</a>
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
                                style="@if(request('name') || request('phone') || request('vehicle')) 
                                        display: block; @else display: none @endif">
                            <form action="/drivers" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-4">
                                                <label for="name">Name</label>
                                                <input type="text" 
                                                        id="name" 
                                                        name="name" 
                                                        placeholder="Search by name"
                                                        value="{{ request()->name }}" 
                                                        class="form-control"/>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="phone">Phone Number</label>
                                                <input type="text" 
                                                        id="phone" 
                                                        name="phone" 
                                                        placeholder="Search by phone number"
                                                        value="{{ request()->phone }}" 
                                                        class="form-control"/>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="vehicle">Assign Vehicle</label>
                                                <select class="form-control select2-data"
                                                    id="vehicle"
                                                    name="vehicle">
                                                    <option value="">All</option>
                                                    @foreach($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}" @if(request()->vehicle == $vehicle->id) selected @endif>
                                                        {{ $vehicle->model }}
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
                                                        <a href="{{url('drivers')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                <th style="cursor:pointer;"
                                    class="{{ getClassSorting('id', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('id', request('order'), request('sort')) }}';">No</th>
                                <th>Profile</th>
                                <th style="cursor:pointer;"
                                    class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">@lang('fleet.name')</th>
                                <th>@lang('fleet.phone')</th>
                                <th>@lang('fleet.assigned_vehicle')</th>
                                <th>@lang('fleet.status')</th>
                                <th>@lang('fleet.active')</th>
                                <th>@lang('fleet.created_by')</th>
                                <th>@lang('fleet.created_at')</th>
                                <th>@lang('fleet.approved_by')</th>
                                <th>@lang('fleet.approved_at')</th>
                                <th>@lang('fleet.approve')</th>
                                @if(checkUserPermissionOr($user_per, ['driver-update', 'driver-delete']))
                                <th>@lang('fleet.action')</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $index => $row)
                            <tr>
                                <td class="td">{{ $data->firstItem() + $index}}</td>
                                <td>
                                    <img src="{{ $row->image ? asset($row->image) : asset('img/no-user.jpg') }}" alt="" height="70px" width="70px">
                                </td>
                                <td class="td">{{ $row->first_name }} {{ $row->last_name }}</td>
                                <td class="td">{{$row->phone_number ?? ""}}</td>

                                <td class="td">
                                    {{$row->vehicle->model ?? ""}}
                                    -{{$row->vehicle->plate_number ?? ""}} 
                                </td>
                                <td>
                                    @if($row->status)
                                        <span class="badge badge-primary">@lang('fleet.in_service')</span>
                                    @else
                                    <span class="badge badge-danger">@lang('fleet.resigned')</span>
                                    @endif
                                </td>
                                <td>
                                    @if($row->is_active)
                                        <span class="badge badge-primary">@lang('fleet.active')</span>
                                    @else
                                    <span class="badge badge-danger">@lang('fleet.inactive')</span>
                                    @endif
                                </td>
                                <td class="td">{{ $row->creator->name ?? 'N/A' }}</td>
                                <td class="td">{{ formatDateTime($row->created_at) }}</td>
                                <td class="td">{{ $row->approver->name ?? 'N/A' }}</td>
                                <td class="td">{{ $row->approved_at ?formatDateTime($row->approved_at) : 'N/A' }}</td>
                                
                                <td class="td">
                                    @if(checkUserPermission($user_per, 'driver-approve'))
                                        @if($row->is_approved)
                                            <button disabled="disabled" class="btn btn-info">Approved</button>
                                        @else
                                            <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$row->id}}">Approve</button>
                                        @endif
                                        @include('drivers.approve')
                                    @else 
                                        @if($row->is_approved)
                                            <span class="badge badge-info">@lang('fleet.approved')</span>
                                        @else 
                                            <span class="badge badge-warning">@lang('fleet.pending')</span>
                                        @endif
                                    @endif
                                </td>
                                @if(checkUserPermissionOr($user_per, ['driver-update', 'driver-delete']))
                                <td class="td">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'driver-update'))
                                            <a class="dropdown-item" class="mybtn changepass" data-id="{{$row->id}}"
                                            data-toggle="modal" data-target="#changepass" href=""
                                            title="@lang('fleet.change_password')">
                                                <i class="fa fa-key" aria-hidden="true"
                                                style="color:#269abc;"></i> @lang('fleet.change_password')
                                            </a>
                                            @endif
                                            @if(checkUserPermission($user_per, 'driver-update'))
                                            <a class="dropdown-item" href="{{ url("drivers/".$row->id."/edit")}}">
                                                <span aria-hidden="true" class="fa fa-edit"
                                                    style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                            @endif
                                            @if(checkUserPermission($user_per, 'driver-delete') && !$row->is_approved)
                                            <a class="dropdown-item" data-id="{{$row->id}}" data-toggle="modal" href=""
                                            data-target="#myModal">
                                                <span aria-hidden="true" class="fa fa-trash"
                                                    style="color: #dd4b39"></span> @lang('fleet.delete')
                                            </a>
                                            @endif
                                            @if(checkUserPermission($user_per, 'driver-update'))
                                                @if($row->is_active)
                                                    <a class="dropdown-item" href="{{ url("drivers/disable/".$row->id)}}"
                                                    class="mybtn" data-toggle="tooltip"
                                                    title="@lang('fleet.disable_driver')">
                                                        <span class="fa fa-times" aria-hidden="true"
                                                            style="color: red;"></span> @lang('fleet.disable_driver')
                                                    </a>
                                                @else
                                                    <a class="dropdown-item" href="{{ url("drivers/enable/".$row->id)}}"
                                                    class="mybtn" data-toggle="tooltip" title="@lang('fleet.enable_driver')">
                                                        <span class="fa fa-check" aria-hidden="true"
                                                            style="color: #5cb85c;"></span> @lang('fleet.enable_driver')
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'drivers/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}
                                    {!! Form::hidden("id",$row->id) !!}
                                    {!! Form::close() !!}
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
    <!-- Modal -->
    <div id="myModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.delete')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.driver')])</p>
                </div>
                <div class="modal-footer">
                    <button id="del_btn" class="btn btn-danger" type="button"
                            data-submit="">@lang('fleet.delete')</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->

    <!-- Modal -->
    <div id="changepass" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.change_password')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    {!! Form::open(['url'=>url('drivers/change_password'),'id'=>'changepass_form']) !!}
                    <form id="change" action="{{url('drivers/change_password')}}" method="POST">
                        @csrf
                        {!! Form::hidden('driver_id',"",['id'=>'driver_id'])!!}
                        <div class="form-group">
                            {!! Form::label('passwd',__('fleet.password'),['class'=>"form-label"]) !!}<b style="color: red">*</b>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
{{--                                {!! Form::password('passwd',['class'=>"form-control",'id'=>'passwd','required']) !!}--}}
                                    <input type="password" name="password" class="form-control" id="passwd" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label><b style="color: red">*</b>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="password" class="btn btn-info"
                                    type="submit">@lang('fleet.change_password')</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
@endsection

@section('script')
    {{--    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>--}}
    <script type="text/javascript">

        $('.select2').select2()
        $("#del_btn").on("click", function () {
            var id = $(this).data("submit");
            $("#form_" + id).submit();
        });
        $('#myModal').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;
            $("#del_btn").attr("data-submit", id);
        });

        $('#changepass').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;

            $("#driver_id").val(id);
        });
        $("#changepass_form").on("submit", function (e) {
            e.preventDefault();
            $.ajax({
                type: "POST",
                url: $(this).attr("action"),
                data: $(this).serialize(),
                success: function (data) {
                    var new_data = JSON.parse(data);
                    if($.isEmptyObject(new_data.error)){
                        new PNotify({
                            title: 'Success!',
                            text: 'Password has been changed',
                            type: 'info'
                        });
                        document.getElementById("changepass_form").reset();
                        $('#changepass').modal("hide");
                        window.location.href = '/drivers';
                    
                    }else{
                        $.confirm({
                            title: 'Message!',
                            content:  new_data.error,
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'Close',
                                },
                            }
                        });
                    }
                },
                error: function(err){
                    console.log(err)
                },

                dataType: "html"
            });
        });
        
    </script>
@endsection
