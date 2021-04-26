<div class="row form-group">
    <div class="col-md-4">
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
        ></date-picker>

        <span class="text-danger"> @{{errors.first('booking_date')}} </span>
        <span class="text-danger"> @{{errors.first('booking_date_error')}} </span>
    </div>

    <div class="col-md-4">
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
</div>