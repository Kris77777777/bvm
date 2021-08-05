<div class="table-responsive">
    <table class="table" id="data_table">
        <thead>
            <tr>
                <th>No</th>
                <th>Quantity(s)</th>
                <th>Created Date</th>
                <th>Created By</th>
                <th>Approved By</th>
                <th>Status</th>
                @if(checkUserPermissionOr($user_per, ['product-reserve-approve', 'product-reserve-delete']))
                <th>Action</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($product->reserve_stock_histories->sortByDesc('created_at') as $list)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ number_format($list->qty,'2','.',',') }}</td>
                <td>{{ formatDateTime($list->created_at) }}</td>
                <td>{{ $list->creator->name ?? 'N/A' }}</td>
                <td>{{ $list->approver->name ?? 'N/A' }}</td>
                <td style="text-transform: capitalize;
                @switch ($list->status)
                @case('pending')
                @break
                @case('approved')
                        color:#3674B3;
                @break
                @endswitch">{{ $list->status }}</td>
                <td>
                    @if(checkUserPermissionOr($user_per, ['product-reserve-approve', 'product-reserve-delete']))
                        @if($list->status == 'pending')
                        <div class="btn-group">
                            <button type="button"
                                    class="btn btn-info dropdown-toggle"
                                    data-toggle="dropdown">
                                <span class="fa fa-gear"></span>
                                <span class="sr-only">Toggle Dropdown</span>
                            </button>
                            <div class="dropdown-menu custom" role="menu">
                                @if($list->status == 'pending')
                                    @if(checkUserPermission($user_per, 'product-reserve-approve'))
                                        <a class="dropdown-item"
                                            data-toggle="modal" href="#"
                                            data-target="#approveReserve-{{$list->id}}">
                                            <span class="fa fa-check-square-o"
                                                    aria-hidden="true"
                                                    style="color: DodgerBlue;font-size:18px"></span>
                                            @lang('fleet.approve')
                                        </a>
                                    @endif

                                    @if(checkUserPermission($user_per, 'product-reserve-delete'))
                                        <a class="dropdown-item" href="#"
                                            data-toggle="modal"
                                            data-target="#deleteReserve-{{$list->id}}">
                                            <span class="fa fa-trash"
                                                    aria-hidden="true"
                                                    style="color: #dd4b39"></span>
                                                    @lang('fleet.delete')
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                        @endif

                        @if($list->status == 'pending')
                            @if(checkUserPermission($user_per, 'product-reserve-approve'))
                                <div id="approveReserve-{{$list->id}}"
                                        class="modal fade" role="dialog">
                                    <div class="modal-dialog">
                                        <!-- Modal content-->
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">@lang('fleet.approve')</h4>
                                                <button type="button"
                                                        class="close"
                                                        data-dismiss="modal">
                                                    &times;
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                    <p>@lang('fleet.confirm_approve', ['attribute' => __('fleet.reserve_history')])</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form action="{{ url('product/balance/reserve/' . $list->id . '/approve') }}"
                                                        method="post">
                                                    @csrf
                                                    <input type="hidden"
                                                            name="status"
                                                            value="confirmed">
                                                    <button class="btn btn-primary"
                                                            type="submit"
                                                            data-submit="">Yes
                                                    </button>
                                                    <button type="button"
                                                            class="btn btn-default"
                                                            data-dismiss="modal">@lang('fleet.close')</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif

                        @if(checkUserPermission($user_per, 'product-reserve-delete'))
                            <div id="deleteReserve-{{$list->id}}"
                                    class="modal fade" role="dialog">
                                <div class="modal-dialog">
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">@lang('fleet.delete')</h4>
                                            <button type="button" class="close"
                                                    data-dismiss="modal">&times;
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.reserve_history')])</p>
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ url('product/balance/reserve/' . $list->id . '/delete') }}"
                                                    method="post">
                                                @csrf
                                                {{ method_field('delete') }}
                                                <button class="btn btn-danger"
                                                        type="sumit"
                                                        data-submit="">@lang('fleet.delete')</button>
                                                <button type="button"
                                                        class="btn btn-default"
                                                        data-dismiss="modal">@lang('fleet.close')</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9999" class="text-center">No record</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>