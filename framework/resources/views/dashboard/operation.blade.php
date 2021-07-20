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
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_on_mission')</span>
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
                                    <span class="info-box-text">@lang('dashboard.truck_on_returning_mission')</span>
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
                                    <span class="info-box-text">@lang('dashboard.truck_idle')</span>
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
                                    <span class="info-box-text">@lang('dashboard.truck_under_maintenace')</span>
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
                                    <span class="info-box-text">@lang('dashboard.truck_under_inspection')</span>
                                    <span class="info-box-number">{{$users}}</span>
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
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_repair_day_count')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-3">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-car"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.truck_inspection_overdue')</span>
                                    <span class="info-box-number">{{$users}}</span>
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
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info yellow"><i class="fa fa-user-o"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.driver_assigned_to_truck')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-xs-3">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info blue"><i class="fa fa-user-o"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.driver_not_assigned_to_truck')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-3">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-user-o"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.driver_license_due_in_15_days')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-xs-3">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info pink"><i class="fa fa-user-o"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.driver_license_expired')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-task-opt" role="tabpanel" aria-labelledby="nav-task-opt-tab">
                <div class="row mt-3">
                    <div class="col-lg-3 col-xs-3">
                        <a href="{{url('users')}}" style="color:black">
                            <div class="info-box">
                                <span class="info-box-icon bg-info green"><i class="fa fa-bold"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">@lang('dashboard.delivery_pending_confirm')</span>
                                    <span class="info-box-number">{{$users}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>