<div class="row form-group">
    <div class="col-md-12">
        <label for="title">Title
            <span style="color: red">*</span>
        </label>
        <br/>
        <input
            id="title"
            v-model="data.title"
            class="form-control"
            name="title"
            data-vv-as="Title"
            v-validate="'required'"
        />

        <span class="text-danger"> @{{errors.first('title')}} </span>
    </div>
    <div class="col-md-12">
        <label for="description">Description</label>
        <br/>
        <textarea
            id="description"
            v-model="data.description"
            class="form-control"
            name="description"
        ></textarea>
    </div>
</div>