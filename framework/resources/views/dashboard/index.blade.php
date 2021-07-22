@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-dashboard float-left icon-title mr-3" style="font-size: 27px;"></i>
        <h1>@lang('dashboard.title')</h1>
    </div>
@endsection

@section("extra_css")
    <style>
        .tab-button {
            border: 1px solid #00cb68;
            margin: 0px 2px;
            border-radius: 5px;
        }


        .tab-button > .active, .nav-tabs > .active{
            background-color: #00cb68 !important;
            color: #ffffff !important;
        }
        .tab-button > button:hover, .nav-tabs > a:hover {
            color: #00cb68 !important;
        }

        .tab-button > .active:hover, .nav-tabs > .active:hover {
            color: #ffffff !important;
        }

        .nav-text {
            color: #6c757d !important;
        }

        .bg-info {
            background-color: #ffffff !important;
        }
        .yellow {
            color: #c5a72d !important;
        }
        .green {
            color: #00cb68 !important;
        }
        .pink {
            color: #bd5893 !important;
        }
        .blue {
            color: #4686cc !important;
        }
        .red {
            color: #ef2e3d !important;
        }
        .info-box-text {
            white-space: unset !important;
        }

    </style>
@endsection

@section('content')
    <div class="row mt-3" id="dashboard">
        <div class="col-md-12">
            @if(checkUserPermission($user_per, 'ceo-dashboard-read') && Request::is('/'))
                @include('dashboard.ceo')
            @endif
            @if(checkUserPermission($user_per, 'operation-dashboard-read') && Request::is('operation_dashboard'))
                @include('dashboard.operation')
            @endif
        </div>
    </div>
@endsection

@section('script')
    <script>
        var query_string = <?php echo json_encode($query_string) ?>
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/dashboard/index.js')) }}"></script>
@endsection

