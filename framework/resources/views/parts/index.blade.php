@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.manageParts')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('menu.manageParts')
                        @if(checkUserPermission($user_per, 'part-create'))
                            <a href="{{ route('parts.create')}}"
                               class="btn btn-warning pull-right">@lang('fleet.addParts')</a>
                        @endif
                    </h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table" id="data_table">
                        <thead class="thead-inverse">
                        <tr>
                            <th></th>
                            <th>@lang('fleet.title')</th>
                            <th>@lang('fleet.parts_category')</th>
                            <th>@lang('fleet.part_model')</th>
                            <th>@lang('fleet.status')</th>
                            <th>@lang('fleet.availability')</th>
                            <th>@lang('fleet.unit_cost')</th>
                            <th>@lang('fleet.qty_on_hand')</th>
                            <th>@lang('fleet.vendor')</th>
                            <th>@lang('fleet.manufacturer')</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($data as $row)
                            <tr>
                                <td>
                                    @if($row->image != null)
                                        <img src="{{url('uploads/'.$row->image)}}" height="50px" width="50px">
                                    @else
                                        <img src="{{asset('img/no-image.png')}}" height="50px" width="50px">
                                    @endif
                                </td>
                                <td> {{$row->title}}
                                </td>
                                <td>{{$row->category->name}}</td>
                                <td>{{$row->model}}</td>
                                <td>{{$row->status}}</td>
                                <td>
                                    @if($row->availability == 1)
                                        @lang('fleet.available')
                                    @else
                                        @lang('fleet.not_available')
                                    @endif

                                </td>
                                <td>{{$row->unit_cost}}</td>
                                <td>{{$row->stock}}</td>
                                <td>{{$row->vendor->name}}
                                    <br>
                                    ({{$row->vendor->type}})
                                    <br>
                                    {{$row->vendor->phone}}
                                </td>
                                <td>{{$row->manufacturer}}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            @if(checkUserPermission($user_per, 'part-update'))
                                                <a class="dropdown-item" href="{{ url("parts/".$row->id."/edit")}}">
                                                    <span aria-hidden="true" class="fa fa-edit"
                                                          style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                            @endif
                                            @if(checkUserPermission($user_per, 'part-delete'))
                                                <a class="dropdown-item" data-id="{{$row->id}}" data-toggle="modal"
                                                   data-target="#myModal"> <span aria-hidden="true" class="fa fa-trash"
                                                                                 style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'parts/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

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