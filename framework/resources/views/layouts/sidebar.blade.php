<aside class="main-sidebar sidebar-dark-success elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('/')}}" class="brand-link">
        <img src="{{ asset(getSettingName('logo') ?? 'assets/images/logo/logo.png') }}" alt="Fleet Logo" class="brand-image"
             style="opacity: .8">
        <span class="brand-text font-weight-light"><b>{{ getSettingName('company_name') ?? 'bvmpetroleum' }}</b></span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                @if(Auth::user()->user_type == 'D' && Auth::user()->getMeta('driver_image') != null)
                    @if(starts_with(Auth::user()->getMeta('driver_image'),'http'))
                        @php($src = Auth::user()->getMeta('driver_image'))
                    @else
                        @php($src=url('uploads/'.Auth::user()->getMeta('driver_image')))
                    @endif
                    <img src="{{$src}}" class="img-circle elevation-2" alt="User Image">
                @elseif(Auth::user()->user_type == 'S' || Auth::user()->user_type == 'O')
                    @if(Auth::user()->getMeta('profile_image') == null)
                        <img src="{{ asset("img/no-user.jpg")}}" class="img-circle elevation-2" alt="User Image">
                    @else
                        <img src="{{url('uploads/'.Auth::user()->getMeta('profile_image'))}}"
                             class="img-circle elevation-2" alt="User Image">
                    @endif
                @elseif(Auth::user()->user_type == 'C' && Auth::user()->getMeta('profile_pic') != null)
                    @if(starts_with(Auth::user()->getMeta('profile_pic'),'http'))
                        @php($src = Auth::user()->getMeta('profile_pic'))
                    @else
                        @php($src=url('uploads/'.Auth::user()->getMeta('profile_pic')))
                    @endif
                    <img src="{{$src}}" class="img-circle elevation-2" alt="User Image">
                @else
                    <img src="{{ asset("img/no-user.jpg")}}" class="img-circle elevation-2" alt="User Image">
                @endif

            </div>
            <div class="info">
                <a href="{{ url('change-details/'.Auth::user()->id)}}" class="d-block">{{Auth::user()->name}}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <!-- Dashboard -->
                @if(checkUserPermission($user_per, 'dashboard-read'))
                    <li class="nav-item">
                        <a href="{{ url('/')}}" class="nav-link @if(Request::is('/')) active @endif">
                            <i class="nav-icon fa fa-dashboard"></i>
                            <p>
                                @lang('menu.Dashboard')
                                <span class="right badge badge-danger"></span>
                            </p>
                        </a>
                    </li>
                @endif

                @if(checkUserPermissionOr($user_per, ['ceo-dashboard-read', 'operation-dashboard-read']))
                    @if(Request::is('/', 'operation_dashboard'))
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif
                    <li class="nav-item has-treeview {{$class}}">
                        <a href="#" class="nav-link {{$active}}">
                            <i class="nav-icon fa fa-dashboard"></i>
                            <p>
                                @lang('menu.dashboard')
                                <i class="right fa fa-angle-left mt-2"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if(checkUserPermission($user_per, 'ceo-dashboard-read'))
                                <li class="nav-item" style="padding-left: 10px;">
                                    <a href="{{url('/')}}"
                                       class="nav-link @if(Request::is('/')) active @endif">
                                        <i class="fa fa-dashboard nav-icon"></i>
                                        <p>@lang('menu.ceo')</p>
                                    </a>
                                </li>
                            @endif
                            @if(checkUserPermission($user_per, 'operation-dashboard-read'))
                                <li class="nav-item" style="padding-left: 10px;">
                                    <a href="{{ url('operation_dashboard') }}"
                                       class="nav-link @if(request()->is('operation_dashboard')) active @endif">
                                        <i class="fa fa-dashboard nav-icon"></i>
                                        <p>@lang('menu.operation')</p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(Hyvikk::api('api_key') != null)
                    <li class="nav-item">
                        <a href="{{ url('/driver-maps')}}"
                           class="nav-link @if(Request::is('driver-maps') || Request::is('track-driver*')) active @endif">
                            <i class="nav-icon fa fa-map"></i>
                            <p>
                                @lang('fleet.maps')
                                <span class="right badge badge-danger"></span>
                            </p>
                        </a>
                    </li>
                @endif

                <!-- sidebar menus for office-admin and super-admin -->
                @if(checkUserPermissionOr($user_per, ['user-read', 'role-read']))
                    @if(Request::is('users*', 'roles*'))
                        {{--                        ||(Request::is('customers*'))--}}
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif
                    <li class="nav-item has-treeview {{$class}}">
                        <a href="#" class="nav-link {{$active}}">
                            <i class="nav-icon fa fa-users"></i>
                            <p>
                                @lang('menu.users')
                                <i class="right fa fa-angle-left mt-2"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if(checkUserPermission($user_per, 'user-read'))
                                <li class="nav-item" style="padding-left: 10px;">
                                    <a href="{{ route('users.index')}}"
                                       class="nav-link @if(Request::is('users*')) active @endif">
                                        <i class="fa fa-user nav-icon"></i>
                                        <p>@lang('fleet.users')</p>
                                    </a>
                                </li>
                            @endif
                            @if(checkUserPermission($user_per, 'role-read'))
                                <li class="nav-item" style="padding-left: 10px;">
                                    <a href="{{ url('roles') }}"
                                       class="nav-link @if(request()->is('roles*')) active @endif">
                                        <i class="fa fa-key nav-icon"></i>
                                        <p>Roles</p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if(checkUserPermission($user_per, 'customer-read'))
                    <li class="nav-item has-treeview @if(request()->is('customers*')) menu-open @endif">
                        <a href="{{ route('customers.index') }}"
                           class="nav-link @if(request()->is('customers*')) active @endif">
                            <i class="nav-icon fa fa-address-card"></i>
                            <p>
                                Customers
                            </p>
                        </a>
                    </li>
                @endif

                @if(checkUserPermission($user_per, 'driver-read'))
                    <li class="nav-item has-treeview @if(request()->is('drivers*')) menu-open @endif">
                        <a href="{{ route('drivers.index') }}"
                           class="nav-link @if(request()->is('drivers*')) active @endif">
                            <i class="nav-icon fas fa-people-carry"></i>
                            <p>
                                Drivers
                            </p>
                        </a>
                    </li>
                @endif
                
                @if((Request::is('driver-logs')) || (Request::is('vehicle-types*')) || (Request::is('vehicles*')) || (Request::is('vehicle_group*')) || (Request::is('vehicle-compartment*')))
                    @php($class="menu-open")
                    @php($active="active")

                @else
                    @php($class="")
                    @php($active="")
                @endif
                @if(checkUserPermissionOr($user_per, ['vehicle-read','driver-log-read','vehicle-type-read','vehicle-group-read']))
                    <li class="nav-item has-treeview {{$class}}">
                        <a href="#" class="nav-link {{$active}}">
                            <i class="nav-icon fa fa-taxi"></i>
                            <p>
                                @lang('menu.vehicles_management')
                                <i class="right fa fa-angle-left mt-2"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview" style="padding-left: 10px;">
                            @if(checkUserPermission($user_per,'vehicle-read'))
                                <li class="nav-item">
                                    <a href="{{ route('vehicles.index')}}"
                                        class="nav-link @if(Request::is('vehicles*')) active @endif">
                                        <i class="fa fa-truck nav-icon"></i>
                                        <p>@lang('menu.vehicles')</p>
                                    </a>
                                </li>
                            @endif
                            <!-- @if(checkUserPermission($user_per,'vehicle-type-read'))
                                <li class="nav-item">
                                    <a href="{{ route('vehicle-types.index')}}"
                                        class="nav-link @if(Request::is('vehicle-types*')) active @endif">
                                        <i class="fa fa-th-list nav-icon"></i>
                                        <p>@lang('fleet.manage_vehicle_types')</p>
                                    </a>
                                </li>
                            @endif -->
                            @if(checkUserPermission($user_per,'driver-log-read'))
                                <li class="nav-item">
                                    <a href="{{ url('driver-logs')}}"
                                        class="nav-link @if(Request::is('driver-logs*')) active @endif">
                                        <i class="fa fa-history nav-icon"></i>
                                        <p>@lang('fleet.driver_logs')</p>
                                    </a>
                                </li>
                            @endif
                            <!-- @if(checkUserPermission($user_per,'vehicle-group-read'))
                                <li class="nav-item">
                                    <a href="{{ route('vehicle_group.index')}}"
                                        class="nav-link @if(Request::is('vehicle_group*')) active @endif">
                                        <i class="fa fa-inbox nav-icon"></i>
                                        <p>@lang('fleet.manageGroup')</p>
                                    </a>
                                </li>
                            @endif -->
                            
                        </ul>
                    </li>
                @endif

                @if(checkUserPermissionOr($user_per, ['booking-read','product-read']))
                    @if((Request::is('booking*', 'product*'))  || (Request::is('bookings_calendar')))
                        @php($class="menu-open")
                        @php($active="active")
                    @else
                        @php($class="")
                        @php($active="")
                    @endif

                    @if(checkUserPermission($user_per, 'product-read'))
                    <li class="nav-item has-treeview @if(request()->is('product*')) menu-open @endif">
                        <a href="{{url('product')}}"
                            class="nav-link @if(request()->is('product*')) active @endif">
                            <i class="nav-icon fa fa-cubes"></i>
                            <p>
                                @lang('menu.products')
                            </p>
                        </a>
                    </li>
                    @endif

                    @if(checkUserPermission($user_per,'booking-read'))
                        <li class="nav-item has-treeview @if(request()->is('booking*')) menu-open @endif">
                            <a href="{{ url('booking')}}"
                                class="nav-link @if(Request::is('booking') || Request::is('booking/*')) active @endif">
                                <i class="fa fa-address-book nav-icon "></i>
                                <p>
                                    @lang('menu.bookings')</p>
                            </a>
                        </li>
                    @endif
                @endif
                @if(checkUserPermissionOr($user_per,['delivery-read','trip-issue-read']))
                    @if(Request::is('delivery*') || Request::is('trip_issue*'))
                        @php($class="menu-open")
                        @php($active="active")
                    @else
                        @php($class="")
                        @php($active="")
                    @endif

                    <li class="nav-item has-treeview {{$class}}">
                        <a href="#" class="nav-link {{$active}}">
                            <i class="nav-icon fas fa-truck"></i>
                            <p>
                                @lang('menu.deliveries')
                                <i class="right fa fa-angle-left mt-2"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview" style="padding-left: 10px;">
                            @if(checkUserPermission($user_per,'delivery-read'))
                                <li class="nav-item">
                                    <a href="{{ url('delivery')}}"
                                        class="nav-link @if(Request::is('delivery*')) active @endif">
                                        <i class="fas fa-truck nav-icon"></i>
                                        <p>
                                            @lang('menu.deliveries')
                                        </p>
                                    </a>
                                </li>
                            @endif
                            @if(checkUserPermission($user_per,'trip-issue-read'))
                                <li class="nav-item has-treeview {{$class}}">
                                    <a href="{{url('trip_issue')}}"
                                        class="nav-link @if(Request::is('trip_issue*')) active @endif">
                                        <i class="nav-icon fa fa-wrench" aria-hidden="true"></i>
                                        <p>
                                            @lang('menu.trip_issues')
                                        </p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(checkUserPermissionOr($user_per,['province-read','station-read','direction-read']))
                    @if(Request::is('location*') || Request::is('station*') || Request::is('direction*'))
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif
                    <li class="nav-item has-treeview {{$class}}">
                        <a href="#" class="nav-link {{$active}}">
                            <i class="nav-icon fas fa-map-marker-alt" style='font-size:24px'></i>
                            <p>
                                @lang('menu.locations')
                                <i class="right fa fa-angle-left mt-3"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview" style="padding-left: 10px;">
                            @if(checkUserPermission($user_per,'station-read'))
                                <li class="nav-item has-treeview">
                                    <a href="{{url('station')}}"
                                       class="nav-link @if(Request::is('station*') && !(Request::is('station_type*'))) active @endif">
                                        <i class="nav-icon fa fa-fire" aria-hidden="true"></i>
                                        <p>
                                            @lang('menu.stations')
                                        </p>
                                    </a>
                                </li>
                            @endif
                            @if(checkUserPermission($user_per,'direction-read'))
                                <li class="nav-item has-treeview">
                                    <a href="{{url('station_type')}}"
                                       class="nav-link @if(Request::is('station_type*')) active @endif">
                                        <i class="nav-icon fa fa-fire" aria-hidden="true"></i>
                                        <p>
                                            @lang('menu.station_type')
                                        </p>
                                    </a>
                                </li>
                            @endif
                            @if(checkUserPermission($user_per,'direction-read'))
                                <li class="nav-item has-treeview">
                                    <a href="{{url('direction')}}"
                                       class="nav-link @if(Request::is('direction*')) active @endif">
                                        <i class="nav-icon fa fa-road"></i>
                                        <p>
                                            @lang('menu.route')
                                        </p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(checkUserPermissionOr($user_per, ['maintenance-read','repair-issue-read']))
                    @if(Request::is('maintenance*') || Request::is('repair_issue*') )
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif

                    <li class="nav-item has-treeview {{$class}}">
                        <a href="#" class="nav-link {{$active}}">
                            <i class="nav-icon fa fa-cogs" style='font-size:24px'></i>
                            <p>
                                @lang('menu.maintenances')
                                <i class="right fa fa-angle-left mt-3"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview" style="padding-left: 10px;">
                            @if(checkUserPermission($user_per, 'maintenance-read'))
                                <li class="nav-item">
                                    <a href="{{ url('maintenance') }}"
                                       class="nav-link @if((Request::is('maintenance*')) && !(Request::is('maintenance_type*'))) active @endif">
                                        <i class="fa fa-cogs nav-icon"></i>
                                        <p>@lang('menu.maintenances')</p>
                                    </a>
                                </li>
                            @endif
                            @if(checkUserPermission($user_per, 'repair-issue-read'))
                                <li class="nav-item has-treeview">
                                    <a href="{{url('repair_issue')}}"
                                       class="nav-link  @if(Request::is('repair_issue*')) active @endif">
                                        <i class="nav-icon fa fa-cubes"></i>
                                        <p>
                                            @lang('menu.repair_issues')
                                        </p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

            @if(checkUserPermissionOr($user_per, ['inspection-question-read', 'inspection-question-group-read', 'vehicle-inspection-read', 'daily-inspection-read', 'daily-inspection-question-read']))
                <li class="nav-item has-treeview @if(request()->is('inspection-question*', 'vehicle-inspection*', 'daily-inspection*')) menu-open @endif">
                    <a href="#" class="nav-link @if(request()->is('inspection-question*', 'vehicle-inspection*', 'daily-inspection*')) active @endif">
                        <i class="nav-icon fa fa-briefcase" style='font-size:24px'></i>
                        <p>
                            @lang('menu.inspection')
                            <i class="right fa fa-angle-left mt-3"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview" style="padding-left: 10px;">
                        @if(checkUserPermission($user_per, 'vehicle-inspection-read'))
                            <li class="nav-item">
                                <a href="{{ url('vehicle-inspection')}}"
                                   class="nav-link @if(Request::is('vehicle-inspection*')) active @endif">
                                    <i class="fa fa-briefcase nav-icon"></i>
                                    <p>@lang('menu.vehicle_inspections')</p>
                                </a>
                            </li>
                        @endif
                        @if(checkUserPermission($user_per, 'inspection-question-read'))
                            <li class="nav-item">
                                <a href="{{ url('inspection-question')}}"
                                   class="nav-link @if(request()->is('inspection-question*') && !request()->is('inspection-question-group*')) active @endif">
                                    <i class="fa fa-briefcase nav-icon"></i>
                                    @lang('menu.inspection_question')
                                </a>
                            </li>
                        @endif
                        @if(checkUserPermission($user_per, 'inspection-question-group-read'))
                            <li class="nav-item">
                                <a href="{{ url('inspection-question-group')}}"
                                   class="nav-link @if(request()->is('inspection-question-group*')) active @endif">
                                    <i class="fa fa-briefcase nav-icon"></i>
                                    @lang('menu.inspection_question_group')
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            

                @if(checkUserPermissionOr($user_per, ['vendor-read','vendor-create']))
                    @if(Request::is('vendors*'))
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif

                    @if(checkUserPermission($user_per, 'vendor-read'))
                        <li class="nav-item">
                            <a href="{{ route('vendors.index') }}"
                                class="nav-link @if((Request::is('vendors*'))) active @endif">
                                <i class="fa fa-cube nav-icon"></i>
                                <p>@lang('menu.vendors')</p>
                            </a>
                        </li>
                    @endif
                @endif

                @if(checkUserPermissionOr($user_per, ['service-read','service-create','service-item-read']))
                    @if((Request::is('service-reminder*')) || (Request::is('service-item*')))
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif
                    <li class="nav-item has-treeview {{$class}}">
                        <a href="#" class="nav-link {{$active}}">
                            <i class="nav-icon fa fa-clock-o"></i>
                            <p>
                                @lang('fleet.serviceReminders')
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview" style="padding-left: 10px;">
                            @if(checkUserPermission($user_per, 'service-read'))
                                <li class="nav-item">
                                    <a href="{{ route('service-reminder.index') }}"
                                        class="nav-link @if(Request::is('service-reminder')) active @endif">
                                        <i class="fa fa-arrows-alt nav-icon"></i>
                                        <p>@lang('fleet.manage_reminder')</p>
                                    </a>
                                </li>
                            @endif
                            @if(checkUserPermission($user_per,'service-item-read'))
                                <li class="nav-item">
                                    <a href="{{ route('service-item.index') }}"
                                        class="nav-link @if(Request::is('service-item*')) active @endif">
                                        <i class="fa fa-warning nav-icon"></i>
                                        <p>@lang('fleet.service_item')</p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(checkUserPermission($user_per,'report-view'))
                    @if(Request::is('report*'))
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif

                    <li class="nav-item has-treeview {{$class}}">
                        <a href="#" class="nav-link {{$active}}">
                            <i class="nav-icon fa fa-book"></i>
                            <p>
                                @lang('menu.reports')
                                <i class="right fa fa-angle-left mt-2"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview" style="padding-left: 10px;">
                            <li class="nav-item">
                                <a href="{{ url('report/delivery') }}"
                                    class="nav-link @if(Request::is('report/delivery')) active @endif">
                                    <i class="fa fa-truck nav-icon"></i>
                                    <p>@lang('menu.deliveries')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('report/contract') }}"
                                    class="nav-link @if(Request::is('report/contract')) active @endif">
                                    <i class="fa fa-file-o nav-icon"></i>
                                    <p>@lang('menu.customer_contracts')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('report/customer') }}"
                                    class="nav-link @if(Request::is('report/customer')) active @endif">
                                    <i class="fa fa-address-card nav-icon"></i>
                                    <p>@lang('menu.customers')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('report/driver') }}"
                                    class="nav-link @if(Request::is('report/driver')) active @endif">
                                    <i class="fas fa-people-carry nav-icon"></i>
                                    <p>@lang('menu.drivers')</p>
                                </a>
                            </li>
                            <!-- <li class="nav-item">
                                <a href="{{ route('reports.booking') }}"
                                    class="nav-link @if(Request::is('reports/booking')) active @endif">
                                    <i class="fa fa-book nav-icon"></i>
                                    <p>@lang('menu.bookingReport')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reports.users') }}"
                                    class="nav-link @if(Request::is('reports/users')) active @endif">
                                    <i class="fa fa-address-book nav-icon"></i>
                                    <p>@lang('fleet.user_report')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reports.fuel') }}"
                                    class="nav-link @if(Request::is('reports/fuel')) active @endif">
                                    <i class="fa fa-truck nav-icon"></i>
                                    <p>@lang('fleet.fuelReport')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reports.drivers') }}"
                                    class="nav-link @if(Request::is('reports/drivers')) active @endif">
                                    <i class="fa fa-id-card nav-icon"></i>
                                    <p>@lang('fleet.driverReport')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reports.customers') }}"
                                    class="nav-link @if(Request::is('reports/customers')) active @endif">
                                    <i class="fa fa-users nav-icon"></i>
                                    <p>@lang('fleet.customerReport')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reports.vendors') }}"
                                    class="nav-link @if(Request::is('reports/vendors')) active @endif">
                                    <i class="fa fa-cubes nav-icon"></i>
                                    <p>@lang('fleet.vendorReport')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reports.yearly') }}"
                                    class="nav-link @if(Request::is('reports/yearly')) active @endif">
                                    <i class="fa fa-calendar nav-icon"></i>
                                    <p>@lang('fleet.yearlyReport')</p>
                                </a>
                            </li> -->
                        </ul>
                    </li>
                @endif

                @if((Request::is('bookings*'))  )
                    @php($class="menu-open")
                    @php($active="active")
                @else
                    @php($class="")
                    @php($active="")
                @endif

                @if(checkUserPermission($user_per,'setting-update'))
                    @if(Request::is('settings*'))
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif

                    <li class="nav-item has-treeview @if(request()->is('settings*')) menu-open @endif">
                        <a href="{{ url('settings')}}"
                            class="nav-link @if(Request::is('settings') || Request::is('settings/*')) active @endif">
                            <i class="fa fa-gear nav-icon "></i>
                            <p>
                                @lang('menu.settings')</p>
                        </a>
                    </li>
                @endif
            </ul>
            <!-- sidebar menus for office-admin and super-admin -->
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
