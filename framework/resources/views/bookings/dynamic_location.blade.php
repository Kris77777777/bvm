<div class="row form-group">
    <div class="col-md-12">
        <div class="card" v-for="(station, index) in data.booking_stations">
            <div class="card-header">
                <h4 class="card-title">@lang('fleet.stations')
                    <span class="pull-right">
                        <a href="#"
                            v-if="index > 0"
                            @click="removeStation(index)">
                            <i class="fa fa-remove"></i>
                        </a>
                    </span>
                </h4>
            </div>
            <div class="card-body">
                <div class="row form-group">
                    <div class="col-md-4">
                        <label :for="'location_code' + index">@lang('fleet.location_code')<span style="color: red">*</span></label>
                        <select 
                            v-select2
                            :id="'location_code' + index"
                            class="form-control select2"
                            data-vv-as="@lang('fleet.location_code')"
                            v-model="station.station_id"
                            v-validate="'required'"
                            @change="getInformation(index)"
                            :name="'location_code' + index">
                            <option value="">-- Select @lang('fleet.location_code') --</option>
                            <option :value="station.id" 
                                v-if="isExist(index, station.id)"
                                v-for="station in stations">
                                @{{ station.location_code }}
                            </option>
                        </select>

                        <span class="text-danger"> @{{errors.first('station' + index)}} </span>
                    </div>

                    <div class="col-md-4">
                        <label :for="'customer' + index">Customer Name</label>
                        <input type="text" 
                            :id="'customer' + index"
                            class="form-control"
                            data-vv-as="Customer Name"
                            v-model="station.customer_name"
                            :name="'customer' + index"
                            disabled
                            v-validate="'required'"/>

                        <span class="text-danger"> @{{errors.first('customer' + index)}} </span>
                    </div>

                    <div class="col-md-4">
                        <label :for="'customer' + index">Customer Name</label>
                        <input type="text" 
                            :id="'customer' + index"
                            class="form-control"
                            data-vv-as="Customer Name"
                            v-model="station.customer_name"
                            :name="'customer' + index"
                            disabled
                            v-validate="'required'"/>

                        <span class="text-danger"> @{{errors.first('customer' + index)}} </span>
                    </div>

                    <div class="col-md-4">
                        <label :for="'station' + index">Station Name</label>
                        <input type="text" 
                            :id="'station' + index"
                            class="form-control"
                            data-vv-as="Station Name"
                            v-model="station.station_name"
                            :name="'station' + index"
                            disabled
                            v-validate="'required'"/>

                        <span class="text-danger"> @{{errors.first('station' + index)}} </span>
                    </div>

                    <div class="col-md-4">
                        <label :for="'driver' + index">Driver Name</label>
                        <input type="text" 
                            :id="'driver' + index"
                            class="form-control"
                            data-vv-as="Driver Name"
                            v-model="station.driver_name"
                            :name="'driver' + index"
                            disabled
                            v-validate="'required'"/>

                        <span class="text-danger"> @{{errors.first('driver' + index)}} </span>
                    </div>

                    <div class="col-md-4">
                        <label :for="'distance' + index">Distance</label>
                        <input type="text" 
                            :id="'distance' + index"
                            class="form-control"
                            data-vv-as="Distance"
                            v-model="station.distance"
                            :name="'distance' + index"
                            disabled
                            v-validate="'required'"/>

                        <span class="text-danger"> @{{errors.first('distance' + index)}} </span>
                    </div>

                    <div class="col-md-4">
                        <label :for="'fuel_mission' + index">Fuel for Mission</label>
                        <input type="text" 
                            :id="'fuel_mission' + index"
                            class="form-control"
                            data-vv-as="Fuel for Mission"
                            v-model="station.fuel_mission"
                            :name="'fuel_mission' + index"
                            disabled
                            v-validate="'required'"/>

                        <span class="text-danger"> @{{errors.first('fuel_mission' + index)}} </span>
                    </div>

                    <div class="col-md-4">
                        <label :for="'mission_allowance' + index">Mission Allowance</label>
                        <input type="text" 
                            :id="'mission_allowance' + index"
                            class="form-control"
                            data-vv-as="Mission Allowance"
                            v-model="station.mission_allowance"
                            :name="'mission_allowance' + index"
                            disabled
                            v-validate="'required'"/>

                        <span class="text-danger"> @{{errors.first('mission_allowance' + index)}} </span>
                    </div>

                    <div class="col-md-4">
                        <label :for="'allowance_pump_type' + index">Allowance Type for Pump</label>
                        <input type="text" 
                            :id="'allowance_pump_type' + index"
                            class="form-control"
                            data-vv-as="Allowance Type for Pump"
                            v-model="station.allowance_pump_type"
                            :name="'allowance_pump_type' + index"
                            disabled
                            v-validate="'required'"/>

                        <span class="text-danger"> @{{errors.first('allowance_pump_type' + index)}} </span>
                    </div>
                </div>
            </div>
        </div>
        <button class="btn btn-success"
            v-if="data.booking_stations.length < stations.length"
            type="button"
            @click="addStation">
            <i class="fa fa-plus"></i>
        </button>
    </div>
</div>