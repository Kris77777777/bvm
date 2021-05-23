<div id="start-delivery-{{$list->id}}" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">@lang('fleet.start')</h4>
                <button type="button" class="close" data-dismiss="modal">&times;
                </button>
            </div>
            <div class="modal-body">
                <p>@lang('fleet.confirm_start', ['attribute' => __('fleet.delivery')])</p>
            </div>
            <div class="modal-footer">
                <form action="{{ url('delivery/' . $list->id) . '/start_delivery' }}" method="post">
                    @csrf
                    <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.yes')</button>
                    <button type="button" class="btn btn-default save-cancel" data-dismiss="modal">@lang('fleet.close')</button>
                </form>
            </div>
        </div>
    </div>
</div>