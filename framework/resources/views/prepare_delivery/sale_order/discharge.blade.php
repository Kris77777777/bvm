<div :id="'discharge-modal-' + booking_compartment.id" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Vehicle Discharge</h4>
                <button type="button" class="close" data-dismiss="modal">&times;
                </button>
            </div>
            <form :action="'{{ url('/sale_orders') }}/' + booking_compartment.id + '/discharge'" method="POST">
                <div class="modal-body">
                    <p>Are sure vehicle discharge from customer location?</p>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-2" for="">Note</label>
                            <textarea class="form-control col-md-10" name="note" row="3" style="resize: vertical;" placeholder="Note"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    @csrf
                    <button class="btn btn-primary" type="submit">@lang('fleet.confirm')
                    </button>
                    <button type="button" class="btn btn-default"
                            data-dismiss="modal">@lang('fleet.close')</button>
                </div>
            </form>
        </div>
    </div>
</div>