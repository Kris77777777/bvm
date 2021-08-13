<div class="row form-group">
    <h5>Repair Items</h5>
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="th-20">Vendor</th>
                        <th>Note</th>
                        <th width="15%">Unit Cost</th>
                        <th width="10%">Number of Unit</th>
                        <th width="15%">Expense</th>
                        <th>Reference</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(repair_item, index) in data.maintenance_vendors">
                        <td>@{{ index + 1 }}</td>
                        <td>
                            <single-select
                                :id="'vendor' + index"
                                data-vv-as="@lang('fleet.vendor')"
                                v-model="repair_item.vendor_id"
                                :options="vendors"
                                label="vendor"
                                v-validate="'required'"
                                :name="'vendor' + index"
                                placeholder="Select {{ __('fleet.vendor') }}"
                                track-by="id"
                                :custom-label-fields="['name']"
                            ></single-select>

                            <span class="text-danger small"> @{{errors.first('vendor' + index)}} </span>
                        </td>
                        <td>
                            <input type="text" 
                                class="form-control" 
                                v-validate="'required'"
                                v-model="repair_item.note"
                                data-vv-as="Repair Item"
                                :name="'note' + index"/>

                            <span class="text-danger small"> @{{errors.first('note' + index)}} </span>
                        </td>
                        <td>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        ៛
                                    </span>
                                </div>
                                <input type="text" 
                                    class="form-control" 
                                    v-validate="'required|decimal'"
                                    v-model="repair_item.unit_cost"
                                    @input="sumTotalAmount(index)"
                                    data-vv-as="Unit Cost"
                                    :name="'unit_cost' + index"/>
                            </div>
                            <span class="text-danger small"> @{{errors.first('unit_cost' + index)}} </span>
                        </td>
                        <td>
                            <input type="number" 
                                class="form-control" 
                                v-validate="'required|numeric'"
                                v-model="repair_item.number_of_unit"
                                @input="sumTotalAmount(index)"
                                min="1"
                                :name="'number_of_unit' + index"/>

                            <span class="text-danger"> @{{errors.first('number_of_unit' + index)}} </span>
                        </td>
                        <td>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        ៛
                                    </span>
                                </div>
                                <input type="text" 
                                    class="form-control" 
                                    v-validate="'required|decimal'"
                                    v-model="repair_item.total_amount"
                                    data-vv-as="Expense"
                                    :name="'expense' + index"/>
                            </div>
                            <span class="text-danger small"> @{{errors.first('expense' + index)}} </span>
                        </td>
                        <td>
                            <input type="file"
                                :id="'reference' + index"
                                v-validate="'ext:jpeg,jpg,png,pdf'"
                                accept=".png, .jpg, .jpeg, .pdf"
                                data-vv-as="Reference"
                                ref="choosefile"
                                :name="'reference' + index"
                                class="form-control"
                                @change="uploadImage($event, index)"/>

                            <span class="text-danger small">** Notice: File must be .jpg, .png, .jpeg, .pdf</span>
                            <br/>
                            <span class="text-danger small"> @{{errors.first('reference' + index)}} </span>
                        </td>
                        <td>
                            <button type="button" 
                                v-if="index != 0"
                                class="btn btn-danger btn-sm" 
                                @click="removeRepairItem(index)">
                                <i class="fa fa-times"></i> Remove
                            </button>
                        </td>
                    </tr>
                    <tr v-if="data.maintenance_vendors && data.maintenance_vendors.length == 0">
                        <td colspan="999" class="text-center">No records</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <button type="button" class="btn btn-success btn-sm" @click="addRepairItem">
            <i class="fa fa-plus"></i> Add New
        </button>
    </div>
</div>