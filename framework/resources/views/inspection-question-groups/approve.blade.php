<div class="modal fade" id="changeStatus{{$list->id}}" tabindex="-1" role="dialog" data-keyboard="false"
     data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-left">@lang('fleet.approve')</h4>
            </div>
            <div class="modal-body">
                <p>@lang('fleet.confirm_approve', ['attribute' => __('fleet.question_group')])</p>

            </div>
            <div class="modal-footer">
                <form action="{{ url('inspection-question-group/' . $list->id . '/approve') }}" method="post">
                    @csrf
                    <input type="hidden" name="is_approve" value="{{ $list->is_approve ? 0 : 1 }}">
                    <button type="submit" class="btn btn-primary save-cancel">@lang('general.save')</button>
                    <button type="button" class="btn btn-default save-cancel" data-dismiss="modal"
                            onclick="defaultStatus({{$list->id}}, {{$list->is_approve ? 1 : 0}})">@lang('general.cancel')</button>
                </form>
            </div>
        </div>
    </div>
</div>
