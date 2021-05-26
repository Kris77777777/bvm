<div class="modal fade" id="travel_status{{$row->id}}" tabindex="-1" role="dialog" data-keyboard="false"
     data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-left">@lang('fleet.arrive_in_parking')</h4>
            </div>
            <div class="modal-body">
                <p>@lang('fleet.confirm_arrive_in_parking', ['attribute' => __('fleet.vehicle')])</p>
            </div>
            <div class="modal-footer">
                <form action="{{ url('vehicles/' . $row->id . '/travel_status') }}" method="post">
                    @csrf
                    <input type="hidden" name="travel_status" value="arrive_in_parking">
                    <button type="submit" class="btn btn-primary save-cancel">@lang('general.save')</button>
                    <button type="button" class="btn btn-default save-cancel" data-dismiss="modal">@lang('general.cancel')</button>
                </form>
            </div>
        </div>
    </div>
</div>
