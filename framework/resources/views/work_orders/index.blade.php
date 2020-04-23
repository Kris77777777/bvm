@extends("layouts.app")
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.maintenance')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.maintenance')
                        &nbsp;
                        <a href="{{ route('work_order.create')}}"
                           class="btn btn-warning pull-right">@lang('fleet.add_maintenance')</a></h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table" id="data_table">
                        <thead class="thead-inverse">
                        <tr>
                            <th>@lang('fleet.vehicle')</th>
                            <th></th>
                            <th>@lang('fleet.created_on')</th>
                            <th>@lang('fleet.required_by')</th>
                            <th>@lang('fleet.personnel')</th>
                            <th> @lang('fleet.description')</th>
                            <th>@lang('fleet.price')</th>
                            <th>@lang('fleet.status')</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data as $row)
                            <tr>
                                <td>
                                    @if($row->vehicle['vehicle_image'] != null)
                                        <img src="{{url('uploads/'.$row->vehicle['vehicle_image'])}}" height="70px"
                                             width="70px">
                                    @else
                                        <img src="{{ asset("img/vehicle.jpeg")}}" height="70px" width="70px">
                                    @endif
                                </td>
                                <td>

                                    {{$row->vehicle['year']}}
                                    {{$row->vehicle['make']}} - {{$row->vehicle['model']}}
                                    <br>
                                    <b> @lang('fleet.vin'): </b>{{$row->vehicle['vin']}}
                                    <br>
                                    <b> @lang('fleet.plate'):</b> {{$row->vehicle['license_plate']}}
                                </td>
                                <td>
                                    {{ date('d-m-Y',strtotime($row->created_at)) }}
                                </td>
                                <td>
                                    {{date('d-m-Y',strtotime($row->required_by))}}
                                </td>
                                <td>
                                    {{$row->vendor['name']}}
                                </td>
                                <td>{{$row->description}}</td>
                                <td> {{Hyvikk::get('currency')}} {{$row->price}}</td>
                                <td>
                                    @if($row->status == "Completed")
                                        <span class="text-success">{{$row->status}}</span>
                                    @elseif($row->status == "Pending")
                                        <span class="text-warning">{{$row->status}}</span>
                                    @else
                                        {{$row->status}}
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
                                            <a class="dropdown-item" href='{{ url("work_order/".$row->id."/edit")}}'>
                                                <span aria-hidden="true" class="fa fa-edit"
                                                      style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                            <a class="dropdown-item" data-id="{{$row->id}}" data-toggle="modal"
                                               data-target="#myModal"><span aria-hidden="true" class="fa fa-trash"
                                                                            style="color: #dd4b39"></span> @lang('fleet.delete')
                                            </a>
                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'work_order/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}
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
