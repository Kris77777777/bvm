<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.6">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Report</title>

<!-- Theme style -->
<link rel="stylesheet" href="{{asset('assets/css/dist/adminlte.min.css')}}">
    <!-- bootstrap wysihtml5 - text editor -->
    <link rel="stylesheet" href="{{asset('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css')}}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Battambang&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Battambang', sans-serif;
            letter-spacing: 0.5px;
        }

        body {
            background-color: var(--primary-color);
        }
        .head-title {
            color: orange;
        }

        .bg-head {
            background: orange;
            color: white
        }
        .table thead th {
            border-top: none !important;
            border-bottom: none !important;
        }

        .table tbody td {
            border-bottom: none !important;
            border-top: none !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="head-title">@lang('report.completed_delivery_report')</h4>
                        <p>
                            @lang('report.from_date') {{ $data->from_date }} @lang('report.to_date') {{ $data->to_date }} 
                        </p>
                        <p>
                            @lang('report.driver_name') <span> {{ $data->driver_name }} </span>
                        </p>
                        <hr/>
                        <h4 class="head-title">@lang('report.summary_result')</h4>
                        <p>
                            @lang('report.total_delivery') <span> {{ $data->total_deliveries }} @lang('report.times')</span>
                        </p>
                        <p>
                            @lang('report.total_allowance') <span> {{ $data->total_allowance }} @lang('report.riel')</span>
                        </p>
                        <ul class="list-group">
                            <li class="list-group-item bg-head">@lang('report.delivery_detail_info')</li>
                        </ul>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>@lang('report.delivery_date')</th>
                                        <th>@lang('report.delivery_location')</th>
                                        <th>@lang('report.allowance')</th>
                                        <th>@lang('report.allowance_ballance')</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($data->deliveries as $delivery)
                                    <tr>
                                        <td>{{ $delivery->delivery_date }}</td>
                                        <td>
                                            @foreach($delivery->provinces as $province)
                                                {{ $province }}
                                            @endforeach
                                        </td>
                                        <td>{{ $delivery->mission_allowance }} @lang('report.riel')</td>
                                        <td>{{ $delivery->mission_allowance_balance }} @lang('report.riel')</td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">@lang('report.no_record')</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @dd()
</body>

</html>
