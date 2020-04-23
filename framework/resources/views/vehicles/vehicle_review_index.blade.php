@extends("layouts.app")
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.vehicle_inspection')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.vehicle_inspection')
                        &nbsp;
                        @if(checkUserPermission($user_per, 'vehicle-inspection-create'))
                            <a href="{{ url('vehicle/vehicle-reviews-create')}}"
                               class="btn btn-warning pull-right">@lang('fleet.add_vehicle_inspection')</a></h3>
                    @endif
                </div>

                <div class="card-body table-responsive">
                    <table class="table" id="data_table" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr>
                            <th>No</th>
                            <th>@lang('fleet.vehicle')</th>
                            <th>@lang('fleet.review_by')</th>
                            <th>@lang('fleet.reg_no')</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($reviews as $index => $r)
                            <tr>
                                <td>{{$index+1}}</td>
                                <td>{{$r->vehicle->make}} - {{$r->vehicle->model}}
                                    - {{$r->vehicle->types->displayname}}</td>
                                <td>{{$r->user->name}}</td>
                                <td>{{$r->reg_no}}</td>
                                <td>
                                    <div class="btn-group">

                                        <button type="button" class="btn btn-info dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'vehicle-inspection-update'))
                                                <a class="dropdown-item"
                                                   href="{{ url("vehicle-review/".$r->id."/edit") }}"> <span
                                                            aria-hidden="true" class="fa fa-edit"
                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                            @endif
                                            {!! Form::hidden("id",$r->id) !!}
                                            @if(checkUserPermission($user_per, 'vehicle-inspection-delete'))
                                                <a class="dropdown-item" data-id="{{$r->id}}" data-toggle="modal"
                                                   data-target="#myModal"><span aria-hidden="true" class="fa fa-trash"
                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                            @endif
                                            <a class="dropdown-item"
                                               href="{{url('vehicle/view-vehicle-review/'.$r->id)}}">
                                                <span class="fa fa-eye" aria-hidden="true"
                                                      style="color: #398439"></span> @lang('fleet.view')
                                            </a>
                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'vehicle/delete-vehicle-review/'.$r->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$r->id]) !!}

                                    {!! Form::hidden("id",$r->id) !!}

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