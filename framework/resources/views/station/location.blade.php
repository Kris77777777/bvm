<div class="row form-group">
    <div class="col-md-3">
        <label for="province">City / Province <span style="color: red">*</span></label>
        <select id="province" 
                name="province"
                v-select2
                class="form-control select2" 
                v-model="data.province_id"
                v-validate="'required'"
                data-vv-as="City / Province"
                @change="getDistrict"
                style="width: 100%">
            <option value="">-- Please Select City / Province --</option>
            <option v-for="province in provinces" :value="province.id">@{{ province.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('province')}} </span>
    </div>

    <div class="col-md-3">
        <label for="district">District <span style="color: red">*</span></label>
        <select id="district" 
                name="district" 
                v-select2
                class="form-control select2" 
                v-model="data.district_id"
                v-validate="'required'"
                data-vv-as="District"
                :disabled="!data.province_id"
                @change="getCommune"
                style="width: 100%">
            <option value="">-- Please Select District --</option>
            <option v-for="district in districts" :value="district.id">@{{ district.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('district')}} </span>
    </div>

    <div class="col-md-3">
        <label for="commune">Commune <span style="color: red">*</span></label>
        <select id="commune" 
                name="commune" 
                v-select2
                class="form-control select2" 
                v-model="data.commune_id"
                v-validate="'required'"
                data-vv-as="Commune"
                @change="getVillage"
                :disabled="!data.district_id"
                style="width: 100%">
            <option value="">-- Please Select Commune --</option>
            <option v-for="commune in communes" :value="commune.id">@{{ commune.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('commune')}} </span>
    </div>

    <div class="col-md-3">
        <label for="village">Village <span style="color: red">*</span></label>
        <select id="village" 
                name="village" 
                v-select2
                class="form-control select2" 
                v-model="data.village_id"
                v-validate="'required'"
                data-vv-as="Village"
                @change="getVillageCode"
                :disabled="!data.commune_id"
                style="width: 100%">
            <option value="">-- Please Select Village --</option>
            <option v-for="village in villages" :value="village.id">@{{ village.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('village')}} </span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-3">
        <label for="province_code">@lang('fleet.province_code') <span style="color: red">*</span></label>
        <input type="text"
            class="form-control"
            id="province_code" 
            data-vv-as="@lang('fleet.province_code')"
            v-validate="'required'"
            v-model="data.province_code"
            disabled
            name="province_code"/>

        <span class="text-danger"> @{{errors.first('province_code')}} </span>
    </div>

    <div class="col-md-3">
        <label for="district_code">@lang('fleet.district_code') <span style="color: red">*</span></label>
        <input type="text"
            class="form-control"
            id="district_code" 
            data-vv-as="@lang('fleet.district_code')"
            v-validate.disable="'required'"
            v-model="data.district_code"
            disabled
            name="district_code"/>

        <span class="text-danger"> @{{errors.first('district_code')}} </span>
    </div>

    <div class="col-md-3">
        <label for="commune_code">@lang('fleet.commune_code') <span style="color: red">*</span></label>
        <input type="text"
            class="form-control"
            id="commune_code" 
            data-vv-as="@lang('fleet.commune_code')"
            v-validate="'required'"
            v-model="data.commune_code"
            disabled
            name="commune_code"/>

        <span class="text-danger"> @{{errors.first('commune_code')}} </span>
    </div>

    <div class="col-md-3">
        <label for="village_code">@lang('fleet.village_code') <span style="color: red">*</span></label>
        <input type="text"
            class="form-control"
            id="village_code" 
            data-vv-as="@lang('fleet.village_code')"
            v-validate="'required'"
            v-model="data.village_code"
            disabled
            name="village_code"/>

        <span class="text-danger"> @{{errors.first('village_code')}} </span>
    </div>
</div>

