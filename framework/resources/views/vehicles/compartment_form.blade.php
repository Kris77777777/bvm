<div class="row form-group">
    <div class="col-md-6">
        <label for="capacity">@lang('fleet.capacity')<span style="color: red">*</span></label>
        <input type="text" 
            id="capacity"
            class="form-control"
            data-vv-as="{{ __('fleet.capacity') }}"
            v-model="data.capacity"
            name="capacity"
            v-validate="'required|numeric'"/>

        <span class="text-danger"> @{{errors.first('capacity')}} </span>
    </div>

    <div class="col-md-6">
        <label for="name">@lang('fleet.name')<span style="color: red">*</span></label>
        <input type="text" 
            id="name"
            class="form-control"
            data-vv-as="{{ __('fleet.name') }}"
            v-model="data.name"
            name="name"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('name')}} </span>
    </div>

    <div class="col-md-12">
        <label for="description">@lang('fleet.description')</label>
        <textarea class="form-control"
            row="2"
            v-model="data.description"
            name="description">
        </textarea>
    </div>
</div>




    