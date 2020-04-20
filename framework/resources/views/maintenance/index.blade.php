@extends('layouts.app')

@section("breadcrumb")
    <li class="breadcrumb-item active">Maintenance</li>
@endsection
@section('extra_css')
    <style>
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #007bff00;
    border-color: black;
    padding: 1px 10px;
    color: black;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        margin-right: 5px;
        color: black;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: gray;
    }
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Manage Maintenance
                        <a href="{{url("work_order/create")}}" class="btn btn-warning">Add Maintenance</a>
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>#</th>
                            <th>No</th>
                            <th>Vehicle</th>
                            <th>Requested By</th>
                            <th>Requested Date</th>
                            <th>Broken Date</th>
                            <th>Approved By</th>
                            <th>Completed Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
{{--                        @foreach($data as $key => $list)--}}
                            <tr class="breakrow">
                                <td class="btn_detail">
                                    <button class='btn btn-sm btn-info'><i class='fa fa-plus'></i></button>
                                </td>
{{--                                <td>{{ $data->firstItem() + $key }}</td>--}}
                                <td>MA001</td>
                                <td>0001</td>
                                <td>Fleet Office Name</td>
                                <td>01-04-2020</td>
                                <td>01-04-2020</td>
                                <td>Operation Management</td>
                                <td>07-04-2020</td>
                                <td style="text-transform: capitalize;
                                @switch ($data)
                                @case('preparation')
                                @break
                                @case('confirmed')
                                        color:#3674B3;
                                @break
                                @case('approved')
                                        color:#3674B3;
                                @break
                                @case('start_delivery')
                                        color:#3674B3;
                                @break
                                @case('canceled')
                                        color:#FA8072;
                                @break
                                @case('completed')
                                        color:#00ad4e;
                                @endswitch
                                        ">pending</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            <a href="{{url('maintenance/'.'/edit')}}"
                                               class="dropdown-item">
                                                    <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                    @lang('fleet.edit')
                                            </a>
                                                <a class="dropdown-item"data-toggle="modal" data-target="#deleteModal">
                                                    <span class="fa fa-ban" aria-hidden="true" style="color: #dd4b39"></span>
                                                    @lang('fleet.delete')
                                                </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr class="datarow" style="display: none;">
                                <td colspan="9">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Vendor</th>
                                            <th>Amount</th>
                                            <th>Note</th>
                                            <th>Reference</th>
                                            <th>Upload</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <td>1</td>
                                            <td>vendor</td>
                                            <td>100$</td>
                                            <td>This is content</td>
                                            <td><select id="reference" name="reference"  multiple="multiple" required class="form-control reference-select2" v-select2 >
                                                  <option style="border-color: black;background-color: white">test</option>
                                                    <option>test1</option>
                                                </select>
                                            </td>
                                            <td>
                                                <div style="height:0px;overflow:hidden;width: 0px">
                                                    <input type="file" id="fileInput" name="fileInput" />
                                                </div>
                                                <button type="button" class="btn" onclick="chooseFile();">   <i class="fa fa-upload" style="font-size: 24px"> </i></button>
                                            </td>
                                            <td>
                                                <select required class="form-control">
                                                    <option>pending</option>
                                                    <option>Partial Approved</option>
                                                    <option>Approved</option>
                                                </select>
                                            </td>
                                            <td>
                                                <a data-toggle="modal" data-target="#deleteModal">
                                                    <i class="fa fa-trash" aria-hidden="true" style="font-size: 24px"></i>
                                                </a>
                                            </td>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                                <div id="deleteModal" class="modal fade" role="dialog">
                                    <div class="modal-dialog">
                                        <!-- Modal content-->
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Delete</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are sure to cancel Delivery?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-danger" type="button" onclick="cancel_delivery">@lang('fleet.cancel')
                                                </button>
                                                <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">@lang('fleet.close')</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section("script")
    <script type="text/javascript">
        $(".reference-select2").select2({
            placeholder: " Select Customer"
        });
        function chooseFile() {
            $("#fileInput").click();
        }
        function confirm_delivery(id) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/prepare_delivery/' + id + '/confirm',
                type: 'POST',
                data: {id: id},
                dataType: 'json',
            }).done(function (data) {
                if (data.success) {
                    alert('Confirm delivery successfully.');
                    location.reload();
                } else {
                    alert(data.message)
                }
            }).fail(function (e) {
                console.log(e);
                alert("Someting weng wrong");
            });
        }

        function cancel_delivery(id)
        {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/prepare_delivery/' + id + '/cancel',
                type: 'POST',
                data: {id: id},
                dataType: 'json',
            }).done(function () {
                alert('Cancel Delivery successfully.');
                location.reload();
            }).fail(function (e) {
                console.log(e);
                alert("Someting weng wrong");
            });
        }

        $(document).ready(function () {
            $(".btn_detail").click(async function () {
                await $(this).parent('.breakrow').nextUntil('.breakrow').slideToggle(200);
                if($(this).hasClass('active')) {
                    $(this).html(`<button class='btn btn-sm btn-info'><i class='fa fa-plus'></i></button>`);
                } else {
                    $(this).html(`<button class='btn btn-sm btn-info'><i class='fa fa-minus'></i></button>`);
                }
                $(this).toggleClass('active');
            });
        });
    </script>
@endsection
