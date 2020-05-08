<div :id="'so-feedback-modal-' + booking_compartment.id" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">New Feedback</h4>
                <button type="button" class="close" data-dismiss="modal">&times;
                </button>
            </div>
            <form :action="'{{ url('feedback/sale_order_delivery') }}/' + booking_compartment.id" method="POST">
                <input type="hidden" value="{{ $data->id }}" name="delivery_id">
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
