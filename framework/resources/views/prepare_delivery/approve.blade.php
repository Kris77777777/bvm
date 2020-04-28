<div id="approve-{{$list->id}}" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">{{ __('fleet.approve_attribute', ['attribute' => __('fleet.delivery')]) }}</h4>
                <button type="button" class="close" data-dismiss="modal">&times;
                </button>
            </div>
            <div class="modal-body">
                <p>{{ __('fleet.confirm_check', ['attribute' => __('fleet.delivery')]) }}</p>
            </div>
            <div class="modal-footer">
                <form action="{{ url('prepare_delivery/' . $list->id) . '/approve' }}" method="post">
                    @csrf
                    <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
                    <button type="button" class="btn btn-default save-cancel" data-dismiss="modal">@lang('fleet.close')</button>
                </form>
            </div>
        </div>
    </div>
</div>
