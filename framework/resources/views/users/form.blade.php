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
    <div class="col-md-6">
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

    <div class="col-md-6">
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

    <div class="col-md-6">
        <label class="form-label" for="manager_id">Manager<span style="color: red">*</span></label>
        <single-select
            id="manager_id"
            data-vv-as="Manager"
            v-validate="'required'"
            v-model="data.manager_id"
            :options="managers"
            label="manager"
            name="manager_id"
            placeholder="Manager"
            track-by="id"
            :custom-label-fields="['name']"
        ></single-select>

        <span class="text-danger">@{{ errors.first('manager_id') }}</span>
    </div>

    <div class="col-md-6">
        <label for="email">Email<span style="color: red">*</span></label>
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
                v-validate="'email|required'">
        </div>
        <span class="text-danger"> @{{errors.first('email')}} </span>
    </div>

    <div class="col-md-6">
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

    <div class="col-md-6">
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

    <div class="col-md-6">
        <label class="control-label">Role<span style="color: red">*</span></label>
        <multiple-select
                v-model="data.role_ids"
                :options="roles"
                label="name"
                track-by="id"
                :multiple="true"
                :custom-label-fields="['name']"
                name="role_ids"
                v-validate="'required'"
                data-vv-as="Role">
        </multiple-select>

        <span class="text-danger">@{{ errors.first('role_ids') }}</span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-12">
        <label class="form-label" for="images">@lang('fleet.images')</label>
        <multi-image-uploader
            :error="error"
            label="{{ __('fleet.images') }}"
            size="{{mediaSize('thumbnail', 'size')}}"
            ph="{{mediaSize('thumbnail', 'ph')}}"
            pw="{{mediaSize('thumbnail', 'pw')}}"
            default-image="{{ asset('img/no-image.png') }}"
            :images="images"
            v-model="data.images"
        ></multi-image-uploader>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-12">
        <label class="form-label" for="documents">@lang('fleet.documents')</label>
        <multi-file-uploader
            :error="error"
            label="{{ __('fleet.documents') }}"
            size="{{mediaSize('thumbnail', 'size')}}"
            default-image="{{ asset('img/pdf.jpg') }}"
            :docs="documents"
            v-model="data.documents"
        ></multi-file-uploader>
    </div>
</div>