@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-key float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.roles')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.reports')</li>
    <li class="breadcrumb-item active">@lang('menu.roles')</li>
@endsection
@section('content')
    <div class="row" id="role_report">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('menu.roles')
                        @if(checkUserPermission($user_per, 'report-role-export'))
                            <button class="btn btn-warning pull-right" 
                                type="button"
                                @click="export_excel"
                                style="border-radius: 3px">
                                <i class="fa fa-file-excel-o"></i>&nbsp;
                                <span>@lang('report.export_excel')</span>
                            </button>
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
                                            <i class="fa fa-chevron-down"></i>
                                        </span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" 
                                    style="display: block;">
                                    <form action="/report/role" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-12">
                                                <label>
                                                    @lang('report.role')
                                                </label>
                                                <single-select
                                                    id="role"
                                                    data-vv-as="Role"
                                                    v-model="role_id"
                                                    :options="roles"
                                                    label="role"
                                                    name="role"
                                                    placeholder="Please select role"
                                                    track-by="id"
                                                    :custom-label-fields="['name']"
                                                ></single-select>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-12">
                                                <div class="input-group">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-success" 
                                                            type="button"
                                                            @click="filter"
                                                            style="border-radius: 3px">
                                                            <i class="fa fa-search"></i>
                                                            <span>Search</span>
                                                        </button>&nbsp;
                                                        <a href="{{url('report/role')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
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
                                    <th>@lang('report.user_name')</th>
                                    <th>@lang('report.email')</th>
                                    <th>@lang('report.role')</th>
                                    <th>@lang('report.description')</th>
                                    <th>@lang('report.is_active')</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $index => $user)
                                <tr>
                                    <td class="td">{{$data->firstItem()+$index}}</td>
                                    <td class="td">{{$user->name ?? ''}}</td>
                                    <td class="td">{{$user->email ?? ''}}</td>
                                    <td class="td">
                                        {{ App\Model\Role::where('id', request('role_id'))->first()->name ?? '' }}
                                    </td>
                                    <td class="td">
                                        {{ App\Model\Role::where('id', request('role_id'))->first()->description ?? '' }}
                                    </td>
                                    <td class="td">
                                        @if($user->status == 'approved')
                                            Yes
                                        @else 
                                            No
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

                        <h4>Permissions</h4>
                        <table class="table table-striped">
                            <tbody>
                                @forelse($permissions as $key => $items)
                                    <tr>
                                        <td>{{ucfirst(str_replace('-', ' ', $key))}}<td>
                                        @foreach($items as $item)
                                        <td>{{ str_replace('-', ' ', $item->action->slug) }}</td>
                                        @endforeach
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="999" class="text-center">No Permission</td>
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
@endsection
@section('script')
    <script>
        const query_string = <?php echo json_encode($query_string) ?>;
        const roles = <?php echo json_encode($roles) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/report/role.js')) }}"></script>
@endsection
