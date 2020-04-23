@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">Tanks</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Tank
                        @if(checkUserPermission($user_per, 'tank'))
                            <a href="{{url("tank/create")}}" class="btn btn-warning pull-right">
                                New Tank
                            </a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table" id="data_table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>No</th>
                            <th>Product by airbag</th>
                            <th>Maximum oil height(L)</th>
                            <th>Maximum storage capacity(L)</th>
                            <th>Non-recoverable amount(air)</th>
                            <th>The amount of oil in the air(L)</th>
                            <th>MT(MT)</th>
                            <th></th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($tanks as $index => $tank)
                            <tr>
                                <td>{{$index+1}}</td>
                                <td>{{$tank->product_by_airbag}}(Do)</td>
                                <td>{{$tank->maximum_oil_height}}mm</td>
                                <td>{{$tank->maximum_storage_capacity}}L</td>
                                <td>{{$tank->non_recoverable_amount}}L</td>
                                <td>{{$tank->the_amount_of_oil_in_the_air}}L</td>
                                <td>{{$tank->mt}}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'tank-update'))
                                                <a class="dropdown-item"
                                                   href="{{ url("/tank/".$tank->id."/edit")}}"><span aria-hidden="true"
                                                                                                     class="fa fa-edit"
                                                                                                     style="color: #f0ad4e;"></span> @lang('fleet.edit')
                                                </a>
                                            @endif
                                            @if(checkUserPermission($user_per, 'tank-delete'))
                                                <a class="dropdown-item" data-id="{{$tank->id}}" data-toggle="modal"
                                                   data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"
                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'tank/'.$tank->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$tank->id]) !!}

                                    {!! Form::hidden("id",$tank->id) !!}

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
