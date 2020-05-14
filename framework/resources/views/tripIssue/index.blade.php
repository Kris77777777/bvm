@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">Trip Issues</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Trip Issue
                        @if(checkUserPermission($user_per, 'trip-issue-create'))
                            <a href="{{url("trip_issue/create")}}" class="btn btn-warning pull-right">
                                Add Trip Issue
                            </a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-responsive-stack" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                        <tr>
                            <th>No</th>
                            <th>Icon</th>
                            <th>Trip Issue Name</th>
                            <th>Noted</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody id="tbl_body">
                        @foreach($data as $index => $trip_issue)
                            <tr>
                                <td>{{$data->firstItem()+$index}}</td>
                                <td>
                                    @if($trip_issue->icon != null)
                                        <img src="{{URL::to('./uploads')}}/{{$trip_issue->icon}}"
                                             style='width: 70px;height: 70px;'>
                                    @else
                                        <img src="{{ asset("img/issue_image.jpg")}}" height="70px" width="70px">
                                    @endif
                                </td>
                                <td>{{$trip_issue->name}}</td>
                                <td>{{$trip_issue->noted}}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, '$trip_issue-issue-update'))
                                                <a class="dropdown-item"
                                                   href="{{ url("/trip_issue/".$trip_issue->id."/edit")}}"><span
                                                            aria-hidden="true"
                                                            class="fa fa-edit"
                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')
                                                </a>
                                            @endif
                                            @if(checkUserPermission($user_per, '$trip_issue-delete'))
                                                <a class="dropdown-item" data-id="{{$trip_issue->id}}"
                                                   data-toggle="modal"
                                                   data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"
                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    {!! Form::open(['url' => 'trip_issue/'.$trip_issue->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$trip_issue->id]) !!}

                                    {!! Form::hidden("id",$trip_issue->id) !!}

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
