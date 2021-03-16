@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cogs float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.maintenance')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('/maintenance') }}">Maintenance</a></li>
    <li class="breadcrumb-item active">Add Maintenance</li>
@endsection

@section('extra_css')
    <!-- bootstrap datepicker -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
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
                    {!! Form::open(['url' => url('/maintenance'), 'method'=>'post', 'id' => 'CreateMaintenance']) !!}

                    <input type="hidden" name="maintenance_id" v-model="maintenance_id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Truck License Plate Number</label>
                                <b style="color: red">*</b>
                                <select id="truck_license_plate_num" name="truck_license_plate_num" class="form-control" required>
                                    <option value="">-- Please Select --</option>
                                </select>
                            </div>
                        </div>
                        {{-- <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('vehicle_id',__('fleet.selectVehicle'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                <select id="vehicle_id" name="vehicle_id" v-model="vehicle_id" v-select2 class="form-control" required>
                                    <option></option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{$vehicle->id}}" @if(old('vehicle_id') == $vehicle->id) selected @endif>{{$vehicle->license_plate}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}
{{--                        <div class="col-md-6">--}}
{{--                            <div class="form-group">--}}
{{--                                <label>KM Reading</label><b style="color: red">*</b>--}}
{{--                                <div class="input-group">--}}
{{--                                    {!! Form::number('km_reading',null,['class'=>'form-control', 'required']) !!}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('inspection_ids', 'Select Inspection', ['class' => 'form-label']) !!}
                                <select id="inspection_ids" name="inspection_ids[]" class="form-control" multiple>
                                    <option></option>
                                    @foreach($vehicle_inspections as $inspection)
                                        <option value="VI-{{$inspection->id}}" v-if="vehicle_id == null || vehicle_id == '{{$inspection->vehicle_id}}'" @if(in_array('VI-'. $inspection->id, old('inspection_ids') ?? [])) selected @endif>VI{{ sprintf('%05d', $inspection->id) }}</option>
                                    @endforeach
                                    @foreach($daily_inspections as $inspection)
                                        <option value="DI-{{$inspection->id}}" v-if="vehicle_id == null || vehicle_id == '{{$inspection->vehicle_id}}'" @if(in_array('DI-'. $inspection->id, old('inspection_ids') ?? [])) selected @endif>DI{{ sprintf('%05d', $inspection->id) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('request_date',__('Request Date'), ['class' => 'form-label']) !!}<b
                                        style="color:red;">*</b>
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('request_date',null,['class'=>'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('truck_broken_date',__('Truck Broken Date'), ['class' => 'form-label']) !!}<b
                                style="color:red;">*</b>
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('truck_broken_date',null,['class'=>'form-control']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Repair Issue</label>
                                <b style="color: red">*</b>
                                <select id="repair_issue" name="repair_issue" class="form-control" required>
                                    <option value="">-- Please Select --</option>
                                </select>
                            </div>
                        </div>
                        {{-- <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('full_payment_date',__('Full Payment Date'), ['class' => 'form-label']) !!}
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('full_payment_date', null,['class'=>'form-control']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('expect_completed_date',__('Expected Completion Date'), ['class' => 'form-label']) !!}
                                <div class='input-group'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('expect_completed_date', null,['class'=>'form-control']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('completed_date',__('Completed Date'), ['class' => 'form-label']) !!}
                                <div class='input-group date'>
                                    <div class="input-group-prepend">
                                     <span class="input-group-text"><span class="fa fa-calendar"></span>
                                     </span>
                                    </div>
                                    {!! Form::text('completed_date', null,['class'=>'form-control']) !!}
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                {{-- {!! Form::label('',__('Status'), ['class' => 'form-label']) !!} --}}
                                <label class="form-label">Status</label>
                                <input type="text" class="form-control" v-model="status" readonly>
                            </div>
                        </div>
                        {{-- <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Amount</label>
                                <input type="text" class="form-control" v-model="total_amount" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Noted</label>
                                {!! Form::textarea('note', null,['class' => 'form-control','rows'=>5]) !!}
                            </div>
                        </div> --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Maintenance Description<b
                                    style="color:red;">*</b></label>
                                {!! Form::textarea('mainten_desc', null,['class' => 'form-control','rows'=>5]) !!}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Completion Note</label>
                                {!! Form::textarea('complet_note', null,['class' => 'form-control','rows'=>5]) !!}
                            </div>
                        </div>

                        <div class="col-md-12">
                            <table class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th width="1%">No</th>
                                    <th width="15%">Vendor</th>
                                    <th width="15%">Repair Item<b style="color:red;">*</b></th>
                                    <th width="15%">Unit Cost</th>
                                    <th width="15%">Number of Unit<b style="color:red;">*</b></th>
                                    <th width="15%">Expense</th>
                                    {{-- <th width="11%">Amount ($)</th>
                                    <th width="20%">Note</th>
                                    <th width="20%">Maintenance Types</th>
                                    <th width="15%">Reference</th> --}}
                                    <th width="15%">Status</th>
                                    <th width="3%">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(item, id) in maintenance_vendors">
                                    <td>@{{ id + 1 }}</td>
                                    <td>
                                        <select v-model="item.vendor_id" v-select2 class="form-control select2-vendor">
                                            <option></option>
                                            @foreach($vendors as $vendor)
                                                <option value="{{$vendor->id}}">{{$vendor->name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input class="form-control" type="number" min="0" v-model="item.amount">
                                    </td>
                                    <td>
                                        <textarea class="form-control" v-model="item.note" rows="1" style="resize: vertical">
                                        </textarea>
                                    </td>
                                    <td>
                                        <select v-model="item.maintenance_type_ids" v-select2 multiple :data-id="id" class="form-control select2-maintenance_type">
                                            <option></option>
                                            @foreach($maintenance_types as $maintenance_type)
                                                <option value="{{$maintenance_type->id}}">{{$maintenance_type->name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <div class="form-control" style="overflow-wrap: break-word; min-height: 55px; color: #999;">
                                            <div class="row" style="position: relative">
                                                <template v-if="item.maintenance_vendor_files && item.maintenance_vendor_files.length">
                                                    <div v-for="(file, index) in item.maintenance_vendor_files" class="rounded-left rounded-right" style="background: rgb(233, 236, 239); margin-right: 2px; margin-top: 2px;  position: relative; z-index: 1;">
                                                        <a :href="file.url" :download="file.file_name" :title="file.file_name">
                                                            @{{ file.file_name }}
                                                        </a>
                                                        &nbsp;
                                                        <span data-toggle="modal" data-target="#myModalRemoveFile" @click="file_id = id; file_index = index" title="Remove File" style="color: red; cursor: pointer;">X</span>
                                                        &nbsp;
                                                    </div>
                                                </template>
                                                <template v-else>
                                                    Select Files
                                                </template>
                                                <div class="btn default btn-file m-0 p-0" style="position: absolute;right: 0;">
                                                    <button type="button" class="btn">
                                                        <i class="fa fa-upload"> </i>
                                                    </button>
                                                    <input type="file"
                                                           name="image"
                                                           :value="null"
                                                           @change="uploadFile(id, $event)">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <select class="form-control status" v-select2 v-model="item.status">
                                            <option></option>
                                            <option value="pending">Under Maintenance</option>
                                            <option value="approved" v-if="{{ checkUserPermission($user_per, 'maintenance-approve') ? 'true' : 'false' }}">Approved</option>
                                            <option value="reject" v-if="{{ checkUserPermission($user_per, 'maintenance-reject') ? 'true' : 'false' }}">Reject</option>
                                        </select>
                                    </td>
                                    <td>
                                        <button class="btn btn-success" type="button" @click="button_add_new = false; saveMaintenanceVendor(id);" :disabled="!button_add_new">Save</button>
                                        <button class="btn btn-danger" type="button" data-toggle="modal" data-target="#myModalRemoveMaintenanceVendor" @click="remove_maintenance_vendor_index = id">Remove</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>@{{ maintenance_vendors.length + 1 }}</td>
                                    <td>
                                        <select v-model="temp.vendor_id" v-select2 class="form-control select2-vendor">
                                            <option></option>
                                            @foreach($vendors as $vendor)
                                                <option value="{{$vendor->id}}">{{$vendor->name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" name="repair_item" id="repair_item">
                                    </td>
                                    <td>
                                        <input class="form-control" type="number" name="unit_cost" id="unit_cost">
                                    </td>
                                    <td>
                                        <input class="form-control" type="number" name="number_of_unit" id="number_of_unit">
                                    </td>
                                    <td>
                                        <input class="form-control" type="number" name="expense" id="expense">
                                    </td>
                                    {{-- <td>
                                        <input class="form-control" type="number" min="0" v-model="temp.amount">
                                    </td>
                                    <td>
                                        <textarea class="form-control" v-model="temp.note" rows="1" style="resize: vertical">
                                        </textarea>
                                    </td>
                                    <td>
                                        <select v-model="temp.maintenance_type_ids" v-select2 multiple class="form-control select2-maintenance_type" data-id="-1">
                                            <option></option>
                                            @foreach($maintenance_types as $maintenance_type)
                                                <option value="{{$maintenance_type->id}}">{{$maintenance_type->name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <div class="form-control" style="overflow-wrap: break-word; min-height: 55px;" :style="{color: !temp.maintenance_vendor_files.length ? '#999' : '#495057'}">
                                            <div class="row" style="position: relative">
                                                <template v-if="temp.maintenance_vendor_files.length">
                                                    <div v-for="(file, index) in temp.maintenance_vendor_files" class="rounded-left rounded-right" style="background: rgb(233, 236, 239); margin-right: 2px; margin-top: 2px; position: relative; z-index: 1;">
                                                        <a :href="file.url" :download="file.file_name" :title="file.file_name">
                                                            @{{ file.file_name }}
                                                        </a>
                                                        &nbsp;
                                                        <span data-toggle="modal" data-target="#myModalRemoveFile" @click="file_id = -1; file_index = index" title="Remove File" style="color: red; cursor: pointer;">X</span>
                                                        &nbsp;
                                                    </div>
                                                </template>
                                                <template v-else>
                                                    Select Files
                                                </template>
                                                <div class="btn default btn-file m-0 p-0" style="position: absolute;right: 0;">
                                                    <button type="button" class="btn">
                                                        <i class="fa fa-upload"> </i>
                                                    </button>
                                                    <input type="file"
                                                           name="image"
                                                           :value="null"
                                                           @change="uploadFile(-1, $event)">
                                                </div>
                                            </div>
                                        </div>
                                    </td> --}}
                                    <td>
                                        <select class="form-control status" v-select2 v-model="temp.status">
                                            <option value="pending">Under Maintenance</option>
                                            <option value="approved" v-if="{{ checkUserPermission($user_per, 'maintenance-approve') ? 'true' : 'false' }}">Approved</option>
                                            <option value="reject" v-if="{{ checkUserPermission($user_per, 'maintenance-reject') ? 'true' : 'false' }}">Reject</option>
                                        </select>
                                    </td>
                                    <td>
                                        <button class="btn btn-success" type="button" @click="button_add_new = false; addMaintenanceVendor();" :disabled="!button_add_new">Add New</button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                            <div id="myModalRemoveFile" class="modal fade" role="dialog">
                                <div class="modal-dialog">
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Remove File</h4>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to Remove File?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-danger" @click="removeFile" data-dismiss="modal">Remove File</button>
                                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="myModalRemoveMaintenanceVendor" class="modal fade" role="dialog">
                                <div class="modal-dialog">
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Remove</h4>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to Remove?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-danger" @click="removeMaintenanceVendor" data-dismiss="modal">Remove</button>
                                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-3">
                            {!! Form::submit('Add Maintenance', ['class' => 'btn btn-success']) !!}&nbsp
                            <a href="{{ url('/maintenance') }}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <!-- bootstrap datepicker -->
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>

    <script>
        let maintenance_vue;
    </script>

    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/maintenance/create.js')) }}"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $(".select2-vendor").select2({placeholder: 'Select Vendor'});
            $(".select2-maintenance_type")
                .select2({placeholder: 'Select Maintenance Types'})
                .on('select2:unselect', function (e) {
                    maintenance_vue.removeMaintenanceType($(this).data('id'), e.params.data.id);
                });
            $("#inspection_ids").select2({placeholder: 'Select Inspection'});
            $("#vehicle_id").select2({placeholder: 'Select Vehicle'});
            $(".status").select2({placeholder: 'Select Status'});
            $('#request_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $('#truck_broken_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $('#full_payment_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $('#expect_completed_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            $('#completed_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });
        });
    </script>
@endsection

