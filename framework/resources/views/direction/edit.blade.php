@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-road float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.route')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url("/direction")}}">@lang('fleet.route')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.edit') @lang('fleet.route')</li>
@endsection
@section('extra_css')
    <style>
        .custom .nav-link.active {

            background-color:#3CB371 !important;
            color: inherit;
        }
    </style>
@endsection
@section('content')
    <div class="row" id="editDirection" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.edit') @lang('fleet.route')</h3>
                </div>
                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" @submit.prevent="submit">
                        @include('direction.form')
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                <button type="submit" class="btn btn-success">Save</button>&nbsp;
                                <a href="{{url('direction')}}">
                                    <button type="button" class="btn btn-secondary">Back</button>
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
        const main_roads = <?php echo json_encode($main_roads) ?>;
        const data = <?php echo json_encode($direction) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/direction/edit.js')) }}"></script>
    <script>
        $('.select2').select2()
    </script>
@endsection