<div :id="'so-feedback-table-modal-' + booking_compartment.id" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">List Feedback  <span class="badge badge-danger">@{{ booking_compartment.feedbacks ? booking_compartment.feedbacks.length : 0}}</span></h4>
                <button type="button" class="close" data-dismiss="modal">&times;
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="table-responsive">
                        <table class="table" id="feedback_table">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Feedback</th>
                                <th>Created By</th>
                                <th>Date</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(feedback, index) in booking_compartment.feedbacks">
                                    <td>@{{ index + 1 }}</td>
                                    <td>@{{ feedback.feedback }}</td>
                                    <td>@{{ feedback.user ? feedback.user.name : null }}</td>
                                    <td>@{{ feedback.created_at }}</td>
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
