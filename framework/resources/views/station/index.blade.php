@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">Stations</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Station
                        @if(checkUserPermission($user_per, 'station-create'))
                            <a href="{{url("station/create")}}" class="btn btn-warning pull-right">
                                Add Station
                            </a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-responsive-stack" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                        <tr>
                            <th>No</th>
                            <th>Station Code</th>
                            <th>Station Name</th>
                            <th>Maximum Storage Capacity</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody id="tbl_body">
                        @foreach($data as $index => $station)
                            <tr>
                                <td>{{$data->firstItem()+$index}}</td>
                                <td>{{$station->code}}</td>
                                <td>{{$station->name}}</td>
                                <td>{{number_format($station->maximum_storage_capacity,2,'.',',')}}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'station-update'))
                                                <a class="dropdown-item"
                                                   href="{{ url("/station/".$station->id."/edit")}}"><span
                                                            aria-hidden="true"
                                                            class="fa fa-edit"
                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')
                                                </a>
                                            @endif
                                            @if(checkUserPermission($user_per, 'station-delete'))
                                                <a class="dropdown-item" data-id="{{$station->id}}" data-toggle="modal"
                                                   data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"
                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    {!! Form::open(['url' => 'station/'.$station->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$station->id]) !!}

                                    {!! Form::hidden("id",$station->id) !!}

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
