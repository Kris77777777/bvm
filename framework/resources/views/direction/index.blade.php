@extends('layouts.app')
@section("breadcrumb")
{{--    <li class="breadcrumb-item active"><a href="{{url('/customers')}}">@lang('fleet.customers')</a></li>--}}
    <li class="breadcrumb-item active">Direction</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('Customer Location Direction')
                        @if(checkUserPermission($user_per, 'direction-create'))
                            <a href="{{ url('direction/create')}}" class="btn btn-warning pull-right">Add Direction</a>
                        @endif
                    </h3>
                    {{--                  <h3 class="card-title">@lang('fleet.manage_customers')--}}
                    {{--                    &nbsp; <a href="{{route("customers.create")}}" class="btn btn-success">@lang('fleet.add_new')</a>--}}
                    {{--                  </h3>--}}
                </div>
                <div class="card-body table-responsive">
                    <div class="row">
                        <div class="col-md-7">
                            {{--                            <form action="{{url('direction')}}" method="get" class="form-inline pull-left">--}}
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
                            <form action="{{url('direction')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="Direction Name">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <input type="hidden" name="page" value="{{request('page')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="icon-magnifier"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('direction')}}" style="color: white" class="btn btn-danger">
                                            <i class="icon-refresh"></i>
                                            <span>Clear</span>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <br>
                    <table class="table table-bordered table-responsive-stack" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                        <tr>
                            <th>No</th>
                            <th  style="cursor:pointer;"
                                 class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                 onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">@lang('Direction Name')</th>
                            <th>@lang('Description')</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody id="tbl_body">
                        @foreach($data as $index => $direction)
                            <tr>
                               <td class="td">{{$index+1}}</td>
                               <td class="td">{{$direction->name}}</td>
                               <td class="td">{{$direction->description}}</td>
                               <td class="td">
                                   @if(checkUserPermission($user_per, 'direction-update'))
                                       <a href="{{ url("direction/".$direction->id."/edit")}}"><span
                                                   aria-hidden="true"
                                                   class="fa fa-edit"
                                                   style="color: #f0ad4e;"></span>
                                       </a>
                                   @endif
                                   @if(checkUserPermission($user_per, 'direction-delete'))
                                       <i>|</i>
                                       <a href="" data-id="{{$direction->id}}"
                                          data-toggle="modal"
                                          data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"
                                                                       style="color: #dd4b39"></span>
                                       </a>
                                   @endif
{{--                                    <div class="btn-group">--}}
{{--                                        <button type="button" class="btn btn-success dropdown-toggle"--}}
{{--                                                data-toggle="dropdown">--}}
{{--                                            <span class="fa fa-gear"></span>--}}
{{--                                            <span class="sr-only">Toggle Dropdown</span>--}}
{{--                                        </button>--}}
{{--                                        <div class="dropdown-menu custom" role="menu">--}}
{{--                                            @if(checkUserPermission($user_per, 'direction-update'))--}}
{{--                                                <a class="dropdown-item"--}}
{{--                                                   href="{{ url("direction/".$direction->id."/edit")}}"><span--}}
{{--                                                            aria-hidden="true"--}}
{{--                                                            class="fa fa-edit"--}}
{{--                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')--}}
{{--                                                </a>--}}
{{--                                            @endif--}}
{{--                                            @if(checkUserPermission($user_per, 'direction-delete'))--}}
{{--                                                <a class="dropdown-item" href="" data-id="{{$direction->id}}"--}}
{{--                                                   data-toggle="modal"--}}
{{--                                                   data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"--}}
{{--                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')--}}
{{--                                                </a>--}}
{{--                                            @endif--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
                                    {!! Form::open(['url' => 'direction/'.$direction->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$direction->id]) !!}

                                    {!! Form::hidden("id",$direction->id) !!}

                                    {!! Form::close() !!}
                                </td>

                        @endforeach
                        </tbody>
                    </table>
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