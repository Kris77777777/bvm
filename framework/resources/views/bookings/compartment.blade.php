<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>Customer Location - Direction<span style="color: red">*</span></th>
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
            <tr v-show="product_compartments.length !== compartments.length">
                <td>
                    @{{ product_compartments.length + 1 }}
                </td>
                <td>
                    <div class="form-group">
                        <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                            <select class="form-control location-select2" 
                                style="width: 100%;" 
                                v-select2 
                                v-model="temp_product_compartment.location_id" 
                                name="location_id">
                                <option v-for="location in locations" :value="location.id">@{{ location.location_direction }}</option>
                            </select>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                        <select class="form-control product-select2" 
                                style="width: 100%;" 
                                v-select2 
                                v-model="temp_product_compartment.product_id" 
                                name="product_id">
                            <option v-for="product in products" :value="product.id">@{{ product.name }}</option>
                        </select>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="form-group">
                        <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
                        <select class="form-control compartment-select2" 
                                style="width: 100%;"
                                :disabled="!vehicle_id"
                                v-select2 
                                v-model="temp_product_compartment.compartment_id" 
                                name="compartment_id">
                            <option v-for="compartment in filtered_compartments" :value="compartment.id">@{{ compartment.license_plate + ' - ' + compartment.name + ' - ' +  compartment.amount }}</option>
                        </select>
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
