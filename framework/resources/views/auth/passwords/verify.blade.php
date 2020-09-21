<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ Hyvikk::get('app_name') }}</title>
    <link rel="icon" href="{{ url('files/'.Hyvikk::get('icon_img')) }}" style="height: 75px;" type="image/png">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{asset('assets/css/dist/adminlte.min.css')}}">

    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <script>
        window.Laravel = {!! json_encode([
                'csrfToken' => csrf_token(),
         ]) !!};
    </script>
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="login-logo">
        <center><img src="{{ url('files/'. Hyvikk::get('logo_img') ) }}" style="width: 70px;height: 70px"/></center>
    </div>
    <!-- /.login-logo -->
    <div class="card">
        <div class="card-body login-card-body">
            @if (session('code'))
                <div class="alert alert-danger">
                    {{ session('code') }}
                </div>
            @endif
            <p class="login-box-msg">VERIFICATION CODE</p>
            <form class="form-horizontal" role="form" method="POST" action="{{ route('verify') }}">
                <input type="hidden" name="email" value="{{$email}}">
                {{ csrf_field() }}
                <div class="form-group has-feedback {{ $errors->has('code') ? ' has-error' : '' }}">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="fa fa-lock form-control-feedback input-group-text"></span>
                        </div>
                        <input class="form-control placeholder-no-fix" type="text" autocomplete="off"
                               placeholder="@lang('Code')" name="code"/>
                        @if ($errors->has('code'))
                            <span class="help-block">
              <strong>{{ $errors->first('code') }}</strong>
            </span>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <a href="{{ url('/login') }}"><button type="button" class="btn btn-outline">Back</button></a>
                        <button type="submit" class="btn btn-primary uppercase pull-right">Submit</button>
                    </div>
                    <!-- /.col -->
                </div>
            </form>


        </div>
        <!-- /.login-card-body -->
    </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="{{asset('assets/plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

</body>
</html>