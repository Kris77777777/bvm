<div :id="'so-issue-table-modal-' + booking_compartment.id" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">List Issues  <span class="badge badge-danger">@{{ booking_compartment.issues ? booking_compartment.issues.length : 0 }}</span></h4>
                <button type="button" class="close" data-dismiss="modal">&times;
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="table-responsive">
                        <table class="table" id="data_table">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Issue</th>
                                <th>Note</th>
                                <th>Created By</th>
                                <th>Date</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(issue, index) in booking_compartment.issues">
                                    <td>@{{ index + 1 }}</td>
                                    <td>
                                        <template v-if="issue.trip_issue">
                                            <img :src="'{{ url('uploads') }}/' + issue.trip_issue.icon" style="width: 32px; height: 32px;"> @{{ issue.trip_issue.name }}
                                        </template>
                                    </td>
                                    <td>@{{ issue.note }}</td>
                                    <td>@{{ issue.user ? issue.user.name : null }}</td>
                                    <td>@{{ issue.created_at }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default"
                        data-dismiss="modal">@lang('fleet.close')</button>
            </div>
        </div>
    </div>
</div>
