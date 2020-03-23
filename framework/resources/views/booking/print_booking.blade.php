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
                <h2 class="page-header">
{{--                    <small class="pull-right"> <b>@lang('fleet.date') :</b> {{date('d-m-Y')}}</small>--}}
                    <p class="pull-right">ក្រុមហ៊ុន ប្រាយ​​ វិកថិរី មេគង្គ ភេត្រូលៀម អុីមផត-អិចផត ខូឡិលធីឌី</p>
                </h2>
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
            <div class="col-md-6">
                <div class="col-md-4">
                    <div class="row"><b>អតិថិជន(Customer)</b></div><br>
                    <div class="row"><b>ទូរស័ព្ទ (Phone)</b></div><br>
                    <div class="row"><b>អុីម៉ែល (E-mail)</b></div><br>
                    <div class="row"><b>អាសយដ្ជាន (Address)</b></div><br>
                    <div class="row"><b>ទំនាក់ទំនង (Attn to)</b></div><br>
                    <div class="row"><b>អ្នកស្នើរ (Requestor)</b></div><br>
                    <div class="row"><b>ចំណាំ (Memo)</b></div>
                </div>
                <div class="col-md-8">
                    <div class="row"><b>:</b></div><br>
                    <div class="row"><b>:</b></div><br>
                    <div class="row"><b>:</b></div><br>
                    <div class="row"><b>:</b></div><br>
                    <div class="row"><b>:</b></div><br>
                    <div class="row"><b>:</b></div><br>
                    <div class="row"><b>:</b></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="col-md-5">
                    <div class="row"><b>លេខកក់(Prepayment Ref.)</b></div><br>
                    <div class="row"><b>លេខបញ្ជាទិញ (S.O No.)</b></div><br>
                    <div class="row"><b>កាលបរិច្ឆេទ (Date)</b></div><br>
                    <div class="row"><b>កាលបរិច្ឆេទផុតកំណត់  (Due Date)</b></div><br>
                </div>
                <div class="col-md-7">
                    <div class="row"><b>:</b></div><br>
                    <div class="row"><b>:</b></div><br>
                    <div class="row"><b>:</b></div><br>
                    <div class="row"><b>:</b></div>
                </div>
            </div>
        </div>
        <br>
        <div class="row">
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
                    <td class="text-right">John</td>
                    <td class="text-right">Doe</td>
                    <td class="text-right">john@example.com</td>
                    <td class="text-right">Mary</td>
                    <td class="text-right">Moe</td>
                    <td class="text-right">mary@example.com</td>
                </tr>
                <tr>
                    <td colspan="3" class="no-border"></td>
                    <td colspan="2" class="text-right">សរុបតម្លៃ(Total Amount):</td>
                    <td>11$</td>
                </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
<!-- ./wrapper -->
</body>
</html>
