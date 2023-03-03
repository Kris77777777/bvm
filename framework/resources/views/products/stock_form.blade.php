<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table">
                <tbody class="hide-border-top">
                <tr>
                    <th width="350px">@lang('fleet.physical_stock')</th>
                    <td>
                        <strong>@{{ Number(data.qty).toLocaleString() }}.00</strong>
                    </td>
                </tr>
                <tr>
                    <th width="350px">@lang('fleet.stock_booked')</th>
                    <td>@{{ Number(data.booked_qty).toLocaleString() }}.00</td>
                </tr>
                {{-- <tr>
                    <th width="350px">@lang('fleet.total_stock_booked')</th>
                    <td>@{{ data.total_booked_qty }}</td>
                </tr> --}}
                <tr>
                    <th width="350px">@lang('fleet.available_stock')</th>
                    <td>@{{ Number(data.available_qty).toLocaleString() }}.00</td>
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
                                <div class="input-group-prepend" v-if="data.pending_reserve_count == 0">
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

                                <div class="input-group-prepend" v-else>
                                    <button class="btn btn-info"
                                            type="button">
                                        @lang('fleet.pending')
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
                        <th width="350px">@lang('fleet.stock_adjustment_type')<b style="color:red;">*</b></th>
                        <td>
                            <single-select
                                id="stock_adjustment_type"
                                data-vv-as="@lang('fleet.stock_adjustment_type')"
                                v-model="data.adjustment.stock_adjustment_type_id"
                                :options="stock_adjustment_types"
                                label="stock_adjustment_type"
                                name="stock_adjustment_type"
                                v-validate="'required'"
                                placeholder="@lang('fleet.stock_adjustment_type')"
                                track-by="id"
                                :custom-label-fields="['name']"
                            ></single-select>

                            <span class="text-danger">@{{ errors.first('stock_adjustment_type') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th width="350px">@lang('fleet.adjustment_note')</th>
                        <td>
                            <textarea 
                                rows="3" 
                                class="form-control"
                                v-model="data.adjustment.note"
                                name="note">
                            </textarea>
                        </td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>
</div>