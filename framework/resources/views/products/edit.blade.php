@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-card float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.products')</h1>
    </div>
@endsection
@section('extra_css')
<style>
    .hide-border-top > tr > th {
        border-top: none !important;
    }
    .hide-border-top > tr > td {
        border-top: none !important;
    }
    .custom .nav-link.active {
        background-color:#3CB371 !important;
        color: #ffffff;
    }
</style>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route('product.index')}}">@lang('fleet.product')</a></li>
    <li class="breadcrumb-item active"> @lang('fleet.edit') @lang('fleet.product')</li>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">
                    @lang('fleet.edit') @lang('fleet.product')
                </h3>
            </div>
            <div class="card-body">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-pills custom">
                        <li class="nav-item">
                            <a class="nav-link active" href="#info-tab"
                                data-toggle="tab"> @lang('fleet.general_info') 
                                <i class="fa"></i>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#stock_tracking"
                                data-toggle="tab"> @lang('fleet.stock_tracking')  
                                <i class="fa"></i>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="tab-content mt-3">
                    <div class="tab-pane active" id="info-tab" v-cloak>
                        <br/>
                        <p>The<b style="color:red;">*</b> field are required</p>
                        <form action="#" @submit.prevent="submit">
                            @include('products.form')
                            
                            <div class="row">
                                <div class="col-md-12 mt-3 mb-3">
                                    <button type="submit" class="btn btn-success">Save</button>&nbsp;
                                    <a href="{{url('product')}}">
                                        <button type="button" class="btn btn-secondary">Back</button>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane" id="stock_tracking" v-cloak>
                        <form action="#" @submit.prevent="submit">
                            @include('products.stock_form')

                            <div class="row text-right">
                                <div class="col-md-12">
                                    <button type="submit" 
                                        class="btn btn-success">
                                        @lang('fleet.save')
                                    </button>
                                </div>
                            </div>
                        </form>
                        <br/>

                        <div class="nav-tabs-custom">
                            <ul class="nav nav-pills custom">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#stock_tracking_history"
                                        data-toggle="tab"> @lang('fleet.stock_tracking_history') 
                                        <i class="fa"></i>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="#reserve_stock_history"
                                        data-toggle="tab"> @lang('fleet.reserve_history')  
                                        <i class="fa"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content mt-3">
                            <div class="tab-pane active" id="stock_tracking_history">
                                <table class="table table-responsive-stack" id="data_table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Created Date</th>
                                            <th>Created By</th>
                                            <th>Latest Update</th>
                                            <th>In/Outs Qty</th>
                                            <th>Physical Stock</th>
                                            <th>Actual Stock</th>
                                            <th>Note</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($product->inventory_trackings->sortByDesc('created_at') as $list)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ formatDateTime($list->created_at) }}</td>
                                            <td>{{ $list->created_user->name ?? 'System from Order' }}</td>
                                            <td>{{ $list->created_at == $list->updated_at ? null : formatDateTime($list->updated_at)}}</td>
                                            <td>{{ number_format($list->qty,'2','.',',') }}</td>
                                            <td>{{ number_format($list->physical_stock,'2','.',',') }}</td>
                                            <td>{{ number_format($list->actual_stock,'2','.',',') }}</td>
                                            <td>{{ $list->note }}</td>
                                            <td style="text-transform: capitalize;
                                            @switch ($list->status)
                                            @case('pending')
                                            @break
                                            @case('confirmed')
                                                    color:#3674B3;
                                            @break
                                            @case('rejected')
                                                    color:#FA8072;
                                            @break
                                            @endswitch">{{ $list->status }}</td>
                                            <td>
                                                @if($list->status != 'confirmed' && $list->is_can_confirm && checkUserPermissionOr($user_per, ['product-inventory-confirm', 'product-inventory-reject', 'product-inventory-delete']))
                                                    <div class="btn-group">
                                                        <button type="button"
                                                                class="btn btn-info dropdown-toggle"
                                                                data-toggle="dropdown">
                                                            <span class="fa fa-gear"></span>
                                                            <span class="sr-only">Toggle Dropdown</span>
                                                        </button>
                                                        <div class="dropdown-menu custom" role="menu">
                                                            @if($list->status == 'pending')
                                                                @if(checkUserPermission($user_per, 'product-inventory-confirm'))
                                                                    <a class="dropdown-item"
                                                                        data-toggle="modal" href="#"
                                                                        data-target="#confirmInventoryModal-{{$list->id}}">
                                                                        <span class="fa fa-check-square-o"
                                                                                aria-hidden="true"
                                                                                style="color: DodgerBlue;font-size:18px"></span>
                                                                        @lang('fleet.confirm')
                                                                    </a>
                                                                @endif

                                                                @if(checkUserPermission($user_per, 'product-inventory-reject'))
                                                                    <a class="dropdown-item" href="#"
                                                                        data-toggle="modal"
                                                                        data-target="#rejectInventoryModal-{{$list->id}}">
                                                                        <span class="fa fa-ban"
                                                                                aria-hidden="true"
                                                                                style="color: #dd4b39"></span>
                                                                        Reject
                                                                    </a>
                                                                @endif
                                                            @endif
                                                            <a class="dropdown-item"
                                                                href="#"
                                                                data-toggle="modal"
                                                                data-target="#deleteInventoryModal-{{$list->id}}"><span
                                                                class="fa fa-trash" 
                                                                aria-hidden="true"
                                                                style="color: #dd4b39"></span> @lang('fleet.delete')
                                                            </a>
                                                        </div>
                                                    </div>

                                                    @if($list->status == 'pending')
                                                        @if(checkUserPermission($user_per, 'product-inventory-confirm'))
                                                            <div id="confirmInventoryModal-{{$list->id}}"
                                                                    class="modal fade" role="dialog">
                                                                <div class="modal-dialog">
                                                                    <!-- Modal content-->
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">@lang('fleet.confirm')</h4>
                                                                            <button type="button"
                                                                                    class="close"
                                                                                    data-dismiss="modal">
                                                                                &times;
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                                <p>@lang('fleet.confirm_okay', ['attribute' => __('fleet.stock_tracking')])</p>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <form action="{{ url('product/balance/status/' . $list->id) }}"
                                                                                    method="post">
                                                                                @csrf
                                                                                <input type="hidden"
                                                                                        name="status"
                                                                                        value="confirmed">
                                                                                <button class="btn btn-danger"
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

                                                        @if(checkUserPermission($user_per, 'product-inventory-reject'))
                                                            <div id="rejectInventoryModal-{{$list->id}}"
                                                                    class="modal fade" role="dialog">
                                                                <div class="modal-dialog">
                                                                    <!-- Modal content-->
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">@lang('fleet.reject')</h4>
                                                                            <button type="button"
                                                                                    class="close"
                                                                                    data-dismiss="modal">
                                                                                &times;
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                                <p>@lang('fleet.confirm_reject', ['attribute' => __('fleet.stock_tracking')])</p>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <form action="{{ url('product/balance/status/' . $list->id) }}"
                                                                                    method="post">
                                                                                @csrf
                                                                                <input type="hidden"
                                                                                        name="status"
                                                                                        value="rejected">
                                                                                <button class="btn btn-danger"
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

                                                    @if(checkUserPermission($user_per, 'product-inventory-delete'))
                                                        <div id="deleteInventoryModal-{{$list->id}}"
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
                                                                        <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.stock_tracking')])</p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <form action="{{ url('product/balance/' . $list->id) }}"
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

                            <div class="tab-pane" id="reserve_stock_history">
                            <table class="table table-responsive-stack" id="data_table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Quantity(s)</th>
                                            <th>Created Date</th>
                                            <th>Created By</th>
                                            <th>Approved By</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($product->reserve_stock_histories->sortByDesc('created_at') as $list)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ number_format($list->qty,'2','.',',') }}</td>
                                            <td>{{ formatDateTime($list->created_at) }}</td>
                                            <td>{{ $list->creator->name ?? 'N/A' }}</td>
                                            <td>{{ $list->approver->name }}</td>
                                            <td style="text-transform: capitalize;
                                            @switch ($list->status)
                                            @case('pending')
                                            @break
                                            @case('confirmed')
                                                    color:#3674B3;
                                            @break
                                            @case('rejected')
                                                    color:#FA8072;
                                            @break
                                            @endswitch">{{ $list->status }}</td>
                                            <td>
                                                @if($list->status != 'confirmed' && $list->is_can_confirm && checkUserPermissionOr($user_per, ['product-inventory-confirm', 'product-inventory-reject', 'product-inventory-delete']))
                                                    <div class="btn-group">
                                                        <button type="button"
                                                                class="btn btn-info dropdown-toggle"
                                                                data-toggle="dropdown">
                                                            <span class="fa fa-gear"></span>
                                                            <span class="sr-only">Toggle Dropdown</span>
                                                        </button>
                                                        <div class="dropdown-menu custom" role="menu">
                                                            @if($list->status == 'pending')
                                                                @if(checkUserPermission($user_per, 'product-inventory-confirm'))
                                                                    <a class="dropdown-item"
                                                                        data-toggle="modal" href="#"
                                                                        data-target="#confirmInventoryModal-{{$list->id}}">
                                                                        <span class="fa fa-check-square-o"
                                                                                aria-hidden="true"
                                                                                style="color: DodgerBlue;font-size:18px"></span>
                                                                        @lang('fleet.confirm')
                                                                    </a>
                                                                @endif

                                                                @if(checkUserPermission($user_per, 'product-inventory-reject'))
                                                                    <a class="dropdown-item" href="#"
                                                                        data-toggle="modal"
                                                                        data-target="#rejectInventoryModal-{{$list->id}}">
                                                                        <span class="fa fa-ban"
                                                                                aria-hidden="true"
                                                                                style="color: #dd4b39"></span>
                                                                        Reject
                                                                    </a>
                                                                @endif
                                                            @endif
                                                            <a class="dropdown-item"
                                                                href="#"
                                                                data-toggle="modal"
                                                                data-target="#deleteInventoryModal-{{$list->id}}"><span
                                                                class="fa fa-trash" 
                                                                aria-hidden="true"
                                                                style="color: #dd4b39"></span> @lang('fleet.delete')
                                                            </a>
                                                        </div>
                                                    </div>

                                                    @if($list->status == 'pending')
                                                        @if(checkUserPermission($user_per, 'product-inventory-confirm'))
                                                            <div id="confirmInventoryModal-{{$list->id}}"
                                                                    class="modal fade" role="dialog">
                                                                <div class="modal-dialog">
                                                                    <!-- Modal content-->
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">@lang('fleet.confirm')</h4>
                                                                            <button type="button"
                                                                                    class="close"
                                                                                    data-dismiss="modal">
                                                                                &times;
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                                <p>@lang('fleet.confirm_okay', ['attribute' => __('fleet.stock_tracking')])</p>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <form action="{{ url('product/balance/status/' . $list->id) }}"
                                                                                    method="post">
                                                                                @csrf
                                                                                <input type="hidden"
                                                                                        name="status"
                                                                                        value="confirmed">
                                                                                <button class="btn btn-danger"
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

                                                        @if(checkUserPermission($user_per, 'product-inventory-reject'))
                                                            <div id="rejectInventoryModal-{{$list->id}}"
                                                                    class="modal fade" role="dialog">
                                                                <div class="modal-dialog">
                                                                    <!-- Modal content-->
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">@lang('fleet.reject')</h4>
                                                                            <button type="button"
                                                                                    class="close"
                                                                                    data-dismiss="modal">
                                                                                &times;
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                                <p>@lang('fleet.confirm_reject', ['attribute' => __('fleet.stock_tracking')])</p>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <form action="{{ url('product/balance/status/' . $list->id) }}"
                                                                                    method="post">
                                                                                @csrf
                                                                                <input type="hidden"
                                                                                        name="status"
                                                                                        value="rejected">
                                                                                <button class="btn btn-danger"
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

                                                    @if(checkUserPermission($user_per, 'product-inventory-delete'))
                                                        <div id="deleteInventoryModal-{{$list->id}}"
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
                                                                        <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.stock_tracking')])</p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <form action="{{ url('product/balance/' . $list->id) }}"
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
    <script>
        const data = <?php echo json_encode($product) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/product/edit.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/product/stock.js')) }}"></script>
@endsection