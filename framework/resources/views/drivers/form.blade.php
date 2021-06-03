<div class="row form-group" 
    :class="{'has-error' : errors.first('image')}">
    <div class="col-md-12">
        <label class="control-label">
            Image
        </label>
        <single-image-uploader
            :error="error"
            label="Thumbnail"
            size="{{ mediaSize('thumbnail', 'size') }}"
            ph="{{ mediaSize('thumbnail', 'ph') }}"
            pw="{{ mediaSize('thumbnail', 'pw') }}"
            default-image="{{ asset('img/no-user.jpg') }}"
            :image="image"
            v-model="data.image"
        ></single-image-uploader>

        <span class="help-block d-block">@{{ errors.first('image') }}</span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-4">
        <label for="first_name">First Name<span style="color: red">*</span></label>
        <input type="text" 
            id="first_name"
            class="form-control"
            data-vv-as="First Name"
            v-model="data.first_name"
            name="first_name"
            v-validate="'required|alpha'"/>

        <span class="text-danger"> @{{errors.first('first_name')}} </span>
    </div>

    <div class="col-md-4">
        <label for="last_name">Last Name<span style="color: red">*</span></label>
        <input type="text" 
            id="last_name"
            class="form-control"
            data-vv-as="First Name"
            v-model="data.last_name"
            name="last_name"
            v-validate="'required|alpha'"/>

        <span class="text-danger"> @{{errors.first('last_name')}} </span>
    </div>

    <div class="col-md-4">
            <label for="gender">Gender<span style="color:red">*</span></label><br>
            <input type="radio" 
                    name="gender" 
                    id="male"
                    v-model="data.gender" 
                    value="male"
                    checked> <label for="male">@lang('fleet.male')</label>&nbsp;
            <input type="radio" 
                    name="gender" 
                    id="female"
                    v-model="data.gender" 
                    value="female"> <label for="female">@lang('fleet.female')</label>
        </div>

    <div class="col-md-4">
        <label for="vehicle">Assign Vehicle</label>
        <single-select
            id="vehicle"
            data-vv-as="Vehicle"
            v-model="data.vehicle_id"
            :options="vehicles"
            label="vehicle"
            name="vehicle_id"
            placeholder="Select Vehicle"
            track-by="id"
            :custom-label-fields="['model', 'plate_number']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('vehicle_id')}} </span>
    </div>

    <div class="col-md-4">
        <label for="phone_number">Phone Number<span style="color: red">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-phone"></i></span>
            </div>
            <input type="text" 
                id="phone_number"
                class="form-control"
                data-vv-as="Phone Number"
                v-model="data.phone_number"
                name="phone_number"
                v-validate="'required|numeric|max:10|min:9'"/>
        </div>

        <span class="text-danger"> @{{errors.first('phone_number')}} </span>
    </div>

    <div class="col-md-4">
        <label for="license_number">License Number<span style="color: red">*</span></label>
        <input type="text" 
                id="license_number"
                class="form-control"
                data-vv-as="License Number"
                v-model="data.license_number"
                name="license_number"
                v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('license_number')}} </span>
    </div>

    <div class="col-md-4">
        <label for="license_type">License Type<span style="color: red">*</span></label>
        <single-select
            id="license_type"
            data-vv-as="License Type"
            v-model="data.license_type"
            :options="types"
            label="license_type"
            name="license_type"
            placeholder="Select License Type"
            track-by="id"
            :custom-label-fields="['name']"
        ></single-select>

        <span class="text-danger"> @{{errors.first('license_type')}} </span>
    </div>

    <div class="col-md-4">
        <label class="form-label">License Issue Date<span style="color: red">*</span></label>
        <br/>
        <date-picker
            v-model="data.license_issue_date"
            name="license_issue_date"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            data-vv-as="License Issue Date"
            v-validate="'required'"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('license_issue_date')}} </span>
    </div>

    <div class="col-md-4">
        <label class="form-label" for="license_expiry_date">License Expiry Date<span style="color: red">*</span></label>
        <br/>
        <date-picker
            id="license_expiry_date"
            v-model="data.license_expiry_date"
            name="license_expiry_date"
            value-type="DD-MM-YY"
            format="DD-MM-YY"
            :disabled-date="disableDate"
            data-vv-as="License Expiry Date"
            v-validate="'required'"
        ></date-picker>

        <span class="text-danger"> @{{errors.first('license_date_error')}} </span>
        <span class="text-danger"> @{{errors.first('license_expiry_date')}} </span>
    </div>

    <div class="col-md-4">
        <label for="password">Password<span v-if="!data.id" style="color:red">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-lock"></i></span>
            </div>
            <input type="password" 
                ref="password"
                id="password"
                class="form-control"
                data-vv-as="Password"
                v-model="data.password"
                name="password"
                v-validate="data.id ? '' : 'required|alpha_num'"/>
        </div>

        <span class="text-danger"> @{{errors.first('password')}} </span>
    </div>

    <div class="col-md-4">
        <label for="confirm_password">Confirm Password<span v-if="!data.id" style="color: red">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
                <input type="password" 
                    class="form-control"
                    id="confirm_password"
                    data-vv-as="Confirm Password"
                    v-model="data.confirm_password"
                    name="confirm_password"
                    v-validate="data.id ? 'confirmed:password' : 'required|confirmed:password'"/>
        </div>

        <span class="text-danger"> @{{errors.first('confirm_password')}} </span>
    </div>

    <div class="col-md-4">
        <label for="status">Employment Status<span style="color:red">*</span></label>
        <select id="status"
            class="form-control"
            name="status"
            v-model="data.status">
            <option value="">-- Select Employment Status --</option>
            <option value="1">@lang('fleet.in_service')</option>
            <option value="0">@lang('fleet.resigned')</option>
        </select>

        <span class="text-danger"> @{{errors.first('status')}} </span>
    </div>

    <div class="col-md-4">
        <label for="additional_phone">Additional Phone Number</label>
        <span v-for="(phone_number, index) in data.phone_numbers">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text" v-if="index == 0"><i class="fa fa-phone"></i></span>
                    <button class="btn btn-danger" 
                        @click="removePhoneNumber(index)"
                        type="button" v-else>
                        <i class="fa fa-minus"></i>
                    </button>
                </div>
                <input type="text" 
                    id="additional_phone"
                    class="form-control"
                    data-vv-as="Additional Phone Number"
                    v-model="phone_number.additional_value"
                    :name="'additional_phone'+index"
                    v-validate="'numeric|max:10|min:9'">
            </div>
            
            <span class="text-danger"> @{{errors.first('additional_phone' + index)}} </span>
            <br v-if="errors.first('additional_phone' + index)"/>
        </span>
        <button class="btn btn-primary"
            type="button"
            @click="addPhoneNumber">
            <i class="fa fa-plus"></i>
        </button>
    </div>

    <div class="col-md-4">
        <label class="form-label" for="reference">Driver Reference</label>
        <br>
            <input type="file"
                id="reference"
                v-validate="'ext:jpeg,jpg,png,pdf'"
                accept=".png, .jpg, .jpeg, .pdf"
                data-vv-as="Driver Reference"
                ref="choosefile"
                name="reference"
                class="form-control"
                @change="uploadImage"/>

        <span class="text-danger small">** Notice: File must be .jpg, .png, .jpeg, .pdf</span>
        <br/>
        <span class="text-danger"> @{{errors.first('reference')}} </span>
    </div>
    <div class="col-md-8 mt-5" v-if="is_pdf">
        <iframe 
            :src="data.reference ? data.reference : reference" 
            type="application/pdf" 
            style="width:100%; height:500px;" 
            frameborder="0">
        </iframe>
    </div>

    <div class="col-md-4 mt-5" v-if="!is_pdf">
        <img :src="data.reference ? data.reference : reference" 
            width="100%"
            v-if="reference || data.reference"/>
    </div>
</div>