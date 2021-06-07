<div id="myModal-{{$list->id}}" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">@lang('fleet.confirm')</h4>
                <button type="button" class="close" data-dismiss="modal">&times;
                </button>
            </div>
            <div class="modal-body">
                <p>@lang('fleet.confirm_fill', ['attribute' => __('fleet.delivery')])</p>
                <form role="form" action="{{ url('delivery/' . $list->id) . '/confirm' }}" method="post">
                    @csrf
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="button"
                            onclick="confirm_delivery({{$list->id}})">@lang('fleet.confirm')
                        </button>
                        <button type="button" class="btn btn-default"
                            data-dismiss="modal">@lang('fleet.close')
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
