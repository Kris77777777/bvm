@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-road float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.route')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.route')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.route')
                        @if(checkUserPermission($user_per, 'direction-create'))
                            <a href="{{ url('direction/create')}}" class="btn btn-warning pull-right">
                                <i class="fa fa-plus"></i> 
                                @lang('fleet.add') @lang('fleet.route')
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
                                        <span class="pull-right" style="cursor: pointer;"
                                                        data-widget="collapse" data-toggle="tooltip" title=""
                                                        data-original-title="Collapse">
                                                    <i class="fa fa-chevron-down"></i></span>
                                    </h3>
                                </div>
                                <div class="card-body" 
                                    style="@if(request('name') || request('region')) display: block; @else display: none @endif">
                                    <form action="/direction" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label for="name">@lang('fleet.name')</label>
                                                <input type="text" 
                                                        id="name" 
                                                        name="name" 
                                                        placeholder="Search by name"
                                                        value="{{ request()->name }}" 
                                                        class="form-control"/>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="region">@lang('fleet.region')</label>
                                                <input type="text" 
                                                        id="region" 
                                                        name="region" 
                                                        placeholder="Search by region"
                                                        value="{{ request()->region }}" 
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
                                                        <a href="{{url('direction')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                    <th  style="cursor:pointer;"
                                        class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                        onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">@lang('Route')</th>
                                    <th>@lang('fleet.region')</th>
                                    <th>@lang('fleet.main_road')</th>
                                    <th>@lang('fleet.description')</th>
                                    <th>@lang('fleet.created_at')</th>
                                    <th>@lang('fleet.created_by')</th>
                                    <th>@lang('fleet.approved_by')</th>
                                    <th>@lang('fleet.approve')</th>
                                    @if(checkUserPermissionOr($user_per, ['direction-update', 'direction-delete']))
                                    <th>@lang('fleet.action')</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $index => $direction)
                                <tr>
                                <td class="td">{{$data->firstItem()+$index}}</td>
                                <td class="td">{{$direction->name ?? ''}}</td>
                                <td class="td">{{$direction->region ?? ''}}</td>
                                <td class="td">{{$direction->main_route->name ?? ''}}</td>
                                <td class="td">{{$direction->description ?? ''}}</td>
                                <td class="td">{{formatDateTime($direction->created_at)}}</td>
                                    <td class="td">{{ $direction->creator->name ?? 'N/A'}}</td>
                                    <td class="td">{{ $direction->approver->name ?? 'N/A'}}</td>
                                    <td class="td">
                                        @if(checkUserPermission($user_per, 'direction-approve'))
                                            @if($direction->status == 'approved')
                                                <button disabled="disabled" class="btn btn-info">@lang('fleet.approved')</button>
                                            @else
                                                <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$direction->id}}">@lang('fleet.approve')</button>
                                            @endif
                                        @else 
                                            @if($direction->status == 'approved')
                                                <span class="badge badge-info">@lang('fleet.approved')</span>
                                            @else
                                                <span class="badge badge-warning">@lang('fleet.pending')</span>
                                            @endif
                                        @endif
                                        @include('direction.approve')
                                    </td>
                                    @if(checkUserPermissionOr($user_per, ['direction-update', 'direction-delete']))
                                <td class="td">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success dropdown-toggle"
                                                    data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                                @if(checkUserPermission($user_per, 'direction-update'))
                                                    <a class="dropdown-item" href="{{ url("direction/".$direction->id."/edit")}}"><span
                                                                aria-hidden="true"
                                                                class="fa fa-edit"
                                                                style="color: #f0ad4e;"></span>
                                                                @lang('fleet.edit')
                                                    </a>
                                                @endif
                                                @if(checkUserPermission($user_per, 'direction-delete') && $direction->status == 'pending')
                                                    <a class="dropdown-item" href="" data-id="{{$direction->id}}"
                                                        data-toggle="modal"
                                                        data-target="#myModal">
                                                        <span class="fa fa-trash" 
                                                            aria-hidden="true"
                                                            style="color: #dd4b39">
                                                        </span>
                                                            @lang('fleet.delete')
                                                    </a>
                                                @endif

                                        {!! Form::open(['url' => 'direction/'.$direction->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$direction->id]) !!}

                                        {!! Form::hidden("id",$direction->id) !!}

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
                    </div>
                    <br/>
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
                    <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.route')])</p>
                </div>
                <div class="modal-footer">
                    <button id="del_btn" class="btn btn-danger" type="button"
                            data-submit="">@lang('fleet.delete')</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
@endsection
@section("script")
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