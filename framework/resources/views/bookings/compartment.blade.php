<div class="table-responsive">
    <table class="table table-strip">
        <thead>
            <tr>
                <th width="40px"></th>
                <th>Name</th>
                <th>Capacity</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr v-for="(compartment, index) in compartments">
                <td>
                    <div class="custom-control custom-checkbox mr-sm-2">
                        <input type="checkbox" 
                            :disabled="compartment.is_booked"
                            class="custom-control-input" :id="'action' + index">
                        <label class="custom-control-label" :for="'action' + index"></label>
                    </div>
                </td>
                <td>
                    @{{ compartment.name }}
                </td>
                <td>
                    @{{ compartment.amount }} @lang('fleet.lites')
                </td>
                <td>
                    <span class="badge badge-success" v-if="compartment.is_booked">@lang('fleet.booked')</span>
                    <span class="badge badge-primary" v-else>@lang('fleet.free')</span>
                </td>
            </tr>
        </tbody>
    </table>
</div>