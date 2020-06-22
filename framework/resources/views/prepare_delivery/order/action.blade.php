@if($data->status == 'preparation')
    <button class="btn btn-danger"
            @click="removeSelectCompartment(index)">Remove
    </button>
@else
    <template v-if="['in_progress', 'approaching', 'arrived', 'discharged'].includes(booking_compartment.status) || {{checkUserPermissionOr($user_per, ['issue-create', 'issue-read', 'feedback-create', 'feedback-read']) ? 'true' : 'false'}}">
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

                @if(checkUserPermission($user_per, 'issue-create'))
                    <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#so-issue-modal-' + booking_compartment.id">
                        <span class="fa fa-info-circle text-warning"></span>
                        Add New Issue
                    </a>
                @endif

                @if(checkUserPermission($user_per, 'issue-read'))
                    <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#so-issue-table-modal-' + booking_compartment.id">
                        <span class="fa fa-info-circle text-warning"></span>
                        List Issues  <span class="badge badge-danger">@{{ booking_compartment.issues ? booking_compartment.issues.length : 0 }}</span>
                    </a>
                @endif

                @if(checkUserPermission($user_per, 'feedback-create'))
                    <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#so-feedback-modal-' + booking_compartment.id">
                        <span class="fa fa-comment" style="color: #269abc"></span>
                        Add New Feedback
                    </a>
                @endif

                @if(checkUserPermission($user_per, 'feedback-read'))
                    <a style="cursor: pointer;" class="dropdown-item" data-toggle="modal" :data-target="'#so-feedback-table-modal-' + booking_compartment.id">
                        <span class="fa fa-comment" style="color: #269abc"></span>
                        List Feedback  <span class="badge badge-danger">@{{ booking_compartment.feedbacks ? booking_compartment.feedbacks.length : 0 }}</span>
                    </a>
                @endif
            </div>
        </div>

        @include('prepare_delivery.order.approaching')
        @include('prepare_delivery.order.arrive')
        @include('prepare_delivery.order.discharge')
        @include('prepare_delivery.order.approaching')
        @include('prepare_delivery.order.complete')
        @if(checkUserPermission($user_per, 'issue-create'))
            @include('prepare_delivery.order.add_new_issue')
        @endif
        @if(checkUserPermission($user_per, 'issue-read'))
            @include('prepare_delivery.order.issue_table')
        @endif
        @if(checkUserPermission($user_per, 'feedback-create'))
            @include('prepare_delivery.order.add_new_feedback')
        @endif
        @if(checkUserPermission($user_per, 'feedback-read'))
            @include('prepare_delivery.order.feedback_table')
        @endif
    </template>
@endif