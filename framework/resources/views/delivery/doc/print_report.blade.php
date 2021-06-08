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
        @import url('https://fonts.googleapis.com/css2?family=Roboto&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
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
        }

        .table tbody td {
            border-bottom: none !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="head-title">Title home</h4>
                        <p>
                            Total: <span> 10000 </span>
                        </p>
                        <p>
                            Total: <span> 10000 </span>
                        </p>
                        <hr/>
                        <h4 class="head-title">Title home</h4>
                        <p>The title of</p>
                        <p>The title of</p>
                        <ul class="list-group">
                            <li class="list-group-item bg-head">Dapibus ac facilisis in</li>
                        </ul>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>helele</th>
                                        <th>hellll</th>
                                        <th>lslsls</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>hlejlejlke</td>
                                        <td>hlejlejlke</td>
                                        <td>hlejlejlke</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
                <!-- <ul class="list-group list-group-flush">

                    <li class="list-group-item">Cras justo odio</li>
                    <li class="list-group-item">Dapibus ac facilisis in</li>
                </ul> -->
            </div>
        </div>
    </div>
</body>

</html>
