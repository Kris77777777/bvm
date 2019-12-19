@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.customers')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-12">
                            <div style="float: left"><h3 class="card-title">@lang('fleet.manage_customers')</h3></div>
                            <div class="pull-right" style="float: right">
                                <a href="{{route("customers.create")}}">
                                    <button class="btn btn-success">
                                        <i class="fa fa-plus"></i>
                                        @lang('fleet.add_new')
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                    {{--                  <h3 class="card-title">@lang('fleet.manage_customers')--}}
                    {{--                    &nbsp; <a href="{{route("customers.create")}}" class="btn btn-success">@lang('fleet.add_new')</a>--}}
                    {{--                  </h3>--}}

                </div>

                <div class="card-body table-responsive">
                    <table class="table" id="data_table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>

                            <th>@lang('fleet.name')</th>
                            <th>@lang('fleet.email')</th>
                            <th>@lang('fleet.phone')</th>
                            <th>@lang('fleet.address')</th>
                            <th>@lang('fleet.action')</th>

                        </tr>
                        </thead>
                        <tbody>

                        @foreach($data as $row)
                            <tr>
                                <td>{{$row->name}}</td>
                                <td>{{$row->email}}</td>
                                <td>{{$row->getMeta('mobno')}}</td>
                                <td>{{$row->getMeta('address')}}</td>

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
                                            <a class="dropdown-item"
                                               href="{{ url("/customers/".$row->id."/edit")}}"><span aria-hidden="true"
                                                                                                     class="fa fa-edit"
                                                                                                     style="color: #f0ad4e;"></span> @lang('fleet.edit')
                                            </a>
                                            <a class="dropdown-item" data-id="{{$row->id}}" data-toggle="modal"
                                               data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"
                                                                            style="color: #dd4b39"></span> @lang('fleet.delete')
                                            </a>

                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'customers/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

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
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>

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