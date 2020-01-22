<!DOCTYPE html>
<html>
    @include('layouts.header')
    <body class="hold-transition sidebar-mini">
        {!! Form::hidden('loggedinuser',Auth::user()->id,['id'=>'loggedinuser']) !!}
        {!! Form::hidden('user_type',Auth::user()->user_type,['id'=>'user_type']) !!}
        <div class="wrapper">
            <!-- Navbar -->
            <nav class="main-header navbar navbar-expand bg-white navbar-light border-bottom">
                <!-- Left navbar links -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fa fa-bars"></i></a>
                    </li>
                </ul>
                <!-- Right navbar links -->
                <ul class="navbar-nav ml-auto">
                    <!-- Notifications Dropdown Menu -->
                    @if(Auth::user()->user_type=="S")
                        @php($r = 0)
                        @php($i = 0)
                        @php($l = 0)
                        @php($d = 0)
                        @php($s = 0)
                        @php($user= Auth::user())
                        @foreach ($user->unreadNotifications as $notification)
                            @if($notification->type == "App\Notifications\RenewRegistration")
                                @php($r++)
{{--                                @php($GLOBALS['r']+1)--}}
                            @elseif($notification->type == "App\Notifications\RenewInsurance")
                                @php($i++)
{{--                                @php($GLOBALS['i']+1)--}}
                            @elseif($notification->type == "App\Notifications\RenewVehicleLicence")
                                @php($l++)
{{--                                @php($GLOBALS['l']+1)--}}
                            @elseif($notification->type == "App\Notifications\RenewDriverLicence")
                                @php($d++)
{{--                                @php($GLOBALS['d']+1)--}}
                            @elseif($notification->type == "App\Notifications\ServiceReminderNotification")
                                @php($s++)
{{--                                @php($GLOBALS['s']+1)--}}
                            @endif
                        @endforeach
                        @php($n = $r + $i +$l + $d + $s)
{{--                        s    @php($n=$GLOBALS['i']+$GLOBALS['l']+$GLOBALS['d']+$GLOBALS['s'])--}}
                        <li class="nav-item dropdown">
                            <a class="nav-link" data-toggle="dropdown" href="#">
                                <i class="fa fa-bell-o"></i>
                                <span class="badge badge-warning navbar-badge">@if($n>0) {{$n}} @endif</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                                @if($n>0)<span class="dropdown-item dropdown-header"> {{$n}} Notifications </span>
                                <div class="dropdown-divider"></div>@endif
                                <a href="{{url('vehicle_notification',['type'=>'renew-registrations'])}}" class="dropdown-item">
                                    <i class="fa fa-id-card-o mr-2"></i> @lang('fleet.renew_registration')
                                    <span class="float-right text-muted text-sm">@if($r>0) {{$r}} @endif</span>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="{{url('vehicle_notification',['type'=>'renew-insurance'])}}" class="dropdown-item">
                                    <i class="fa fa-file-text mr-2"></i> @lang('fleet.renew_insurance')
                                    <span class="float-right text-muted text-sm">@if($i>0) {{$i}} @endif</span>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="{{url('vehicle_notification',['type'=>'renew-licence'])}}" class="dropdown-item">
                                    <i class="fa fa-file-o mr-2"></i> @lang('fleet.renew_licence')
                                    <span class="float-right text-muted text-sm">@if($l>0) {{$l}} @endif</span>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="{{url('driver_notification',['type'=>'renew-driving-licence'])}}"
                                   class="dropdown-item">
                                    <i class="fa fa-file-text-o mr-2"></i> @lang('fleet.renew_driving_licence')
                                    <span class="float-right text-muted text-sm">@if($d>0) {{$d}} @endif</span>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="{{url('reminder',['type'=>'service-reminder'])}}" class="dropdown-item">
                                    <i class="fa fa-clock-o mr-2"></i> @lang('fleet.serviceReminders')
                                    <span class="float-right text-muted text-sm">@if($s>0) {{$s}} @endif</span>
                                </a>
                            </div>
                        </li>
                    @endif
                    <!-- logout -->
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="dropdown" href="#">
                            <i class="fa fa-user-circle"></i>
                            <span class="badge badge-danger navbar-badge"></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                            <a href="#" class="dropdown-item">
                                <!-- Message Start -->
                                <div class="media">
                                    @if(Auth::user()->user_type == 'D' && Auth::user()->getMeta('driver_image') != null)
                                        @if(starts_with(Auth::user()->getMeta('driver_image'),'http'))
                                            @php($src = Auth::user()->getMeta('driver_image'))
                                        @else
                                            @php($src=url('uploads/'.Auth::user()->getMeta('driver_image')))
                                        @endif
                                        <img src="{{$src}}" class="img-size-50 mr-3 img-circle" alt="User Image">
                                    @elseif(Auth::user()->user_type == 'S' || Auth::user()->user_type == 'O')
                                        @if(Auth::user()->getMeta('profile_image') == null)
                                            <img src="{{ asset("img/no-user.jpg")}}" class="img-size-50 mr-3 img-circle"
                                                 alt="User Image">
                                        @else
                                            <img src="{{url('uploads/'.Auth::user()->getMeta('profile_image'))}}"
                                                 class="img-size-50 mr-3 img-circle" alt="User Image">
                                        @endif
                                    @elseif(Auth::user()->user_type == 'C' && Auth::user()->getMeta('profile_pic') != null)
                                        @if(starts_with(Auth::user()->getMeta('profile_pic'),'http'))
                                            @php($src = Auth::user()->getMeta('profile_pic'))
                                        @else
                                            @php($src=url('uploads/'.Auth::user()->getMeta('profile_pic')))
                                        @endif
                                        <img src="{{$src}}" class="img-size-50 mr-3 img-circle" alt="User Image">
                                    @else
                                        <img src="{{ asset("img/no-user.jpg")}}" class="img-size-50 mr-3 img-circle"
                                             alt="User Image">
                                    @endif

                                    <div class="media-body">
                                        <h3 class="dropdown-item-title">
                                            {{Auth::user()->name}}
                                            <span class="float-right text-sm text-danger"></span>
                                        </h3>

                                        <p class="text-sm text-muted">{{Auth::user()->email}}</p>

                                        <p class="text-sm text-muted"></p>
                                    </div>
                                </div>

                                <div>
                                    <div style="margin: 5px;">
                                        <a href="{{ url('change-details/'.Auth::user()->id)}}"
                                           class="btn btn-secondary btn-flat"><i
                                                    class="fa fa-edit"></i> @lang('fleet.editProfile')</a>
                                        <a href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                           class="btn btn-secondary btn-flat pull-right"> <i class="fa fa-sign-out"></i>
                                            @lang('menu.logout')
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                              style="display: none;">
                                            {{ csrf_field() }}
                                        </form>
                                    </div>
                                    <div class="clear"></div>
                                </div>
                                <!-- Message End -->
                            </a>
                        </div>
                    </li>
                    <!-- logout -->
                </ul>
            </nav>
            <!-- /.navbar -->

            <!-- Main Sidebar Container -->
            @include('layouts.sidebar')
            <!-- END Main Sidebar Container -->

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1 class="m-0 text-dark">@yield('heading') </h1>
                            </div><!-- /.col -->
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    @if(!(Request::is('/')))
                                        <li class="breadcrumb-item"><a href="{{ url('/')}}">@lang('fleet.home')</a></li>
                                    @endif
                                    @yield('breadcrumb')
                                </ol>
                            </div><!-- /.col -->
                        </div><!-- /.row -->
                    </div><!-- /.container-fluid -->
                </div>
                <!-- /.content-header -->
                <!-- Main content -->
                <section class="content">
                    <div class="container-fluid">
                        @yield('content')
                    </div><!-- /.container-fluid -->
                </section>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->
            <footer class="main-footer">
                <strong>@lang('fleet.copyright') &copy; 2017-{{date("Y")}} <a href="https://codingate.com">Codingate
                        technology</a>.</strong>
                @lang('fleet.all_rights_reserved')
                <div class="float-right d-none d-sm-inline-block">
                    <b>@lang('fleet.version')</b> 4.0.0
                </div>
            </footer>

            <!-- Control Sidebar -->
            <aside class="control-sidebar control-sidebar-dark">
                <!-- Control sidebar content goes here -->
            </aside>
            <!-- /.control-sidebar -->
        </div>
        <!-- ./wrapper -->

        @include('layouts.javascript')
    </body>
</html>
