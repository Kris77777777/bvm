@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .custom .nav-link.active {
            background-color: #3CB371 !important;
            color: inherit;
        }
    </style>
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-cubes float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.products')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url("/product")}}">@lang('fleet.products')</a></li>
    <li class="breadcrumb-item active">Edit Product</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card card-success" id="creatProduct">
                <div class="card-header">
                    <h3 class="card-title">Edit Product</h3>
                </div>
                <div class="card-body">
                    <div class="nav-tabs-custom">
                        <ul class="nav nav-pills custom">
                            <li class="nav-item"><a class="nav-link active" href="#info-tab"
                                                    data-toggle="tab"> @lang('fleet.general_info') <i
                                            class="fa"></i></a></li>
                            @if(checkUserPermission($user_per, 'product-inventory-read'))
                                <li class="nav-item"><a class="nav-link" href="#inventory-tracking-tab"
                                                        data-toggle="tab"> Inventory Tracking <i
                                                class="fa"></i></a>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <div class="tab-content">
                        <p>The<b style="color:red;">*</b> field are required</p>
                        <div class="tab-pane active" id="info-tab">
                            <form method="post" class="form-horizontal" action="{{url('product\update')}}"
                                  enctype="multipart/form-data" id="product_form">
                                {{ csrf_field() }}
                                <div class="card card-success">
                                    <div class="card-header">
                                        <i class="fa fa-globe"></i>&nbsp;&nbsp;<span>Language</span>
                                    </div>
                                    <div class="card-body">
                                <div class="nav-tabs-custom">
                                    <ul class="nav nav-pills custom">
                                        <li class="nav-item"><a class="nav-link active" href="#english-tab"
                                                                data-toggle="tab">English<i
                                                        class="fa"></i></a></li>
                                        <li class="nav-item"><a class="nav-link" href="#khmer-tab"
                                                                data-toggle="tab">Khmer<i
                                                        class="fa"></i></a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="english-tab">
                                        <input type="hidden" name="id" value="{{$product->id}}">
                                        <div class="row card-body">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="col-xs-5 control-label">@lang('fleet.product_name')</label><b
                                                            style="color: red">*</b>
                                                    <div class="col-xs-6">
                                                        <input type="text" class="form-control" name="product_name"
                                                               value="{{$product->name}}" placeholder="Name" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="khmer-tab">
                                        <div class="row card-body">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="col-xs-5 control-label">@lang('fleet.product_name')</label><b
                                                            style="color: red">*</b>
                                                    <div class="col-xs-5">
                                                        <input type="text" class="form-control" name="product_name_kh"
                                                               value="{{$product->name_kh}}" placeholder="Name"
                                                               required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    </div>
                                </div>
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">@lang('fleet.price')</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="price" required value="{{$product->price}}" class="form-control" placeholder="Enter price">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">@lang('fleet.product_code')</label><b
                                                    style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" class="form-control" name="code"
                                                       placeholder="Code" value="{{$product->code}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Image</label>
                                            <input type="file" name="product_image" class="form-control"
                                                   id="product_image" onchange='openFile(event)'
                                                   accept=".png, .jpg, .jpeg"><br>
                                            @if($product->image != null)
                                                <img src="{{URL::to('./uploads')}}/{{$product->image}}"
                                                     class="img-thumbnail" style='width: 70px;height: 70px;'
                                                     id="show">
                                                <input type="hidden" name="image_hidden"
                                                       value="{{$product->image}}" id='hidden'>
                                            @else
                                                <img src="{{ asset("img/no-user.jpg")}}" class="img-thumbnail"
                                                     id="show" height="70px" width="70px">
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">@lang('fleet.description')</label>
                                            <textarea class="form-control"
                                                      name="product_description">{{$product->description}}</textarea>
                                        </div>
                                    </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-success"
                                            id="submitButton">Update</button>
                                    <a href="{{url('product')}}">
                                        <button type="button" class="btn btn-secondary">Back</button>
                                    </a>
                                </div>
                                </div>
                            </form>
                        </div>
                        @if(checkUserPermission($user_per, 'product-inventory-read'))
                            <div class="tab-pane" id="inventory-tracking-tab">
                                <div class="row card-body">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <form action="{{ url('product/balance/store') }}" method="POST"
                                                  id="product_inventory">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{$product->id}}">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <tbody>
                                                        <tr>
                                                            <th width="350px">Physical Stock</th>
                                                            <td>{{ number_format($product->qty,'2','.',',') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th width="350px">Stock Booked for Delivery</th>
                                                            <td>{{ number_format($product->qty + $product->inventory_trackings->where('status', 'pending')->sum('qty'),'2','.',',') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th width="350px">Available Stock</th>
                                                            <td>{{ number_format($product->qty + $product->inventory_trackings->where('status', 'pending')->sum('qty'),'2','.',',') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th width="350px">Reserve Stock<b style="color:red;">*</b>
                                                            </th>
                                                            <td>
                                                                <div class="input-group mb-3">
                                                                    <input type="number" class="form-control"
                                                                           id="reserve_stock"
                                                                           onkeydown="if (event.keyCode == 13) {event.preventDefault(); saveReserveStock()}"
                                                                           value="{{ floatval($product->reserve_qty ?? 0 )}}"
                                                                           readonly>
                                                                    @if(checkUserPermission($user_per, 'product-inventory-reserve'))
                                                                        <div class="input-group-prepend"
                                                                             id="button_reserve_stock">
                                                                            <button class="btn btn-warning"
                                                                                    type="button"
                                                                                    onclick="clickedUpdateReserveStock()">
                                                                                Update
                                                                            </button>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        {{-- <tr>
                                                            <th width="350px">Unassigned Stock For Delivery</th>
                                                            <td>{{ number_format($product->qty + $product->inventory_trackings->where('status', 'pending')->sum('qty') - $product->reserve_qty,'2','.',',') }}</td>
                                                        </tr> --}}
                                                        @if(checkUserPermission($user_per, 'product-inventory-create'))
                                                            <tr>
                                                                <th width="350px">Physical Stock Adjustment<b
                                                                            style="color:red;">*</b></th>
                                                                <td>
                                                                    <input type="number" class="form-control" name="qty"
                                                                           value="{{old('qty')}}" required>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th width="350px">Adjustment Note<b style="color:red;">*</b></th>
                                                                <td>
                                                                    <textarea rows="3" class="form-control"
                                                                              value="{{old('note')}}" name="note"
                                                                              required></textarea>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </form>
                                            @if(checkUserPermission($user_per, 'product-inventory-create'))
                                                <div class="col-md-12">
                                                    <button type="submit" class="btn btn-success"
                                                            form="product_inventory">Add New
                                                    </button>
                                                </div>
                                            @endif
                                            <br>
                                            <br>
                                            <label>Inventory Tracking List</label>
                                            <table class="table" id="data_table">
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
                                                                        <a class="dropdown-item" data-toggle="modal"
                                                                           data-target="#deleteInventoryModal-{{$list->id}}"><span
                                                                                    class="fa fa-trash" href="#"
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
                                                                                        <h4 class="modal-title">Confirm
                                                                                            Inventory</h4>
                                                                                        <button type="button"
                                                                                                class="close"
                                                                                                data-dismiss="modal">
                                                                                            &times;
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <p>Do you want to confirm
                                                                                            Inventory?</p>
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
                                                                                        <h4 class="modal-title">Reject
                                                                                            Inventory</h4>
                                                                                        <button type="button"
                                                                                                class="close"
                                                                                                data-dismiss="modal">
                                                                                            &times;
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <p>Do you want to reject
                                                                                            Inventory?</p>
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
                                                                                    <p>@lang('fleet.confirm_delete')</p>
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
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section("script")
    <script type="text/javascript">
        var openFile = function (event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function () {
                var dataURL = reader.result;
                var output = document.getElementById('show');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        };
        //   function check(){
        //    var showed=document.getElementById('show').src;
        //    var path="http://localhost/BVM/bvm-backend/img/no-user.jpg"
        //    if(showed==path){
        //     alert('test');
        //    }
        //    else{
        //        var a= document.getElementById('show').src;
        //        document.getElementById('hidden').src=a;
        //    }
        // }
    </script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/product/create.js')) }}"></script>

    @if(checkUserPermission($user_per, 'product-inventory-reserve'))
        <script>
            function saveReserveStock() {
                const id = {{$product->id}};
                const value = $('#reserve_stock').val();

                axios.post(`/product/balance/reserve/${id}`, {
                    'value': value
                }).then(res => {
                    if (res.data.success) {
                        location.reload();
                    } else {
                        alert(res.data.message)
                    }
                }).catch(err => {
                    console.log(err);
                })
            }

            function clickedUpdateReserveStock() {
                $('#reserve_stock').attr("readonly", false);
                $('#button_reserve_stock').html('<button class="btn btn-success" type="button" onclick="saveReserveStock()">Save</button>')
            }

            $(function () {
                $('#reserve_stock').keyup(function (event) {
                    if (event.keyCode === 13) {
                        saveReserveStock();
                    }
                });
            });
        </script>
    @endif
    <script>
        $(document).ready(function() {
            $('#submitButton').click(function () {
                $(':required:invalid', '#product_form').each(function () {
                    var id = $('.tab-pane').find(':required:invalid').closest('.tab-pane').attr('id');

                    $('a[href="#' + id + '"]').tab('show');
                });
            });
        });
    </script>
@endsection
