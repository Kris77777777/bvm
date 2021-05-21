<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table">
                <tbody class="hide-border-top">
                <tr>
                    <th width="350px">@lang('fleet.physical_stock')</th>
                    <td>
                        <strong>@{{ data.qty }}</strong>
                    </td>
                </tr>
                <tr>
                    <th width="350px">@lang('fleet.stock_booked')</th>
                    <td>@{{ data.booked_qty }}</td>
                </tr>
                <tr>
                    <th width="350px">@lang('fleet.total_stock_booked')</th>
                    <td>@{{ data.total_booked_qty }}</td>
                </tr>
                <tr>
                    <th width="350px">@lang('fleet.available_stock')</th>
                    <td>@{{ data.available_qty }}</td> 
                </tr>
                <tr>
                    <th width="350px">@lang('fleet.reserve_stock')<b style="color:red;">*</b>
                    </th>
                    <td>
                        <div class="input-group">
                            <input type="number" 
                                    class="form-control"
                                    v-model="data.reserved_qty"
                                    data-vv-as="{{ __('fleet.reserve_stock') }}"
                                    v-validate="'required|numeric'"
                                    id="reserve_stock"
                                    name="reserve_stock"
                                    disabled>

                            @if(checkUserPermission($user_per, 'product-inventory-reserve'))
                                <div class="input-group-prepend">
                                    <button class="btn btn-warning"
                                            @click="switchReserveButton"
                                            id="button_update"
                                            type="button">
                                        @lang('fleet.update')
                                    </button>
                                    <button class="btn btn-success"
                                            @click="saveReserveStock"
                                            id="button_save"
                                            type="button"
                                            hidden>
                                        @lang('fleet.save')
                                    </button>
                                </div>
                            @endif
                        </div>
                        <span class="text-danger">@{{ errors.first('reserve_stock') }}</span>
                    </td>
                </tr>
                @if(checkUserPermission($user_per, 'product-inventory-create'))
                    <tr>
                        <th width="350px">@lang('fleet.physical_stock_adjustment')
                            <b style="color:red;">*</b>
                        </th>
                        <td>
                            <input type="number" 
                                class="form-control" 
                                v-model="data.adjustment.qty"
                                data-vv-as="{{ __('fleet.physical_stock_adjustment') }}"
                                v-validate="'required'"
                                name="stock_adjustment">

                            <span class="text-danger">@{{ errors.first('stock_adjustment') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th width="350px">@lang('fleet.adjustment_note')<b style="color:red;">*</b></th>
                        <td>
                            <textarea 
                                rows="3" 
                                class="form-control"
                                v-model="data.adjustment.note"
                                data-vv-as="{{ __('fleet.adjustment_note') }}"
                                v-validate="'required'"
                                name="note">
                            </textarea>

                            <span class="text-danger">@{{ errors.first('note') }}</span>
                        </td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>
</div>