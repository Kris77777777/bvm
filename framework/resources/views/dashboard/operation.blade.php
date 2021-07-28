<div class="card card-success">
    <div class="card-header">
        <h3 class="card-title">
            @lang('dashboard.operation') @lang('dashboard.title')
            <span class="pull-right" style="cursor: pointer;"
                    data-widget="collapse" 
                    data-toggle="tooltip" 
                    data-original-title="Collapse">
                <i class="fa fa-chevron-down"></i></span>
        </h3>
    </div>
    <div class="card-body">
        <form action="/operation_dashboard" method="get">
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
                <a class="nav-link nav-text active" id="nav-truck-opt-tab" data-toggle="tab" href="#nav-truck-opt" role="tab" aria-controls="nav-truck-opt" aria-selected="false">@lang('dashboard.truck')</a>
                <a class="nav-link nav-text" id="nav-truck-maintenance-opt-tab" data-toggle="tab" href="#nav-truck-maintenance-opt" role="tab" aria-controls="nav-truck-maintenance-opt" aria-selected="false">@lang('dashboard.truck_maintenance')</a>
                <a class="nav-link nav-text" id="nav-driver-opt-tab" data-toggle="tab" href="#nav-driver-opt" role="tab" aria-controls="nav-driver-opt" aria-selected="false">@lang('dashboard.driver')</a>
                <a class="nav-link nav-text" id="nav-task-opt-tab" data-toggle="tab" href="#nav-task-opt" role="tab" aria-controls="nav-task-opt" aria-selected="false">@lang('dashboard.task')</a>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-truck-opt" role="tabpanel" aria-labelledby="nav-truck-opt-tab">
                <div class="row mt-3">
                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_on_mission')</span>
                                    <span class="info-box-number">{{$data['total_truck_on_mission']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info yellow"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_on_returning_mission')</span>
                                    <span class="info-box-number">{{$data['total_truck_on_returing_mission']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_idle')</span>
                                    <span class="info-box-number">{{$data['total_truck_on_idle']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_under_maintenace')</span>
                                    <span class="info-box-number">{{$data['total_truck_under_maintenace']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-4">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_under_inspection')</span>
                                    <span class="info-box-number">{{$data['total_truck_under_inspection']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-truck-maintenance-opt" role="tabpanel" aria-labelledby="nav-truck-maintenance-opt-tab">
                <div class="row mt-3">
                    <div class="col-lg-3 col-xs-3"></div>
                    <div class="col-lg-3 col-xs-3">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_repair_day_count')</span>
                                    <span class="info-box-number">{{$data['total_truck_repair_day_count']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-3">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_inspection_overdue')</span>
                                    <span class="info-box-number">{{$data['total_truck_inspection_overdue']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-3"></div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-driver-opt" role="tabpanel" aria-labelledby="nav-driver-opt-tab">
                <div class="row mt-3">
                    <div class="col-lg-3 col-xs-3">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info yellow"><i class="fa fa-user-o"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.driver_assigned_to_truck')</span>
                                    <span class="info-box-number">{{$data['total_driver_assigned_to_truck']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-3">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-user-o"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.driver_not_assigned_to_truck')</span>
                                    <span class="info-box-number">{{$data['total_driver_not_assigned_to_truck']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-3">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-user-o"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.driver_license_due_in_15_days')</span>
                                    <span class="info-box-number">{{$data['total_driver_license_due_in_15days']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-3">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-user-o"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.driver_license_expired')</span>
                                    <span class="info-box-number">{{$data['total_driver_license_expired']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-task-opt" role="tabpanel" aria-labelledby="nav-task-opt-tab">
                <div class="row mt-3">
                    <div class="col-lg-3 col-xs-3">
                        <a href="#" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-bold"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.delivery_pending_confirm')</span>
                                    <span class="info-box-number">{{$data['total_delivery_pending_confirm']}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>