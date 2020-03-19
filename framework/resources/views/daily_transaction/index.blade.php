@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.daily_transaction')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Prepare Delivery
                        <a href="{{url("daily_transaction/prepare_delivery")}}" class="btn btn-success">Prepare</a>
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" id="data_table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th></th>
                            <th>Truck</th>
                            <th>Direction</th>
                            <th>Delivery Date & Time</th>
                            <th>Return Date & Time</th>
                            <th>Total Orders</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                </td>
                                <td>T00</td>
                                <td>NR6</td>
                                <td>27/12/2019 4:40PM</td>
                                <td>29/12/2019 5:15PM</td>
                                <td>3 orders</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            <a href="{{url('daily_transaction/detail')}}" class="dropdown-item">
                                                <span class="fa fa-info-circle" aria-hidden="true" style="color:#275380"></span>
                                                Detail
                                            </a>
                                            <a href="#" class="dropdown-item">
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
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="myModal" class="modal fade" role="dialog">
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
        $('#myModal').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;
            $("#del_btn").attr("data-submit", id);
        });
    </script>
@endsection