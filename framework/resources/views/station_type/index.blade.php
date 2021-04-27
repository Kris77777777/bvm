@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-fire float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.station_type')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.station_type')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.station_type')
                        <a href="{{url("station_type/create")}}" class="btn btn-warning pull-right">
                        <i class="fa fa-plus"></i>@lang('fleet.add') @lang('fleet.station_type')
                        </a>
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
                                            data-toggle="tooltip" title=""
                                            data-original-title="Collapse">
                                            <i class="fa fa-chevron-down"></i>
                                        </span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" 
                                    style="@if(request('name')) display: block; @else display: none @endif">
                                    <form action="/station_type" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-12">
                                                <label for="name">Name</label>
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
                                                        <a href="{{url('location')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                    
                    <br>
                    <table class="table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                        <tr>
                            <th>No</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">Name</th>
                            <th>Description</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $index => $station_type)
                            <tr>
                               <td class="td">{{$data->firstItem()+$index}}</td>
                               <td class="td">{{$station_type->name}}</td>
                               <td class="td">{{$station_type->noted}}</td>
                               <td class="td">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                   <a class="dropdown-item" href="{{ url("/station_type/".$station_type->id."/edit")}}">
                                       <span aria-hidden="true"
                                             class="fa fa-edit" style="color: #f0ad4e;"></span>
                                             @lang('fleet.edit')
                                   </a>
                                   <a class="dropdown-item" href="" data-id="{{$station_type->id}}" data-toggle="modal"
                                      data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"
                                                                   style="color: #dd4b39"></span>
                                                                   @lang('fleet.delete')
                                   </a>
{{--                                    <div class="btn-group">--}}
{{--                                        <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">--}}
{{--                                            <span class="fa fa-gear"></span>--}}
{{--                                            <span class="sr-only">Toggle Dropdown</span>--}}
{{--                                        </button>--}}
{{--                                        <div class="dropdown-menu custom" role="menu">--}}
{{--                                            <a class="dropdown-item"--}}
{{--                                               href="{{ url("/station_type/".$station_type->id."/edit")}}"><span aria-hidden="true"--}}
{{--                                                                                                                         class="fa fa-edit" style="color: #f0ad4e;"></span> @lang('fleet.edit')--}}
{{--                                            </a>--}}
{{--                                            <a class="dropdown-item" href="" data-id="{{$station_type->id}}" data-toggle="modal"--}}
{{--                                               data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"--}}
{{--                                                                            style="color: #dd4b39"></span> @lang('fleet.delete')--}}
{{--                                            </a>--}}

{{--                                        </div>--}}
{{--                                    </div>--}}

                                    {!! Form::open(['url' => 'station_type/'.$station_type->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$station_type->id]) !!}

                                    {!! Form::hidden("id",$station_type->id) !!}

                                    {!! Form::close() !!}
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
                    <p>@lang('fleet.confirm_delete')</p>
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
