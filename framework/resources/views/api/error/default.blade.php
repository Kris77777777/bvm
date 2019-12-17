<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,900" rel="stylesheet">
    <meta http-equiv="cache-control" content="no-cache">
    <meta http-equiv="pragma" content="no-cache">
    <title>Apollo</title>
    <meta property="og:title" content="Apollo">
    <meta property="og:image" content="{{asset('image/logo.png')}}">
    <meta property="og:description" content="All Rights Reserved to Apollo, Copyright © 2019.">
    <meta name="keywords" content="Apollo">
    <meta name="description" content="Apollo">
    <meta name="author" content="Apollo">
    <meta name="copyright" content="Apollo, Copyright © 2019. All Rights Reserved. ">
    <meta name="robot" content="noindex, nofollow">
    <link rel="shortcut icon" href="{{asset('image/logo.png')}}">

    <!-- Custom stlylesheet -->
    <style>
        * {
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
        }

        body {
            padding: 0;
            margin: 0;
        }

        #container {
            position: relative;
            height: 100vh;
        }

        #container .container-body {
            position: absolute;
            left: 50%;
            top: 50%;
            -webkit-transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
            transform: translate(-50%, -50%);
        }

        .container-body {
            max-width: 410px;
            width: 100%;
            text-align: center;
        }

        .container-body h2 {
            font-family: 'Montserrat', sans-serif;
            color: #000;
            font-size: 24px;
            font-weight: 600;
            margin-top: 0;
        }

        .container-body p {
            font-family: 'Montserrat', sans-serif;
            color: #000;
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 20px;
            margin-top: 0px;
        }

        img {
            max-width:50%;
            max-height:50%;
        }
    </style>
</head>
<body>
    <div id="container">
        <div class="container-body">
            <img src="{{ asset('image/logo.png') }}" alt="logo" class="logo-default"/>
            <h2>{{ $title }}</h2>
            <p>{{ $description }}</p>
        </div>
    </div>
</body>
</html>
