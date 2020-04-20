@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
    <style>
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #007bff00;
            border-color: black;
            padding: 1px 10px;
            color: black;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            margin-right: 5px;
            color: black;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: gray;
        }
    </style>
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
                    </div>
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
                                <td>
                                    <select style="width: 100%" id="reference" name="reference" multiple="multiple" required
                                            class="form-control reference-select2" v-select2>
                                        <option style="border-color: black;background-color: white">test</option>
                                        <option>test1</option>
                                    </select>
                                </td>
                                <td>
                                    <div style="height:0px;overflow:hidden;width: 0px">
                                        <input type="file" id="fileInput" name="fileInput"/>
                                    </div>
                                    <button type="button" class="btn" onclick="chooseFile();">
                                        <i class="fa fa-upload" style="font-size: 24px"> </i>
                                    </button>
                                </td>
                                <td>
                                    <select required class="form-control">
                                        <option>pending</option>
                                        <option>Completed</option>
                                    </select>
                                </td>
                                <td>
                                    <a data-toggle="modal" data-target="#deleteModal">
                                      <button class="btn btn-danger">Remove</button>
                                    </a>
                                </td>
                                <div id="deleteModal" class="modal fade" role="dialog">
                                    <div class="modal-dialog">
                                        <!-- Modal content-->
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Delete</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are sure to delete Vendor?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-danger" type="button" onclick="cancel_delivery">@lang('fleet.cancel')
                                                </button>
                                                <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">@lang('fleet.close')</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </tbody>
                            </table>
                    <div class="row">
                        <div class="col-md-12">
                            {!! Form::submit(__('Save'), ['class' => 'btn btn-success']) !!}
                            <a href="{{ route("work_order.index")}}">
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
                function new_vendor(id)
                {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: '{{url("")}}' + '/prepare_delivery/' + id + '/cancel',
                        type: 'POST',
                        data: {id: id},
                        dataType: 'json',
                    }).done(function () {
                        alert('Create vendor successfully.');
                        location.reload();
                    }).fail(function (e) {
                        console.log(e);
                        alert("Someting weng wrong");
                    });
                }
                function chooseFile() {
                    $("#fileInput").click();
                }
                $(document).ready(function () {
                    $(".reference-select2").select2({
                        placeholder: "Select Reference"
                    });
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

