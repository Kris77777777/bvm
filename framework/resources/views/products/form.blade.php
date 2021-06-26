<div class="row form-group" 
    :class="{'has-error' : errors.first('image')}">
    <div class="col-md-12">
        <label class="control-label">
            Image
            <span style="color: red" v-if="!data.id">*</span>
        </label>
        <single-image-uploader
            :error="error"
            label="Thumbnail"
            size="{{ mediaSize('thumbnail', 'size') }}"
            ph="{{ mediaSize('thumbnail', 'ph') }}"
            pw="{{ mediaSize('thumbnail', 'pw') }}"
            default-image="{{ asset('img/no-item.png') }}"
            :image="image"
            v-model="data.image"
        ></single-image-uploader>

        <span class="help-block d-block">@{{ errors.first('image') }}</span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-12">
        <label for="name">Name<span style="color: red">*</span></label>
        <input type="text" 
            id="name"
            class="form-control"
            data-vv-as="Name"
            v-model="data.name"
            name="name"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('name')}} </span>
    </div>

    <div class="col-md-12">
        <label for="description">Description</label>
        <textarea 
            id="description"
            class="form-control"
            name="description"
            v-model="data.description">
        </textarea>
    </div>
</div>