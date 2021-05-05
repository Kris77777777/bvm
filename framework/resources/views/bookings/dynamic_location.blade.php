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
                        <single-select
                                :id="'location_code' + index"
                                data-vv-as="@lang('fleet.location_code')"
                                v-model="station.station_id"
                                :options="stations"
                                label="station"
                                v-validate="'required'"
                                @input="getInformation(index)"
                                :name="'location_code' + index"
                                :placeholder="'Select {{ __('fleet.location_code') }}'"
                                track-by="id"
                                :custom-label-fields="['location_code']"
                        ></single-select>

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
                        <select :id="'allowance_pump_type' + index"
                            class="form-control"
                            data-vv-as="Allowance Type for Pump"
                            v-model="station.allowance_pump_type"
                            :name="'allowance_pump_type' + index"
                            v-validate="'required'">
                            <option v-for="product in products" :value="product.id">
                                @{{ product.name }}
                            </option>
                        </select>

                        <span class="text-danger"> @{{errors.first('allowance_pump_type' + index)}} </span>
                    </div>

                    <div class="col-md-4">
                        <label :for="'allowance_for_pump' + index">Mission Allowance</label>
                        <input type="text" 
                            :id="'allowance_for_pump' + index"
                            class="form-control"
                            data-vv-as="Mission Allowance"
                            v-model="station.allowance_for_pump"
                            :name="'allowance_for_pump' + index"
                            v-validate="'required|numeric'"/>

                        <span class="text-danger"> @{{errors.first('allowance_for_pump' + index)}} </span>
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