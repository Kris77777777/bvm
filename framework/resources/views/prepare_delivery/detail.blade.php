@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("/prepare_delivery")}}">Prepare Delivery</a></li>
    <li class="breadcrumb-item active">Prepare Delivery Detail</li>
@endsection

@section('content')
    <div id="prepareDelivery">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">
                            Prepare Delivery Detail
                        </h3>
                    </div>

                    <div class="card-body">
                        @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="row">
                            <div class="portlet-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h4>Order Details</h4>
                                        <div class="table-responsive">
                                            <table class="table">
                                                <tbody>
                                                <tr>
                                                    <th width="300px">Customer Name</th>
                                                    <td>Admin</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Service Type</th>
                                                    <td style="text-transform: capitalize">Next Day</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Order Code</th>
                                                    <td>A1111</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Status</th>
                                                    <td style="text-transform: capitalize">confirm order</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Order Date & Time</th>
                                                    <td>19-03-2020 14:44</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Pay By</th>
                                                    <td style="text-transform: capitalize">sender</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Receiver Name</th>
                                                    <td>W</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Receiver Phone Number</th>
                                                    <td>+855123960885</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Vehicle Type</th>
                                                    <td>N/A</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Item Type</th>
                                                    <td>Parcel</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Item Size</th>
                                                    <td>58*58*58</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Pick Up DATE</th>
                                                    <td>2020-03-19</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Pick Up Time</th>
                                                    <td>13:00:00 - 17:00:00 (Afternoon)</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Drop Off Time</th>
                                                    <td>13:00:00 - 17:00:00 (Afternoon)</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Description</th>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Item Images</th>
                                                    <td>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="table-responsive">
                                            <h4>Order Price Details</h4>
                                            <table class="table">
                                                <tbody>
                                                <tr>
                                                    <th width="300px">Price</th>
                                                    <td>36800.00</td>
                                                </tr>

                                                <tr>
                                                    <th width="300px">Default Kg</th>
                                                    <td>35.00</td>
                                                </tr>

                                                <tr>
                                                    <th width="300px">Price/Km</th>
                                                    <td>2000.00</td>
                                                </tr>

                                                <tr>
                                                    <th width="300px">Price/Kg</th>
                                                    <td>1000.00</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="table-responsive">
                                            <h4>Driver Commission</h4>
                                            <table class="table">
                                                <tbody>
                                                <tr>
                                                    <th width="300px">Percentage</th>
                                                    <td>90%</td>
                                                </tr>
                                                <tr>
                                                    <th width="300px">Amount</th>
                                                    <td>33120</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>Order Tracking</h4>
                                        <div class="table-responsive">
                                            <table class="table">
                                                <tbody>
                                                <tr>
                                                    <th width="300px">2020-03-19 14:44:33</th>
                                                    <td>
                                                        <b>
                                                            Admin
                                                        </b>
                                                        update status
                                                        to <b style="text-transform: capitalize">confirm order</b>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                        </div>
                    </div>

@endsection
