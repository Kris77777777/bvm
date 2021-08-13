@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-card float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.maintenances')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="/maintenance">@lang('fleet.maintenance')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.add') @lang('fleet.maintenance')</li>
@endsection
@section('extra_css')
    <style>
        @media screen and (min-width: 768px) {
            .th-20 {
                width: 20%
            }
            
        }
        .multiselect > .multiselect__tags {
            height: auto !important;
        }
    </style>
@endsection
@section('content')
    <div class="row" id="createMaintenance" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.add') @lang('fleet.maintenance')
                    </h3>
                </div>
                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" @submit.prevent="submit">
                        @include('maintenance.form')
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                <button type="submit" class="btn btn-success">@lang('fleet.save')</button>&nbsp;
                                <a href="{{url('maintenance')}}">
                                    <button type="button" class="btn btn-secondary">@lang('fleet.back')</button>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section("script")
    <script>
        const states = <?php echo json_encode($states) ?>;
        const vendors = <?php echo json_encode($vendors) ?>;
        const repair_issues = <?php echo json_encode($repair_issues) ?>;
        const vehicles = <?php echo json_encode($vehicles) ?>;
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/maintenance/create.js')) }}"></script>
@endsection