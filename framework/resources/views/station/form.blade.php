<div class="row form-group">
    <div class="col-md-6">
        <label for="name">@lang('fleet.name')<span style="color: red">*</span></label>
        <input type="text" 
            id="name"
            class="form-control"
            data-vv-as="Name"
            v-model="data.name"
            name="name"
            v-validate="'required'"/>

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
            v-validate="'required|alpha_dash'"/>

        <span class="text-danger"> @{{errors.first('location_code')}} </span>
    </div>
</div>

<div class="row form-group">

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
            <option :value="customer.id" v-for="customer in customers">
            @{{ customer.name }} - @{{ customer.customer_no }}
            </option>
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

    <div class="col-md-6">
        <label for="premise_type">@lang('fleet.premise_type')
        </label>
        <select 
            v-select2
            id="premise_type"
            class="form-control select2"
            v-model="data.premise_type_id"
            name="premise_type">
            <option value="">-- Select @lang('fleet.premise_type') --</option>
            <option :value="premise_type.id" v-for="premise_type in premise_types">@{{ premise_type.name }}</option>
        </select>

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

@include('station.location')

<div class="row form-group">
    <div class="col-md-6">
        <label for="latitude">@lang('fleet.latitude')<span style="color: red">*</span></label>
        <input type="text" 
            id="latitude"
            class="form-control"
            data-vv-as="@lang('fleet.latitude')"
            v-model="data.latitude"
            name="latitude"
            v-validate="'required'"/>

        <span class="text-danger"> @{{errors.first('latitude')}} </span>
    </div>

    <div class="col-md-6">
        <label for="longitude">@lang('fleet.longitude')<span style="color: red">*</span></label>
        <input type="text" 
            id="longitude"
            class="form-control"
            data-vv-as="@lang('fleet.longitude')"
            v-model="data.longitude"
            name="longitude"
            v-validate="'required'"/>

        <span class="text-danger"> @{{errors.first('longitude')}} </span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">@lang('fleet.products')</h4>
            </div>
            <div class="card-body">
                <div class="row form-group" v-for="(storage, index) in data.storages">
                    <div class="col-md-4">
                        <label :for="'product' + index">@lang('fleet.product')<span style="color: red">*</span></label>
                        <select 
                            v-select2
                            :id="'product' + index"
                            class="form-control"
                            data-vv-as="@lang('fleet.product')"
                            v-model="storage.product_id"
                            v-validate="'required'"
                            :name="'product' + index">
                            <option value="">-- Select @lang('fleet.product') --</option>
                            <option :value="product.id" 
                                v-for="product in products">
                                @{{ product.name }}
                            </option>
                        </select>

                        <span class="text-danger"> @{{errors.first('product' + index)}} </span>
                    </div>

                    <div class="col-md-4">
                        <label :for="'maximum_storage' + index">@lang('fleet.maximum_storage')</label>
                        <input type="text" 
                            :id="'maximum_storage' + index"
                            class="form-control"
                            data-vv-as="@lang('fleet.maximum_storage')"
                            v-model="storage.maximum_storage"
                            :name="'maximum_storage' + index"
                            v-validate="'numeric'"/>

                        <span class="text-danger"> @{{errors.first('maximum_storage' + index)}} </span>
                    </div>

                    <div class="col-md-3">
                        <label :for="'storage_type' + index">@lang('fleet.storage_type')<span style="color: red">*</span></label>
                        <br/>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" 
                                :name="'storage_type' + index" 
                                v-model="storage.storage_type"
                                class="question_radio custom-control-input" 
                                :id="'underground' + index"
                                checked
                                value="underground"> 
                            <label class="custom-control-label" :for="'underground' + index"> @lang('fleet.underground') </label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" 
                                :name="'storage_type' + index" 
                                v-model="storage.storage_type"
                                class="question_radio custom-control-input" 
                                :id="'float' + index"
                                value="float"> 
                            <label class="custom-control-label" :for="'float' + index"> @lang('fleet.float') </label>
                        </div>
                    </div>

                    <div class="col-md-1">
                        <button class="btn btn-danger"
                            type="button"
                            v-if="index > 0"
                            @click="removeStorage(index)">
                            <i class="fa fa-minus"></i>
                        </button>
                    </div>

                </div>
                <button class="btn btn-success"
                    type="button"
                    @click="addStorage">
                    <i class="fa fa-plus"></i>
                </button>
            </div>
        </div>
    </div>
</div>


