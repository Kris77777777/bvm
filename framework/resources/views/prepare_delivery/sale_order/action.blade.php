@if($data->status == 'preparation')
    <button class="btn btn-danger"
            @click="removeSelectCompartment(index)">Remove
    </button>
@else
    <div class="btn-group">
        <button type="button" class="btn btn-info dropdown-toggle"
                data-toggle="dropdown">
            <span class="fa fa-gear"></span>
            <span class="sr-only">Toggle Dropdown</span>
        </button>
        <div class="dropdown-menu custom" role="menu">
            <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#approaching-modal-' + booking_compartment.id" v-if="booking_compartment.status == 'in_progress'">
                <span class="fa fa-crosshairs" style="color: #269abc"></span>
                Approaching
            </a>
            <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#arrive-modal-' + booking_compartment.id" v-if="booking_compartment.status == 'in_progress' || booking_compartment.status == 'approaching'">
                <span class="fa fa-flag-checkered" style="color: #269abc"></span>
                Arrive
            </a>
            <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#discharge-modal-' + booking_compartment.id" v-if="booking_compartment.status == 'arrived'">
                <span class="fa fa-share" style="color: #00ad4e"></span>
                Discharge
            </a>
            <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#complete-modal-' + booking_compartment.id" v-if="booking_compartment.status == 'discharged'">
                <span class="fa fa-check" style="color: #00ad4e"></span>
                Complete
            </a>
            <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#so-issue-modal-' + booking_compartment.id">
                <span class="fa fa-info-circle text-warning"></span>
                Add New Issue
            </a>
            <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#so-issue-table-modal-' + booking_compartment.id">
                <span class="fa fa-info-circle text-warning"></span>
                List Issues  <span class="badge badge-danger">@{{ booking_compartment.issues.length }}</span>
            </a>
            <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#so-feedback-modal-' + booking_compartment.id">
                <span class="fa fa-comment" style="color: #269abc"></span>
                Add New Feedback
            </a>
            <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#so-feedback-table-modal-' + booking_compartment.id">
                <span class="fa fa-comment" style="color: #269abc"></span>
                List Feedback  <span class="badge badge-danger">@{{ booking_compartment.feedbacks.length }}</span>
            </a>
        </div>
    </div>
@endif

@include('prepare_delivery.sale_order.approaching')
@include('prepare_delivery.sale_order.arrive')
@include('prepare_delivery.sale_order.approaching')
@include('prepare_delivery.sale_order.complete')
@include('prepare_delivery.sale_order.add_new_issue')
@include('prepare_delivery.sale_order.issue_table')
@include('prepare_delivery.sale_order.add_new_feedback')
@include('prepare_delivery.sale_order.feedback_table')