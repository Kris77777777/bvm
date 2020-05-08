<div class="tab-pane" id="feedback-tab">
    <div class="row card-body">
        <div class="col-md-12">
            <div class="row mb-2">
                <h4>Feedback</h4>
                @if(checkUserPermission($user_per, 'feedback-create'))
                    <a href="#" data-target="#addFeedbackModal" data-toggle="modal" class="btn btn-primary ml-2">New Feedback</a>
                    <div id="addFeedbackModal" class="modal fade" role="dialog">
                        <div class="modal-dialog">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">New Feedback</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;
                                    </button>
                                </div>
                                <form action="{{ url('feedback/prepare_delivery/' . $data->id) }}" method="POST">
                                    <div class="modal-body">
                                        <div class="form-group mt-2">
                                            <div class="row">
                                                <textarea class="form-control col-md-12" name="feedback" row="3" required style="resize: vertical;" placeholder="Feedback"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        @csrf
                                        <button class="btn btn-success" type="submit">@lang('fleet.save')
                                        </button>
                                        <button type="button" class="btn btn-default"
                                                data-dismiss="modal">@lang('fleet.close')</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            @if(checkUserPermission($user_per, 'feedback-read'))
                <div class="table-responsive">
                    <table class="table" id="data_table">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Feedback</th>
                            <th>Created By</th>
                            <th>Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data->feedbacks as $index => $feedback)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $feedback->feedback }}</td>
                                <td>{{ $feedback->user->name ?? null }}</td>
                                <td>{{ $feedback->created_at }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>