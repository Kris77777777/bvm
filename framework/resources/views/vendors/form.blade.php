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
        <label for="name">Name<span style="color: red">*</span></label>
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

    <div class="col-md-6">
        <label for="email">Email</label>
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

    <div class="col-md-6">
        <label for="website">Website</label>
        <input type="text" 
                id="website"
                class="form-control"
                data-vv-as="Website"
                v-model="data.website"
                name="website"
                v-validate="'url'">

        <span class="text-danger"> @{{errors.first('website')}} </span>
    </div>
    <div class="col-md-6">
        <label for="address1">Address 1<span style="color: red">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
            </div>
            <input type="text" 
                id="address1"
                class="form-control"
                data-vv-as="Address 1"
                v-model="data.address1"
                name="address1"
                v-validate="'required'">
        </div>
        <span class="text-danger"> @{{errors.first('address1')}} </span>
    </div>

    <div class="col-md-6">
        <label for="address2">Address 2</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
            </div>
            <input type="text" 
                id="address2"
                class="form-control"
                data-vv-as="Address 2"
                v-model="data.address2"
                name="address2">
        </div>
    </div>

    <div class="col-md-12">
        <label>@lang('fleet.description')</label>
        <textarea class="form-control" 
            name="description" 
            v-model="data.description"
            rows="4">
        </textarea>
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