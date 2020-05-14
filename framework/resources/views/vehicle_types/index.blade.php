@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.vehicle_types')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.vehicle_types') &nbsp;
                        @if(checkUserPermission($user_per, 'vehicle-type-create'))
                            <a href="{{ route('vehicle-types.create')}}"
                               class="btn btn-warning pull-right">@lang('fleet.addNew')</a></h3>
                    @endif
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-responsive-stack" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                        <tr>
                            <th>No</th>
                            <th>@lang('fleet.icon_img')</th>
                            <th>@lang('fleet.vehicle_type')</th>
                            <th>@lang('fleet.displayname')</th>
                            <th>@lang('fleet.seats')</th>
                            <th>@lang('fleet.isenable')</th>
                            <th>@lang('fleet.action')</th>

                        </tr>
                        </thead>
                        <tbody id="tbl_body">

                        @foreach($data as $index => $row)
                            <tr>
                                <td>{{$index+1}}</td>
                                <td>
                                    @if($row->icon != null)
                                        <img src="{{url('uploads/'.$row->icon)}}" height="70px" width="70px">
                                    @else
                                        <img src="{{ asset("img/vehicle.jpeg")}}" height="70px" width="70px">
                                    @endif
                                </td>
                                <td>{{$row->vehicletype}}</td>
                                <td>{{$row->displayname}}</td>
                                <td>{{$row->seats}}</td>
                                <td>
                                    @if($row->isenable == 1)
                                        YES
                                    @else
                                        NO
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">

                                        <button type="button" class="btn btn-info dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'vehicle-type-update'))
                                                <a class="dropdown-item"
                                                   href="{{url("vehicle-types/".$row->id."/edit") }}"> <span
                                                            aria-hidden="true" class="fa fa-edit"
                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                            @endif
                                            {!! Form::hidden("id",$row->id) !!}
                                            @if(checkUserPermission($user_per, 'vehicle-type-delete'))
                                                <a class="dropdown-item" data-id="{{$row->id}}" data-toggle="modal"
                                                   data-target="#myModal"> <span aria-hidden="true" class="fa fa-trash"
                                                                                 style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                            @endif

                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'vehicle-types/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

                                    {!! Form::hidden("id",$row->id) !!}

                                    {!! Form::close() !!}
                                </td>


                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                  <br>
                    @include('layouts.paginate')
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
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->
@endsection

@section('script')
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