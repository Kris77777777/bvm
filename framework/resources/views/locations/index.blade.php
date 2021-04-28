@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cubes float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1></i>@lang('menu.locations')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.locations')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.manage_locations')
                        @if(checkUserPermission($user_per, 'location-create'))
                            <a href="{{url('location/create')}}" class="btn btn-warning pull-right">
                            <i class="fa fa-plus"></i> @lang('fleet.add') @lang('fleet.location')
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
                                            data-toggle="tooltip" title=""
                                            data-original-title="Collapse">
                                            <i class="fa fa-chevron-down"></i>
                                        </span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" 
                                    style="@if(request('province') || request('approved_by')) display: block; @else display: none @endif">
                                    <form action="/location" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label for="province">@lang('fleet.province')</label>
                                                <select class="form-control select2"
                                                    id="province"
                                                    name="province">
                                                    <option value="">All</option>
                                                    @foreach($provinces as $province)
                                                    <option value="{{$province->id}}" @if(request()->province == $province->id) selected @endif>
                                                        {{ $province->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="approved_by">Approved By</label>
                                                <select class="form-control select2"
                                                    id="approved_by"
                                                    name="approved_by">
                                                    <option value="">All</option>
                                                    @foreach($users as $user)
                                                    <option value="{{$user->id}}" @if(request()->approved_by == $user->id) selected @endif>
                                                        {{ $user->name }}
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

                    <table class="table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                            <tr>
                                <th>@lang('fleet.n_o')</th> 
                                <th>@lang('fleet.province')</th>
                                <th>@lang('fleet.province_code')</th>
                                <th>@lang('fleet.district')</th>
                                <th>@lang('fleet.district_code')</th>
                                <th>@lang('fleet.commune')</th>
                                <th>@lang('fleet.commune_code')</th>
                                <th>@lang('fleet.division_code')</th>
                                <th>@lang('fleet.approve')</th>
                                <th>@lang('fleet.approved_by')</th>
                                <th>@lang('fleet.action')</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $index => $row)
                            <tr>
                                <td class="td">{{$data->firstItem()+$index}}</td>
                                <td class="td">{{$row->province->name}}</td>
                                <td class="td">{{$row->province_code}}</td>
                                <td class="td">{{$row->district->name}}</td>
                                <td class="td">{{$row->district_code}}</td>
                                <td class="td">{{$row->commune->name}}</td>
                                <td class="td">{{$row->commune_code}}</td>
                                <td class="td">{{$row->division_code}}</td>
                                <td class="td">
                                    @if($row->is_approved)
                                        <button disabled="disabled" class="btn btn-info">Approved</button>
                                    @else
                                        <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$row->id}}">Approve</button>
                                    @endif
                                    @include('locations.approve')
                                </td>
                                <td class="td">{{$row->user ? $row->user->name: ''}}</td>
                                <td class="td">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                        @if(checkUserPermission($user_per, 'location-update'))
                                            <a class="dropdown-item" href="{{ url('/location/'.$row->id.'/edit')}}"><span
                                                        aria-hidden="true"
                                                        class="fa fa-edit"
                                                        style="color: #f0ad4e;"></span>
                                                        @lang('fleet.edit')
                                            </a>
                                        @endif
                                        @if(!$row->is_approved)
                                            @if(checkUserPermission($user_per, 'location-delete'))
                                                <a class="dropdown-item" 
                                                    href="#"
                                                    data-toggle="modal"
                                                    data-target="#myModal_{{$row->id}}">
                                                    <span class="fa fa-trash" 
                                                        aria-hidden="true"
                                                        style="color: #dd4b39">
                                                    </span>
                                                    @lang('fleet.delete')
                                                </a>
                                            @endif
                                        @endif

                                        </div>
                                    </div>
                                    @include('locations.delete')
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
@endsection

@section('script')
    <script>
        $('.select2').select2({
            width: '100%'
        })
    </script>
@endsection