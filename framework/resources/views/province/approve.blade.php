<div class="modal fade" id="changeStatus{{$province->id}}" tabindex="-1" role="dialog" data-keyboard="false"
     data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-left">Approve Province</h4>
            </div>
            <div class="modal-body">
                Are you sure want to approve this province ?
            </div>
            <div class="modal-footer">
                <form action="{{ url('province/' . $province->id . '/approve') }}" method="post">
                    @csrf
                    <input type="hidden" name="is_approve" value="{{ $province->is_approve ? 0 : 1 }}">
                    <button type="submit" class="btn btn-primary save-cancel">@lang('general.save')</button>
                    <button type="button" class="btn btn-default save-cancel" data-dismiss="modal"
                            onclick="defaultStatus({{$province->id}}, {{$province->is_approve ? 1 : 0}})">@lang('general.cancel')</button>
                </form>
            </div>
        </div>
    </div>
</div>
