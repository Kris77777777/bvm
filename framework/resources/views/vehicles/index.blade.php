@extends("layouts.app")
@section('extra_css')
    <style type="text/css">
        .modal-open {
            margin-left: -250px
        }

        .custom_padding {
            padding: .3rem !important;
        }
    </style>
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-truck float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i> 
        <h1>
            @lang('menu.vehicles')
        </h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.vehicles')</li>
@endsection

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.vehicles') &nbsp;
                        @if(checkUserPermission($user_per, 'vehicle-create'))
                        <a href="{{ route('vehicles.create')}}" class="btn btn-warning pull-right">
                            <i class="fa fa-plus"></i> 
                            @lang('fleet.add') @lang('fleet.vehicle')
                        </a>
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
                                                data-widget="collapse" 
                                                data-toggle="tooltip"
                                                data-original-title="Collapse">
                                            <i class="fa fa-chevron-down"></i>
                                        </span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" 
                                    style="@if(request('plate_number') || request('brand') 
                                        || request('type') || request('status') || request('pump_built_in')
                                        || request('total_load'))
                                    display: block; @else display: none @endif">
                                    <form action="/vehicles" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-4">
                                                <label for="plate_number">Plate Number</label>
                                                <input type="text" 
                                                        id="plate_number" 
                                                        name="plate_number" 
                                                        placeholder="Search by plate number"
                                                        value="{{ request()->plate_number }}" 
                                                        class="form-control"/>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="brand">Vehicle Brand</label>
                                                <input type="text" 
                                                        id="brand" 
                                                        name="brand" 
                                                        placeholder="Search by brand"
                                                        value="{{ request()->brand }}" 
                                                        class="form-control"/>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="total_load">Total Load</label>
                                                <input type="text" 
                                                        id="total_load" 
                                                        name="total_load" 
                                                        placeholder="Search by total load"
                                                        value="{{ request()->total_load }}" 
                                                        class="form-control"/>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="type">Vehicle Type</label>
                                                <select class="form-control"
                                                    name="type">
                                                    <option value="">All</option>
                                                    <option value="tanker_truck" @if(request()->type == 'tanker_truck') selected @endif>
                                                        @lang('fleet.tanker_truck')
                                                    </option>
                                                    <option value="prime_mover" @if(request()->type == 'prime_mover') selected @endif>
                                                        @lang('fleet.prime_mover')
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="pump_built_in">Pump Built In</label>
                                                <select class="form-control"
                                                    name="pump_built_in">
                                                    <option value="">All</option>
                                                    <option value="yes" @if(request()->pump_built_in == 'yes') selected @endif>
                                                        @lang('fleet.yes')
                                                    </option>
                                                    <option value="no" @if(request()->pump_built_in == 'no') selected @endif>
                                                        @lang('fleet.no')
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="status">Status</label>
                                                <select class="form-control select2-data"
                                                    id="status"
                                                    name="status">
                                                    <option value="">All</option>
                                                    <option value="pending" @if(request()->status == 'pending') selected @endif>
                                                        @lang('fleet.pending')
                                                    </option>
                                                    <option value="approved" @if(request()->status == 'approved') selected @endif>
                                                        @lang('fleet.approved')
                                                    </option>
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
                                                        <a href="{{url('vehicles')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                <th>@lang('fleet.no')</th>
                                <th>@lang('fleet.vehicleImage')</th>
                                <th  style="cursor:pointer;"
                                    class="{{ getClassSorting('model', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('model', request('order'), request('sort')) }}';">@lang('fleet.model')</th>
                                <th  style="cursor:pointer;"
                                    class="{{ getClassSorting('displayname', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('displayname', request('order'), request('sort')) }}';">@lang('fleet.type')</th>
                                <th  style="cursor:pointer;"
                                    class="{{ getClassSorting('color', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('color', request('order'), request('sort')) }}';">@lang('fleet.brands')</th>
                                <th  style="cursor:pointer;"
                                    class="{{ getClassSorting('plate_number', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('plate_number', request('order'), request('sort')) }}';">@lang('fleet.licensePlate')</th>
                                <th>@lang('fleet.booking_status')</th>
                                <th>@lang('fleet.travel_status')</th>
                                <th>@lang('fleet.created_by')</th>
                                <th>@lang('fleet.approved_by')</th>
                                <th>@lang('fleet.approve')</th>
                                @if(checkUserPermissionOr($user_per, ['vehicle-update', 'vehicle-delete']))
                                <th>@lang('fleet.action')</th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>

                            @forelse($data as $index => $row)
                                <tr>
                                <td class="td">{{$data->firstItem() + $index}}</td>
                                <td class="td">
                                        <img src="{{ $row->image ? asset($row->image) : asset('img/vehicle.jpeg') }}" height="70px" width="70px">
                                    </td>
                                <td class="td">{{$row->model}}</td>
                                <td class="td">
                                        @if($row->vehicle_type == 'tanker_truck')
                                            @lang('fleet.tanker_truck')
                                        @else
                                            @lang('fleet.prime_mover')
                                        @endif
                                </td>
                                <td class="td">{{$row->brand ?? ''}}</td>
                                <td class="td">{{$row->plate_number}}</td>
                                <td class="td">
                                    @if($row->maintenance)
                                        @if($row->maintenance->state->slug == 'under_maintenance')
                                            <span class="badge badge-danger">{{$row->maintenance->state->name}}</span>      
                                        @else
                                            @if($row->status)
                                                <span class="badge badge-warning">@lang('fleet.booked')</span>
                                            @else
                                                <span class="badge badge-info">@lang('fleet.free')</span>
                                            @endif
                                        @endif
                                    @else
                                        @if($row->status)
                                            <span class="badge badge-warning">@lang('fleet.booked')</span>
                                        @else
                                            <span class="badge badge-info">@lang('fleet.free')</span>
                                        @endif
                                    @endif                                       
                                    </td>
                                    <td class="td">
                                        @if($row->travel_status == 'return')
                                            <button class="btn btn-warning btn-xs"  
                                                data-toggle="modal" 
                                                data-target="#travel_status{{$row->id}}">
                                                @lang('fleet.in_return')
                                            </button>
                                        @else
                                            <span class="badge badge-info">@lang('fleet.arrive_in_parking')</span>
                                        @endif
                                        
                                        @include('vehicles.travel_status')
                                    </td>
                                    <td>{{ $row->creator->name ?? 'N\A' }}</td>
                                    <td>{{ $row->approver->name ?? 'N\A' }}</td>
                                    <td class="td">
                                        @if(checkUserPermission($user_per, 'vehicle-approve'))
                                            @if($row->is_approve)
                                                <button disabled="disabled" class="btn btn-info">@lang('fleet.approved')</button>
                                            @else
                                                <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$row->id}}">@lang('fleet.approve')</button>
                                            @endif
                                        @else 
                                            @if($row->is_approve)
                                                <span class="badge badge-info">@lang('fleet.approved')</span>
                                            @else
                                                <span class="badge badge-warning">@lang('fleet.pending')</span>
                                            @endif
                                        @endif
                                        @include('vehicles.approve')
                                    </td>
                                    @if(checkUserPermissionOr($user_per, ['vehicle-delete', 'vehicle-delete']))
                                    <td class="td">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-success dropdown-toggle"
                                                        data-toggle="dropdown">
                                                    <span class="fa fa-gear"></span>
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu custom" role="menu">
                                        @if(checkUserPermission($user_per, 'vehicle-update'))
                                            <a class="dropdown-item" href="{{ url("vehicles/".$row->id."/edit") }}">
                                                        <span aria-hidden="true" class="fa fa-edit"
                                                            style="color: #f0ad4e;"></span>
                                                            @lang('fleet.edit')</a>
                                        @endif
                                        {!! Form::hidden("id",$row->id) !!}
                                            @if(!$row->is_approve)
                                                @if(checkUserPermission($user_per, 'vehicle-delete'))
                                                    <a class="dropdown-item" data-id="{{$row->id}}" data-toggle="modal"
                                                        data-target="#myModal" href="">
                                                        <span aria-hidden="true" 
                                                            class="fa fa-trash"
                                                            style="color: #dd4b39">
                                                        </span>
                                                            @lang('fleet.delete')
                                                    </a>
                                                @endif
                                            @endif

                                            {!! Form::open(['url' => 'vehicles/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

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
        <div class="modal-dialog" role="document">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.delete')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.vehicle')])</p>
                </div>
                <div class="modal-footer">
                    <button id="del_btn" class="btn btn-danger" type="button"
                            data-submit="">@lang('fleet.delete')</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->

    <!--model 2 -->

    <div id="myModal2" class="modal fade" role="dialog" tabindex="-1">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.vehicle')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!--model 2 -->
@endsection

@section('script')

    <script type="text/javascript">
        $("#del_btn").on("click", function () {
            var id = $(this).data("submit");
            $("#form_" + id).submit();
        });

        $('#myModal').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;
            $("#del_btn").attr("data-submit", id);
        });

        $('.openBtn').click(function () {

            // alert($(this).data("id"));
            var id = $(this).attr("data-id");
            $('#myModal2 .modal-body').load('{{ url("vehicle/event")}}/' + id, function (result) {
                $('#myModal2').modal({show: true});
            });
        });
    </script>

@endsection
