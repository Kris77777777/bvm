<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width"/>

    <style>
        * {
            font-family: 'Avenir Next', "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
        }

        a {
            color: #337ab7;
            text-decoration: none;
        }

        .container {
            margin: 0px 30px;
        }

        a {
            background-color: transparent;
        }

        .row {
            margin-right: -15px;
            margin-left: -15px;
        }

        img {
            vertical-align: middle;
        }

        img {
            border: 0;
        }

        .panel {
            margin-bottom: 20px;
            background-color: #fff;
            border: 1px solid transparent;
            border-radius: 4px;
            -webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
            box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
        }

        .panel-default {
            border-radius: 0px;
        }

        .panel-default {
            border-color: #ddd;
        }

        .panel-footer {
            padding: 10px 15px;
            background-color: #f5f5f5;
            border-top: 1px solid #ddd;
            border-bottom-right-radius: 3px;
            border-bottom-left-radius: 3px;
        }

        .btn {
            display: inline-block;
            padding: 6px 12px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.42857143;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            -ms-touch-action: manipulation;
            touch-action: manipulation;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            background-image: none;
            border: 1px solid transparent;
            border-radius: 4px;
            color: white;
        }

        .panel-body {
            padding: 15px;
        }

        .media:first-child {
            margin-top: 0;
        }

        .media, .media-body {
            overflow: hidden;
            zoom: 1;
        }
        .media {
            margin-top: 15px;
        }

        .media-body, .media-left, .media-right {
            display: table-cell;
            vertical-align: top;
        }

        .media-left, .media>.pull-left {
            padding-right: 10px;
        }

        .media-object {
            display: block;
        }

        .btn-danger.btn-custom {
            background-color: #d5020a;
            padding: 10px;
            font-weight: 500;
        }

        .media-body, .media-left, .media-right {
            display: table-cell;
            vertical-align: top;
        }

        .media-body {
            width: 10000px;
        }
        .media, .media-body {
            overflow: hidden;
            zoom: 1;
        }

        .media-heading {
            margin-top: 0;
            margin-bottom: 5px;
        }

        .h4, h4 {
            font-size: 18px;
        }

        a.custom-a {
            color: #d5020a;
        }

        .panel-default {
            border-radius: 0px;
        }

        .panel-footer {
            padding: 15px;
        }
        .panel-default>.panel-heading {
            color: #333;
            background-color: #f5f5f5;
            border-color: #ddd;
        }
        .panel-heading {
            padding: 10px 15px;
            border-bottom: 1px solid transparent;
            border-top-left-radius: 3px;
            border-top-right-radius: 3px;
        }
        .float-right {
            float: right!important;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <a href="https://mmc.com/">
                <img class="logo" src="{{ asset('logo/newLogo.png') }}" alt="mmc" />
            </a>

            <hr>
           

            @yield('message')
            <div class="panel panel-default">
            @yield('header')
                <div class="panel-body">
                    @yield('body')
                </div>
                <!-- <div class="panel-footer">
                    @yield('footer')
                </div> -->
            @yield('footer')
            </div>

            @yield('custom-button')

            <hr>
            <p>
                This message was send from <a href="#">notification@mmc.com</a>. If you don't want to receive this emails from
                mmc in the future, please
            </p>
            <p>
                Email: info@mmc.com
            </p>
        </div>
    </div>
</div>
</body>
</html>