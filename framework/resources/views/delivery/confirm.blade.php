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
                <form role="form" id="confirmForm{{$list->id}}">
                    <div class="container-fluid">
                        <div class="row form-group">
                            <div class="col-md-12">
                                <label class="form-label" for="seal_number">
                                    Seal Number
                                    <span style="color: red">*</span>
                                </label>
                                <input type="text" 
                                        id="seal_number_{{$list->id}}"
                                        class="form-control"
                                        value="{{$list->seal_number}}"
                                        name="seal_number">

                                <span class="text-danger" id="seal_number_error_{{$list->id}}"> </span>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label" for="delivery_note">
                                    Confirm Delivery Note
                                    <span style="color: red">*</span>
                                </label>
                                <input type="text" 
                                        id="delivery_note_{{$list->id}}"
                                        class="form-control"
                                        value="{{$list->delivery_note}}"
                                        name="delivery_note">

                                <span class="text-danger" id="delivery_note_error_{{$list->id}}"> </span>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label" for="custom_delivery_note">
                                    Confirm Custom Delivery Note
                                    <span style="color: red">*</span>
                                </label>
                                <input type="text" 
                                        id="custom_delivery_note_{{$list->id}}"
                                        class="form-control"
                                        value="{{$list->custom_delivery_note}}"
                                        name="custom_delivery_note">

                                <span class="text-danger" id="custom_delivery_note_error_{{$list->id}}"> </span>
                            </div>
                        </div>
                    </div>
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
