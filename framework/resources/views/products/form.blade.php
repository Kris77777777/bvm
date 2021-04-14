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
            default-image="{{ asset('img/no-item.png') }}"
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
            v-validate="'required|alpha'"/>

        <span class="text-danger"> @{{errors.first('name')}} </span>
    </div>

    <div class="col-md-6">
        <label for="name">Price<span style="color: red">*</span></label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-usd"></i></span>
            </div>
            <input type="text" 
                id="price"
                class="form-control"
                data-vv-as="Price"
                v-model="data.price"
                name="price"
                v-validate="'required|decimal:2|max:10'"/>
        </div>
        
        <span class="text-danger"> @{{errors.first('price')}} </span>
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