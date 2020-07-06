@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.vehicle_types')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.vehicle_types') &nbsp;
                        @if(checkUserPermission($user_per, 'vehicle-type-create'))
                            <a href="{{ route('vehicle-types.create')}}"
                               class="btn btn-warning pull-right">@lang('fleet.addNew')</a></h3>
                    @endif
                </div>

                <div class="card-body table-responsive">
                    <div class="row">
                        <div class="col-md-7">
                            {{--                            <form action="{{url('vehicle-types')}}" method="get" class="form-inline pull-left">--}}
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
                            <form action="{{url('vehicle-types')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="Vehicle Type">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <input type="hidden" name="page" value="{{request('page')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="icon-magnifier"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('vehicle-types')}}" style="color: white" class="btn btn-danger">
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
                            <th>@lang('fleet.icon_img')</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('vehicletype', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('vehicletype', request('order'), request('sort')) }}';">@lang('fleet.vehicle_type')</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('displayname', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('displayname', request('order'), request('sort')) }}';">@lang('fleet.displayname')</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('seats', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('seats', request('order'), request('sort')) }}';">@lang('fleet.seats')</th>
                            <th>@lang('fleet.isenable')</th>
                            <th>@lang('fleet.action')</th>

                        </tr>
                        </thead>
                        <tbody id="tbl_body">

                        @forelse($data as $index => $row)
                            <tr>
                               <td class="td">{{$data->firstItem()+$index}}</td>
                               <td class="td">
                                    @if($row->icon != null)
                                        <img src="{{url('uploads/'.$row->icon)}}" height="70px" width="70px">
                                    @else
                                        <img src="{{ asset("img/vehicle.jpeg")}}" height="70px" width="70px">
                                    @endif
                                </td>
                               <td class="td">{{$row->vehicletype}}</td>
                               <td class="td">{{$row->displayname}}</td>
                               <td class="td">{{$row->seats}}</td>
                               <td class="td">
                                    @if($row->isenable == 1)
                                        YES
                                    @else
                                        NO
                                    @endif
                                </td>
                               <td class="td">

                                   @if(checkUserPermission($user_per, 'vehicle-type-update'))
                                       <a href="{{url("vehicle-types/".$row->id."/edit") }}"> <span
                                                   aria-hidden="true" class="fa fa-edit"
                                                   style="color: #f0ad4e;"></span></a>
                                   @endif
                                   {!! Form::hidden("id",$row->id) !!}
                                   @if(checkUserPermission($user_per, 'vehicle-type-delete'))
                                       <i>|</i>
                                       <a href="" data-id="{{$row->id}}" data-toggle="modal"
                                          data-target="#myModal"> <span aria-hidden="true" class="fa fa-trash"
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
{{--                                            @if(checkUserPermission($user_per, 'vehicle-type-update'))--}}
{{--                                                <a class="dropdown-item"--}}
{{--                                                   href="{{url("vehicle-types/".$row->id."/edit") }}"> <span--}}
{{--                                                            aria-hidden="true" class="fa fa-edit"--}}
{{--                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>--}}
{{--                                            @endif--}}
{{--                                            {!! Form::hidden("id",$row->id) !!}--}}
{{--                                            @if(checkUserPermission($user_per, 'vehicle-type-delete'))--}}
{{--                                                <a class="dropdown-item" href="" data-id="{{$row->id}}" data-toggle="modal"--}}
{{--                                                   data-target="#myModal"> <span aria-hidden="true" class="fa fa-trash"--}}
{{--                                                                                 style="color: #dd4b39"></span> @lang('fleet.delete')--}}
{{--                                                </a>--}}
{{--                                            @endif--}}

{{--                                        </div>--}}
{{--                                    </div>--}}
                                    {!! Form::open(['url' => 'vehicle-types/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

                                    {!! Form::hidden("id",$row->id) !!}

                                    {!! Form::close() !!}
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