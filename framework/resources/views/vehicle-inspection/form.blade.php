<div class="row form-group">
    <div class="col-md-12">
        <label for="inspection_type">Inspection Type <span style="color: red">*</span></label>
        <select id="inspection_type" 
                name="inspection_type" 
                class="form-control" 
                style="width: 100%" 
                v-validate="'required'" 
                v-model="data.type">
            <option value="schedule">Schedule Inspection</option>
            <option value="daily">Daily Inspection</option>
        </select>

        <span class="text-danger"> @{{errors.first('vehicle')}} </span>
    </div>
</div>

<div class="row form-group">
    <div class="col-md-4">
        <label for="vehicle">Vehicle<span style="color: red">*</span></label>
        <select id="vehicle"
                v-select2
                class="form-control select2"
                name="vehicle"
                v-validate="'required'"
                data-vv-as="Vehicle"
                v-model="data.vehicle_id">
            <option>-- Select Vehicle --</option>
            <option :value="vehicle.id" v-for="vehicle in vehicles">@{{ vehicle.model }}</option>
        </select>

        <span class="text-danger"> @{{errors.first('vehicle')}} </span>
    </div>

    <div class="col-md-4">
        <label for="mileage">Mileage<span style="color: red">*</span></label>
        <input type="text" 
            id="mileage"
            class="form-control"
            data-vv-as="Mileage"
            v-model="data.mileage"
            name="mileage"
            v-validate="'required|numeric'"/>

        <span class="text-danger"> @{{errors.first('mileage')}} </span>
    </div>

    <div class="col-md-4">
        <label class="form-label">Inspection Date
            <span style="color: red">*</span>
        </label>
        <br/>
        <date-picker
            id="inspection_date"
            v-model="data.inspection_date"
            name="inspection_date"
            data-vv-as="Inspection Date"
            v-validate="'required'"
            value-type="DD-MM-YYYY HH:mm:ss"
            format="DD-MM-YYYY HH:mm:ss"
            type="datetime"
            disabled
        ></date-picker>

        <span class="text-danger"> @{{errors.first('inspection_date')}} </span>
    </div>

    <div class="col-md-12">
        <label for="note">Note</label>
        <textarea
            id="note"
            class="form-control"
            v-model="data.note"
            name="note">
        </textarea>

    </div>
</div>

<div class="row" v-for="(group, index) in data.question_groups">
    <div class="col-md-12">
        <b>@{{ group.name }}</b>
        &nbsp;&nbsp;&nbsp;&nbsp;
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" 
                :name="'is_all' + index" 
                v-model="data.question_groups[index].is_all"
                class="question_radio custom-control-input" 
                :id="'all_yes' + index"
                @change="checkAll(index)"
                value="yes"> 
            <label class="custom-control-label" :for="'all_yes' + index"> All Yes </label>
        </div>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" 
                :name="'is_all' + index" 
                v-model="data.question_groups[index].is_all"
                class="question_radio custom-control-input" 
                :id="'all_no' + index"
                @change="checkAll(index)"
                value="no"> 
            <label class="custom-control-label" :for="'all_no' + index"> All No </label>
        </div>
    </div>
    <hr>
    <div class="col-md-6" v-for="(question, i) in group.questions">
        <div class="form-group">
            <p>@{{ question.name }}</p>
            <div class="custom-control custom-radio custom-control-inline">
                <input type="radio" 
                    :name="'answer' + index + i" 
                    v-model="data.question_groups[index].questions[i].answer"
                    class="question_radio custom-control-input" 
                    :id="'yes' + index + i"
                    value="yes"> 
                <label class="custom-control-label" :for="'yes' + index + i"> Yes </label>
            </div>
            <div class="custom-control custom-radio custom-control-inline">
                <input type="radio" 
                    :name="'answer' + index + i" 
                    class="question_radio custom-control-input"
                    v-model="data.question_groups[index].questions[i].answer"
                    :id="'no' + index + i"
                    value="no">
                <label class="custom-control-label" :for="'no' + index + i"> No </label>
            </div>
            
            <input type="text"
                class="form-control"
                v-model="data.question_groups[index].questions[i].note"
                :name="'question_notes' + index + i">
        </div>
    </div>
</div>
