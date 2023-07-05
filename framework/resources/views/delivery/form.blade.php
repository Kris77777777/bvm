
<div class="row">
    <div class="col-md-6">
        <label class="form-label" for="vehicle">Vehicle
            <span style="color: red">*</span>
        </label>
        <single-select
            id="vehicle"
            data-vv-as="Vehicle"
            v-model="data.vehicle_id"
            :options="vehicles"
            label="vehicle"
            name="vehicle"
            v-validate="'required'"
            placeholder="Select Vehicle"
            track-by="id"
            :custom-label-fields="['vehicle_model']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('vehicle')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="driver">Driver
            <span style="color: red">*</span>
        </label>
        <single-select
                id="driver"
                data-vv-as="Driver"
                v-model="data.driver_id"
                :options="drivers"
                label="driver"
                v-validate="'required'"
                name="driver"
                placeholder="Select Driver"
                track-by="id"
                :custom-label-fields="['name']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('driver')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="delivery_date">Delivery Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="delivery_date"
            v-model="data.delivery_date"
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
        <label class="form-label" for="direction">Main Road
        </label>
        <single-select
            id="direction"
            data-vv-as="Main Road"
            v-model="data.direction_id"
            :options="directions"
            label="direction"
            name="direction"
            placeholder="Select Main Road"
            track-by="id"
            :custom-label-fields="['name']"
        ></single-select>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="expect_complete_delivery_date">Expect Completed Delivery Date
        </label>
        <br/>
        <date-picker
            id="expect_complete_delivery_date"
            v-model="data.expect_complete_delivery_date"
            name="expect_complete_delivery_date"
            data-vv-as="Expect Completed Delivery Date"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            :disabled-date="disableDate"
        ></date-picker>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="expect_return_date">Expect Return Date</label>
        <br/>
        <date-picker
            id="expect_return_date"
            v-model="data.expect_return_date"
            name="expect_return_date"
            data-vv-as="Expect Return Date"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            :disabled-date="disableDate"
        ></date-picker>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="second_driver">Second Driver
        </label>
        <single-select
            id="second_driver"
            data-vv-as="Second Driver"
            v-model="data.second_driver_id"
            :options="second_drivers"
            label="driver"
            name="second_driver"
            placeholder="Select Second Driver"
            track-by="id"
            :custom-label-fields="['name']"
        ></single-select>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="second_driver_mission_allowance">Second Driver Mission Allowance</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    ៛
                </span>
            </div>
            <input type="text" 
                id="second_driver_mission_allowance"
                class="form-control"
                data-vv-as="Second Driver Mission Allowance"
                v-model="data.second_driver_mission_allowance"
                name="second_driver_mission_allowance"
                v-validate="'decimal'">

        </div>

        <span class="text-danger"> @{{errors.first('second_driver_mission_allowance')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="additional_km">Additional Kilometer</label>
        <input type="number" 
                id="additional_km"
                class="form-control"
                data-vv-as="Additional Kilometer"
                v-model="data.additional_km"
                name="additional_km"
                v-validate="'required'">
        
        <span class="text-danger" v-if="errors.first('additional_km')"> The field must be 0 default if no additional kilometer to be added. </span>
    </div>
    
    <div class="col-md-6">
        <label class="form-label" for="additional_fuel_for_mission">Additional Fuel for Mission</label>
        <input type="number" 
                id="additional_fuel_for_mission"
                class="form-control"
                data-vv-as="Additional Fuel for Mission"
                v-model="data.additional_fuel_for_mission"
                min="0"
                name="additional_fuel_for_mission"
                v-validate="'numeric'">

        <span class="text-danger"> @{{errors.first('additional_fuel_for_mission')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="fuel_for_mission">Fuel for Mission</label>
        <input type="number" 
                id="fuel_for_mission"
                class="form-control"
                data-vv-as="Fuel for Mission"
                v-model="data.fuel_for_mission"
                min="0"
                name="fuel_for_mission"
                v-validate="'numeric'"
                disabled>

        <span class="text-danger"> @{{errors.first('fuel_for_mission')}} </span>
    </div>
    
    <div class="col-md-6">
        <label class="form-label" for="fuel_for_in_city">Fuel for In-city</label>
        <input type="number" 
                id="fuel_for_in_city"
                class="form-control"
                data-vv-as="Fuel for In-city"
                v-model="data.fuel_for_in_city"
                min="0"
                name="fuel_for_in_city"
                v-validate="'numeric'">

        <span class="text-danger"> @{{errors.first('fuel_for_in_city')}} </span>
    </div>
    
    <div class="col-md-6">
        <label class="form-label" for="fuel_for_pumping">Fuel for Pumping</label>
        <input type="number" 
                id="fuel_for_pumping"
                class="form-control"
                data-vv-as="Fuel for Pumping"
                v-model="data.fuel_for_pumping"
                min="0"
                name="fuel_for_pumping"
                v-validate="'numeric'">

        <span class="text-danger"> @{{errors.first('fuel_for_pumping')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="product">Product
            <span style="color: red" v-if="total_fuel_mission > 0">*</span>
        </label>
        <single-select
            id="product"
            data-vv-as="Product"
            v-model="data.product_id"
            :options="products"
            label="product"
            name="product"
            placeholder="Select Product"
            track-by="id"
            v-validate="total_fuel_mission > 0 ? 'required' : ''"
            :custom-label-fields="['name']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('product')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="mission_allowance">Mission Allowance</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    ៛
                </span>
            </div>
            <input type="text" v-if="selected_orders.length > 0"
                id="mission_allowance"
                class="form-control"
                data-vv-as="Mission Allowance"
                v-model="data.mission_allowance"
                name="mission_allowance"
                v-validate="'decimal'"
                disabled>
            <input type="text" v-if="selected_orders.length == 0"
                id="mission_allowance"
                class="form-control"
                data-vv-as="Mission Allowance"
                v-model="data.mission_allowance"
                name="mission_allowance"
                v-validate="'decimal'">
        </div>

        <span class="text-danger"> @{{errors.first('mission_allowance')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="additional_mission_allowance">Additional Mission Allowance</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    ៛
                </span>
            </div>
            <input type="text" 
                id="additional_mission_allowance"
                class="form-control"
                data-vv-as="Additional Mission Allowance"
                v-model="data.additional_mission_allowance"
                name="additional_mission_allowance"
                v-validate="'decimal'">
        </div>

        <span class="text-danger"> @{{errors.first('additional_mission_allowance')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="trip_order">Trip Order</label>
        <input type="number" 
                id="trip_order"
                min="1"
                class="form-control"
                data-vv-as="Trip Order"
                v-model="data.trip_order"
                name="trip_order"
                v-validate="'numeric|min:1'">

        <span class="text-danger"> @{{errors.first('trip_order')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="seal_number">Seal Number</label>
        <input type="text" 
                id="seal_number"
                class="form-control"
                data-vv-as="Seal Number"
                v-model="data.seal_number"
                name="seal_number">
    </div>

    <div class="col-md-6">
        <label class="form-label" for="delivery_note">Delivery Note</label>
        <input type="text" 
                id="delivery_note"
                class="form-control"
                data-vv-as="Delivery Note"
                v-model="data.delivery_note"
                name="delivery_note">
    </div>

    <div class="col-md-6">
        <label class="form-label" for="custom_delivery_note">Custom Delivery Note</label>
        <input type="text" 
                id="custom_delivery_note"
                class="form-control"
                data-vv-as="Custom Delivery Note"
                v-model="data.custom_delivery_note"
                name="custom_delivery_note">
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>@lang('fleet.description')</label>
            <textarea class="form-control" 
                name="description" 
                v-model="data.description"
                rows="2" style="resize: vertical">
            </textarea>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 table-responsive">
        <table class="table table-bordered">
            <thead class="table-success">
            <tr>
                <th>No</th>
                <th>OrderID</th>
                <th>Direction</th>
                <th>Product</th>
                <th>Compartment</th>
                <th>Customer-Station</th>
                <th>Booking Date</th>
                <th>Expected Delivery Date</th>
                <th>Status</th>
                <th v-if="data.status == 'preparation'">Action</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(order, index) in filtered_orders">
                <td>@{{ index + 1 }}</td>
                <td>@{{ order.booking_id }}</td>
                <td>@{{ order.direction }}</td>
                <td>@{{ order.product_name }}</td>
                <td>@{{ order.compartment_name + ' - ' +
                    order.compartment_amount }}
                </td>
                <td>@{{ order.customer_name }}-@{{ order.station_name }}</td>
                <td>@{{ order.booking_date }}</td>
                <td>@{{ order.expect_delivery_date }}</td>
                <td style="text-transform: capitalize">@{{ _.replace(order.status, '_', ' ') }}</td>
                <td v-if="data.status == 'preparation'">
                    <button class="btn btn-success" type="button" 
                        @click="selectCompartment(index)"
                        v-if="data.vehicle_id">
                        Select
                    </button>
                </td>
            </tr>

            <tr v-show="filtered_orders.length == 0">
                <td colspan="9999" class="text-center">No record</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>

