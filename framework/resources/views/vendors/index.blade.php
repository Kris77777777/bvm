@extends("layouts.app")
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cube float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.vendors')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.vendors')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.vendors')
                        &nbsp;@if(checkUserPermission($user_per, 'vendor-create'))
                            <a href="{{ route('vendors.create')}}"
                               class="btn btn-warning pull-right"><i class="fa fa-plus"></i> @lang('Add Vendor')</a></h3>
                         @endif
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
                                    style="@if(request('name') || request('phone_number')) display: block; @else display: none @endif">
                                    <form action="/vendors" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label for="name">Name</label>
                                                <input type="text" 
                                                        id="name" 
                                                        name="name" 
                                                        placeholder="Search by name"
                                                        value="{{ request()->name }}" 
                                                        class="form-control"/>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="phone_number">Phone Number</label>
                                                <input type="text" 
                                                        id="phone_number" 
                                                        name="phone_number" 
                                                        placeholder="Search by phone number"
                                                        value="{{ request()->phone_number }}" 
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
                                                        <a href="{{url('vendors')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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

                    <table class="table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr id="tbl_head">
                            <th>@lang('fleet.image')</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">@lang('fleet.name')</th>
                            <th>@lang('fleet.phone')</th>
                            <th>@lang('fleet.address')</th>
                            <th>@lang('fleet.email')</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('created_at', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('created_at', request('order'), request('sort')) }}';">
                                @lang('fleet.created_at')
                            </th>
                            <th>@lang('fleet.created_by')</th>
                            <th>@lang('fleet.approved_by')</th>
                            <th>@lang('fleet.approve')</th>
                            @if(checkUserPermissionOr($user_per, ['vendor-update', 'vendor-delete']))
                            <th>@lang('fleet.action')</th>
                            @endif
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $row)
                            <tr>
                                <td>
                                    <img src="{{ $row->image ? asset($row->image) : asset('img/no-user.jpg') }}" 
                                    alt="" height="70px" width="70px">
                                </td>
                                <td class="td">
                                    {{$row->name}}
                                </td>
                                <td class="td">
                                    {{$row->phone_number}}
                                </td>
                                <td class="td">
                                    {{$row->address1}}
                                    <br>
                                    {{$row->address2}}
                                </td>
                                <td class="td">{{$row->email}}</td>
                                <td class="td">{{formatDateTime($row->created_at)}}</td>
                                <td class="td">{{ $row->creator->name ?? 'N/A'}}</td>
                                <td class="td">{{ $row->approver->name ?? 'N/A'}}</td>
                                <td class="td">
                                    @if(checkUserPermission($user_per, 'vendor-approve'))
                                        @if($row->status == 'approved')
                                            <button disabled="disabled" class="btn btn-info">@lang('fleet.approved')</button>
                                        @else
                                            <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$row->id}}">@lang('fleet.approve')</button>
                                        @endif
                                    @else 
                                        @if($row->status == 'approved')
                                            <span class="badge badge-info">@lang('fleet.approved')</span>
                                        @else
                                            <span class="badge badge-warning">@lang('fleet.pending')</span>
                                        @endif
                                    @endif
                                    @include('vendors.approve')
                                </td>
                                @if(checkUserPermissionOr($user_per, ['vendor-update', 'vendor-delete']))
                                <td class="td">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                   @if(checkUserPermission($user_per, 'vendor-update'))
                                       <a class="dropdown-item" href="{{url("vendors/".$row->id."/edit") }}">
                                        <span aria-hidden="true" class="fa fa-edit" style="color: #f0ad4e;">
                                        </span>@lang('fleet.edit')
                                       </a>
                                   @endif
                                   {!! Form::hidden("id",$row->id) !!}
                                   @if(checkUserPermission($user_per, 'vendor-delete') && $row->status == 'pending')
                                       <a class="dropdown-item" href="" data-id="{{$row->id}}" data-toggle="modal"
                                          data-target="#myModal"><span aria-hidden="true" class="fa fa-trash"
                                                                       style="color: #dd4b39"></span>
                                                                       @lang('fleet.delete')
                                       </a>
                                   @endif
                                    {!! Form::open(['url' => 'vendors/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

                                    {!! Form::hidden("id",$row->id) !!}

                                    {!! Form::close() !!}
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
                    <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.vendor')])</p>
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
    </script>

@endsection