@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .custom .nav-link.active {
            background-color:#3CB371 !important;
            color: inherit;
        }
    </style>
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url('/maintenance') }}"> @lang('fleet.maintenance') </a></li>
    <li class="breadcrumb-item active">@lang('fleet.edit_maintenance')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.edit_maintenance')</h3>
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
                    <div class="nav-tabs-custom">
                        <ul class="nav nav-pills custom">
                            <li class="nav-item"><a class="nav-link active" href="#info-tab"
                                                    data-toggle="tab"> @lang('fleet.general_info') <i
                                            class="fa"></i></a></li>
                            <li class="nav-item"><a class="nav-link" href="#maintenance_type"
                                                    data-toggle="tab">Maintenance Type <i
                                            class="fa"></i></a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane active" id="info-tab">
                            <p>The<b style="color:red;">*</b> field are required</p>
                            {!! Form::open(['url' => url('/maintenance/'.$data->id), 'method'=>'patch', 'id' => "EditMaintenance", 'v-cloak']) !!}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('vehicle_id',__('fleet.selectVehicle'), ['class' => 'form-label']) !!}
                                        <b
                                                style="color: red">*</b>
                                        <select id="vehicle_id" name="vehicle_id" class="form-control" required>
                                            <option></option>
                                            @foreach($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}"
                                                        @if(old('vehicle_id') ?? $data->vehicle_id == $vehicle->id) selected @endif>{{$vehicle->license_plate}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>KM Reading</label><b style="color: red">*</b>
                                        <div class="input-group">
                                            {!! Form::number('km_reading', $data->km_reading, ['class'=>'form-control']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('request_date',__('Request Date'), ['class' => 'form-label']) !!}
                                        <b
                                                style="color:red;">*</b>
                                        <div class='input-group'>
                                            <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                            </div>
                                            {!! Form::text('request_date', $data->request_date,['class'=>'form-control','required']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('truck_broken_date',__('Truck Broken Date'), ['class' => 'form-label']) !!}
                                        <b
                                                style="color:red;">*</b>
                                        <div class='input-group'>
                                            <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                            </div>
                                            {!! Form::text('truck_broken_date', $data->truck_broken_date,['class'=>'form-control','required']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('full_payment_date',__('Full Payment Date'), ['class' => 'form-label']) !!}
                                        <div class='input-group'>
                                            <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                            </div>
                                            {!! Form::text('full_payment_date', $data->full_payment_date,['class'=>'form-control']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('completed_date',__('Completed Date'), ['class' => 'form-label']) !!}
                                        <div class='input-group'>
                                            <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                            </div>
                                            {!! Form::text('completed_date', $data->completed_date,['class'=>'form-control']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('',__('Status'), ['class' => 'form-label']) !!}
                                        <select id="status" name="status" class="form-control">
                                            <option value="pending"
                                                    @if(old('status') ?? $data->status == 'pending') selected @endif>
                                                Pending
                                            </option>
                                            <option value="completed"
                                                    @if(old('status') ?? $data->status == 'completed') selected @endif>
                                                Completed
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Total Amount</label>
                                        <input type="text" class="form-control" name="amount" readonly>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Noted</label>
                                        {!! Form::textarea('note', $data->note,['class' => 'form-control','rows'=>5]) !!}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Vendor</th>
                                        <th width="115px">Amount ($)</th>
                                        <th>Note</th>
                                        <th>Reference</th>
                                        <th>Upload</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>vendor</td>
                                        <td>100</td>
                                        <td>This is content</td>
                                        <td><select id="reference" name="reference" multiple="multiple"
                                                    class="form-control reference-select2" v-select2>
                                                <option style="border-color: black;background-color: white">test
                                                </option>
                                                <option>test1</option>
                                            </select>
                                        </td>
                                        <td>
                                            <div style="height:0px;overflow:hidden;width: 0px">
                                                <input type="file" id="fileInput" name="fileInput"/>
                                            </div>
                                            <button type="button" class="btn" onclick="chooseFile();"><i
                                                        class="fa fa-upload"
                                                        style="font-size: 24px"> </i>
                                            </button>
                                        </td>
                                        <td>
                                            <select class="form-control">
                                                <option>pending</option>
                                                <option>Partial Approved</option>
                                                <option>Approved</option>
                                            </select>
                                        </td>
                                        <td>
                                            <button class="btn btn-danger">Remove</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>@{{ maintenance_vendors.length + 1 }}</td>
                                        <td>
                                            <select id="vendor_id" v-model="temp.vendor_id" v-select2
                                                    class="form-control">
                                                <option></option>
                                                @foreach($vendors as $vendor)
                                                    <option value="{{$vendor->id}}">{{$vendor->name}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input class="form-control" type="text" v-model="temp.amount">
                                        </td>
                                        <td>
                                        <textarea class="form-control" v-model="temp.note" rows="1"
                                                  style="resize: vertical">
                                        </textarea>
                                        </td>
                                        <td>
                                            <div class="form-control" style="overflow-wrap: break-word;"
                                                 :style="{color: !temp.files.length ? '#999' : '#495057'}">
                                                @{{ !temp.files.length ? 'Select files' : 'Files' }}
                                            </div>
                                        </td>
                                        <td>
                                            <div style="height:0px;overflow:hidden;width: 0px">
                                                <input type="file" id="fileInput" name="fileInput"/>
                                            </div>
                                            <button type="button" class="btn" onclick="chooseFile();"><i
                                                        class="fa fa-upload"
                                                        style="font-size: 24px"> </i>
                                            </button>
                                        </td>
                                        <td>
                                            <select class="form-control">
                                                <option>pending</option>
                                                <option>Partial Approved</option>
                                                <option>Approved</option>
                                            </select>
                                        </td>
                                        <td>
                                            <button class="btn btn-success">Add New</button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    {!! Form::submit('Update', ['class' => 'btn btn-warning']) !!}
                                    <a href="{{url("/maintenance")}}">
                                        <button type="button" class="btn btn-secondary">Back</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane active" id="maintenance_type">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Name</th>
                                    <th>Icon</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($maintenance_types as $index => $maintenance_types)
                                    <tr>
                                        <td>{{$index+1}}</td>
                                        <td>{{$maintenance_types->location_code}} </td>
                                        <td>{{$maintenance_types->client_no}}</td>
                                        <td>{{$maintenance_types->client_no_shortcut}}</td>
                                        <td>{{$maintenance_types->sub_client ?? null }}</td>
                                        <td>{{$location->province->name ?? null}}</td>
                                        <td><a href="{{url('/customers/location/'.$location->id.'/edit')}}" ​>
                                                <i id="edit" class="fa fa-edit" style="font-size:18px;"></i></a>
                                            <i>|</i>&nbsp;
                                            <a data-id="{{$location->id}}" data-toggle="modal"
                                               data-target="#myModal{{$location->id}}">
                                                <i class="fa fa-trash" aria-hidden="true"
                                                   style="color: #dd4b39;font-size:18px"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <div id="myModal{{$location->id}}" class="modal fade" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">@lang('fleet.delete')</h4>
                                                    <button type="button" class="close" data-dismiss="modal">
                                                        &times;
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>@lang('fleet.confirm_delete')</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button id="btn_delete" class="btn btn-danger delete-btn"
                                                            type="button"
                                                            data-id="{{$location->id}}"
                                                            data-recordid="{{$location->id}}">@lang('fleet.delete')
                                                    </button>
                                                    <button type="button" class="btn btn-default"
                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                @endforeach
                                </tbody>
                            </table>

                            <a href="{{ url('customers/'.$data->id.'/location')}}" class="btn btn-success">
                                <i class="fa fa-plus-square" style="font-size:18px;"></i> Add New
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section("script")
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <!-- bootstrap datepicker -->
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>

    <script>
        const id = {{$data->id}};
        const maintenance_vendors = @json($maintenance_vendors);
    </script>

    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/maintenance/edit.js')) }}"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $("#vehicle_id").select2({placeholder: 'Select Vehicle'});
            $('#request_date').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $('#truck_broken_date').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $('#full_payment_date').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $('#completed_date').datepicker({
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $("#vendor_id").select2({placeholder: 'Select Vendor'});
        });
    </script>
@endsection





