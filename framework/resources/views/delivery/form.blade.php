
<div class="row">
    <div class="col-md-6">
        <label class="form-label" for="direction">Main Road
            <span style="color: red">*</span>
        </label>
        <single-select
            id="direction"
            data-vv-as="Main Road"
            v-model="data.direction_id"
            :options="directions"
            label="direction"
            name="direction"
            v-validate="'required'"
            placeholder="Select Main Road"
            track-by="id"
            :custom-label-fields="['name']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('direction')}} </span>
    </div>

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
            :custom-label-fields="['plate_number']"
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
        <label class="form-label" for="second_driver">Second Driver
            <span style="color: red">*</span>
        </label>
        <single-select
            id="second_driver"
            data-vv-as="Second Driver"
            v-model="data.second_driver_id"
            :options="drivers"
            label="driver"
            name="second_driver"
            placeholder="Select Second Driver"
            track-by="id"
            :custom-label-fields="['name']"
        ></single-select>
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
        <label class="form-label" for="expect_complete_delivery_date">Expect Completed Delivery Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="expect_complete_delivery_date"
            v-model="data.expect_complete_delivery_date"
            name="expect_complete_delivery_date"
            data-vv-as="Expect Completed Delivery Date"
            v-validate="'required'"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('expect_complete_delivery_date')}} </span>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="expect_return_date">Expect Return Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="expect_return_date"
            v-model="data.expect_return_date"
            name="expect_return_date"
            data-vv-as="Expect Return Date"
            v-validate="'required'"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('expect_return_date')}} </span>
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
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(order, index) in selected_orders">
                <td>@{{ index + 1 }}</td>
                <td>@{{ order.booking_id }}</td>
                <td>@{{ order.direction }}</td>
                <td>@{{ order.product_name }}</td>
                <td>@{{ order.compartment_name + ' - ' +
                    order.compartment_amount }}
                </td>
                <td>@{{ order.customer_name }}-@{{ order.station_name }}</td>
                <td>@{{ order.booking_date }}</td>
                <td>@{{ order.booking_expected_at }}</td>
                <td style="text-transform: capitalize">@{{ _.replace(order.status, '_', ' ') }}</td>
                <td>
                    <button class="btn btn-success" type="button" 
                        @click="selectCompartment(index)"
                        v-if="data.vehicle_id || vehicles.find(vehicle => vehicle.id == order.vehicle_id)">
                        Select
                    </button>
                </td>
            </tr>

            <tr v-show="orders.length">
                <td colspan="9999" class="text-center">No record</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
