<div class="row">
    <div class="col-md-12 table-responsive">
        <table class="table table-bordered">
            <thead class="table-success">
            <tr>
                <th>No</th>
                <th>Booking ID</th>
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
                <td>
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