<aside class="main-sidebar sidebar-dark-warning elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('/')}}" class="brand-link">
        <img src="{{ url('files/'. Hyvikk::get('icon_img') ) }}" alt="Fleet Logo" class="brand-image"
             style="opacity: .8">
        <span class="brand-text font-weight-light"><b>bvmpetroleum</b></span>{{--   {{  Hyvikk::get('app_name')  }}--}}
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
                <!-- Add icons to the links using the .nav-icon class
                     with font-awesome or any other icon font library -->

                <!-- customer -->
            {{--                    @if(Auth::user()->user_type=="C")--}}
            {{--                        @if(Request::is('bookings*'))--}}
            {{--                            @php($class="menu-open")--}}
            {{--                            @php($active="active")--}}
            {{--                        @else--}}
            {{--                            @php($class="")--}}
            {{--                            @php($active="")--}}
            {{--                        @endif--}}

            {{--                        <li class="nav-item has-treeview {{$class}}">--}}
            {{--                            <a href="#" class="nav-link {{$active}}">--}}
            {{--                                <i class="nav-icon fa fa-address-card"></i>--}}
            {{--                                <p>--}}
            {{--                                    @lang('menu.bookings')--}}
            {{--                                    <i class="right fa fa-angle-left"></i>--}}
            {{--                                </p>--}}
            {{--                            </a>--}}
            {{--                            <ul class="nav nav-treeview">--}}
            {{--                                <li class="nav-item">--}}
            {{--                                    <a href="{{ route('bookings.create')}}"--}}
            {{--                                       class="nav-link @if(Request::is('bookings/create')) active @endif">--}}
            {{--                                        <i class="fa fa-address-book nav-icon "></i>--}}
            {{--                                        <p>--}}
            {{--                                            @lang('menu.newbooking')</p>--}}
            {{--                                    </a>--}}
            {{--                                </li>--}}
            {{--                                <li class="nav-item">--}}
            {{--                                    <a href="{{ route('bookings.index')}}"--}}
            {{--                                       class="nav-link @if((Request::is('bookings*')) && !(Request::is('bookings/create')) && !(Request::is('bookings_calendar'))) active @endif">--}}
            {{--                                        <i class="fa fa-tasks nav-icon"></i>--}}
            {{--                                        <p>--}}
            {{--                                            @lang('menu.manage_bookings')</p>--}}
            {{--                                    </a>--}}
            {{--                                </li>--}}
            {{--                            </ul>--}}
            {{--                        </li>--}}
            {{--                        <li class="nav-item">--}}
            {{--                            <a href="{{ url('change-details/'.Auth::user()->id)}}"--}}
            {{--                               class="nav-link @if(Request::is('change-details*')) active @endif">--}}
            {{--                                <i class="nav-icon fa fa-edit"></i>--}}
            {{--                                <p>--}}
            {{--                                    @lang('fleet.editProfile')--}}
            {{--                                    <span class="right badge badge-danger"></span>--}}
            {{--                                </p>--}}
            {{--                            </a>--}}
            {{--                        </li>--}}
            {{--                        <li class="nav-item">--}}
            {{--                            <a href="{{url('addresses') }}"--}}
            {{--                               class="nav-link @if(Request::is('addresses*')) active @endif">--}}
            {{--                                <i class="nav-icon fa fa-map-marker"></i>--}}
            {{--                                <p>--}}
            {{--                                    @lang('fleet.addresses')--}}
            {{--                                    <span class="right badge badge-danger"></span>--}}
            {{--                                </p>--}}
            {{--                            </a>--}}
            {{--                        </li>--}}
            {{--                        <li class="nav-item">--}}
            {{--                            <a href="{{url('/') }}" class="nav-link @if(Request::is('/')) active @endif">--}}
            {{--                                <i class="nav-icon fa fa-money"></i>--}}
            {{--                                <p>--}}
            {{--                                    @lang('fleet.expenses')--}}
            {{--                                    <span class="right badge badge-danger"></span>--}}
            {{--                                </p>--}}
            {{--                            </a>--}}
            {{--                        </li>--}}
            {{--                    @endif--}}
            <!-- customer -->

            @if(Auth::user()->user_type=="S" || Auth::user()->user_type=="O")
                <!-- Dashboard -->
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

            <!-- driver -->
            {{--                    @if(Auth::user()->user_type=="D")--}}
            {{--                        <li class="nav-item">--}}
            {{--                            <a href="{{url('/')}}" class="nav-link @if(Request::is('/')) active @endif">--}}
            {{--                                <i class="nav-icon fa fa-user"></i>--}}
            {{--                                <p>--}}
            {{--                                    @lang('fleet.myProfile')--}}
            {{--                                    <span class="right badge badge-danger"></span>--}}
            {{--                                </p>--}}
            {{--                            </a>--}}
            {{--                        </li>--}}
            {{--                        <li class="nav-item">--}}
            {{--                            <a href="{{ route('my_bookings')}}"--}}
            {{--                               class="nav-link @if(Request::is('my_bookings')) active @endif">--}}
            {{--                                <i class="nav-icon fa fa-book"></i>--}}
            {{--                                <p>--}}
            {{--                                    @lang('menu.my_bookings')--}}
            {{--                                    <span class="right badge badge-danger"></span>--}}
            {{--                                </p>--}}
            {{--                            </a>--}}
            {{--                        </li>--}}
            {{--                        <li class="nav-item">--}}
            {{--                            <a href="{{ url('change-details/'.Auth::user()->id)}}"--}}
            {{--                               class="nav-link @if(Request::is('change-details*')) active @endif">--}}
            {{--                                <i class="nav-icon fa fa-edit"></i>--}}
            {{--                                <p>--}}
            {{--                                    @lang('fleet.editProfile')--}}
            {{--                                    <span class="right badge badge-danger"></span>--}}
            {{--                                </p>--}}
            {{--                            </a>--}}
            {{--                        </li>--}}
            {{--                        @if(Request::is('notes*'))--}}
            {{--                            @php($class="menu-open")--}}
            {{--                            @php($active="active")--}}

            {{--                        @else--}}
            {{--                            @php($class="")--}}
            {{--                            @php($active="")--}}
            {{--                        @endif--}}
            {{--                        <li class="nav-item has-treeview {{$class}}">--}}
            {{--                            <a href="#" class="nav-link {{$active}}">--}}
            {{--                                <i class="nav-icon fa fa-sticky-note"></i>--}}
            {{--                                <p>--}}
            {{--                                    @lang('fleet.notes')--}}
            {{--                                    <i class="right fa fa-angle-left"></i>--}}
            {{--                                </p>--}}
            {{--                            </a>--}}
            {{--                            <ul class="nav nav-treeview">--}}
            {{--                                <li class="nav-item">--}}
            {{--                                    <a href="{{ route('notes.index') }}"--}}
            {{--                                       class="nav-link @if((Request::is('notes*') && !(Request::is('notes/create')))) active @endif">--}}
            {{--                                        <i class="fa fa-flag nav-icon"></i>--}}
            {{--                                        <p> @lang('fleet.manage_note')</p>--}}
            {{--                                    </a>--}}
            {{--                                </li>--}}
            {{--                                <li class="nav-item">--}}
            {{--                                    <a href="{{ route("notes.create") }}"--}}
            {{--                                       class="nav-link @if(Request::is('notes/create')) active @endif">--}}
            {{--                                        <i class="fa fa-plus-square nav-icon"></i>--}}
            {{--                                        <p>@lang('fleet.create_note')</p>--}}
            {{--                                    </a>--}}
            {{--                                </li>--}}
            {{--                            </ul>--}}
            {{--                        </li>--}}
            {{--                        @if(Request::is('driver-reports*'))--}}
            {{--                            @php($class="menu-open")--}}
            {{--                            @php($active="active")--}}

            {{--                        @else--}}
            {{--                            @php($class="")--}}
            {{--                            @php($active="")--}}
            {{--                        @endif--}}
            {{--                        <li class="nav-item has-treeview {{$class}}">--}}
            {{--                            <a href="#" class="nav-link {{$active}}">--}}
            {{--                                <i class="nav-icon fa fa-book"></i>--}}
            {{--                                <p>--}}
            {{--                                    @lang('menu.reports')--}}
            {{--                                    <i class="right fa fa-angle-left"></i>--}}
            {{--                                </p>--}}
            {{--                            </a>--}}
            {{--                            <ul class="nav nav-treeview">--}}
            {{--                                <li class="nav-item">--}}
            {{--                                    <a href="{{ route("dreports.monthly")}}"--}}
            {{--                                       class="nav-link @if(Request::is('driver-reports/monthly')) active @endif">--}}
            {{--                                        <i class="fa fa-calendar nav-icon"></i>--}}
            {{--                                        <p>@lang('menu.monthlyReport')</p>--}}
            {{--                                    </a>--}}
            {{--                                </li>--}}
            {{--                                <li class="nav-item">--}}
            {{--                                    <a href="{{ route("dreports.yearly")}}"--}}
            {{--                                       class="nav-link @if(Request::is('driver-reports/yearly')) active @endif">--}}
            {{--                                        <i class="fa fa-calendar nav-icon"></i>--}}
            {{--                                        <p>@lang('fleet.yearlyReport')</p>--}}
            {{--                                    </a>--}}
            {{--                                </li>--}}
            {{--                            </ul>--}}
            {{--                        </li>--}}
            {{--                    @endif--}}
            <!-- driver -->

                <!-- sidebar menus for office-admin and super-admin -->
            @if(Auth::user()->user_type == "S" || Auth::user()->user_type == "O")
                @php($modules=unserialize(Auth::user()->getMeta('module'))) <!--array of selected modules of logged in user-->
                @else
                    @php($modules=array())
                @endif

                @if (!Auth::guest() &&  Auth::user()->user_type!="D" && Auth::user()->user_type != "C" )
                    @if((Request::is('drivers*')) || (Request::is('users*')) || Request::is('customers*'))
                        {{--                        ||(Request::is('customers*'))--}}
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif

                    @if(true || in_array(0,$modules))
                        <li class="nav-item has-treeview {{$class}}">
                            <a href="#" class="nav-link {{$active}}">
                                <i class="nav-icon fa fa-users"></i>
                                <p>
                                    @lang('menu.users')
                                    <i class="right fa fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('drivers.index')}}"
                                       class="nav-link @if(Request::is('drivers*')) active @endif">
                                        <i class="fa fa-id-card nav-icon"></i>
                                        <p>@lang('menu.drivers')</p>
                                    </a>
                                </li>
                                @if(Auth::user()->user_type=="S")
                                    <li class="nav-item">
                                        <a href="{{ route('users.index')}}"
                                           class="nav-link @if(Request::is('users*')) active @endif">
                                            <i class="fa fa-user nav-icon"></i>
                                            <p>@lang('fleet.users')</p>
                                        </a>
                                    </li>
                                    {{--                                    <li class="nav-item">--}}
                                    {{--                                        <a href="{{ route('customers.index')}}"--}}
                                    {{--                                           class="nav-link @if(Request::is('customers*')) active @endif">--}}
                                    {{--                                            <i class="fa fa-address-card nav-icon"></i>--}}
                                    {{--                                            <p>@lang('fleet.customers')</p>--}}
                                    {{--                                        </a>--}}
                                    {{--                                    </li>--}}
                                @endif
                                <li class="nav-item">
                                    <a href="{{ route('customers.index')}}"
                                       class="nav-link @if(Request::is('customers*')) active @endif">
                                        <i class="fa fa-address-card nav-icon"></i>
                                        <p>@lang('fleet.customers')</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                    {{--customer management--}}
                    {{--                        @if((Request::is('customers'))|| (Request::is('customers/location*')))--}}
                    {{--                            @php($class="menu-open")--}}
                    {{--                            @php($active="active")--}}
                    {{--                        @else--}}
                    {{--                            @php($class="")--}}
                    {{--                            @php($active="")--}}
                    {{--                        @endif--}}
                    {{--                        <li class="nav-item has-treeview {{$class}}">--}}
                    {{--                            <a href="#" class="nav-link {{$active}}">--}}
                    {{--                                <i class="nav-icon fa fa-taxi"></i>--}}
                    {{--                                <p>--}}
                    {{--                                    @lang('fleet.customer_management')--}}
                    {{--                                    <i class="right fa fa-angle-left"></i>--}}
                    {{--                                </p>--}}
                    {{--                            </a>--}}
                    {{--                            <ul class="nav nav-treeview">--}}
                    {{--                                <li class="nav-item">--}}
                    {{--                                    <a href="{{ route('customers.index')}}"--}}
                    {{--                                       class="nav-link @if((Request::is('customers'))||(Request::is('customers/create'))) active @endif">--}}
                    {{--                                        <i class="fa fa-address-card nav-icon"></i>--}}
                    {{--                                        <p>@lang('fleet.customers')</p>--}}
                    {{--                                    </a>--}}
                    {{--                                </li>--}}
                    {{--                            --}}
                    {{--                                <li class="nav-item">--}}
                    {{--                                    <a href="{{ url('customers/location')}}"--}}
                    {{--                                       class="nav-link @if(Request::is('customers/location*')) active @endif">--}}
                    {{--                                        <i class="fa fa-truck nav-icon"></i>--}}
                    {{--                                        <p>@lang('fleet.customer_location')</p>--}}
                    {{--                                    </a>--}}
                    {{--                                </li>--}}
                    {{--                            </ul>--}}
                    {{--                        </li>--}}
                    {{--vehicles--}}
                    @if((Request::is('driver-logs')) || (Request::is('vehicle-types*')) || (Request::is('vehicles*')) || (Request::is('vehicle_group*')) || (Request::is('vehicle-reviews'))||(Request::is('vehicle-compartment*')) || (Request::is('view-vehicle-review*')) || (Request::is('vehicle-review*')))
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif
                    @if(true || in_array(1,$modules))
                        <li class="nav-item has-treeview {{$class}}">
                            <a href="#" class="nav-link {{$active}}">
                                <i class="nav-icon fa fa-taxi"></i>
                                <p>
                                    @lang('menu.vehicles')
                                    <i class="right fa fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('vehicles.index')}}"
                                       class="nav-link @if(Request::is('vehicles*')) active @endif">
                                        <i class="fa fa-truck nav-icon"></i>
                                        <p>@lang('menu.manageVehicles')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('vehicle-types.index')}}"
                                       class="nav-link @if(Request::is('vehicle-types*')) active @endif">
                                        <i class="fa fa-th-list nav-icon"></i>
                                        <p>@lang('fleet.manage_vehicle_types')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('driver-logs')}}"
                                       class="nav-link @if(Request::is('driver-logs*')) active @endif">
                                        <i class="fa fa-history nav-icon"></i>
                                        <p>@lang('fleet.driver_logs')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('vehicle_group.index')}}"
                                       class="nav-link @if(Request::is('vehicle_group*')) active @endif">
                                        <i class="fa fa-inbox nav-icon"></i>
                                        <p>@lang('fleet.manageGroup')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('vehicle-reviews')}}"
                                       class="nav-link @if((Request::is('vehicle-reviews*')) || (Request::is('view-vehicle-review*')) || (Request::is('vehicle-review*'))) active @endif">
                                        <i class="fa fa-briefcase nav-icon"></i>
                                        <p>@lang('fleet.vehicle_inspection')</p>
                                    </a>
                                </li>
                                {{--                                                        <li class="nav-item">--}}
                                {{--                                                            <a href="{{ url('vehicle-compartment')}}"--}}
                                {{--                                                               class="nav-link @if((Request::is('vehicle-compartment*'))) active @endif">--}}
                                {{--                                                                <i class="fa fa-briefcase nav-icon"></i>--}}
                                {{--                                                                <p>@lang('fleet.vehicle_compartment')</p>--}}
                                {{--                                                            </a>--}}
                                {{--                                                        </li>--}}
                            </ul>
                        </li>
                    @endif


                    {{--                        @if((Request::is('income')) || (Request::is('expense')) || (Request::is('transaction')) || (Request::is('income_records')) || (Request::is('expense_records')) )--}}
                    {{--                            @php($class="menu-open")--}}
                    {{--                            @php($active="active")--}}

                    {{--                        @else--}}
                    {{--                            @php($class="")--}}
                    {{--                            @php($active="")--}}
                    {{--                        @endif--}}

                    {{--                        @if(true || in_array(2,$modules))--}}
                    {{--                            <li class="nav-item has-treeview {{$class}}">--}}
                    {{--                                <a href="#" class="nav-link {{$active}}">--}}
                    {{--                                    <i class="nav-icon fa fa-money"></i>--}}
                    {{--                                    <p>--}}
                    {{--                                        @lang('menu.transactions')--}}
                    {{--                                        <i class="right fa fa-angle-left"></i>--}}
                    {{--                                    </p>--}}
                    {{--                                </a>--}}
                    {{--                                <ul class="nav nav-treeview">--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('income.index')}}"--}}
                    {{--                                           class="nav-link @if((Request::is('income'))|| (Request::is('income_records'))) active @endif">--}}
                    {{--                                            <i class="fa fa-newspaper-o nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.manage_income')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('expense.index')}}"--}}
                    {{--                                           class="nav-link @if((Request::is('expense')) || (Request::is('expense_records'))) active @endif">--}}
                    {{--                                            <i class="fa fa-newspaper-o nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.manage_expense')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                </ul>--}}
                    {{--                            </li>--}}
                    {{--                        @endif--}}
                    {{--                    Booking for addmin--}}

                    @if((Request::is('booking*'))  || (Request::is('bookings_calendar')))
                        @php($class="menu-open")
                        @php($active="active")
                    @else
                        @php($class="")
                        @php($active="")
                    @endif

                    @if(true || in_array(3,$modules))
                        <li class="nav-item has-treeview {{$class}}">
                            <a href="#" class="nav-link {{$active}}">
                                <i class="nav-icon fa fa-address-card"></i>
                                <p>
                                    @lang('menu.bookings_management')
                                    <i class="right fa fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('booking')}}"
                                       class="nav-link @if(Request::is('booking*')) active @endif">
                                        <i class="fa fa-address-book nav-icon "></i>
                                        <p>
                                            @lang('menu.bookings')</p>
                                    </a>
                                </li>
                                {{--                                                                        <li class="nav-item">--}}
                                {{--                                                                            <a href="{{ url('booking')}}"--}}
                                {{--                                                                               class="nav-link >--}}
                                {{--                                                                               @if((Request::is('booking')) && !(Request::is('bookings/create')) && !(Request::is('bookings_calendar'))) active @endif"--}}
                                {{--                                                                                <i class="fa fa-tasks nav-icon"></i>--}}
                                {{--                                                                                <p>--}}
                                {{--                                                                                    @lang('menu.manage_bookings')</p>--}}
                                {{--                                                                            </a>--}}
                                {{--                                                                        </li>--}}
                                {{--                                                                        <li class="nav-item">--}}
                                {{--                                                                            <a href="{{ route('bookings.calendar')}}"--}}
                                {{--                                                                               class="nav-link @if(Request::is('bookings_calendar')) active @endif">--}}
                                {{--                                                                                <i class="fa fa-calendar nav-icon"></i>--}}
                                {{--                                                                                <p>--}}
                                {{--                                                                                    @lang('menu.calendar')</p>--}}
                                {{--                                                                            </a>--}}
                                {{--                                                                        </li>--}}
                            </ul>
                        </li>
                    @endif

                    {{--    Daily Transaction                --}}
                                            @if(Request::is('daily_transaction*'))
                                                @php($class="menu-open")
                                                @php($active="active")
                                            @else
                                                @php($class="")
                                                @php($active="")
                                            @endif

                                            @if(true || in_array(3,$modules))
                                                <li class="nav-item has-treeview {{$class}}">
                                                    <a href="#" class="nav-link {{$active}}">
                                                        <i class="nav-icon fa fa-address-card"></i>
                                                        <p>
                                                            @lang('menu.daily_transaction')
                                                            <i class="right fa fa-angle-left"></i>
                                                        </p>
                                                    </a>
                                                    <ul class="nav nav-treeview">
                                                        <li class="nav-item">
                                                            <a href="{{ url('daily_transaction')}}"
                                                               class="nav-link @if(Request::is('daily_transaction')) active @endif">
                                                                <i class="fa fa-address-book nav-icon "></i>
                                                                <p>
                                                                    @lang('menu.daily_transaction')</p>
                                                            </a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a href="{{ url('daily_transaction/prepare_delivery')}}"
                                                               class="nav-link @if(Request::is('daily_transaction/prepare_delivery*')) active @endif">
                                                                <i class="fa fa-address-book nav-icon "></i>
                                                                <p>
                                                                    @lang('fleet.prepare_delivery')</p>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            @endif
                    {{--                        @if(Request::is('reports*'))--}}
                    {{--                            @php($class="menu-open")--}}
                    {{--                            @php($active="active")--}}

                    {{--                        @else--}}
                    {{--                            @php($class="")--}}
                    {{--                            @php($active="")--}}
                    {{--                        @endif--}}

                    {{--                        @if(true || in_array(4,$modules))--}}
                    {{--                            <li class="nav-item has-treeview {{$class}}">--}}
                    {{--                                <a href="#" class="nav-link {{$active}}">--}}
                    {{--                                    <i class="nav-icon fa fa-book"></i>--}}
                    {{--                                    <p>--}}
                    {{--                                        @lang('menu.reports')--}}
                    {{--                                        <i class="right fa fa-angle-left"></i>--}}
                    {{--                                    </p>--}}
                    {{--                                </a>--}}
                    {{--                                <ul class="nav nav-treeview">--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ url('reports/income') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/income')) active @endif">--}}
                    {{--                                            <i class="fa fa-credit-card nav-icon"></i>--}}
                    {{--                                            <p> @lang('fleet.income') @lang('fleet.report')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ url('reports/expense') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/expense')) active @endif">--}}
                    {{--                                            <i class="fa fa-money nav-icon"></i>--}}
                    {{--                                            <p> @lang('fleet.expense') @lang('fleet.report')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('reports.delinquent') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/delinquent')) active @endif">--}}
                    {{--                                            <i class="fa fa-file-text nav-icon"></i>--}}
                    {{--                                            <p> @lang('menu.deliquentReport')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('reports.monthly') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/monthly')) active @endif">--}}
                    {{--                                            <i class="fa fa-calendar nav-icon"></i>--}}
                    {{--                                            <p>@lang('menu.monthlyReport')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('reports.booking') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/booking')) active @endif">--}}
                    {{--                                            <i class="fa fa-book nav-icon"></i>--}}
                    {{--                                            <p>@lang('menu.bookingReport')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('reports.users') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/users')) active @endif">--}}
                    {{--                                            <i class="fa fa-address-book nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.user_report')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('reports.fuel') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/fuel')) active @endif">--}}
                    {{--                                            <i class="fa fa-truck nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.fuelReport')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('reports.drivers') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/drivers')) active @endif">--}}
                    {{--                                            <i class="fa fa-id-card nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.driverReport')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('reports.customers') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/customers')) active @endif">--}}
                    {{--                                            <i class="fa fa-users nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.customerReport')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('reports.vendors') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/vendors')) active @endif">--}}
                    {{--                                            <i class="fa fa-cubes nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.vendorReport')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('reports.yearly') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('reports/yearly')) active @endif">--}}
                    {{--                                            <i class="fa fa-calendar nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.yearlyReport')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                </ul>--}}
                    {{--                            </li>--}}
                    {{--                        @endif--}}

                    {{--                        @if(Request::is('fuel*'))--}}
                    {{--                            @php($class="menu-open")--}}
                    {{--                            @php($active="active")--}}

                    {{--                        @else--}}
                    {{--                            @php($class="")--}}
                    {{--                            @php($active="")--}}
                    {{--                        @endif--}}

                    {{--                        @if(true || in_array(5,$modules))--}}
                    {{--                            <li class="nav-item has-treeview {{$class}}">--}}
                    {{--                                <a href="#" class="nav-link {{$active}}">--}}
                    {{--                                    <i class="nav-icon fa fa-filter"></i>--}}
                    {{--                                    <p>--}}
                    {{--                                        @lang('fleet.fuel')--}}
                    {{--                                        <i class="right fa fa-angle-left"></i>--}}
                    {{--                                    </p>--}}
                    {{--                                </a>--}}
                    {{--                                <ul class="nav nav-treeview">--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('fuel.create') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('fuel/create')) active @endif">--}}
                    {{--                                            <i class="fa fa-plus-square nav-icon"></i>--}}
                    {{--                                            <p> @lang('fleet.add_fuel')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('fuel.index') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('fuel')) active @endif">--}}
                    {{--                                            <i class="fa fa-history nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.manage_fuel')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                </ul>--}}
                    {{--                            </li>--}}
                    {{--                        @endif--}}

                    {{--                        @if(Request::is('vendors*'))--}}
                    {{--                            @php($class="menu-open")--}}
                    {{--                            @php($active="active")--}}

                    {{--                        @else--}}
                    {{--                            @php($class="")--}}
                    {{--                            @php($active="")--}}
                    {{--                        @endif--}}

                    {{--                        @if(true || in_array(6,$modules))--}}
                    {{--                            <li class="nav-item has-treeview {{$class}}">--}}
                    {{--                                <a href="#" class="nav-link {{$active}}">--}}
                    {{--                                    <i class="nav-icon fa fa-cubes"></i>--}}
                    {{--                                    <p>--}}
                    {{--                                        @lang('fleet.vendors')--}}
                    {{--                                        <i class="right fa fa-angle-left"></i>--}}
                    {{--                                    </p>--}}
                    {{--                                </a>--}}
                    {{--                                <ul class="nav nav-treeview">--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('vendors.create') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('vendors/create')) active @endif">--}}
                    {{--                                            <i class="fa fa-plus-square nav-icon"></i>--}}
                    {{--                                            <p> @lang('fleet.add_vendor')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('vendors.index') }}"--}}
                    {{--                                           class="nav-link @if((Request::is('vendors*') && !(Request::is('vendors/create')))) active @endif">--}}
                    {{--                                            <i class="fa fa-cube nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.manage_vendor')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                </ul>--}}
                    {{--                            </li>--}}
                    {{--                        @endif--}}

                    {{--                        @if(Request::is('parts*'))--}}
                    {{--                            @php($class="menu-open")--}}
                    {{--                            @php($active="active")--}}

                    {{--                        @else--}}
                    {{--                            @php($class="")--}}
                    {{--                            @php($active="")--}}
                    {{--                        @endif--}}

                    {{--                        @if(true || in_array(14,$modules))--}}
                    {{--                            <li class="nav-item has-treeview {{$class}}">--}}
                    {{--                                <a href="#" class="nav-link {{$active}}">--}}
                    {{--                                    <i class="nav-icon fa fa-gears"></i>--}}
                    {{--                                    <p>--}}
                    {{--                                        @lang('fleet.parts')--}}
                    {{--                                        <i class="right fa fa-angle-left"></i>--}}
                    {{--                                    </p>--}}
                    {{--                                </a>--}}
                    {{--                                <ul class="nav nav-treeview">--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('parts.create') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('parts/create')) active @endif">--}}
                    {{--                                            <i class="fa fa-plus-square nav-icon"></i>--}}
                    {{--                                            <p> @lang('fleet.addParts')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('parts.index') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('parts')) active @endif">--}}
                    {{--                                            <i class="fa fa-gears nav-icon"></i>--}}
                    {{--                                            <p>@lang('menu.manageParts')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('parts-category.index') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('parts-category*')) active @endif">--}}
                    {{--                                            <i class="fa fa-list nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.partsCategory')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                </ul>--}}
                    {{--                            </li>--}}
                    {{--                        @endif--}}

                    {{--                        @if(Request::is('work_order*'))--}}
                    {{--                            @php($class="menu-open")--}}
                    {{--                            @php($active="active")--}}

                    {{--                        @else--}}
                    {{--                            @php($class="")--}}
                    {{--                            @php($active="")--}}
                    {{--                        @endif--}}

                    {{--                        @if(true || in_array(7,$modules))--}}
                    {{--                            <li class="nav-item has-treeview {{$class}}">--}}
                    {{--                                <a href="#" class="nav-link {{$active}}">--}}
                    {{--                                    <i class="nav-icon fa fa-shopping-cart"></i>--}}
                    {{--                                    <p>--}}
                    {{--                                        @lang('fleet.work_orders')--}}
                    {{--                                        <i class="right fa fa-angle-left"></i>--}}
                    {{--                                    </p>--}}
                    {{--                                </a>--}}
                    {{--                                <ul class="nav nav-treeview">--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('work_order.create') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('work_order/create')) active @endif">--}}
                    {{--                                            <i class="fa fa-plus-square nav-icon"></i>--}}
                    {{--                                            <p> @lang('fleet.add_order')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('work_order.index') }}"--}}
                    {{--                                           class="nav-link @if((Request::is('work_order*')) && !(Request::is('work_order/create')) && !(Request::is('work_order/logs'))) active @endif">--}}
                    {{--                                            <i class="fa fa-inbox nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.manage_work_order')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ url('work_order/logs') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('work_order/logs')) active @endif">--}}
                    {{--                                            <i class="fa fa-history nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.work_order_logs')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                </ul>--}}
                    {{--                            </li>--}}
                    {{--                        @endif--}}

                    {{--                        @if(Request::is('notes*'))--}}
                    {{--                            @php($class="menu-open")--}}
                    {{--                            @php($active="active")--}}

                    {{--                        @else--}}
                    {{--                            @php($class="")--}}
                    {{--                            @php($active="")--}}
                    {{--                        @endif--}}

                    {{--                        @if(true || in_array(8,$modules))--}}
                    {{--                            <li class="nav-item has-treeview {{$class}}">--}}
                    {{--                                <a href="#" class="nav-link {{$active}}">--}}
                    {{--                                    <i class="nav-icon fa fa-sticky-note"></i>--}}
                    {{--                                    <p>--}}
                    {{--                                        @lang('fleet.notes')--}}
                    {{--                                        <i class="right fa fa-angle-left"></i>--}}
                    {{--                                    </p>--}}
                    {{--                                </a>--}}
                    {{--                                <ul class="nav nav-treeview">--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('notes.index') }}"--}}
                    {{--                                           class="nav-link @if((Request::is('notes*') && !(Request::is('notes/create')))) active @endif">--}}
                    {{--                                            <i class="fa fa-flag nav-icon"></i>--}}
                    {{--                                            <p> @lang('fleet.manage_note')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route("notes.create") }}"--}}
                    {{--                                           class="nav-link @if(Request::is('notes/create')) active @endif">--}}
                    {{--                                            <i class="fa fa-plus-square nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.create_note')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                </ul>--}}
                    {{--                            </li>--}}
                    {{--                        @endif--}}

                    {{--                        @if((Request::is('service-reminder*')) || (Request::is('service-item*')))--}}
                    {{--                            @php($class="menu-open")--}}
                    {{--                            @php($active="active")--}}

                    {{--                        @else--}}
                    {{--                            @php($class="")--}}
                    {{--                            @php($active="")--}}
                    {{--                        @endif--}}
                    {{--                        @if(true || in_array(9,$modules))--}}
                    {{--                            <li class="nav-item has-treeview {{$class}}">--}}
                    {{--                                <a href="#" class="nav-link {{$active}}">--}}
                    {{--                                    <i class="nav-icon fa fa-clock-o"></i>--}}
                    {{--                                    <p>--}}
                    {{--                                        @lang('fleet.serviceReminders')--}}
                    {{--                                        <i class="right fa fa-angle-left"></i>--}}
                    {{--                                    </p>--}}
                    {{--                                </a>--}}
                    {{--                                <ul class="nav nav-treeview">--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('service-reminder.index') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('service-reminder')) active @endif">--}}
                    {{--                                            <i class="fa fa-arrows-alt nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.manage_reminder')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('service-reminder.create')}}"--}}
                    {{--                                           class="nav-link @if(Request::is('service-reminder/create')) active @endif">--}}
                    {{--                                            <i class="fa fa-check-square-o nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.add_service_reminder')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                    <li class="nav-item">--}}
                    {{--                                        <a href="{{ route('service-item.index') }}"--}}
                    {{--                                           class="nav-link @if(Request::is('service-item*')) active @endif">--}}
                    {{--                                            <i class="fa fa-warning nav-icon"></i>--}}
                    {{--                                            <p>@lang('fleet.service_item')</p>--}}
                    {{--                                        </a>--}}
                    {{--                                    </li>--}}
                    {{--                                </ul>--}}
                    {{--                            </li>--}}
                    {{--                        @endif--}}
                @endif <!-- for user-type O or S -->

                @if(Request::is('product*'))
                    @php($class="menu-open")
                    @php($active="active")

                @else
                    @php($class="")
                    @php($active="")
                @endif
                <li class="nav-item has-treeview {{$class}}">
                    <a href="{{url('product')}}" class="nav-link {{$active}}">
                        <i class="nav-icon fa fa-cubes"></i>
                        <p>
                            @lang('menu.productManagement')
                        </p>
                    </a>
                </li>

                @if((Request::is('direction*')))
                    @php($class="menu-open")
                    @php($active="active")
                @else
                    @php($class="")
                    @php($active="")
                @endif
                <li class="nav-item has-treeview {{$class}}">
                    <a href="{{url('direction')}}"
                       class="nav-link @if(Request::is('direction*')) active @endif">
                        <i class="nav-icon fa fa-road"></i>
                        <p>
                            @lang('menu.direction')
                        </p>
                    </a>
                    {{--                        <ul class="nav nav-treeview">--}}
                    {{--                            <li class="nav-item has-treeview {{$class}}">--}}
                    {{--                                <a href="{{url('customers/direction')}}"  class="nav-link @if(Request::is('customers/direction')) active @endif">--}}
                    {{--                                    <i class="nav-icon fa fa-cubes"></i>--}}
                    {{--                                    <p>--}}
                    {{--                                        @lang('menu.direction')--}}
                    {{--                                    </p>--}}
                    {{--                                </a>--}}
                    {{--                            </li>--}}
                    {{--                        </ul>--}}
                </li>

                @if(Auth::user()->user_type=="S")
                    @if(Request::is('settings*') || Request::is('fare-settings') || Request::is('api-settings') || (Request::is('expensecategories*')) || (Request::is('incomecategories*')) || (Request::is('expensecategories*')) || (Request::is('send-email')) || (Request::is('set-email')) || (Request::is('cancel-reason*')))
                        @php($class="menu-open")
                        @php($active="active")

                    @else
                        @php($class="")
                        @php($active="")
                    @endif
                    <li class="nav-item has-treeview {{$class}}">
                        <a href="#" class="nav-link {{$active}}">
                            <i class="nav-icon fa fa-gear"></i>
                            <p>
                                @lang('menu.settings')
                                <i class="right fa fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('settings.index') }}"
                                   class="nav-link @if(Request::is('settings')) active @endif">
                                    <i class="fa fa-gear nav-icon"></i>
                                    <p>@lang('menu.general_settings')</p>
                                </a>
                            </li>
                            {{--                            <li class="nav-item">--}}
                            {{--                                <a href="{{ url('api-settings')}}"--}}
                            {{--                                   class="nav-link @if(Request::is('api-settings')) active @endif">--}}
                            {{--                                    <i class="fa fa-gear nav-icon"></i>--}}
                            {{--                                    <p>@lang('menu.api_settings')</p>--}}
                            {{--                                </a>--}}
                            {{--                            </li>--}}
                            {{--                            <li class="nav-item">--}}
                            {{--                                <a href="{{ route('cancel-reason.index')}}"--}}
                            {{--                                   class="nav-link @if(Request::is('cancel-reason*')) active @endif">--}}
                            {{--                                    <i class="fa fa-ban nav-icon"></i>--}}
                            {{--                                    <p>@lang('fleet.cancellation')</p>--}}
                            {{--                                </a>--}}
                            {{--                            </li>--}}
                            {{--                            <li class="nav-item">--}}
                            {{--                                <a href="{{ url('send-email')}}"--}}
                            {{--                                   class="nav-link @if(Request::is('send-email')) active @endif">--}}
                            {{--                                    <i class="fa fa-envelope nav-icon"></i>--}}
                            {{--                                    <p>@lang('menu.email_notification')</p>--}}
                            {{--                                </a>--}}
                            {{--                            </li>--}}
                            {{--                            <li class="nav-item">--}}
                            {{--                                <a href="{{ url('set-email')}}"--}}
                            {{--                                   class="nav-link @if(Request::is('set-email')) active @endif">--}}
                            {{--                                    <i class="fa fa-envelope-open nav-icon"></i>--}}
                            {{--                                    <p>@lang('menu.email_content')</p>--}}
                            {{--                                </a>--}}
                            {{--                            </li>--}}
                            {{--                            <li class="nav-item">--}}
                            {{--                                <a href="{{ url('fare-settings')}}"--}}
                            {{--                                   class="nav-link @if(Request::is('fare-settings')) active @endif">--}}
                            {{--                                    <i class="fa fa-gear nav-icon"></i>--}}
                            {{--                                    <p>@lang('menu.fare_settings')</p>--}}
                            {{--                                </a>--}}
                            {{--                            </li>--}}
                            {{--                            <li class="nav-item">--}}
                            {{--                                <a href="{{ route('expensecategories.index') }}"--}}
                            {{--                                   class="nav-link @if(Request::is('expensecategories*')) active @endif">--}}
                            {{--                                    <i class="fa fa-tasks nav-icon"></i>--}}
                            {{--                                    <p>@lang('menu.expenseCategories')</p>--}}
                            {{--                                </a>--}}
                            {{--                            </li>--}}
                            {{--                            <li class="nav-item">--}}
                            {{--                                <a href="{{ route('incomecategories.index') }}"--}}
                            {{--                                   class="nav-link @if(Request::is('incomecategories*')) active @endif">--}}
                            {{--                                    <i class="fa fa-tasks nav-icon"></i>--}}
                            {{--                                    <p>@lang('menu.incomeCategories')</p>--}}
                            {{--                                </a>--}}
                            {{--                            </li>--}}
                        </ul>
                    </li>

                    {{--                    @if(true || in_array(12,$modules) && Hyvikk::api('api_key') != null)--}}
                    {{--                        <li class="nav-item">--}}
                    {{--                            <a href="{{ url('/driver-maps')}}"--}}
                    {{--                               class="nav-link @if(Request::is('driver-maps') || Request::is('track-driver*')) active @endif">--}}
                    {{--                                <i class="nav-icon fa fa-map"></i>--}}
                    {{--                                <p>--}}
                    {{--                                    @lang('fleet.maps')--}}
                    {{--                                    <span class="right badge badge-danger"></span>--}}
                    {{--                                </p>--}}
                    {{--                            </a>--}}
                    {{--                        </li>--}}
                    {{--                    @endif--}}
                @endif <!-- super-admin -->

                {{--                @if(Hyvikk::api('api') && Hyvikk::api('driver_review') == 1 && true || in_array(10,$modules))--}}
                {{--                    <li class="nav-item">--}}
                {{--                        <a href="{{ url('reviews')}}" class="nav-link @if(Request::is('reviews')) active @endif">--}}
                {{--                            <i class="nav-icon fa fa-star"></i>--}}
                {{--                            <p>--}}
                {{--                                @lang('fleet.reviews')--}}
                {{--                                <span class="right badge badge-danger"></span>--}}
                {{--                            </p>--}}
                {{--                        </a>--}}
                {{--                    </li>--}}
                {{--                @endif--}}

                {{--                @if(true || in_array(13,$modules))--}}
                {{--                    <li class="nav-item">--}}
                {{--                        <a href="https://goo.gl/forms/PtzIirmT3ap8m5dY2" target="_blank" class="nav-link">--}}
                {{--                            <i class="nav-icon fa fa-comment"></i>--}}
                {{--                            <p>--}}
                {{--                                @lang('fleet.helpus')--}}
                {{--                                <span class="right badge badge-danger"></span>--}}
                {{--                            </p>--}}
                {{--                        </a>--}}
                {{--                    </li>--}}
                {{--                @endif--}}

                {{--                @if((Request::is('bookings*'))  )--}}
                {{--                    @php($class="menu-open")--}}
                {{--                    @php($active="active")--}}
                {{--                @else--}}
                {{--                    @php($class="")--}}
                {{--                    @php($active="")--}}
                {{--                @endif--}}
                {{--                                                    @if(true || in_array(3,$modules))--}}
                {{--stock--}}
                {{--                <li class="nav-item has-treeview">--}}
                {{--                    <a href="#" class="nav-link">--}}
                {{--                        <i class="nav-icon fa fa-address-card"></i>--}}
                {{--                        <p>--}}
                {{--                            @lang('menu.stockTracking')--}}
                {{--                            <i class="right fa fa-angle-left"></i>--}}
                {{--                        </p>--}}
                {{--                    </a>--}}
                {{--                    <ul class="nav nav-treeview">--}}
                {{--                        <li class="nav-item">--}}
                {{--                            <a href="{{route('truck.index')}}" class="nav-link">--}}
                {{--                                <i class='nav-icon fa fa-truck' style='font-size:24px'></i>--}}
                {{--                                <p>@lang('menu.stock')</p>--}}
                {{--                            </a>--}}
                {{--                        </li>--}}
                {{--                    </ul>--}}
                {{--                </li>--}}
            </ul>
            <!-- sidebar menus for office-admin and super-admin -->
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
