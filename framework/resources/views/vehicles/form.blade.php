<div class="row form-group">
    <div class="col-md-12">
        <label for="vehicle_type">Vehicle Type <span style="color: red">*</span></label>
        <select id="vehicle_type" name="vehicle_type" class="form-control" 
                style="width: 100%" required v-model="data.vehicle_type">
            <option value="tanker_truck">Tanker Truck</option>
            <option value="prime_mover">Prime Mover</option>
        </select>
    </div>
</div>

<div class="row form-group" 
    v-if="data.vehicle_type"
    :class="{'has-error' : errors.first('image')}">
    <div class="col-md-12">
        <label class="control-label">
            Image
        </label>
        <single-image-uploader
            :error="error"
            label="Thumbnail"
            size="{{ mediaSize('thumbnail', 'size') }}"
            ph="{{ mediaSize('thumbnail', 'ph') }}"
            pw="{{ mediaSize('thumbnail', 'pw') }}"
            default-image="{{ asset('img/vehicle.jpeg') }}"
            :image="image"
            v-model="data.image"
        ></single-image-uploader>

        <span class="help-block d-block">@{{ errors.first('image') }}</span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="brand">Brand Name<span style="color: red">*</span></label>
        <input type="text" 
            id="brand"
            class="form-control"
            data-vv-as="Brand Name"
            v-model="data.brand"
            name="brand"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('brand')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="model">Model Name<span style="color: red">*</span></label>
        <input type="text" 
            id="model"
            class="form-control"
            data-vv-as="Model Name"
            v-model="data.model"
            name="model"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('model')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="vehicle_made_year">Vehicle Manufacturing Year<span style="color: red">*</span></label>
        <input type="text" 
            id="vehicle_made_year"
            class="form-control"
            data-vv-as="Vehicle Manufacturing Year"
            v-model="data.vehicle_made_year"
            name="vehicle_made_year"
            v-validate="'required|date_format:yyyy'"/>

        <span class="text-danger"> @{{errors.first('vehicle_made_year')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="vehicle_registration_id">Vehicle Registration ID<span style="color: red">*</span></label>
        <input type="text" 
            id="vehicle_registration_id"
            class="form-control"
            data-vv-as="Vehicle Registration ID"
            v-model="data.vehicle_registration_id"
            name="vehicle_registration_id"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('vehicle_registration_id')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="frame_number">Chassis/Frame Number<span style="color: red">*</span></label>
        <input type="text" 
            id="frame_number"
            class="form-control"
            data-vv-as="Chassis/Frame Number"
            v-model="data.frame_number"
            name="frame_number"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('frame_number')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="engine_number">Engine Number<span style="color: red">*</span></label>
        <input type="text" 
            id="engine_number"
            class="form-control"
            data-vv-as="Engine Number"
            v-model="data.engine_number"
            name="engine_number"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('engine_number')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="vehicle_weight">Vehicle Weight<span style="color: red">*</span></label>
        <input type="text" 
            id="vehicle_weight"
            class="form-control"
            data-vv-as="Vehicle Weight"
            v-model="data.vehicle_weight"
            name="vehicle_weight"
            v-validate="'required|numeric'"/>

        <span class="text-danger"> @{{errors.first('vehicle_weight')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="vehicle_weight">Gross Weight<span style="color: red">*</span></label>
        <input type="text" 
            id="gross_weight"
            class="form-control"
            data-vv-as="Gross Weight"
            v-model="data.gross_weight"
            name="gross_weight"
            v-validate="'required|numeric'"/>

        <span class="text-danger"> @{{errors.first('gross_weight')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label class="form-label" for="inspection_date">
            Vehicle Calibration Inspection Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            v-model="data.inspection_date"
            name="inspection_date"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            v-validate="'required'"
            data-vv-as="Vehicle Calibration Inspection Date"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('inspection_date')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label class="form-label" for="inspection_expiry_date">
            Vehicle Calibration Inspection Expiry Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            v-model="data.inspection_expiry_date"
            name="inspection_expiry_date"
            data-vv-as="Vehicle Calibration Inspection Expiry Date"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            v-validate="'required'"
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('inspection_date_error')}} </span>
        <span class="text-danger"> @{{errors.first('inspection_expiry_date')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="plate_number">License Plate Number<span style="color: red">*</span></label>
        <input type="text" 
            id="plate_number"
            class="form-control"
            data-vv-as="License Plate Number"
            v-model="data.plate_number"
            name="plate_number"
            v-validate="'required|alpha_dash'"/>

        <span class="text-danger"> @{{errors.first('plate_number')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="maximum_delivery_distance">Maximum Delivery Distance<span style="color: red">*</span></label>
        <input type="text" 
            id="maximum_delivery_distance"
            class="form-control"
            data-vv-as="Maximum Delivery Distance"
            v-model="data.maximum_delivery_distance"
            name="maximum_delivery_distance"
            v-validate="'required|numeric'"/>

        <span class="text-danger"> @{{errors.first('maximum_delivery_distance')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label class="form-label" for="transportation_date">
            Transportation Calibration Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            v-model="data.transportation_date"
            name="transportation_date"
            data-vv-as="Transportation Calibration Date"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            v-validate="'required'"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('transportation_date')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label class="form-label" for="transportation_expiry_date">
            Transportation Calibration Expiry Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            v-model="data.transportation_expiry_date"
            name="transportation_expiry_date"
            data-vv-as="Transportation Calibration Expiry Date"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            v-validate="'required'"
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('transportation_date_error')}} </span>
        <span class="text-danger"> @{{errors.first('transportation_expiry_date')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label class="form-label" for="road_tax_payment_date">
            Vehicle Road Tax Payment Year
            <span style="color: red">*</span>
        </label>
        <input type="text"
            id="road_tax_payment_date"
            class="form-control"
            data-vv-as="Vehicle Road Tax Payment Year"
            v-model="data.road_tax_payment_date"
            name="road_tax_payment_date"
            v-validate="'required|date_format:yyyy'"/>

        <span class="text-danger"> @{{errors.first('road_tax_payment_date')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="fuel_transport_vehicle_id">Fuel Transportation Vehicle ID Number<span style="color: red">*</span></label>
        <input type="text" 
            id="fuel_transport_vehicle_id"
            class="form-control"
            data-vv-as="Fuel Transportation Vehicle ID Number"
            v-model="data.fuel_transport_vehicle_id"
            name="fuel_transport_vehicle_id"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('fuel_transport_vehicle_id')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label class="form-label" for="fuel_vehicle_transport_issue_date">
            Fuel Vehicle Transportation ID Issue Year
            <span style="color: red">*</span>
        </label>
        <input type="text"
            id="fuel_vehicle_transport_issue_date"
            class="form-control"
            data-vv-as="Fuel Vehicle Transportation ID Issue Year"
            v-model="data.fuel_vehicle_transport_issue_date"
            name="fuel_vehicle_transport_issue_date"
            v-validate="'required|date_format:yyyy'"/>

        <span class="text-danger"> @{{errors.first('fuel_vehicle_transport_issue_date')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="pump_built_in">Pump Built-in<span style="color:red">*</span></label><br>
        <input type="radio" 
                name="pump_built_in" 
                id="pump_built_in"
                v-model="data.pump_built_in" 
                class="flat-red" 
                value="1"
                checked> <label for="yes">Yes</label>&nbsp;
        <input type="radio" 
                name="pump_built_in" 
                id="pump_built_in"
                v-model="data.pump_built_in" 
                class="flat-red"
                value="0"> <label for="no">No</label>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="service_status">Servicing Status<span style="color:red">*</span></label><br>
        <input type="radio" 
                name="service_status" 
                id="service_status"
                v-model="data.service_status" 
                class="flat-red" 
                value="active"
                checked> <label for="male">Active</label>&nbsp;
        <input type="radio" 
                name="service_status" 
                id="service_status"
                v-model="data.service_status" 
                class="flat-red"
                value="disposed"> <label for="female">Disposed</label>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type == 'prime_mover'">
        <label for="semitrailer_model">Semitrailer Model<span style="color: red">*</span></label>
        <input type="text" 
            id="semitrailer_model"
            class="form-control"
            data-vv-as="Semitrailer Model"
            v-model="data.semitrailer_model"
            name="semitrailer_model"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('semitrailer_model')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type == 'prime_mover'">
        <span>
            <label for="semitrailer_brand">Semitrailer Brand<span style="color: red">*</span></label>
            <input type="text" 
                id="semitrailer_brand"
                class="form-control"
                data-vv-as="Semitrailer Brand"
                v-model="data.semitrailer_brand"
                name="semitrailer_brand"
                v-validate="'required|alpha_num'"/>

            <span class="text-danger"> @{{errors.first('semitrailer_brand')}} </span>
        </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type == 'prime_mover'">
        <span>
            <label for="semitrailer_plate_number">Semitrailer Plate Number<span style="color: red">*</span></label>
            <input type="text" 
                id="semitrailer_plate_number"
                class="form-control"
                data-vv-as="Semitrailer Plate Number"
                v-model="data.semitrailer_plate_number"
                name="semitrailer_plate_number"
                v-validate="'required|alpha_num'"/>
        </span>

        <span class="text-danger"> @{{errors.first('semitrailer_plate_number')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type == 'prime_mover'">
        <span>
        <label class="form-label" for="semitrailer_made_year">
            Semitrailer Manufacturing Year
            <span style="color: red">*</span>
        </label>
        <input type="text" 
            id="semitrailer_made_year"
            class="form-control"
            data-vv-as="Semitrailer Manufacturing Year"
            v-model="data.semitrailer_made_year"
            name="semitrailer_made_year"
            v-validate="'required|date_format:yyyy'"/>
        </span>

        <span class="text-danger"> @{{errors.first('semitrailer_made_year')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type == 'prime_mover'">
        <label class="form-label" for="semitrailer_calibration_date">
            Semitrailer Calibration Date
        </label>
        <br/>
        <date-picker
            id="semitrailer_calibration_date"
            v-model="data.semitrailer_calibration_date"
            name="semitrailer_calibration_date"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
        ></date-picker>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type == 'prime_mover'">
        <label class="form-label" for="semitrailer_calibration_expiry_date">
            Semitrailer Calibration Expiry Date
        </label>
        <br/>
        <date-picker
            id="semitrailer_calibration_expiry_date"
            v-model="data.semitrailer_calibration_expiry_date"
            name="semitrailer_calibration_expiry_date"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('semitrailer_calibration_date_error')}} </span>
        <span class="text-danger"> @{{errors.first('semitrailer_calibration_expiry_date')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type == 'prime_mover'">
        <span>
            <label for="semitrailer_vin">Semitrailer VIN<span style="color: red">*</span></label>
            <input type="text" 
                id="semitrailer_vin"
                class="form-control"
                data-vv-as="Semitrailer VIN"
                v-model="data.semitrailer_vin"
                name="semitrailer_vin"
                v-validate="'required|alpha_num'"/>
        </span>

        <span class="text-danger"> @{{errors.first('semitrailer_vin')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="fuel_consumption_rate">Fuel Consumption Rate/km<span style="color: red">*</span></label>
        <input type="text" 
            id="fuel_consumption_rate"
            class="form-control"
            data-vv-as="Fuel Consumption Rate/km"
            v-model="data.fuel_consumption_rate"
            name="fuel_consumption_rate"
            v-validate="'required|decimal'"/>

        <span class="text-danger"> @{{errors.first('fuel_consumption_rate')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="mileage">Mileage
            <span style="color:red">*</span>
        </label>
        <input type="text" 
            id="mileage"
            class="form-control"
            data-vv-as="Mileage"
            v-model="data.mileage"
            name="mileage"
            v-validate="'required|decimal:2|max:10'"/>

        <span class="text-danger"> @{{errors.first('mileage')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label class="form-label" for="insurance_policy_issue_date">
            Insurance Policy Issue Year
            <span style="color: red">*</span>
        </label>
        <input type="text" 
            id="insurance_policy_issue_date"
            class="form-control"
            data-vv-as="Insurance Policy Issue Year"
            v-model="data.insurance_policy_issue_date"
            name="insurance_policy_issue_date"
            v-validate="'required|date_format:yyyy'"/>

        <span class="text-danger"> @{{errors.first('insurance_policy_issue_date')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="schedule_inspection_interval">Scheduled Inspection Interval (Mile)<span style="color: red">*</span></label>
        <input type="text" 
            id="schedule_inspection_interval"
            class="form-control"
            data-vv-as="Scheduled Inspection Interval"
            v-model="data.schedule_inspection_interval"
            name="schedule_inspection_interval"
            v-validate="'required|numeric'"/>

        <span class="text-danger"> @{{errors.first('schedule_inspection_interval')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label for="next_schedule_inspection_mile">Next Scheduled Inspection Mileage</label>
        <input type="text" 
            id="next_schedule_inspection_mile"
            class="form-control"
            data-vv-as="Scheduled Inspection Interval"
            v-model="data.next_schedule_inspection_mile"
            name="next_schedule_inspection_mile"
            disabled
            v-validate="'required|numeric'"/>

        <span class="text-danger"> @{{errors.first('next_schedule_inspection_mile')}} </span>
    </div>

    <div class="col-md-6" v-if="data.vehicle_type">
        <label class="form-label" for="vehicle_reference">Vehicle Reference
            <span style="color: red" v-if="!data.id">*</span>
        </label>
        <br>
            <input type="file"
                id="vehicle_reference"
                v-validate="data.id ? 'ext:jpeg,jpg,png,pdf' : 'ext:jpeg,jpg,png,pdf|required'"
                accept=".png, .jpg, .jpeg, .pdf"
                data-vv-as="Vehicle Reference"
                ref="choosefile"
                name="vehicle_reference"
                class="form-control"
                @change="uploadImage"/>

        <span class="text-danger small">** Notice: File must be .jpg, .png, .jpeg, .pdf</span>
        <br/>
        <span class="text-danger"> @{{errors.first('vehicle_reference')}} </span>
    </div>
    <div class="col-md-8 mt-5" v-if="data.vehicle_type && is_pdf">
        <iframe 
            :src="data.vehicle_reference ? data.vehicle_reference : vehicle_reference" 
            type="application/pdf" 
            style="width:100%; height:500px;" 
            frameborder="0">
        </iframe>
    </div>

    <div class="col-md-4 mt-5" v-if="data.vehicle_type && !is_pdf">
        <img :src="data.vehicle_reference ? data.vehicle_reference : vehicle_reference" 
            width="100%"
            v-if="vehicle_reference || data.vehicle_reference"/>
    </div>
</div>