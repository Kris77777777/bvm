<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{Hyvikk::get('app_name')}}</title>
    <!-- Tell be browser to be responsive to screen widb -->
    <meta content="widb=device-widb, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/cdn/bootstrap.min.css')}}" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/cdn/font-awesome.min.css')}}">
    <!-- Ionicons -->
    <link href="{{ asset('assets/css/cdn/ionicons.min.css')}}" rel="stylesheet">
    <!-- beme style -->
    <link href="{{ asset('assets/css/AdminLTE.min.css') }}" rel="stylesheet">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view be page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- Google Font -->
    <link rel="stylesheet" href="{{ asset('assets/css/cdn/fonts.css')}}">
    <style type="text/css">
        body {
            height: auto;
        }
    </style>
</head>
<body onload="window.print();">
<div class="wrapper">
    <!-- Main content -->
    <!-- Main content -->
    <section class="invoice">
        <!-- title row -->
        <div class="row">
            <div class="col-xs-12">

                {{--                    <small class="pull-right"> <b>@lang('fleet.date') :</b> {{date('d-m-Y')}}</small>--}}
                <h4 class="pull-right">ក្រុមហ៊ុន ប្រាយ​​ វិកថិរី មេគង្គ ភេត្រូលៀម អុីមផត-អិចផត ខូឡិលធីឌី</h4>

            </div>
            <!-- /.col -->
        </div>
        <div class="row">
            <div class="col-md-12">
                  <span class="logo-lg">
          <img src="{{ url('files/'. Hyvikk::get('icon_img') ) }}" class="navbar-brand" style="margin-top: -15px">
          {{  Hyvikk::get('app_name')  }}
          </span>
                <span class="pull-right">
                   <p>#46 Monivong Blvd Sangkat Sras Chork Khan Daun Penh Phnom Penh</p>
                   <p>Tel: , Fax:(+855)23 992 093</p>
                   <p>Email: info@bvmpetroleum.com</p>
               </span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <h3>ប័ណ្ណបញ្ជាទិញ&nbsp;</h3>
                <h4>SALE ORDER VOUCHER</h4>
                ​​​​​​​​​​​​​​​​​​​​​​​​​​​​
            </div>
        </div>

        <div class="row">
            <div class="col-xs-6">
                <table class="table">
                    <tr>
                        <th>អតិថិជន(Customer)</th>
                        <td>:</td>
                    </tr>
                    <tr>
                        <th>ទូរស័ព្ទ (Phone)</th>
                        <td>:</td>
                    </tr>
                    <tr>
                        <th>អុីម៉ែល (E-mail)</th>
                        <td>:</td>
                    </tr>
                    <tr>
                        <th>អាសយដ្ជាន (Address)</th>
                        <td>:</td>
                    </tr>
                    <tr>
                        <th>ទំនាក់ទំនង (Attn to)</th>
                        <td>:</td>
                    </tr>
                    <tr>
                        <th>អ្នកស្នើរ (Requestor)</th>
                        <td>:</td>
                    </tr>
                    <tr>
                        <th>ចំណាំ (Memo)</th>
                        <td>:</td>
                    </tr>
                </table>
            </div>
            <div class="col-xs-6">
                <table class="table">
                <tr>
                    <th>លេខកក់(Prepayment Ref.)</th>
                    <td>:</td>
                </tr>
                <tr>
                    <th>លេខបញ្ជាទិញ (S.O No.)</th>
                    <td>:</td>
                </tr>
                <tr>
                    <th>កាលបរិច្ឆេទ (Date)</th>
                    <td>:</td>
                </tr>
                <tr>
                    <th>កាលបរិច្ឆេទផុតកំណត់ (Due Date)</th>
                    <td>:</td>
                </tr>
                </table>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-xs-12">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th class="text-center">ល.រ<br>No</th>
                    <th class="text-center">លេខកូដទំនិញ<br>Item Code</th>
                    <th class="text-center">ឈ្មោះទំនិញ<br>Item Name</th>
                    <th class="text-center">បរិមាណ<br>QTY</th>
                    <th class="text-center">តម្លៃ<br>Unit Price</th>
                    <th class="text-center">សរុប<br>Amount</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="text-right">1</td>
                    <td class="text-right">930</td>
                    <td class="text-right">Medium oils</td>
                    <td class="text-right">1000L</td>
                    <td class="text-right">500$</td>
                    <td class="text-right">500$</td>
                </tr>
                <tr>
{{--                    <td colspan="3" style="border-bottom: hidden;border-left: hidden"></td>--}}
                    <td colspan="5" class="text-right">សរុបតម្លៃ(Total Amount) :</td>
                    <td class="text-left">11$</td>
                </tr>
                </tbody>
            </table>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-xs-1"></div>
            <div class="col-xs-2" style="border: 1px solid dimgray">
                <p>កត់ត្រាដោយ (Recorded)</p><br>
                <p>....../...../......</p>
                <p>Name:</p>
            </div>
            <div class="col-xs-2"></div>
            <div class="col-xs-2" style="border: 1px solid dimgray">
                <p>កត់ត្រាដោយ (Recorded)</p><br>
                <p>....../...../......</p>
                <p>Name:</p>
            </div>
            <div class="col-xs-2"></div>
            <div class="col-xs-2" style="border: 1px solid dimgray">
                <p>កត់ត្រាដោយ (Recorded)</p><br>
                <p>....../...../......</p>
                <p>Name:</p>
            </div>
        </div>
    </section>
</div>
<!-- ./wrapper -->
</body>
</html>
