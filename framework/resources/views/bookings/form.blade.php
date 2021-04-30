<div class="row form-group">
    <div class="col-md-6">
        <label class="form-label" for="booking_date">Booking Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="booking_date"
            v-model="data.booking_date"
            name="booking_date"
            data-vv-as="Booking Date"
            v-validate="'required'"
            value-type="DD-MM-YYYY"
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('booking_date')}} </span>
        <span class="text-danger"> @{{errors.first('booking_date_error')}} </span>
    </div>

    <div class="col-md-6">
        <label for="plate_number">Truck License Plate Number<span style="color: red">*</span></label>
        <input type="text" 
            id="plate_number"
            class="form-control"
            data-vv-as="Truck License Plate Number"
            v-model="data.plate_number"
            name="plate_number"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('plate_number')}} </span>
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
</div>

@include('bookings.dynamic_location')
