<!DOCTYPE html>
<html>
    @include('layouts.header')
    <style>
    .lng:hover {
        webkit-filter: blur(0.8px); /* Chrome, Safari, Opera */
        filter: blur(0.8px);
    }
    </style>
    <body class="hold-transition sidebar-mini">
        <?php
            $user = auth()->user()->load(['unread_notification_users' => function($q) {
                $q->has('notification');
            }, 'unread_notification_users.notification']);
        ?>
        {!! Form::hidden('loggedinuser',$user->id,['id'=>'loggedinuser']) !!}
        {!! Form::hidden('user_type',$user->user_type,['id'=>'user_type']) !!}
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
{{--                    <li class="nav-item dropdown">--}}
{{--                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">--}}
{{--                            @if(app()->getLocale() == 'km')--}}
{{--                                <img src="{{ asset("img/cambodia-flag-medium.png")}}" class="img" style="height:26px; width: 40px;"> @lang('general.khmer')--}}
{{--                            @else--}}
{{--                                <img src="{{ asset("img/united-states-of-america-flag-large.png")}}" class="img" style="height:26px; width: 40px;"> @lang('general.english')--}}
{{--                            @endif--}}
{{--                        </a>--}}
{{--                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">--}}
{{--                            <a class="dropdown-item @if(app()->getLocale() == 'km') active @endif" href="{{ app()->getLocale() == 'km' ? '#' : request()->fullUrlWithQuery(array_merge(request()->query(), ['lang_check' => 'km'])) }}">--}}
{{--                                <img src="{{ asset("img/cambodia-flag-medium.png")}}" class="img" style="height:26px; width: 40px;"> @lang('general.khmer')--}}
{{--                            </a>--}}
{{--                            <a class="dropdown-item @if(app()->getLocale() != 'km') active @endif" href="{{ app()->getLocale() != 'km' ? '#' : request()->fullUrlWithQuery(array_merge(request()->query(), ['lang_check' => 'en'])) }}">--}}
{{--                                <img src="{{ asset("img/united-states-of-america-flag-large.png")}}" class="img" style="height:26px; width: 40px;"> @lang('general.english')--}}
{{--                            </a>--}}
{{--                        </div>--}}
{{--                    </li>--}}

                    {{-- <!-- Notifications Dropdown Menu -->
                    @if($user->user_type=="S")
                        @php($r = 0)
                        @php($i = 0)
                        @php($l = 0)
                        @php($d = 0)
                        @php($s = 0)
                        @foreach ($user->unread_notification_users as $notification_user)
                            @php($type = optional($notification_user->notification)->type)
                            @if($type == "renew_vehicle_register")
                                @php($r++)
                            @elseif($type == "renew_vehicle_insurance")
                                @php($i++)
                            @elseif($type == "renew_vehicle_licence")
                                @php($l++)
                            @elseif($type == "renew_driver_licence")
                                @php($d++)
                            @elseif($type == "service_reminder")
                                @php($s++)
                            @endif
                        @endforeach
                        @php($n = $r + $i +$l + $d + $s)
                        <li class="nav-item dropdown">
                            <a class="nav-link" data-toggle="dropdown" href="#">
                                <i class="fa fa-bell-o"></i>
                                <span class="badge badge-warning navbar-badge">@if($n>0) {{$n}} @endif</span>
                            </a>
                            
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                                <a href="{{ url('notifications') }}">
                                    @if($n>0)<span class="dropdown-item dropdown-header"> {{$n}} Notifications </span>
                                </a>
                                <div class="dropdown-divider"></div>@endif
                                <a href="{{ url('notifications?type=renew_vehicle_register') }}" class="dropdown-item">
                                    <i class="fa fa-id-card-o mr-2"></i> @lang('fleet.renew_registration')
                                    <span class="float-right text-muted text-sm">@if($r>0) {{$r}} @endif</span>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="{{ url('notifications?type=renew_vehicle_insurance') }}" class="dropdown-item">
                                    <i class="fa fa-file-text mr-2"></i> @lang('fleet.renew_insurance')
                                    <span class="float-right text-muted text-sm">@if($i>0) {{$i}} @endif</span>
                                </a>
                                <div class="dropdown-divider"></div>
                                    <a href="{{ url('notifications?type=renew_vehicle_licence') }}" class="dropdown-item">
                                    <i class="fa fa-file-o mr-2"></i> @lang('fleet.renew_licence')
                                    <span class="float-right text-muted text-sm">@if($l>0) {{$l}} @endif</span>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="{{ url('notifications?type=renew_driver_licence') }}" class="dropdown-item">
                                    <i class="fa fa-file-text-o mr-2"></i> @lang('fleet.renew_driving_licence')
                                    <span class="float-right text-muted text-sm">@if($d>0) {{$d}} @endif</span>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="{{ url('notifications?type=service_reminder') }}" class="dropdown-item">
                                    <i class="fa fa-clock-o mr-2"></i> @lang('fleet.serviceReminders')
                                    <span class="float-right text-muted text-sm">@if($s>0) {{$s}} @endif</span>
                                </a>
                            </div>
                        </li>
                    @endif --}}

                    <li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="dropdown" href="#">
                            <i class="fa fa-bell-o"></i>
                            @if($user->unread_notification_users->isNotEmpty())
                                <span class="badge badge-warning navbar-badge">{{ $user->unread_notification_users->count() }}</span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                            <a href="{{ url('notifications') }}">
                                <span class="dropdown-item dropdown-header"> {{ $user->unread_notification_users->isNotEmpty() ? $user->unread_notification_users->count() : 'No' }} Notifications </span>
                            </a>
                            @foreach ($user->unread_notification_users as $item)
                                @if(isset($item->notification))
                                    <?php
                                        switch ($item->notification->type) {
                                            case 'booking':
                                                $url = "booking/{$item->notification->type_id}/edit";
                                                break;
                                            case 'delivery':
                                                $url = "delivery/{$item->notification->type_id}/edit";
                                                break;
                                            case 'daily_inspection':
                                                $url = "daily-inspection/{$item->notification->type_id}/edit";
                                                break;
                                            case 'vehicle_inspection':
                                                $url = "vehicle-inspection/{$item->notification->type_id}/edit";
                                                break;
                                            case 'maintenance':
                                                $url = "maintenance/{$item->notification->type_id}/edit";
                                                break;
                                            default:
                                                $url = null;
                                                break;
                                        }
                                    ?>
                                    @if($url)
                                        <div class="dropdown-divider"></div>
                                        <a href="{{url($url)}}" class="dropdown-item" style="white-space: pre-wrap"><i class="fa fa-clock-o mr-2"></i>{{ $item->notification->content_en }}</a>
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    </li>
                    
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
                                    @if($user->user_type == 'S' || $user->user_type == 'O')
                                        @if($user->getMeta('profile_image') == null)
                                            <img src="{{ asset("img/no-user.jpg")}}" class="img-size-50 mr-3 img-circle"
                                                 alt="User Image">
                                        @else
                                            <img src="{{url('uploads/'.$user->getMeta('profile_image'))}}"
                                                 class="img-size-50 mr-3 img-circle" alt="User Image">
                                        @endif
                                    @else
                                        <img src="{{ asset("img/no-user.jpg")}}" class="img-size-50 mr-3 img-circle"
                                             alt="User Image">
                                    @endif

                                    <div class="media-body">
                                        <h3 class="dropdown-item-title">
                                            {{$user->name}}
                                            <span class="float-right text-sm text-danger"></span>
                                        </h3>

                                        <p class="text-sm text-muted">{{$user->email}}</p>

                                        <p class="text-sm text-muted"></p>
                                    </div>
                                </div>

                                <div>
                                    <div style="margin: 5px;">
                                        <a href="{{ url('change-details/'.$user->id)}}"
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
                        @yield('page-tile')
                        <div class="row mb-2">
                            <!-- <div class="col-sm-6">
                                <h1 class="m-0 text-dark">@yield('heading') </h1>
                            </div>/.col -->
                            <div class="col-sm-12">
                                <ol class="breadcrumb float-left">
                                    @if(!(Request::is('/')))
                                        <li class="breadcrumb-item"><a href="{{ url('/')}}" style="margin-left: -5px">@lang('fleet.home')</a></li>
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
                {{-- <div class="float-right d-none d-sm-inline-block">
                    <b>@lang('fleet.version')</b> 4.0.0
                </div> --}}
            </footer>

            <!-- Control Sidebar -->
            <aside class="control-sidebar control-sidebar-dark">
                <!-- Control sidebar content goes here -->
            </aside>
            <!-- /.control-sidebar -->
        </div>
        <!-- ./wrapper -->

        @include('layouts.javascript')
        <script>
            $(function () {
                const hash = window.location.hash;
                hash && $('.nav a.nav-link[href="' + hash + '"]').tab('show');
                $('.nav a.nav-link').click(function (e) {
                    $(this).tab('show');
                    $('body').scrollTop();
                    window.location.hash = this.hash;
                });
            })
        </script>

        <script>
            function defaultStatus(id, state) {
                $('#status-' + id).prop("checked", state);
            }
            $('input[numberOnly="true"]').keydown(function (e) {
                // Allow: backspace, delete, tab,  enter
                if ($.inArray(e.keyCode, [46, 8, 9, 27, 13]) !== -1 ||
                    // Allow: Ctrl/cmd+A
                    (e.keyCode == 65 && (e.ctrlKey === true || e.metaKey === true)) ||
                    // Allow: Ctrl/cmd+C
                    (e.keyCode == 67 && (e.ctrlKey === true || e.metaKey === true)) ||
                    // Allow: Ctrl/cmd+X
                    (e.keyCode == 88 && (e.ctrlKey === true || e.metaKey === true)) ||
                    // Allow: home, end, left, right
                    (e.keyCode >= 33 && e.keyCode <= 40)) {
                    // let it happen, don't do anything

                    return ;
                }

                if($.inArray(e.keyCode, [189, 109]) !== -1) {
                    e.preventDefault()
                }

                // Ensure that it is a number and stop the keypress
                if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                    e.preventDefault();
                }

            });
            $(function () {
                window.addEventListener('pageshow', function (event) {
                    if (!(event.persisted || window.performance && window.performance.navigation.type == 2))
                    {
                        @if (session()->has('error'))
                        <?php
                        $message = $alert_message = session()->get('error');
                        if(!is_string($alert_message)){
                            $message = '';
                            foreach ($alert_message as $value){
                                if(!is_string($value)){
                                    foreach ($value as $moreValue){
                                        $message .= $moreValue . '\n';
                                    }
                                } else {
                                    $message .= $value . '\n';
                                }
                            }
                        }
                        ?>

                        $.confirm({
                            title: 'Message!',
                            content: '{{ $message }}',
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'close',
                                },
                            }
                        });
                        @php(session()->forget('error'))
                        @endif
                        @if(session()->has('success'))
                        $.confirm({
                            title: 'Message!',
                            content: '{{ session()->get('success') }}',
                            type: 'green',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'OK',
                                },
                            }
                        });
                        @php(session()->forget('success'))
                        @endif
                    }
                },false);
            });
        </script>
    </body>

    <script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async=""></script>
    <!-- <script>
        var OneSignal = window.OneSignal || [];
        OneSignal.push(["init", {
            appId: '{{config('broadcasting.onesignal.user.app_id')}}',
            autoRegister: true, /* Set to true to automatically prompt visitors */
            notifyButton: {
                enable: false /* Set to false to hide */
            }
        }]);
        OneSignal.push(function() {
            OneSignal.getUserId(function(userId) {
                console.log('Push iD: ' + userId);
            });

            <?php if(!empty($user)) { ?>
            OneSignal.sendTags({
                'id': <?php echo $user->id; ?>
            }).then(function(tagsSent) {
                // Callback called when tags have finished sending
                console.log(tagsSent);
            });
            <?php } ?>
        });
    </script> -->
</html>
