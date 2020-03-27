@extends('layouts.app')

@section("breadcrumb")
    <li class="breadcrumb-item active">Prepare Delivery</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Prepare Delivery
                        <a href="{{url("prepare_delivery/create")}}" class="btn btn-success">Add New</a>
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>#</th>
                            <th>No</th>
                            <th>ID</th>
                            <th>Truck</th>
                            <th>Direction</th>
                            <th>Delivery Date & Time</th>
                            <th>Return Date & Time</th>
                            <th>Total Orders</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $key => $list)
                                    <tr class="breakrow">
                                        <td class="btn_detail"></td>
                                        <td>{{ $data->firstItem() + $key }}</td>
                                        <td>{{ $list->id }}</td>
                                        <td>{{ $list->vehicle->license_plate }}</td>
                                        <td>{{ $list->direction->name }}</td>
                                        <td>{{ formatDateTime($list->delivery_date) }}</td>
                                        <td>{{ formatDateTime($list->expected_date) }}</td>
                                        <td>{{ $list->bookings->count() }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-info dropdown-toggle"
                                                        data-toggle="dropdown">
                                                    <span class="fa fa-gear"></span>
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu custom" role="menu">
                                                    <a href="{{url('prepare_delivery/'.$list->id.'/edit')}}" class="dropdown-item">
                                                        <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                        @lang('fleet.edit')
                                                    </a>
                                                    <a class="dropdown-item" data-id="" data-toggle="modal" data-target="#deleteModal">
                                                        <span class="fa fa-ban" aria-hidden="true" style="color: #dd4b39"></span>
                                                        @lang('fleet.delete')
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                </tr>
                                    <tr class="datarow">
                                        <td colspan="9">
                                            <div class="row" style="background-color: lightgray">
                                                <div class="col-md-1" style="border:1px solid black;border-bottom: none"><b>No</b></div>
                                                <div class="col-md-2" style="border:1px solid black;border-left: none;border-bottom: none"><b>Direction</b></div>
                                                <div class="col-md-2" style="border:1px solid black;border-left: none;border-bottom: none"><b>Truck</b></div>
                                                <div class="col-md-2" style="border:1px solid black;border-left: none;border-bottom: none"><b>Delivery Date & Time</b></div>
                                                <div class="col-md-2" style="border:1px solid black;border-left: none;border-bottom: none"><b>Expected Return Date & Time</b></div>
                                                <div class="col-md-3" style="border:1px solid black;border-left: none;border-bottom: none"><b>Description</b></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-1" style="border:1px solid black">test</div>
                                                <div class="col-md-2" style="border:1px solid black;border-left: none"> test</div>
                                                <div class="col-md-2" style="border:1px solid black;border-left: none"> test</div>
                                                <div class="col-md-2" style="border:1px solid black;border-left: none">test</div>
                                                <div class="col-md-2" style="border:1px solid black;border-left: none">test</div>
                                                <div class="col-md-3" style="border:1px solid black;border-left: none">test</div>
                                            </div>
                                            <br>
                                            <h5>- Sale Orders</h5>
                                            <div class="row" style="background-color: lightblue">
                                                <div class="col-md-1" style="border:1px solid black;border-bottom: none">No</div>
                                                <div class="col-md-4" style="border:1px solid black;border-left: none;border-bottom: none">Location</div>
                                                <div class="col-md-3" style="border:1px solid black;border-left: none;border-bottom: none">Product</div>
                                                <div class="col-md-4" style="border:1px solid black;border-left: none;border-bottom: none">Truck - Compartment - Amount</div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-1" style="border:1px solid black">test</div>
                                                <div class="col-md-4" style="border:1px solid black;border-left: none">test</div>
                                                <div class="col-md-3" style="border:1px solid black;border-left: none">test</div>
                                                <div class="col-md-4" style="border:1px solid black;border-left: none">test</div>
                                            </div>
                                        </td>
                                    </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="margin-left:auto; margin-right: 10px;">
                    <div class="pagination">
                        {{ $data->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="deleteModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.delete')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p>@lang('fleet.confirm_delete')</p>
                </div>
                <div class="modal-footer">
                    <button id="del_btn" class="btn btn-danger" type="button"
                            data-submit="">@lang('fleet.delete')</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
@endsection

@section("script")
    <script type="text/javascript">
        $("#del_btn").on("click", function () {
            var id = $(this).data("submit");
            $("#form_" + id).submit();
        });
        $('#deleteModal').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;
            $("#del_btn").attr("data-submit", id);
        });
    </script>
    <script>
        $(document).ready(function(){
            $(".datarow").hide();
            $(".btn_detail").html("<i class='fa fa-angle-down'></i>");
            $(".breakrow").click(function(){
                $(this).nextUntil('.breakrow').slideToggle(200);

            });
        });


    </script>
@endsection