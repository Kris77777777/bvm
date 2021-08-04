<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ Hyvikk::get('app_name') }}</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset(getSettingName('favicon') ?? 'installer/img/favicon/favicon-16x16.png') }}" sizes="16x16"/>

    <!-- Font Awesome -->
    <link href="{{asset('assets/plugins/fontawesome-free-5.12.1/css/fontawesome.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('assets/plugins/fontawesome-free-5.12.1/css/brands.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('assets/plugins/fontawesome-free-5.12.1/css/solid.min.css')}}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/font-awesome/css/font-awesome.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{asset('assets/css/ionicons.min.css')}}">
    <!-- fullCalendar 2.2.5-->
    <link rel="stylesheet" href="{{asset('assets/plugins/fullcalendar/fullcalendar.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/plugins/fullcalendar/fullcalendar.print.css')}}" media="print">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{asset('assets/plugins/datatables/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/cdn/buttons.dataTables.min.css')}}">
   <!-- confirm alert -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/cdn/jquery-confirm.min.css')}}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{asset('assets/plugins/select2/select2.min.css')}}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{asset('assets/css/dist/adminlte.min.css')}}">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{asset('assets/plugins/iCheck/flat/blue.css')}}">
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="{{asset('assets/plugins/iCheck/all.css')}}">
    <!-- Morris chart -->
    <link rel="stylesheet" href="{{asset('assets/plugins/morris/morris.css')}}">
    <!-- jvectormap -->
    <link rel="stylesheet" href="{{asset('assets/plugins/jvectormap/jquery-jvectormap-1.2.2.css')}}">
    <!-- bootstrap wysihtml5 - text editor -->
    <link rel="stylesheet" href="{{asset('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css')}}">
    <!-- Google Font: Source Sans Pro -->
    <link href="{{ asset('assets/css/fonts/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/pnotify.custom.min.css')}}" media="all" rel="stylesheet" type="text/css"/>
    @yield("extra_css")
    <link rel="stylesheet" href="{{asset('assets/css/css_table.css')}}" type="text/css">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}" type="text/css">
    <script>
        window.Laravel = {!! json_encode([
                                  'csrfToken' => csrf_token(),
                                  'subscription_url' => asset('assets/push_notification/push_subscription.php'),
                                  'serviceWorkerUrl' => asset("serviceWorker.js")
                                  ]) !!};
    </script>

    <!-- browser notification -->
    <script type="text/javascript" src="{{asset('assets/push_notification/app.js')}}"></script>
    <link href="{{ asset('assets/css/pnotify.custom.min.css')}}" media="all" rel="stylesheet" type="text/css"/>
    <link href="{{ url('framework/public'. mix('dist/css/app.css')) }}">
    <style>
        .original_sorting {
            background-image: url('/img/sort_both.png');
            background-repeat: no-repeat;
            background-position: center right;
        }

        .original_sorting_asc {
            background-image: url('/img/sort_asc.png');
            background-repeat: no-repeat;
            background-position: center right;
        }

        .original_sorting_desc {
            background-image: url('/img/sort_desc.png');
            background-repeat: no-repeat;
            background-position: center right;
        }

        .table th > a
        {
            display:block;
            text-decoration:none;
            color: #333;
        }

        .select2-search--inline .select2-search__field:focus {
            border: none;
        }

        .select2-container--default .select2-selection--single, .select2-selection .select2-selection--single {
            border: 1px solid #d2d6de;
            padding: 12px 12px;
            height: 38px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
            right: 3px;
        }

        .mx-datepicker-range, .mx-datepicker {
            width: 100% !important;
        }
        .mx-input {
            height: 37px !important;
        }
        .mx-input:disabled, .mx-input.disabled {
            color: #000 !important;
            background-color: #e9ecef !important;
            border-color: #e9ecef !important;
            cursor: not-allowed;
        }
        .btn-warning {
            color: #ffffff !important;
        }
    </style>
</head>
