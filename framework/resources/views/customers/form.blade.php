    <div class="row form-group">
        <div class="col-md-12">
            <label for="customer_type">Customer Type <span style="color: red">*</span></label>
            <select id="customer_type" name="customer_type" class="form-control" 
                    style="width: 100%" required v-model="data.customer_type">
                <option value="individual_customer">Individual Customer</option>
                <option value="entity_customer">Entity Customer</option>
            </select>
        </div>
    </div>

    <div class="row form-group" 
        v-if="data.customer_type"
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
        <div class="col-md-4" v-if="data.customer_type == 'individual_customer'">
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

        <div class="col-md-4" v-if="data.customer_type == 'individual_customer'">
            <label for="last_name">Last Name<span style="color: red">*</span></label>
            <input type="text" 
                id="last_name"
                class="form-control"
                data-vv-as="Last Name"
                v-model="data.last_name"
                name="last_name"
                v-validate="'required'"/>

            <span class="text-danger"> @{{errors.first('last_name')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'entity_customer'">
            <span >
            <label for="entity_name">Entity Name<span style="color: red">*</span></label>
            <input type="text" 
                id="entity_name"
                class="form-control"
                data-vv-as="Entity Name"
                v-model="data.entity_name"
                name="entity_name"
                v-validate="'required|alpha_num'"/>
            </span>

            <span class="text-danger"> @{{errors.first('entity_name')}} </span>  
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'entity_customer'">
            <span>
            <label for="representative_full_name">Representative Full Name<span style="color: red">*</span></label>
            <input type="text" 
                id="representative_full_name"
                class="form-control"
                data-vv-as="Representative Full Name"
                v-model="data.representative_full_name"
                name="representative_full_name"
                v-validate="'required|alpha'"/>

            </span>
            <span class="text-danger"> @{{errors.first('representative_full_name')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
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

        <div class="col-md-4" v-if="data.customer_type">
            <label for="email">Email Address</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                </div>
                <input type="text" 
                    id="email"
                    class="form-control"
                    data-vv-as="Email"
                    v-model="data.email"
                    name="email"
                    v-validate="'email'">
            </div>
            <span class="text-danger"> @{{errors.first('email')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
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

        <div class="col-md-4" v-if="data.customer_type">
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

        <div class="col-md-4" v-if="data.customer_type">
            <label for="customer_no">Customer Number<span style="color:red">*</span></label>
            <div class="input-group">
                <input type="text" 
                    id="customer_no"
                    class="form-control"
                    v-model="data.customer_no"
                    data-vv-as="Customer Number"
                    v-validate="'required|numeric'"
                    name="customer_no" disabled/>
            </div>

            <span class="text-danger"> @{{errors.first('customer_no')}} </span>
        </div>
        
        <div class="col-md-4" v-if="data.customer_type">
            <label for="contract_number">Contract Number</label>
            <div class="input-group">                                        
                <input type="text" 
                    class="form-control"
                    id="contract_number"
                    data-vv-as="Contract Number"
                    v-model="data.contract_number"
                    name="contract_number"
                    v-validate="'alpha_num'"/>
            </div>

            <span class="text-danger"> @{{errors.first('contract_number')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
            <label class="form-label">Contract Expiry Date</label>
            <br/>
            <date-picker
                v-model="data.contract_expriy_date"
                name="contract_expriy_date"
                value-type="DD-MM-YYYY"
            ></date-picker>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'entity_customer'">
            <label for="registration_number">Registration Number<span style="color: red">*</span></label>                                
            <input type="text" 
                id="registration_number"
                class="form-control"
                data-vv-as="Registration Number"
                v-model="data.registration_number"
                name="registration_number"
                v-validate="'required|alpha_num'"/>

            <span class="text-danger"> @{{errors.first('registration_number')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'entity_customer'">
            <label for="patent_number">Patent Number<span style="color: red">*</span></label>                                
            <input type="text" 
                id="patent_number"
                class="form-control"
                data-vv-as="Patent Number"
                v-model="data.patent_number"
                name="patent_number"
                v-validate="'required|alpha_num'"/>

            <span class="text-danger"> @{{errors.first('patent_number')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'entity_customer'">
            <label for="represent_legal_id_type">Representative Legal ID Type</label>
            <select id="represent_legal_id_type" 
                name="represent_legal_id_type" 
                class="form-control" 
                v-model="data.represent_legal_id_type"
                style="width: 100%">
                <option value="">-- Please select Representative Legal ID Type --</option>
                <option value="NID">National ID</option>
                <option value="passport">Passport</option>
            </select>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'entity_customer'">
            <label for="represent_legal_id_number">Representative’s Legal ID Number</label>                                
            <input type="text" 
                class="form-control"
                id="represent_legal_id_number"
                data-vv-as="Representative’s Legal ID Number"
                v-model="data.represent_legal_id_number"
                name="represent_legal_id_number"
                v-validate="'alpha_num'"/>

            <span class="text-danger"> @{{errors.first('represent_legal_id_number')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'entity_customer'">
            <label class="form-label">Representative’s ID Issue Date</label>
            <br/>
            <date-picker
                v-model="data.represent_legal_id_date"
                name="represent_legal_id_date"
                value-type="DD-MM-YYYY"
            ></date-picker>

            <span class="text-danger"> @{{errors.first('represent_legal_id_date')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'entity_customer'">
            <label class="form-label">Representative’s ID Expiry Date</label>
            <br/>
            <date-picker
                v-model="data.represent_legal_id_expiry_date"
                name="represent_legal_id_expiry_date"
                value-type="DD-MM-YYYY"
            ></date-picker>

            <span class="text-danger"> @{{errors.first('represent_legal_id_expiry_date')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'individual_customer'">
            <label for="id_type">ID Type<span style="color: red">*</span></label>
            <select id="id_type" 
                    name="id_type" 
                    v-model="data.id_type"
                    v-validate="'required'"
                    data-vv-as="ID Type"
                    class="form-control" 
                    style="width: 100%">
                <option value="NID">National ID</option>
                <option value="passport">Passport</option>
            </select>

            <span class="text-danger"> @{{errors.first('id_type')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'individual_customer'">
            <label for="id_number">ID Number<span style="color: red">*</span></label>
            <div class="input-group">                                
                <input type="text" 
                    id="id_number"
                    class="form-control"
                    data-vv-as="ID Number"
                    v-model="data.id_number"
                    name="id_number"
                    v-validate="'required|alpha_num'"/>
            </div>

            <span class="text-danger"> @{{errors.first('id_number')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'individual_customer'">
            <label class="form-label">ID Issue Date <span style="color: red">*</span></label>
            <br/>
            <date-picker
                v-model="data.id_issued_date"
                name="id_issued_date"
                v-validate="'required'"
                data-vv-as="ID Issue Date"
                value-type="DD-MM-YYYY"
            ></date-picker>

            <span class="text-danger"> @{{errors.first('id_issued_date')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type == 'individual_customer'">
            <label class="form-label">ID Expired Date <span style="color: red">*</span></label>
            <br/>
            <date-picker
                v-model="data.id_expiry_date"
                name="id_expiry_date"
                data-vv-as="ID Expired Date"
                v-validate="'required'"
                value-type="DD-MM-YYYY"
            ></date-picker>

            <span class="text-danger"> @{{errors.first('id_expiry_date')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
            <label for="credit_term">Credit Term (Days)</label>                            
            <input type="text" 
                    id="credit_term"
                    class="form-control"
                    data-vv-as="Credit Term (Days)"
                    v-model="data.credit_term"
                    name="credit_term"
                    v-validate="'decimal'"/>

            <span class="text-danger"> @{{errors.first('credit_term')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
            <label for="credit_limit">Credit Limit (USD)</label>
            <input type="text" 
                    id="credit_limit"
                    class="form-control"
                    data-vv-as="Credit Limit (USD)"
                    v-model="data.credit_limit"
                    name="credit_limit"
                    v-validate="'decimal:2'"/>

            <span class="text-danger"> @{{errors.first('credit_limit')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
            <label for="gender">Gender<span style="color:red">*</span></label><br>
            <input type="radio" 
                    name="gender" 
                    id="male"
                    v-model="data.gender" 
                    class="flat-red" 
                    value="male"
                    checked> <label for="male">@lang('fleet.male')</label>&nbsp;
            <input type="radio" 
                    name="gender" 
                    id="female"
                    v-model="data.gender" 
                    class="flat-red"
                    value="female"> <label for="female">@lang('fleet.female')</label>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
            <label for="st_house_number">St Number / Customer's House Number</label>                            
            <input type="text" 
                    id="st_house_number"
                    class="form-control"
                    data-vv-as="St Number / Customer's House Number"
                    v-model="data.st_house_number"
                    @change="setBillingAddress"
                    v-validate="'alpha_num'"
                    name="st_house_number"/>

            <span class="text-danger"> @{{errors.first('st_house_number')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
            <label for="province">City / Province <span style="color: red">*</span></label>
            <select id="province" 
                    v-select2
                    name="province"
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

        <div class="col-md-4" v-if="data.customer_type">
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

        <div class="col-md-4" v-if="data.customer_type">
            <label for="commune">Commune <span style="color: red">*</span></label>
            <select id="commune" 
                    v-select2
                    name="commune" 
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

        <div class="col-md-4" v-if="data.customer_type">
            <label for="village">Village <span style="color: red">*</span></label>
            <select id="village" 
                    v-select2
                    name="village" 
                    class="form-control select2" 
                    v-model="data.village_id"
                    v-validate="'required'"
                    data-vv-as="Village"
                    :disabled="!data.commune_id"
                    @change="setBillingAddress"
                    style="width: 100%">
                <option value="">-- Please Select Village --</option>
                <option v-for="village in villages" :value="village.id">@{{ village.name }}</option>
            </select>

            <span class="text-danger"> @{{errors.first('village')}} </span>
        </div>

        <div class="col-md-8" v-if="data.customer_type">
            <label for="billing_address">BIlling Address</label>
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
                </div>
                <textarea 
                    class="form-control"
                    id="billing_address"
                    v-validate="'alpha_num'"
                    rows="4"
                    name="billing_address"
                    disabled
                    v-model="data.billing_address">
                </textarea>
            </div>

            <span class="text-danger"> @{{errors.first('billing_address')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
            <label for="category">Category<span style="color: red">*</span></label>
            <select id="category" 
                    name="category" 
                    class="form-control" 
                    data-vv-as="Category"
                    v-validate="'required'"
                    v-model="data.customer_category_id"
                    style="width: 100%">
                <option value="">-- Please Select Category --</option>
                <option v-for="category in categories" :value="category.id">@{{ category.name }}</option>
            </select>

            <span class="text-danger"> @{{errors.first('category')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_category_id && data.customer_category_id != 1">
            <label for="wholesaler">Wholesaler</label>

            <single-select
                id="wholesaler"
                data-vv-as="Wholesaler"
                v-model="data.wholesaler_id"
                :options="wholesalers"
                @input="getWholesalerName"
                label="wholesaler"
                v-validate="'required'"
                name="wholesaler"
                placeholder="Select Wholesaler"
                track-by="id"
                :custom-label-fields="['name']"
            ></single-select>
 
            <span class="text-danger"> @{{errors.first('wholesaler')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_category_id && data.customer_category_id != 1">
            <label for="customer_location_code">Customer Location Code</label>
            <input type="text" 
                    id="customer_location_code"
                    class="form-control"
                    data-vv-as="Customer Location Code"
                    v-model="data.customer_location_code"
                    v-validate="'alpha_num'"
                    name="customer_location_code"/>

            <span class="text-danger"> @{{errors.first('customer_location_code')}} </span>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
            <label for="email">Additional Email Address</label>
            <span v-for="(mail, index) in data.emails">
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="index == 0"><i class="fa fa-envelope"></i></span>
                        <button class="btn btn-danger" 
                            @click="removeEmail(index)"
                            type="button" v-else>
                            <i class="fa fa-minus"></i>
                        </button>
                    </div>
                    <input type="text" 
                        id="addtional_email"
                        class="form-control"
                        data-vv-as="Email"
                        v-model="mail.additional_value"
                        :name="'email' + index"
                        v-validate="'email'">
                </div>
                
                <span class="text-danger"> @{{errors.first('email' + index)}} </span>
                <br v-if="errors.first('email' + index)"/>
            </span>
            <button class="btn btn-primary"
                type="button"
                @click="addEmail">
                <i class="fa fa-plus"></i>
            </button>
        </div>

        <div class="col-md-4" v-if="data.customer_type">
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

        <div class="col-md-4" v-if="data.customer_type">
            <label class="form-label" for="customer_reference">Customer Reference<span style="color: red">*</span></label>
            <br>
                <input type="file"
                    id="customer_reference"
                    v-validate="data.id ? 'ext:jpeg,jpg,png,pdf' : 'ext:jpeg,jpg,png,pdf|required'"
                    accept=".png, .jpg, .jpeg, .pdf"
                    data-vv-as="Customer Reference"
                    ref="choosefile"
                    name="customer_reference"
                    class="form-control"
                    @change="uploadImage"/>

            <span class="text-danger small">** Notice: File must be .jpg, .png, .jpeg, .pdf</span>
            <br/>
            <span class="text-danger"> @{{errors.first('customer_reference')}} </span>
        </div>
        <div class="col-md-8 mt-5" v-if="data.customer_type && is_pdf">
            <iframe 
                :src="data.customer_reference ? data.customer_reference : customer_reference" 
                type="application/pdf" 
                style="width:100%; height:500px;" 
                frameborder="0">
            </iframe>
        </div>

        <div class="col-md-4 mt-5" v-if="data.customer_type && !is_pdf">
            <img :src="data.customer_reference ? data.customer_reference : customer_reference" 
                width="100%"
                v-if="customer_reference || data.customer_reference"/>
        </div>

        
    </div>
