<!DOCTYPE html>
<html>
    @include('layouts.header')
    <style>
    .lng:hover {
        webkit-filter: blur(0.8px); /* Chrome, Safari, Opera */
        filter: blur(0.8px);
    }
    .box-scroll {
        overflow: auto;
        max-height: 500px;
    }
    .notify-details small{
        margin-bottom: 0;
        overflow: hidden;
        margin-left: 45px;
        text-overflow: ellipsis;
        white-space: normal;
        display: block;
    }
    .notify-icon {
        float: left;
        height: 36px;
        width: 36px;
        line-height: 36px;
        text-align: center;
        margin-right: 10px;
        border-radius: 50%;
        color: #f4bc4b;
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
                    

                    <li class="nav-item dropdown overflow-auto">
                        <a class="nav-link" data-toggle="dropdown" href="#">
                            <i class="fa fa-bell-o"></i>
                            @if($user->unread_notification_users->isNotEmpty())
                                <span class="badge badge-warning navbar-badge">{{ $user->unread_notification_users->count() }}</span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right box-scroll">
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
                                        <a href="{{url($url)}}" class="dropdown-item notify-item">
                                            <div class="notify-icon">
                                                @if($item->notification->type == 'delivery')
                                                <i class="fas fa-truck"></i>
                                                @elseif($item->notification->type == 'booking')
                                                <i class="fa fa-address-book"></i>
                                                @endif
                                            </div>
                                            <p class="notify-details">
                                                <b>{{ $item->notification->title_en }}</b>
                                                <small class="text-muted ">{{ $item->notification->content_en }}</small>
                                                <small class="font-italic">{{ formatDateTime($item->notification->created_at) }}</small>
                                            </p>
                                        </a>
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

    <script>
        var OneSignal = window.OneSignal || [];
        OneSignal.push(function () {
            OneSignal.init({
                allowLocalhostAsSecureOrigin: true,
                appId: "{{ config('broadcasting.onesignal.user.app_id')  }}",
                autoRegister: true, /* Set to true to automatically prompt visitors */
                notifyButton: {
                    enable: false /* Set to false to hide */
                },
            });
        });
        OneSignal.push(function() {
            <?php if(!empty($user)) { ?>
            OneSignal.sendTags({
                'private' : "user:{{ $user->id }}:{{app()->getLocale()}}"
            }).then(function(tagsSent) {
                // Callback called when tags have finished sending
                console.log("Tags Sent: ", tagsSent);
            });

            <?php } ?>
        });
    </script>
</html>
