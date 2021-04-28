@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .custom .nav-link.active {
            background-color:#3CB371 !important;
            color: inherit;
        }
    </style>
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.inspection_question')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url('/inspection-question') }}"> @lang('fleet.question') </a></li>
    <li class="breadcrumb-item active">@lang('fleet.edit') @lang('fleet.question')</li>
@endsection
@section('content')
    <div class="row" id="editInspectionQuestion" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.edit') @lang('fleet.question')</h3>
                </div>

                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" @submit.prevent="submit">
                        @include('inspection-questions.form')
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                <button type="submit" class="btn btn-success">@lang('fleet.save')</button>&nbsp;
                                <a href="{{url('inspection-question')}}">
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

@section('script')
    <script>
        const data = <?php echo json_encode($data) ?>;
        const groups = <?php echo json_encode($groups) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/inspection_question/edit.js')) }}"></script>
    <script>
        $('.select2').select2()
    </script>
@endsection





