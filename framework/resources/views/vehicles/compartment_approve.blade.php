<div class="modal fade" id="approve{{$compartment->id}}" tabindex="-1" role="dialog" data-keyboard="false"
     data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-left">@lang('fleet.approve')</h4>
            </div>
            <div class="modal-body">
                <p>@lang('fleet.confirm_approve', ['attribute' => __('fleet.compartment')])</p>
            </div>
            <div class="modal-footer">
                <form action="{{ url('vehicles/'.$vehicle->id.'/compartment/' . $compartment->id . '/approve') }}" method="post">
                    @csrf
                    <button type="submit" class="btn btn-primary save-cancel">@lang('general.save')</button>
                    <button type="button" class="btn btn-default save-cancel" data-dismiss="modal">@lang('general.cancel')</button>
                </form>
            </div>
        </div>
    </div>
</div>
