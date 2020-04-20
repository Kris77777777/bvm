@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("work_order.index")}}">Maintenance</a></li>
    <li class="breadcrumb-item active">Add Maintenance</li>
@endsection
@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Manage Maintenance</h3>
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
                    <p>The<b style="color:red;">*</b> field are required</p>
                    {!! Form::open(['route' => 'work_order.store','method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('vehicle_id',__('fleet.selectVehicle'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                <select id="vehicle_id" name="vehicle_id" class="form-control" required>
                                    <option value="">-</option>
                                    <option>0001</option>
                                    <option>0002</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>KM Reading</label><b style="color: red">*</b>
                                <div class="input-group">
                                    <input type="text" name="km_reading" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('date',__('Request Date'), ['class' => 'form-label']) !!}<b
                                        style="color:red;">*</b>
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('date',date("Y-m-d"),['class'=>'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('trauk_broken_date',__('Trauk Broken Date'), ['class' => 'form-label']) !!}
                                <b
                                        style="color:red;">*</b>
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('trauk_broken_date',date("Y-m-d"),['class'=>'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('full_payment_date',__('Full Payment Date'), ['class' => 'form-label']) !!}
                                <b
                                        style="color:red;">*</b>
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('full_payment_date',date("Y-m-d"),['class'=>'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('completed_date',__('Completed Date'), ['class' => 'form-label']) !!}<b
                                        style="color:red;">*</b>
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('completed_date',date("Y-m-d"),['class'=>'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('',__('Status'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                <select id="status" name="status" class="form-control" required>
                                    <option>pending</option>
                                    <option>partial approved</option>
                                    <option>approved</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total</label><b
                                        style="color: red">*</b>
                                <input type="text" class="form-control" name="amount">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Noted</label><b style="color: red">*</b>
                                <textarea class="form-control" rows="5" name="noted"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Vendor</th>
                                    <th>Amount</th>
                                    <th>Note</th>
                                    <th>Reference</th>
                                    <th>Upload</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <td>1</td>
                                <td>vendor</td>
                                <td>100$</td>
                                <td>This is content</td>
                                <td><select id="reference" name="reference" multiple="multiple" required
                                            class="form-control reference-select2" v-select2>
                                        <option style="border-color: black;background-color: white">test</option>
                                        <option>test1</option>
                                    </select>
                                </td>
                                <td>
                                    <div style="height:0px;overflow:hidden;width: 0px">
                                        <input type="file" id="fileInput" name="fileInput"/>
                                    </div>
                                    <button type="button" class="btn" onclick="chooseFile();"><i class="fa fa-upload"
                                                                                                 style="font-size: 24px"> </i>
                                    </button>
                                </td>
                                <td>
                                    <select required class="form-control">
                                        <option>pending</option>
                                        <option>Partial Approved</option>
                                        <option>Approved</option>
                                    </select>
                                </td>
                                <td>
                                    <a data-toggle="modal" data-target="#deleteModal">
                                        <i class="fa fa-trash" aria-hidden="true" style="font-size: 24px"></i>
                                    </a>
                                </td>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::submit(__('fleet.add_fuel'), ['class' => 'btn btn-success']) !!}
                            <a href="{{ route("fuel.index")}}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        @endsection

        @section('script')
            <script src="{{ asset('assets/js/moment.js') }}"></script>
            <!-- bootstrap datepicker -->
            <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
            <script type="text/javascript">
                $(document).ready(function () {
                    function chooseFile() {
                        $("#fileInput").click();
                    }

                    $("#vehicle_id").select2({placeholder: 'Select Vehicle'});
                    $('#date').datepicker({
                        autoclose: true,
                        format: 'yyyy-mm-dd'
                    });

                    $("#date").on("dp.change", function (e) {

                        var date = e.date.format("YYYY-MM-DD");

                    });

                    $('#trauk_broken_date').datepicker({
                        autoclose: true,
                        format: 'yyyy-mm-dd'
                    });

                    $("#trauk_broken_date").on("dp.change", function (e) {

                        var date = e.date.format("YYYY-MM-DD");

                    });
                    $('#full_payment_date').datepicker({
                        autoclose: true,
                        format: 'yyyy-mm-dd'
                    });

                    $("#full_payment_date").on("dp.change", function (e) {

                        var date = e.date.format("YYYY-MM-DD");

                    });
                    $('#completed_date').datepicker({
                        autoclose: true,
                        format: 'yyyy-mm-dd'
                    });

                    $("#completed_date").on("dp.change", function (e) {

                        var date = e.date.format("YYYY-MM-DD");

                    });
                });
            </script>
@endsection

