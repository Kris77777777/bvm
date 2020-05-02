@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">Fuel</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Fuel
                        @if(checkUserPermission($user_per, 'fuel-create'))
                            <a href="{{url("fuel/create")}}" class="btn btn-warning pull-right">
                                Add Fuel
                            </a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" id="data_table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th></th>
                            <th>Vehicle</th>
                            <th>Location Customer</th>
                            <th>Created Date</th>
                            <th>Prepare By</th>
                            <th>Check By</th>
                            <th>Approved By</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data as $row)
                            <tr>
                                <td>

                                    {{--                                    @if($row->image != null)--}}
                                    <img src="{{URL::to('./uploads')}}/f1f0f86e-a465-4a79-8a53-1ffe6baa2c5b.png"
                                         style='width: 70px;height: 70px;'>
                                    {{--                                    @else--}}
                                    {{--                                        <img src="{{ asset("img/no-user.jpg")}}" height="70px" width="70px">--}}
                                    {{--                                    @endif--}}
                                </td>
                                <td>1</td>
                                <td>str1</td>
                                <td>{{$row->created_at->format('d/m/Y H:i:s')}}</td>
                                <td>Thida</td>
                                <td>Saorin Phan</td>
                                <td>Lacey Hammond</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'fuel-update'))
                                                <a class="dropdown-item"
                                                   href="{{ url("fuel/".$row->id."/edit")}}"><span aria-hidden="true"
                                                                                                   class="fa fa-edit"
                                                                                                   style="color: #f0ad4e;"></span> @lang('fleet.edit')
                                                </a>
                                            @endif
                                            @if(checkUserPermission($user_per, 'fuel-delete'))
                                                <a class="dropdown-item" data-id="" data-toggle="modal"
                                                   data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"
                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    {!! Form::open(['url' => 'fuel/','method'=>'DELETE','class'=>'form-horizontal','id'=>'form_']) !!}

                                    {!! Form::hidden("id") !!}

                                    {!! Form::close() !!}
                                </td>
                            </tr>
                        @endforeach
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

