<div class="card card-success">
    <div class="card-header">
        <h3 class="card-title">
            @lang('dashboard.ceo') @lang('dashboard.title')
            <span class="pull-right" style="cursor: pointer;"
                    data-widget="collapse" 
                    data-toggle="tooltip" 
                    data-original-title="Collapse">
                <i class="fa fa-chevron-down"></i></span>
        </h3>
    </div>
    <div class="card-body">
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            <li class="nav-item tab-button" role="presentation">
                <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">@lang('dashboard.today')</a>
            </li>
            <li class="nav-item tab-button" role="presentation">
                <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">@lang('dashboard.yesterday')</a>
            </li>
            <li class="nav-item tab-button" role="presentation">
                <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">@lang('dashboard.this_week')</a>
            </li>
            <li class="nav-item tab-button" role="presentation">
                <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">@lang('dashboard.last_week')</a>
            </li>
            <li class="nav-item tab-button" role="presentation">
                <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">@lang('dashboard.this_month')</a>
            </li>
            <li class="nav-item tab-button" role="presentation">
                <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">@lang('dashboard.last_month')</a>
            </li>
            <li class="nav-item tab-button" role="presentation">
                <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">@lang('dashboard.this_year')</a>
            </li>
            <li class="nav-item tab-button" role="presentation">
                <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">@lang('dashboard.last_year')</a>
            </li>
            <li class="nav-item tab-button" role="presentation">
                <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">@lang('dashboard.all_time')</a>
            </li>
        </ul>

        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <a class="nav-link nav-text active" id="nav-delivery-fact-tab" data-toggle="tab" href="#nav-delivery-fact" role="tab" aria-controls="nav-delivery-fact" aria-selected="true">@lang('dashboard.delivery_fact')</a>
                <a class="nav-link nav-text" id="nav-truck-tab" data-toggle="tab" href="#nav-truck" role="tab" aria-controls="nav-truck" aria-selected="false">@lang('dashboard.truck')</a>
                <a class="nav-link nav-text" id="nav-delivery-mission-consumption-tab" data-toggle="tab" href="#nav-delivery-mission-consumption" role="tab" aria-controls="nav-delivery-mission-consumption" aria-selected="false">@lang('dashboard.delivery_mission_consumption')</a>
                <a class="nav-link nav-text" id="nav-stock-tab" data-toggle="tab" href="#nav-stock" role="tab" aria-controls="nav-stock" aria-selected="false">@lang('dashboard.stock')</a>
                <a class="nav-link nav-text" id="nav-booking-arrangement-tab" data-toggle="tab" href="#nav-booking-arrangement" role="tab" aria-controls="nav-booking-arrangement" aria-selected="false">@lang('dashboard.booking_arrangment')</a>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-delivery-fact" role="tabpanel" aria-labelledby="nav-delivery-fact-tab">
                <div class="row mt-3">
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_do_deliveried')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_ea92_deliveried')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info yellow"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_ea95_deliveried')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_deliveried')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-database"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.empty_compartment')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.delivery_trip')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.distance_delivery')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.delivery_location')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-truck" role="tabpanel" aria-labelledby="nav-truck-tab">
                <div class="row mt-3">
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_on_idle')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info yellow"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_on_delivery')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_maintenance')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_of_inspection')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-delivery-mission-consumption" role="tabpanel" aria-labelledby="nav-delivery-mission-consumption-tab">
                <div class="row mt-3">
                    <div class="col-lg-3 col-xs-4"></div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info yellow"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_fuel_consumption')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-money"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_mission_allowance')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4"></div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_fuel_for_mission')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_fuel_allowance_detour')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_fuel_allowance_pump')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_fuel_allowance_ea92')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-stock" role="tabpanel" aria-labelledby="nav-stock-tab">
                <div class="row mt-3">
                    <div class="col-lg-4 col-xs-4"></div>
                    <div class="col-lg-4 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info yellow"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_stock_outflow')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-xs-4"></div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_do_stock_outflow')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_ea92_stock_outflow')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_ea95_stock_outflow')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_do_consume_addition_for_customer')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_ea92_consume_addition_for_customer')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_ea95_consume_addition_for_customer')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text ">@lang('dashboard.total_product_consumption_addition_for_customer')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_do_daily_morning_stock_adjustment')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_ea92_daily_morning_stock_adjustment')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_ea95_daily_morning_stock_adjustment')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_product_daily_morning_stock_adjustment')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_do_private_truck_delivery')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_ea92_private_truck_delivery')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_ea95_private_truck_delivery')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_private_truck_delivery')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-booking-arrangement" role="tabpanel" aria-labelledby="nav-booking-arrangement-tab">
                <div class="row mt-3">
                    <div class="col-lg-3 col-xs-3"></div>
                    <div class="col-lg-3 col-xs-3">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info red"><i class="fa fa-ban"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_cancel_booking')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-3">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_amendment_booking')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-3"></div>
                </div>
            </div>
        </div>
    </div>
</div>