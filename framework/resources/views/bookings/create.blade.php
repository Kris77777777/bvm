@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.bookings')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('/booking') }}">@lang('fleet.booking')</a></li>
    <li class="breadcrumb-item active"> @lang('fleet.add') @lang('fleet.booking')</li>
@endsection

@section('content')
    <div class="row" id="createBooking" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.add') @lang('fleet.booking')</h3>
                </div>

                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" @submit.prevent="submit">
                        @include('bookings.form')
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                <button type="submit" class="btn btn-success">@lang('fleet.save')</button>&nbsp;
                                <a href="{{url('booking')}}">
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
        const products = <?php echo json_encode($products) ?>;
        const compartments = <?php echo json_encode($compartments) ?>;
        const stations = <?php echo json_encode($stations) ?>;
        const vehicles = <?php echo json_encode($vehicles) ?>;
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/booking/create.js')) }}"></script>
    <script>
    $('.select2').select2()
    </script>
@endsection
