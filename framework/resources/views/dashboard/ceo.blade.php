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
        <form action="/" method="get">
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            <li class="nav-item tab-button">
                <button class="btn btn-default @if(request()->period == 'today' || !request()->period) active @endif" @click="filter('today')">@lang('dashboard.today')</button>
            </li>
            <li class="nav-item tab-button">
                <button class="btn btn-default @if(request()->period == 'yesterday') active @endif" @click="filter('yesterday')" type="button">@lang('dashboard.yesterday')</button>
            </li>
            <li class="nav-item tab-button">
                <button class="btn btn-default @if(request()->period == 'this_week') active @endif" @click="filter('this_week')" type="button">@lang('dashboard.this_week')</button>
            </li>
            <li class="nav-item tab-button">
                <button class="btn btn-default @if(request()->period == 'last_week') active @endif" @click="filter('last_week')" type="button">@lang('dashboard.last_week')</button>
            </li>
            <li class="nav-item tab-button">
                <button class="btn btn-default @if(request()->period == 'this_month') active @endif" @click="filter('this_month')" type="button">@lang('dashboard.this_month')</button>
            </li>
            <li class="nav-item tab-button">
                <button class="btn btn-default @if(request()->period == 'last_month') active @endif" @click="filter('last_month')" type="button">@lang('dashboard.last_month')</button>
            </li>
            <li class="nav-item tab-button">
                <button class="btn btn-default @if(request()->period == 'this_year') active @endif" @click="filter('this_year')" type="button">@lang('dashboard.this_year')</button>
            </li>
            <li class="nav-item tab-button">
                <button class="btn btn-default @if(request()->period == 'last_year') active @endif" @click="filter('last_year')" type="button">@lang('dashboard.last_year')</button>
            </li>
            <li class="nav-item tab-button">
                <button class="btn btn-default @if(request()->period == 'all') active @endif" @click="filter('all')" type="button">@lang('dashboard.all_time')</button>
            </li>
        </ul>
        </form>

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
                    @foreach($product_deliveried as $product)
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('product/$product->id')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total') <strong>{{$product->product_name}}</strong> @lang('dashboard.deliveried') (@lang('dashboard.liter'))</span>
                                    <span class="info-box-number">{{$product->total_amount}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_deliveried')</span>
                                    <span class="info-box-number">{{$product_deliveried->sum('total_amount')}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-database"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.empty_compartment')</span>
                                    <span class="info-box-number">{{ $data['total_empty_compartment'] }}</span>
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
                                    <span class="info-box-number">{{ $data['total_delivery_trip'] }}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.distance_delivery')</span>
                                    <span class="info-box-number">{{$data['total_delivery_distance']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.delivery_location')</span>
                                    <span class="info-box-number">{{ $data['total_delivery_location'] }}</span>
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
                                    <span class="info-box-number">{{ $data['total_truck_on_idle'] }}</span>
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
                                    <span class="info-box-number">{{ $data['total_truck_on_delivery'] }}</span>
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
                                    <span class="info-box-number">{{ $data['total_of_maintenance'] }}</span>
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
                                    <span class="info-box-number">{{ $data['total_of_inspection'] }}</span>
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
                                    <span class="info-box-number">{{ $data['total_fuel_consumption'] }}</span>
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
                                    <span class="info-box-number">{{ $data['total_mission_allowance'] }}</span>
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
                                    <span class="info-box-number">{{ $data['total_fuel_for_mission'] }}</span>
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
                                    <span class="info-box-number">{{ $data['total_fuel_allowance_city_detour'] }}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    @foreach($allowance_products_for_pump as $allowance_product)
                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_fuel_allowance_pump') <strong>{{ $allowance_product->product_name ?? '' }} </strong></span>
                                    <span class="info-box-number">{{ $allowance_product->total_amount ?? 0 }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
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
                                    <span class="info-box-number">0</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-xs-4"></div>
                </div>
                <div class="row">
                    @foreach($stock_outflow_products as $stock_outflow_product)
                    <div class="col-lg-4 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total') <strong>{{$stock_outflow_product->product_name}}</strong>  @lang('dashboard.stock_outflow')</span>
                                    <span class="info-box-number">{{ $stock_outflow_product->total_amount ?? 0 }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
                <div class="row">
                    @foreach($consume_customer_addition_products as $consume_customer_addition_product)
                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total') <strong>{{ $consume_customer_addition_product->product_name ?? '' }}</strong> @lang('dashboard.consume_addition_for_customer')</span>
                                    <span class="info-box-number">{{ $consume_customer_addition_product->total_amount ?? 0 }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text ">@lang('dashboard.total_product_consumption_addition_for_customer')</span>
                                    <span class="info-box-number">{{ $data['total_product_consumption_for_customer'] }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_do_daily_morning_stock_adjustment')</span>
                                    <span class="info-box-number">0</span>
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
                                    <span class="info-box-number">0</span>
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
                                    <span class="info-box-number">0</span>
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
                                    <span class="info-box-number">0</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="row">
                    @foreach($private_truck_delivery_products as $private_truck_delivery_product)
                    <div class="col-lg-3 col-xs-4">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total') <strong>{{ $private_truck_delivery_product->product_name ?? '' }}</strong> @lang('dashboard.private_truck_delivery')</span>
                                    <span class="info-box-number">{{ $private_truck_delivery_product->total_amount ?? 0 }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.total_private_truck_delivery')</span>
                                    <span class="info-box-number">{{ $data['total_product_private_delivery'] }}</span>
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
                                    <span class="info-box-number">0</span>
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
                                    <span class="info-box-number">0</span>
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