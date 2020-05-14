@extends("layouts.app")
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.serviceItems')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.serviceItems')
                        &nbsp;
                        @if(checkUserPermission($user_per, 'service-item-create'))
                            <a href="{{ route('service-item.create')}}"
                               class="btn btn-warning pull-right">@lang('fleet.add_service_item')</a>
                        @endif
                    </h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-responsive-stack" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                        <tr>
                            <th>@lang('fleet.description')</th>
                            <th>@lang('fleet.service_interval')</th>
                            <th>@lang('fleet.create_reminder')</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody id="tbl_body">
                        @foreach($data as $service)
                            <tr>
                                <td>
                                    {{$service->description}}
                                </td>
                                <td>
                                    {{$service->overdue_time}} {{$service->overdue_unit}}
                                    @if($service->overdue_meter != null)
                                        @lang('fleet.or') {{$service->overdue_meter}} {{Hyvikk::get('dis_format')}}
                                    @endif
                                </td>
                                <td>
                                    {{$service->duesoon_time}} {{$service->duesoon_unit}} @lang('fleet.before_due')
                                </td>
                                <td>
                                    <div class="btn-group">

                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'service-item-update'))
                                                <a class="dropdown-item"
                                                   href="{{ url("service-item/".$service->id."/edit")}}"> <span
                                                            aria-hidden="true" class="fa fa-edit"
                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                            @endif
                                            @if(checkUserPermission($user_per, 'service-item-delete'))
                                                <a class="dropdown-item" data-id="{{$service->id}}" data-toggle="modal"
                                                   data-target="#myModal"> <span aria-hidden="true" class="fa fa-trash"
                                                                                 style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'service-item/'.$service->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$service->id]) !!}

                                    {!! Form::hidden("id",$service->id) !!}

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
