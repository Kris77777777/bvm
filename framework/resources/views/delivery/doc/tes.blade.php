<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.6">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Report</title>
    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            letter-spacing: 0.5px;
        }

        body {
            background-color: var(--primary-color);
            font-family: 'hanuman', sans-serif;
        }
        .container-fluid {
            width: 100%;
            padding-right: 7.5px;
            padding-left: 7.5px;
            margin-right: auto;
            margin-left: auto;
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 0 solid rgba(0,0,0,.125);
            border-radius: .25rem;
        }

        .card-body {
            flex: 1 1 auto;
            padding: 1.25rem;
        }

        .head-title {
            color: orange;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -7.5px;
            margin-left: -7.5px;
        }
        .col-md-12 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        .bg-head {
            background: orange;
            color: white;
            padding: 10px;
            border-radius: 5px;
        }
        .table thead th {
            border-top: none !important;
            border-bottom: none !important;
            padding: 8px 20px;
        }
        .table tbody td {
            border-bottom: none !important;
            border-top: none !important;
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            padding: 8px 20px;
        }
        .text-center {
            text-align: center !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        From
                        {{$from_date}}
                        To
                        {{$to_date}}
                        Name
                        {{$driver_name}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
