@extends('layouts.app')
@section("extra_css")
    <style>

        @media (min-width: 768px) {
            .table-responsive {
                overflow-x: inherit !important;
            }
        }
        @media (max-width: 512px) {
            .table-responsive {
                overflow-x: auto !important;
            }
        }
    </style>
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-book float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.bookings')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url('/booking') }}"> @lang('fleet.booking') </a></li>
    <li class="breadcrumb-item active">@lang('fleet.edit') @lang('fleet.booking')</li>
@endsection
@section('content')
    @include('bookings.head_status')
    
    <div class="row" id="editBooking" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.edit') @lang('fleet.booking')</h3>
                </div>

                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" @submit.prevent="submit">
                        @include('bookings.form')
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                @if ($booking->status != "cancelled")
                                    @if(checkUserPermission($user_per, 'booking-update') && !$booking->startedDelivery())
                                        <button type="submit" class="btn btn-success">@lang('fleet.save')</button>&nbsp;
                                    @endif
                                    @if(checkUserPermission($user_per, 'booking-approved'))
                                        <button type="submit" 
                                            @click="status = 'approved'" 
                                            class="btn btn-info">Save & Confirm
                                        </button>
                                    @endif
                                @endif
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
        const booking = <?php echo json_encode($booking) ?>;
        const stations = <?php echo json_encode($stations) ?>;
        const products = <?php echo json_encode($products) ?>;
        const customers = <?php echo json_encode($customers) ?>;
        const vehicles = <?php echo json_encode($vehicles) ?>;
        const compartments = <?php echo json_encode($compartments) ?>;
        const product_compartments = <?php echo json_encode($product_compartments) ?>;
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/booking/edit.js')) }}"></script>
    <script type="text/javascript">

        $(".customer-select2").select2({
            placeholder: " Select Customer"
        });

        $(".product-select2").select2({
            placeholder: " Select Product",
        });

        $(".compartment-select2").select2({
            placeholder: " Select Compartment",
        });

        $(".location-select2").select2({
            placeholder: " Select Location",
        });

        $(document).on('focus', '.select2.select2-container', function (e) {
            // only open on original attempt - close focus event should not fire open
            if (e.originalEvent && $(this).find(".select2-selection--single").length > 0) {
                $(this).siblings('select').select2('open');
            }
        });
    </script>
@endsection
