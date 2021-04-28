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
        <label for="question_group">Question Group <span style="color: red">*</span></label>
        <select id="question_group" 
                name="question_group" 
                v-select2
                class="form-control select2" 
                v-model="data.group_id"
                v-validate="'required'"
                data-vv-as="Question Group"
                style="width: 100%">
            <option value="">-- Please Select Question Group --</option>
            <option v-for="group in groups" :value="group.id">@{{ group.name }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('question_group')}} </span>
    </div>

    <div class="col-md-12">
        <label for="sort">Sort<span style="color: red">*</span></label>
        <input type="number" 
            id="sort"
            class="form-control"
            data-vv-as="Sort"
            v-model="data.sort"
            min="1"
            name="sort"
            v-validate="'required|numeric'"/>

        <span class="text-danger"> @{{errors.first('sort')}} </span>
    </div>
</div>