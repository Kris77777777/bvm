<div class="form-group row">
    <div class="col-md-6">
        <label for="vehicle">Vehicle<span style="color: red">*</span></label>
        <single-select
                id="vehicle"
                data-vv-as="@lang('fleet.vehicle')"
                v-model="data.vehicle_id"
                :options="vehicles"
                label="vehicle"
                v-validate="'required'"
                name="vehicle"
                placeholder="Select Vehicle"
                track-by="id"
                :custom-label-fields="['plate_number']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('vehicle')}} </span>
    </div>

    <div class="col-md-6">
        <label for="request_date">Request Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="request_date"
            v-model="data.request_date"
            name="request_date"
            data-vv-as="Request Date"
            v-validate="'required'"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            type="date"
            disabled
        ></date-picker>

        <span class="text-danger"> @{{errors.first('request_date')}} </span>
    </div>

    <div class="col-md-6">
        <label for="broken_date">Truck Broken Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="broken_date"
            v-model="data.truck_broken_date"
            name="broken_date"
            data-vv-as="Truck Broken Date"
            v-validate="'required'"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            type="date"
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('broken_date')}} </span>
    </div>

    <div class="col-md-6">
        <label for="repair_issue">Repair Issue<span style="color: red">*</span></label>
        <single-select
                id="repair_issue"
                data-vv-as="@lang('fleet.repair_issue')"
                v-model="data.repair_issue_id"
                :options="repair_issues"
                label="repair_issue"
                v-validate="'required'"
                name="repair_issue"
                placeholder="Select {{ __('fleet.repair_issue') }}"
                track-by="id"
                :custom-label-fields="['title']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('repair_issue')}} </span>
    </div>

    <div class="col-md-12">
        <label for="status">Status<span style="color: red">*</span></label>
        <single-select
                id="status"
                data-vv-as="@lang('fleet.status')"
                v-model="data.state_id"
                :options="states"
                label="status"
                v-validate="'required'"
                name="status"
                placeholder="Select {{ __('fleet.status') }}"
                track-by="id"
                :custom-label-fields="['name']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('status')}} </span>
    </div>

    <div class="col-md-12">
        <label for="description">Description</label>
        <textarea
            id="description"
            v-model="data.description"
            class="form-control"
            name="description"
            data-vv-as="Description"
        ></textarea>

        <span class="text-danger"> @{{errors.first('description')}} </span>
    </div>
</div>
@include('maintenance.repair_item')