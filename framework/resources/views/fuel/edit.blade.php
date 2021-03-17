@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-history float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.fuel')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("fuel.index")}}">@lang('fleet.fuel')</a></li>
    <li class="breadcrumb-item active"> @lang('fleet.edit_fuel')</li>
@endsection
@section('content')
    <div class="row" id="edit_fuel">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">  @lang('fleet.edit_fuel')</h3>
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
                        <form action="#" method="post" @submit.prevent="submit">
                            {!! Form::hidden('user_id',Auth::user()->id)!!}
                            {{ csrf_field() }}
                            <div class="row card-body">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('vehicle_id',__('fleet.selectVehicle'), ['class' => 'form-label']) !!}<b
                                                style="color: red">*</b>
                                        <select id="vehicle_id" name="vehicle_id" v-select2 v-model="data.vehicle_id" @change="getFuelConsumption" class="form-control" required>
                                            @foreach($vehicles as $vehicle )
                                                <option value="">-</option>
                                                <option value="{{$vehicle->id}}">{{$vehicle->license_plate}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('delivery_id',__('Delivery ID'), ['class' => 'form-label']) !!}<b
                                                style="color: red">*</b>
                                        <select id="delivery_id" name="delivery_id" @change="getTripDistance" v-select2 v-model="data.delivery_id" class="form-control" required>
                                            <option value="">-</option>
                                            <option v-for="delivery in filtered_deliveries" :value="delivery.id">@{{delivery.id}}</option>
                                        </select>
                                    </div>
                                </div>
    
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-xs-5 control-label">Fuel Consumption(L/KM)</label><b style="color: red">*</b>
                                        <div class="col-xs-6">
                                            <input type="text" name="fuel_consumption" v-model="data.fuel_consumption" readonly required class="form-control" placeholder="Enter Fuel Consumption" >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-xs-5 control-label">Trip Distance</label><b style="color: red">*</b>
                                        <div class="col-xs-6">
                                            <input type="text" name="trip_distance" v-model="data.trip_distance" readonly required class="form-control" placeholder="Enter Trip Distance" >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-xs-5 control-label">Pump Required</label><b style="color: red">*</b>
                                        <div class="form-check">
                                            <label class="form-check-label">
                                                <input type="radio" id="underground_tank1" v-model="data.pump_required" class="form-check-input" value="1">Yes
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <label class="form-check-label">
                                                <input type="radio" class="form-check-input" id="underground_tank0" v-model="data.pump_required" value="0">No
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 show" v-if="data.pump_required == 1">
                                    <div class="form-group">
                                        <label>Pump built-in</label><b style="color: red">*</b>
                                        <div class="form-check">
                                            <label class="form-check-label">
                                                <input type="radio" id="pump_build_in_1" class="form-check-input" v-model="data.pump_built_in"
                                                       value="1" disabled>Yes
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <label class="form-check-label">
                                                <input type="radio" class="form-check-input" id="pump_build_in_0" v-model="data.pump_built_in"
                                                       value="0" disabled>No
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 show">
                                    <div class="form-group">
                                        <label id="pump_consumtion">Pump Consumption (DO)</label><b style="color: red">*</b>
                                        <input type="number" v-model="data.pump_consumption" readonly class="form-control">
                                    </div>
                                </div>
    
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Fuel for Mission</label><b style="color: red">*</b>
                                        <input type="text" v-model="data.fuel_for_mission" id="fuel_for_mission" class="form-control">
                                    </div>
                                </div>
    
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-xs-5 control-label">Default Mission Allowance</label><b style="color: red">*</b>
                                        <div class="col-xs-6">
                                            <input type="text" v-model="data.default_mission_allowance"  readonly required class="form-control" placeholder="Enter Fuel Consumption" >
                                        </div>
                                    </div>
                                </div>
    
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-xs-5 control-label">Request Extra Fuel Mission</label>
                                        <div class="col-xs-6">
                                            <input type="text" name="extra_mission_allowance" v-model="data.request_extra_fuel_mission" class="form-control" placeholder="Enter Fuel Consumption" >
                                        </div>
                                    </div>
                                </div>
    
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-xs-5 control-label">Extra Mission Allowance</label>
                                        <div class="col-xs-6">
                                            <input type="text" name="extra_mission_allowance" v-model="data.extra_mission_allowance" class="form-control" placeholder="Enter Fuel Consumption" >
                                        </div>
                                    </div>
                                </div>
    
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-xs-5 control-label">Total Fuel Mission</label>
                                        <div class="col-xs-6">
                                            <input type="text" :value="total_fuel_mission" readonly class="form-control" placeholder="Enter Fuel Consumption" >
                                        </div>
                                    </div>
                                </div>
    
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-xs-5 control-label">Total Mission Allowance</label>
                                        <div class="col-xs-6">
                                            <input type="text" :value="total_mission_allowance" readonly class="form-control" placeholder="Enter Fuel Consumption" >
                                        </div>
                                    </div>
                                </div>
                            
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="col-xs-5 control-label">Noted</label>
                                        <textarea class="form-control" name="noted" v-model="data.noted" rows="5"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    @if(checkUserPermission($user_per, 'fuel-update') && !$data->checked_by && !$data->approved_by)
                                        {!! Form::submit('Update', ['class' => 'btn btn-success']) !!}
                                    @endif
                                    
                                    @if(!$data->checked_by)
                                        <button class="btn btn-primary" type="button" data-target="#checkedModal" data-toggle="modal">Check</button>
                                    @elseif(!$data->approved_by)
                                        <button class="btn btn-success" type="button" data-target="#approveModal" data-toggle="modal">Approve</button>
                                    @endif
                                    
                                    <a href="{{route('fuel.index')}}">&nbsp
                                        <button type="button" class="btn btn-secondary">Back</button>
                                    </a>
                                </div>
                            </div>
                        </form>
{{--                    model--}}
                        @if(!$data->checked_by)
                            <div id="checkedModal" class="modal fade" role="dialog">
                                <div class="modal-dialog">
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Checked</h4>
                                            <button type="button" class="close" data-dismiss="modal">
                                                &times;
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to check this fuel?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ url('fuel/checked/' . $data->id) }}"
                                                  method="post">
                                                @csrf
                                                <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
                                                <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">@lang('fleet.close')</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif(!$data->approved_by)
                            <div id="approveModal" class="modal fade" role="dialog">
                                <div class="modal-dialog">
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Approve</h4>
                                            <button type="button" class="close" data-dismiss="modal">
                                                &times;
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to approve this fuel?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ url('fuel/approve/' . $data->id) }}"
                                                  method="post">
                                                @csrf
                                                <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
                                                <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">@lang('fleet.close')</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
{{--                    model--}}
                </div>
            </div>
        </div>
    </div>
@endsection
@section("script")
    <script type="text/javascript">
        const url = '{{url('')}}';
        const data = @json($data);
        const vehicles = @json($vehicles);
        const deliveries=@json($deliveries);
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/fuel/edit.js')) }}"></script>
    <script>
        $("#vehicle_id").select2({placeholder: 'Select Vehicle'});
        $("#delivery_id").select2({placeholder: 'Select Delivery ID'});
    </script>
     <script>
         $(document).ready(function () {
             // $('.show').hide();
             // $('#underground_tank0').click(function () {
             //     $('.show').hide();
             // });
             // $('#underground_tank1').click(function () {
             //     $('.show').show();
             // });
             // $('#pump_build_in_1').click(function () {
             //     $('#pump_consumtion').html("Pump Consumption (DO)");
             // });
             //
             // $('#pump_build_in_0').click(function () {
             //
             //     $('#pump_consumtion').html("Pump Consumption  (EA 92)")
             // });
         });
    </script>
@endsection