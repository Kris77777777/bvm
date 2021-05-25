<div class="row form-group" 
    :class="{'has-error' : errors.first('image')}">
    <div class="col-md-12">
        <label class="control-label">
            Icon
        </label>
        <single-image-uploader
            :error="error"
            label="Icon"
            size="{{ mediaSize('icon', 'size') }}"
            ph="{{ mediaSize('icon', 'ph') }}"
            pw="{{ mediaSize('icon', 'pw') }}"
            default-image="{{ asset('img/issue_image.jpg') }}"
            :image="image"
            v-model="data.image"
        ></single-image-uploader>

        <span class="help-block d-block">@{{ errors.first('image') }}</span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-12">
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

    <div class="col-md-12">
        <label for="description">@lang('fleet.description')</label>
        <textarea 
            id="description"
            class="form-control"
            row="2"
            name="description"
            v-model="data.description">
        </textarea>
    </div>
</div>
