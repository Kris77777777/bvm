<div class="row form-group">
    <div class="col-md-12">
        <label for="name">@lang('fleet.name')<span style="color: red">*</span></label>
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
        <label for="description">@lang('fleet.description')</label>
        <textarea 
            id="description"
            class="form-control"
            name="description"
            v-model="data.description">
        </textarea>
    </div>
</div>
