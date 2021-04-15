<div class="row form-group">
    <div class="col-md-4">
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

    <div class="col-md-4">
        <label for="district">District <span style="color: red">*</span></label>
        <select id="district" 
                name="district" 
                v-select2
                class="form-control select2" 
                v-model="data.district_id"
                v-validate="'required'"
                data-vv-as="District"
                @change="getCommune"
                style="width: 100%">
            <option value="">-- Please Select District --</option>
            <option v-for="district in districts" :value="district.id">@{{ district.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('district')}} </span>
    </div>

    <div class="col-md-4">
        <label for="commune">Commune <span style="color: red">*</span></label>
        <select id="commune" 
                name="commune" 
                v-select2
                class="form-control select2" 
                v-model="data.commune_id"
                v-validate="'required'"
                data-vv-as="Commune"
                @change="getCommuneCode"
                style="width: 100%">
            <option value="">-- Please Select Commune --</option>
            <option v-for="commune in communes" :value="commune.id">@{{ commune.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('commune')}} </span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-4">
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

    <div class="col-md-4">
        <label for="district_code">@lang('fleet.district_code') <span style="color: red">*</span></label>
        <input type="text"
            class="form-control"
            id="district_code" 
            data-vv-as="@lang('fleet.district_code')"
            v-validate="'required'"
            v-model="data.district_code"
            disabled
            name="district_code"/>

        <span class="text-danger"> @{{errors.first('district_code')}} </span>
    </div>

    <div class="col-md-4">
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

    <div class="col-md-12">
        <label for="division_code">@lang('fleet.division_code') <span style="color: red">*</span></label>
        <input type="text"
            class="form-control"
            id="division_code" 
            data-vv-as="@lang('fleet.division_code')"
            v-validate="'required|disabled'"
            v-model="data.division_code"
            disabled
            name="division_code"/>

        <span class="text-danger"> @{{errors.first('division_code')}} </span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-12">
        <label for="note">@lang('fleet.note') <span style="color: red">*</span></label>
        <textarea
            class="form-control"
            id="note"
            v-model="data.note"
            row="4"
            name="division_code">
        </textarea>

    </div>
</div>
