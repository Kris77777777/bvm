<div class="row form-group">
    <div class="col-md-6">
        <label class="form-label" for="customer">Customer
            <span style="color: red">*</span>
        </label>
        <single-select
                id="customer"
                data-vv-as="@lang('fleet.customer')"
                v-model="customer_id"
                :options="customers"
                label="customer"
                v-validate="'required'"
                @input="getCustomerPhoneNumber"
                name="customer"
                :is-disabled="!id ? false : true"
                placeholder="Select {{ __('fleet.customer') }}"
                track-by="id"
                :custom-label-fields="['name', 'customer_no']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('customer')}} </span>
    </div>

    <div class="col-md-6">
        <label for="phone_number">Phone Number<span style="color: red">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-phone"></i></span>
            </div>
            <input type="text" 
                id="phone_number"
                class="form-control"
                data-vv-as="Phone Number"
                v-model="phone_number"
                name="phone_number"
                disabled
                v-validate="'required|numeric|max:10|min:9'"/>
        </div>

        <span class="text-danger"> @{{errors.first('phone_number')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="booking_date">Booking Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="booking_date"
            v-model="booking_date"
            name="booking_date"
            data-vv-as="Booking Date"
            v-validate="'required'"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            disabled
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('booking_date')}} </span>
        <span class="text-danger"> @{{errors.first('booking_date_error')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="delivery_date">Expect Delivery Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="delivery_date"
            v-model="expected_at"
            name="delivery_date"
            data-vv-as="Delivery Date"
            v-validate="'required'"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('delivery_date')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="vehicle">Vehicle
            <span style="color: red">*</span>
        </label>
        <single-select
                id="vehicle"
                data-vv-as="Vehicle"
                v-model="vehicle_id"
                :options="vehicles"
                label="vehicle"
                v-validate="'required'"
                name="vehicle"
                @input="getVehicleCompartments"
                placeholder="Select Vehicle"
                track-by="id"
                :custom-label-fields="['plate_number']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('vehicle')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="status">Status</label>
        <input id="status"
            class="form-control" 
            v-model="status"
            disabled
            name="status"/>
    </div>

    <!--<div class="col-md-6">
        <label class="form-label" for="expect_delivery_date">Expect Delivery Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="expect_delivery_date"
            v-model="data.expect_delivery_date"
            name="expect_delivery_date"
            data-vv-as="Expect Delivery Date"
            v-validate="'required'"
            value-type="DD-MM-YYYY"
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('expect_delivery_date')}} </span>
    </div>

    <div class="col-md-6">
        <label for="allowance_city_detour">Allowance for City Detour</label>
        <input type="text" 
            id="allowance_city_detour"
            class="form-control"
            data-vv-as="Allowance for City Detour"
            v-model="data.allowance_city_detour"
            name="allowance_city_detour"
            v-validate="'numeric'"/>

        <span class="text-danger"> @{{errors.first('allowance_city_detour')}} </span>
    </div>
 
    <div class="col-md-6">
        <label for="secondary_driver_name">Secondary Driver Name</label>
        <input type="text" 
            id="secondary_driver_name"
            class="form-control"
            data-vv-as="Secondary Driver Name"
            v-model="data.secondary_driver_name"
            name="secondary_driver_name"
            v-validate="'numeric'"/>

        <span class="text-danger"> @{{errors.first('secondary_driver_name')}} </span>
    </div>

    <div class="col-md-6">
        <label for="specific_contact_number">Specific Contact Number</label>
        <input type="text" 
            id="specific_contact_number"
            class="form-control"
            data-vv-as="Specific Contact Number"
            v-model="data.specific_contact_number"
            name="specific_contact_number"
            v-validate="'numeric'"/>

        <span class="text-danger"> @{{errors.first('specific_contact_number')}} </span>
    </div>

    <div class="col-md-6">
        <label for="fuel_mission">Fuel for Mission</label>
        <input type="text" 
            id="fuel_mission"
            class="form-control"
            data-vv-as="Fuel for Mission"
            v-model="data.fuel_mission"
            name="fuel_mission"
            v-validate="'required'"/>

        <span class="text-danger"> @{{errors.first('fuel_mission')}} </span>
    </div> -->

    <!-- <div class="col-md-6">
        <label for="extra_mission_allowance">Extra mission allowance for Secondary Driver</label>
        <input type="text" 
            id="extra_mission_allowance"
            class="form-control"
            data-vv-as="Extra mission allowance for Secondary Driver"
            v-model="data.extra_mission_allowance"
            name="extra_mission_allowance"
            v-validate="'numeric'"/>

        <span class="text-danger"> @{{errors.first('extra_mission_allowance')}} </span>
    </div>

    <div class="col-md-6">
        <label for="specific_offloading_time">Specific Offloading Time</label>
        <input type="text" 
            id="specific_offloading_time"
            class="form-control"
            data-vv-as="Specific Offloading Time"
            v-model="data.specific_offloading_time"
            name="specific_offloading_time"
            v-validate="'numeric'"/>

        <span class="text-danger"> @{{errors.first('specific_offloading_time')}} </span>
    </div> -->

</div>
<div class="row form-group">
    <!-- <div class="col-md-6">
        <label for="plate_number">Truck License Plate Number<span style="color: red">*</span></label>
        <select id="plate_number"
            v-select2
            class="form-control select2"
            data-vv-as="Truck License Plate Number"
            v-model="data.vehicle_id"
            name="plate_number"
            @change="getTruckInfomation"
            v-validate="'required'">
            <option v-for="(vehicle, index) in vehicles" :value="vehicle.id">
                @{{ vehicle.plate_number }}
            </option>
        </select>

        <span class="text-danger"> @{{errors.first('plate_number')}} </span>
    </div>

    <div class="col-md-6">
        <label for="driver">Driver Name</label>
        <input type="text" 
            id="driver"
            class="form-control"
            data-vv-as="Driver Name"
            v-model="data.driver_name"
            name="driver"
            disabled
            v-validate="'required'"/>

        <span class="text-danger"> @{{errors.first('driver')}} </span>
    </div> -->

    

    <!-- <div class="col-md-6">
        <label for="priority">Priority</label>
        <input type="number" 
            id="priority"
            class="form-control"
            data-vv-as="Fuel for Mission"
            v-model="data.priority"
            name="priority"
            v-validate="'required'"/>

        <span class="text-danger"> @{{errors.first('priority')}} </span>
    </div> -->

    <div class="col-md-12">
        <label for="note">Description</label>
        <textarea type="text" 
            id="note"
            min="2"
            class="form-control"
            v-model="note"
            name="note">
        </textarea>
    </div>
</div>

<div class="row form-group">
     <div class="col-md-12 col-sm-12 col-xs-12">
        <h4 for="compartment">Order Informations</h4>
        @include('bookings.compartment')
    </div>
</div>
