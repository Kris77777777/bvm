<div class="row form-group">
    <div class="col-md-4">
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

    <div class="col-md-4">
        <label for="region">@lang('fleet.region')<span style="color: red">*</span></label>
        <input type="text" 
            id="region"
            class="form-control"
            data-vv-as="@lang('fleet.region')"
            v-model="data.region"
            name="region"
            v-validate="'required|alpha_num'"/>

        <span class="text-danger"> @{{errors.first('region')}} </span>
    </div>

    <div class="col-md-4">
        <label for="main_road">@lang('fleet.main_road')<span style="color: red">*</span></label>
        <select 
            v-select2
            id="main_road"
            class="form-control select2"
            data-vv-as="@lang('fleet.main_road')"
            v-model="data.main_route_id"
            name="main_road"
            v-validate="'required'">
            <option value="">-- Select @lang('fleet.main_road') --</option>
            <option :value="main_road.id" v-for="main_road in main_roads">@{{ main_road.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('main_road')}} </span>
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
