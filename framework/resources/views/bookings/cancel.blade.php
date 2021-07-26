<div class="modal fade" id="cancel{{$list->id}}" tabindex="-1" role="dialog" data-keyboard="false"
     data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-left">@lang('fleet.cancel')</h4>
            </div>
            <div class="modal-body">
                <p>@lang('fleet.confirm_cancel', ['attribute' => __('fleet.booking')])</p>
            </div>
            <div class="modal-footer">
                <form action="{{ url('booking/' . $list->id . '/cancel') }}" method="post">
                    @csrf
                    <button type="submit" class="btn btn-danger save-cancel">@lang('general.ok')</button>
                    <button type="button" class="btn btn-default save-cancel" data-dismiss="modal">@lang('general.cancel')</button>
                </form>
            </div>
        </div>
    </div>
</div>
