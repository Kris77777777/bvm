<!-- Modal -->
<div id="myModal_{{$row->id}}" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">@lang('fleet.delete')</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.location')])</p>
            </div>
            <div class="modal-footer">
                <form action="/location/{{$row->id}}" method="post">
                    @method('DELETE') 
                    @csrf
                    <input type="hidden" value="{{$row->id}}"/>
                    <button id="del_btn" 
                            class="btn btn-danger" 
                            type="submit">
                            @lang('fleet.delete')
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                </form>
            </div>
        </div>
    </div>
</div>