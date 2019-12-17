@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .mybtn1 {
            padding-top: 4px;
            padding-right: 8px;
            padding-bottom: 4px;
            padding-left: 8px;
        }


    </style>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.drivers')</li>
@endsection
@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-12">
                            <div style="float: left"><h3 class="card-title">@lang('menu.drivers')&nbsp;</h3></div>
                            <div class="pull-right" style="float: right">
                                <a href="{{ route("drivers.create") }}">
                                    <button class="btn btn-success">
                                        <i class="fa fa-plus"></i>
                                        @lang('fleet.addDriver')
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" id="data_table" style="padding-bottom: 15px">
                        <thead class="thead-inverse">
                            <tr>
                                <th>#</th>
                                <th>@lang('fleet.driverImage')</th>
                                <th>@lang('fleet.name')</th>
                                <th>@lang('fleet.email')</th>
                                <th>@lang('fleet.is_active')</th>
                                <th>@lang('fleet.phone')</th>
                                <th>@lang('fleet.assigned_vehicle')</th>
                                <th>@lang('fleet.start_date')</th>
                                <th>@lang('fleet.action')</th>

                            </tr>
                        </thead>
                        <tbody>

                        @foreach($data as $row)
                            <tr>
                                <td>{{$row->id}}</td>
                                <td>
                                    @if($row->getMeta('driver_image') != null)
                                        @if(starts_with($row->getMeta('driver_image'),'http'))
                                            @php($src = $row->getMeta('driver_image'))
                                        @else
                                            @php($src=url('uploads/'.$row->getMeta('driver_image')))
                                        @endif
                                        <img src="{{$src}}" height="70px" width="70px">
                                    @else
                                        <img src="{{ asset("img/no-user.jpg")}}" height="70px" width="70px">
                                    @endif

                                </td>
                                <td>{{$row->name}}</td>
                                <td>{{$row->email}}</td>
                                <td>{{($row->getMeta('is_active')) ? "YES" : "NO"}}</td>
                                <td>{{$row->getMeta('phone')}}</td>
                                <td>@if($row->vehicle_id != null) {{$row->driver_vehicle->vehicle->make}}
                                    -{{$row->driver_vehicle->vehicle->model}}
                                    -{{$row->driver_vehicle->vehicle->license_plate}} @endif</td>
                                <td>{{$row->getMeta('start_date')}}</td>
                                <td>
                                    <div class="btn-group">

                                        <button type="button" class="btn btn-info dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">

                                            <a class="dropdown-item" class="mybtn changepass" data-id="{{$row->id}}"
                                               data-toggle="modal" data-target="#changepass"
                                               title="@lang('fleet.change_password')"><i class="fa fa-key"
                                                                                         aria-hidden="true"
                                                                                         style="color:#269abc;"></i> @lang('fleet.change_password')
                                            </a>
                                            <a class="dropdown-item" href="{{ url("drivers/".$row->id."/edit")}}"> <span
                                                        aria-hidden="true" class="fa fa-edit"
                                                        style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                            <a class="dropdown-item" data-id="{{$row->id}}" data-toggle="modal"
                                               data-target="#myModal"><span aria-hidden="true" class="fa fa-trash"
                                                                            style="color: #dd4b39"></span> @lang('fleet.delete')
                                            </a>

                                            @if($row->getMeta('is_active'))
                                                <a class="dropdown-item" href="{{ url("drivers/disable/".$row->id)}}"
                                                   class="mybtn" data-toggle="tooltip"
                                                   title="@lang('fleet.disable_driver')"><span class="fa fa-times"
                                                                                               aria-hidden="true"
                                                                                               style="color: #5cb85c;"></span> @lang('fleet.disable_driver')
                                                </a>
                                            @else
                                                <a class="dropdown-item" href="{{ url("drivers/enable/".$row->id)}}"
                                                   class="mybtn" data-toggle="tooltip"
                                                   title="@lang('fleet.enable_driver')"><span class="fa fa-check"
                                                                                              aria-hidden="true"
                                                                                              style="color: #5cb85c;"></span> @lang('fleet.enable_driver')
                                                </a>
                                            @endif

                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'drivers/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

                                    {!! Form::hidden("id",$row->id) !!}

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
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')
                    </button>

                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->

    <!-- Modal -->
    <div id="changepass" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.change_password')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    {!! Form::open(['url'=>url('change_password'),'id'=>'changepass_form']) !!}
                    <form id="change" action="{{url('change_password')}}" method="POST">

                        {!! Form::hidden('driver_id',"",['id'=>'driver_id'])!!}
                        <div class="form-group">
                            {!! Form::label('passwd',__('fleet.password'),['class'=>"form-label"]) !!}
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
                                {!! Form::password('passwd',['class'=>"form-control",'id'=>'passwd','required']) !!}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="password" class="btn btn-info"
                                    type="submit">@lang('fleet.change_password')</button>
                        </div>
                    </form>
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')
                    </button>

                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->
@endsection

@section('script')
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{}}"></script>
    <script type="text/javascript">

        $("#del_btn").on("click", function () {
            var id = $(this).data("submit");
            $("#form_" + id).submit();
        });
        $('#myModal').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;
            $("#del_btn").attr("data-submit", id);
        });


        $('#changepass').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;

            $("#driver_id").val(id);
        });

        $("#changepass_form").on("submit", function (e) {
            $.ajax({
                type: "POST",
                url: $(this).attr("action"),
                data: $(this).serialize(),
                success: function (data) {

                    new PNotify({
                        title: 'Success!',
                        text: 'Password Has Been Changed',
                        type: 'info'
                    });
                },

                dataType: "html"
            });
            $('#changepass').modal("hide");
            e.preventDefault();
        });
    </script>
@endsection
