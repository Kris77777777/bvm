<div class="form-group row">
    <!-- <div class="col-md-6">
        <label for="plate_number">@lang('fleet.plate_number')<span style="color: red">*</span></label>
        <single-select
                id="plate_number"
                data-vv-as="@lang('fleet.plate_number')"
                v-model="data.station_id"
                :options="stations"
                label="station"
                v-validate="'required'"
                name="plate_number"
                placeholder="'Select {{ __('fleet.plate_number') }}'"
                track-by="id"
                :custom-label-fields="['plate_number']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('plate_number')}} </span>
    </div> -->

    <div class="col-md-4">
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
            value-type="DD-MM-YYYY"
            format="DD-MM-YYYY"
            type="date"
            disabled
        ></date-picker>

        <span class="text-danger"> @{{errors.first('request_date')}} </span>
    </div>

    <div class="col-md-4">
        <label for="broken_date">Truck Broken Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="broken_date"
            v-model="data.broken_date"
            name="broken_date"
            data-vv-as="Truck Broken Date"
            v-validate="'required'"
            value-type="DD-MM-YYYY"
            format="DD-MM-YYYY"
            type="date"
            :disabled-date="disableDate"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('broken_date')}} </span>
    </div>

    <div class="col-md-4">
        <label for="repair_issue">Repair Issue<span style="color: red">*</span></label>
        <single-select
                id="repair_issue"
                data-vv-as="@lang('fleet.repair_issue')"
                v-model="data.repair_issue_id"
                :options="repair_issues"
                label="repair_issue"
                v-validate="'required'"
                name="repair_issue"
                placeholder="'Select {{ __('fleet.repair_issue') }}'"
                track-by="id"
                :custom-label-fields="['repair_issue']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('repair_issue')}} </span>
    </div>

    <div class="col-md-4">
        <label for="description">Maintenance Description
            <span style="color: red">*</span>
        </label>
        <br/>
        <textarea
            id="description"
            v-model="data.description"
            class="form-control"
            name="description"
            data-vv-as="Maintenance Description"
            v-validate="'required'"
        ></textarea>

        <span class="text-danger"> @{{errors.first('description')}} </span>
    </div>

    <div class="col-md-4">
        <label for="status">Status<span style="color: red">*</span></label>
        <single-select
                id="status"
                data-vv-as="@lang('fleet.status')"
                v-model="data.status_id"
                :options="states"
                label="status"
                v-validate="'required'"
                name="status"
                placeholder="'Select {{ __('fleet.status') }}'"
                track-by="id"
                :custom-label-fields="['status']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('status')}} </span>
    </div>
</div>