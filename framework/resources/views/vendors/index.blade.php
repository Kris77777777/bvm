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

                    <div class="row card-body">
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
                                <div class="card-body table-responsive" style="display: none">
                                    <div class="row form-group">
                                        <div class="col-md-4">
                                            <label for="">Vendor</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Type</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Phone Number</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-4">
                                            <label for="">Email</label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mb-2" style="margin-left: 1320px;">
                                        <div class="col-md-12">
                                            <div class="input-group">
                                                <div class="input-group-append">
                                                    <button class="btn btn-success" type="submit" title="Search" style="border-radius: 3px">
                                                        <i class="fa fa-search"></i>
                                                        <span>Search</span>
                                                    </button>&nbsp;
                                                    <a href="{{url('customers')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
                                                        <i class="fa fa-refresh"></i>
                                                        <span>Clear</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="row">
                        <div class="col-md-7"> --}}
                            {{--                            <form action="{{url('vendors')}}" method="get" class="form-inline pull-left">--}}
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
                        {{-- </div>
                        <div class="col-md-5" >
                            <form action="{{url('vendors')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="Vendor Name">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="fa fa-search"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('vendors')}}" style="color: white" class="btn btn-danger">
                                            <i class="fa fa-refresh"></i>
                                            <span>Clear</span>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> --}}
                    <br>
                    <table class="table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr id="tbl_head">
                            <th>@lang('fleet.picture')</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">@lang('fleet.vendor')</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('type', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('type', request('order'), request('sort')) }}';">@lang('fleet.vendor_type')</th>
                            <th>@lang('fleet.phone')</th>
                            <th>@lang('fleet.address')</th>
                            <th>@lang('Email')</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $row)
                            <tr>
                               <td class="td">
                                    @if($row->photo != null)
                                        <img src="{{url('uploads/'.$row->photo)}}" height="70px" width="70px">
                                    @else
                                        <img src="{{ asset("img/no-user.jpg")}}" height="70px" width="70px">
                                    @endif

                                </td>
                               <td class="td">
                                    {{$row->name}}
                                </td>
                               <td class="td">{{$row->type}}</td>
                               <td class="td">
                                    {{$row->phone}}
                                </td>
                               <td class="td">{{$row->address1}}
                                    <br>
                                    {{$row->address2}}
                                </td>
                               <td class="td">{{$row->email}}</td>

                               <td class="td">
{{--                                    <div class="btn-group">--}}

{{--                                        <button type="button" class="btn btn-success dropdown-toggle"--}}
{{--                                                data-toggle="dropdown">--}}
{{--                                            <span class="fa fa-gear"></span>--}}
{{--                                            <span class="sr-only">Toggle Dropdown</span>--}}
{{--                                        </button>--}}
{{--                                        <div class="dropdown-menu custom" role="menu">--}}
{{--                                            @if(checkUserPermission($user_per, 'vendor-update'))--}}
{{--                                                <a class="dropdown-item"--}}
{{--                                                   href="{{url("vendors/".$row->id."/edit") }}"><span aria-hidden="true"--}}
{{--                                                                                                      class="fa fa-edit"--}}
{{--                                                                                                      style="color: #f0ad4e;"></span> @lang('fleet.edit')--}}
{{--                                                </a>--}}
{{--                                            @endif--}}
{{--                                            {!! Form::hidden("id",$row->id) !!}--}}
{{--                                            @if(checkUserPermission($user_per, 'vendor-delete'))--}}
{{--                                                <a class="dropdown-item" href="" data-id="{{$row->id}}" data-toggle="modal"--}}
{{--                                                   data-target="#myModal"><span aria-hidden="true" class="fa fa-trash"--}}
{{--                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')--}}
{{--                                                </a>--}}
{{--                                            @endif--}}

{{--                                        </div>--}}
{{--                                    </div>--}}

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
                                   @if(checkUserPermission($user_per, 'vendor-delete'))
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