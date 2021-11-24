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
                :custom-label-fields="['vehicle_with_amount']"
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
    <div class="col-md-6"></div>
    <div class="col-md-6">
        <p v-for="(product, index) in products">
            <span v-if="product_compartments.length > 0">
                @lang('fleet.total') <span><b>@{{ product.name }}</b></span> :
                <template v-for="total in total_products">
                    <span v-if="total.product_id === product.id"> @{{ total.amount }} L</span>
                </template>
            </span>
        </p>
        <strong> @lang('fleet.total'): <span>@{{ total_seleted_amount }} L</span></strong>
    </div>
</div>
