@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-wrench float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.trip_issues')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('trip_issue')}}">@lang('fleet.trip_issue')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.edit') @lang('fleet.trip_issue')</li>
@endsection

@section('content')
    <div class="row" id="editTripIssue" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.edit') @lang('fleet.trip_issue')</h3>
                </div>
                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" @submit.prevent="submit">
                        @include('trip_issue.form')
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                <button type="submit" class="btn btn-success">Save</button>&nbsp;
                                <a href="{{url('trip_issue')}}">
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
@section('script')
    <script>
        const data = <?php echo json_encode($trip_issue) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/trip_issue/edit.js')) }}"></script>
@endsection