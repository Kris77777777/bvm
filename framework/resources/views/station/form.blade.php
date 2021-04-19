<div class="row form-group">
    <div class="col-md-6">
        <label for="name">@lang('fleet.name')<span style="color: red">*</span></label>
        <input type="text" 
            id="name"
            class="form-control"
            data-vv-as="Name"
            v-model="data.name"
            name="name"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('name')}} </span>
    </div>

    <div class="col-md-6">
        <label for="location_code">@lang('fleet.location_code')<span style="color: red">*</span></label>
        <input type="text" 
            id="location_code"
            class="form-control"
            data-vv-as="@lang('fleet.location_code')"
            v-model="data.location_code"
            name="location_code"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('location_code')}} </span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-6">
        <label for="maximum_do_storage">@lang('fleet.maximum_do_storage')</label>
        <input type="text" 
            id="maximum_do_storage"
            class="form-control"
            data-vv-as="@lang('fleet.maximum_do_storage')"
            v-model="data.maximum_do_storage"
            name="maximum_do_storage"
            v-validate="'numeric'"/>

        <span class="text-danger"> @{{errors.first('maximum_do_storage')}} </span>
    </div>
    <div class="col-md-6">
    <label for="do_storage_type">@lang('fleet.storage_type')<span style="color: red">*</span></label>
        <br/>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" 
                name="do_storage_type" 
                v-model="data.do_storage_type"
                class="question_radio custom-control-input" 
                id="do_underground"
                checked
                value="underground"> 
            <label class="custom-control-label" for="do_underground"> @lang('fleet.underground') </label>
        </div>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" 
                name="do_storage_type" 
                v-model="data.do_storage_type"
                class="question_radio custom-control-input" 
                id="do_float"
                value="float"> 
            <label class="custom-control-label" for="do_float"> @lang('fleet.float') </label>
        </div>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-6">
        <label for="maximum_ea92_storage">@lang('fleet.maximum_ea92_storage')</label>
        <input type="text" 
            id="maximum_ea92_storage"
            class="form-control"
            data-vv-as="@lang('fleet.maximum_ea92_storage')"
            v-model="data.maximum_ea92_storage"
            name="maximum_ea92_storage"
            v-validate="'numeric'"/>

        <span class="text-danger"> @{{errors.first('maximum_ea92_storage')}} </span>
    </div>
    <div class="col-md-6">
        <label for="ea92_storage_type">@lang('fleet.storage_type')<span style="color: red">*</span></label>
        <br/>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" 
                name="ea92_storage_type" 
                v-model="data.ea92_storage_type"
                class="question_radio custom-control-input" 
                id="ea92_underground"
                checked
                value="underground"> 
            <label class="custom-control-label" for="ea92_underground"> @lang('fleet.underground') </label>
        </div>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" 
                name="ea92_storage_type" 
                v-model="data.ea92_storage_type"
                class="question_radio custom-control-input" 
                id="ea92_float"
                value="float"> 
            <label class="custom-control-label" for="ea92_float"> @lang('fleet.float') </label>
        </div>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-6">
        <label for="maximum_ea95_storage">@lang('fleet.maximum_ea95_storage')</label>
        <input type="text" 
            id="maximum_ea95_storage"
            class="form-control"
            data-vv-as="@lang('fleet.maximum_ea95_storage')"
            v-model="data.maximum_ea95_storage"
            name="maximum_ea95_storage"
            v-validate="'numeric'"/>

        <span class="text-danger"> @{{errors.first('maximum_ea95_storage')}} </span>
    </div>
    <div class="col-md-6">
        <label for="ea95_storage_type">@lang('fleet.storage_type')<span style="color: red">*</span></label>
        <br/>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" 
                name="ea95_storage_type" 
                v-model="data.ea95_storage_type"
                class="question_radio custom-control-input" 
                id="ea95_underground"
                checked
                value="underground"> 
            <label class="custom-control-label" for="ea95_underground"> @lang('fleet.underground') </label>
        </div>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" 
                name="ea95_storage_type" 
                v-model="data.ea95_storage_type"
                class="question_radio custom-control-input" 
                id="ea95_float"
                value="float"> 
            <label class="custom-control-label" for="ea95_float"> @lang('fleet.float') </label>
        </div>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-6">
        <label for="division_code">@lang('fleet.division_code')<span style="color: red">*</span></label>
        <select 
            v-select2
            id="division_code"
            class="form-control select2"
            data-vv-as="@lang('fleet.division_code')"
            v-model="data.location_id"
            name="division_code"
            v-validate="'required|numeric'">
            <option value="">-- Select @lang('fleet.division_code') --</option>
            <option :value="location.id" v-for="location in locations">@{{ location.division_code }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('division_code')}} </span>
    </div>

    <div class="col-md-6">
        <label for="distance">@lang('fleet.distance')<span style="color: red">*</span></label>
        <input type="text" 
            id="distance"
            class="form-control"
            data-vv-as="@lang('fleet.distance')"
            v-model="data.distance"
            name="distance"
            v-validate="'numeric|required'"/>

            <span class="text-danger"> @{{errors.first('distance')}} </span>
    </div>

    <div class="col-md-6">
        <label for="customer">@lang('fleet.customer')<span style="color: red">*</span></label>
        <select 
            v-select2
            id="customer"
            class="form-control select2"
            data-vv-as="@lang('fleet.customer')"
            v-model="data.customer_id"
            name="customer"
            v-validate="'required'">
            <option value="">-- Select @lang('fleet.customer') --</option>
            <option :value="customer.id" v-for="customer in customers">@{{ customer.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('customer')}} </span>
    </div>

    <div class="col-md-6">
        <label for="station_contact_number">@lang('fleet.station_contact_number')<span style="color: red">*</span></label>
        <input type="text" 
            id="station_contact_number"
            class="form-control"
            data-vv-as="@lang('fleet.station_contact_number')"
            v-model="data.station_contact_number"
            name="station_contact_number"
            v-validate="'numeric|required'"/>

            <span class="text-danger"> @{{errors.first('station_contact_number')}} </span>
    </div>

    <div class="col-md-6">
        <label for="station_type">@lang('fleet.station_type')<span style="color: red">*</span></label>
        <select 
            v-select2
            id="station_type"
            class="form-control select2"
            data-vv-as="@lang('fleet.station_type')"
            v-model="data.station_type_id"
            name="station_type"
            v-validate="'required'">
            <option value="">-- Select @lang('fleet.station_type') --</option>
            <option :value="station_type.id" v-for="station_type in station_types">@{{ station_type.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('station_type')}} </span>
    </div>

    <div class="col-md-6" v-if="data.station_type_id">
        <label for="premise_type">@lang('fleet.premise_type')<span style="color: red">*</span></label>
        <select 
            v-select2
            id="premise_type"
            class="form-control select2"
            data-vv-as="@lang('fleet.premise_type')"
            v-model="data.premise_type_id"
            name="premise_type"
            v-validate="'required'">
            <option value="">-- Select @lang('fleet.premise_type') --</option>
            <option :value="premise_type.id" v-for="premise_type in premise_types">@{{ premise_type.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('premise_type')}} </span>
    </div>

    <div class="col-md-6">
        <label for="route">@lang('fleet.route')</label>
        <select 
            v-select2
            id="route"
            class="form-control select2"
            v-model="data.route_id"
            name="route">
            <option value="">-- Select @lang('fleet.route') --</option>
            <option :value="route.id" v-for="route in routes">@{{ route.name }}</option>
        </select>
    </div>

    <div class="col-md-6">
        <label for="mission_allowance">@lang('fleet.mission_allowance')<span style="color: red">*</span></label>
        <input type="text" 
            id="mission_allowance"
            class="form-control"
            data-vv-as="@lang('fleet.mission_allowance')"
            v-model="data.mission_allowance"
            name="mission_allowance"
            v-validate="'numeric|required'"/>

            <span class="text-danger"> @{{errors.first('mission_allowance')}} </span>
    </div>
</div>
