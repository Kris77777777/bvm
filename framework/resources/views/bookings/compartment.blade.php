<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>Code - Station Name<span style="color: red">*</span></th>
                <th>Product<span style="color: red">*</span></th>
                <th>Truck - Compartment - Amount<span style="color: red">*</span></th>
                <th width="125px">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(product_compartment, index) in product_compartments">
                <th>@{{ index + 1 }}</th>
                <th>@{{ showDirectionLocation(product_compartment.location_id) }}</th>
                <th>@{{ showProductName(product_compartment.product_id) }}</th>
                <th>@{{ getCompartmentLabel(product_compartment.compartment_id) }}</th>
                <th><input type="button" class="btn btn-danger" value="Remove"  style="width: 85px" @click="removeCompartment(index)"></th>
            </tr>
            <tr >
                <td>
                    @{{ product_compartments.length + 1 }}
                </td>
                <td>
                    <div class="form-group">
                        <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                            <single-select
                                :options="locations"
                                label="product"
                                v-model="temp_product_compartment.location_id" 
                                name="location"
                                placeholder="Select Product"
                                track-by="id"
                                :custom-label-fields="['location_direction']"
                            ></single-select>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                            <single-select
                                :options="products"
                                label="product"
                                v-model="temp_product_compartment.product_id" 
                                name="product"
                                placeholder="Select Product"
                                track-by="id"
                                :custom-label-fields="['name_with_amount']"
                            ></single-select>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                        <single-select
                            :options="compartments"
                            label="compartment"
                            v-model="temp_product_compartment.compartment_id" 
                            name="compartment_id"
                            @input="getAmount($event)"
                            placeholder="Select Compartment"
                            track-by="id"
                            :custom-label-fields="['license_plate', 'name_with_amount']"
                        ></single-select>
                        </div>
                    </div>
                </td>
                <td>
                    <input type="button" @click="addProductCompartment" form="add-product-compartment" style="width: 100%" class="btn btn-info" value="Add New">
                </td>
            </tr>
        </tbody>
    </table>
</div>
