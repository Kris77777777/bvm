@extends("layouts.app")
@section('extra_css')
    <style type="text/css">
        .modal-open {
            margin-left: -250px
        }

        .custom_padding {
            padding: .3rem !important;
        }
    </style>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.vehicles')</li>
@endsection

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.manageVehicles') &nbsp;
                        @if(checkUserPermission($user_per, 'vehicle-create'))
                        <a href="{{ route('vehicles.create')}}" class="btn btn-warning pull-right">@lang('fleet.addNew')</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <div class="row">
                        <div class="col-md-7">
                            {{--                            <form action="{{url('vehicles')}}" method="get" class="form-inline pull-left">--}}
                            {{--                                <div class="form-group">--}}
                            {{--                                    <label for="sel1">Sort By ID:</label>--}}
                            {{--                                    <input type="hidden" name="search" value="{{ request()->get('search') }}" placeholder="Search">--}}
                            {{--                                    <input type="hidden" name="order" value="{{request('order')}}">--}}
                            {{--                                    <select class="form-control" name="sort" onchange="this.form.submit()">--}}
                            {{--                                        <option value="asc" {{ request()->get('sort') == 'asc' ? 'selected' : '' }}>Ascending</option>--}}
                            {{--                                        <option value="desc"  {{ request()->get('sort') == 'desc' ? 'selected' : '' }}>Descending</option>--}}

                            {{--                                    </select>--}}
                            {{--                                    <input type="hidden" name="page" value="{{request('page')}}">--}}
                            {{--                                </div>--}}
                            {{--                            </form>--}}
                        </div>
                        <div class="col-md-5" >
                            <form action="{{url('vehicles')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="Vehicle Model">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="icon-magnifier"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('vehicles')}}" style="color: white" class="btn btn-danger">
                                            <i class="icon-refresh"></i>
                                            <span>Clear</span>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <br>
                    <table class="table table-bordered table-responsive-stack" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                        <tr>
                            <th>No</th>
                            <th>@lang('fleet.vehicleImage')</th>
                            <th  style="cursor:pointer;"
                                 class="{{ getClassSorting('make', request('order'), request('sort')) }}"
                                 onclick="location.href = '{{ getUrlOrderAndSort('make', request('order'), request('sort')) }}';">@lang('fleet.make')</th>
                            <th  style="cursor:pointer;"
                                 class="{{ getClassSorting('model', request('order'), request('sort')) }}"
                                 onclick="location.href = '{{ getUrlOrderAndSort('model', request('order'), request('sort')) }}';">@lang('fleet.model')</th>
                            <th  style="cursor:pointer;"
                                 class="{{ getClassSorting('displayname', request('order'), request('sort')) }}"
                                 onclick="location.href = '{{ getUrlOrderAndSort('displayname', request('order'), request('sort')) }}';">@lang('fleet.type')</th>
                            <th  style="cursor:pointer;"
                                 class="{{ getClassSorting('color', request('order'), request('sort')) }}"
                                 onclick="location.href = '{{ getUrlOrderAndSort('color', request('order'), request('sort')) }}';">@lang('fleet.brands')</th>
                            <th  style="cursor:pointer;"
                                 class="{{ getClassSorting('license_plate', request('order'), request('sort')) }}"
                                 onclick="location.href = '{{ getUrlOrderAndSort('license_plate', request('order'), request('sort')) }}';">@lang('fleet.licensePlate')</th>
                            <th>@lang('fleet.group')</th>
                            <th>Booking Status</th>
                            <th>@lang('fleet.approve')</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody id="tbl_body">

                        @forelse($data as $index => $row)
                            <tr>
                               <td class="td">{{$data->firstItem() + $index}}</td>
                               <td class="td">
                                    @if($row->vehicle_image != null)
                                        <img src="{{url('uploads/'.$row->vehicle_image)}}" height="70px" width="70px">
                                    @else
                                        <img src="{{ asset("img/vehicle.jpeg")}}" height="70px" width="70px">
                                    @endif
                                </td>
                               <td class="td">{{$row->make}}</td>
                               <td class="td">{{$row->model}}</td>
                               <td class="td">{{$row->types ? $row->types->displayname : ""}}</td>
                               <td class="td">{{$row->brand ?? ''}}</td>
                               <td class="td">{{$row->license_plate}}</td>
                               <td class="td">
                                    {{$row->group['name']}}
                                </td>

                               <td class="td">
                                    @if($row->compartments->where('is_booked', 1)->count() && $row->compartments->where('is_booked', 1)->count() === $row->compartments->count())
                                        Booked
                                    @elseif($row->compartments->where('is_booked', 1)->count())
                                        Booking
                                    @else
                                        Free
                                    @endif
                                </td>
                                <td class="td">
                                    @if($row->is_approve)
                                        <button disabled="disabled" class="btn btn-info">Approved</button>
                                    @else
                                        <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$row->id}}">Approve</button>
                                    @endif
                                    @include('vehicles.approve')
                                </td>
                               <td class="td">
                                   @if(checkUserPermission($user_per, 'vehicle-update'))
                                       <a href="{{ url("vehicles/".$row->id."/edit") }}">
                                                <span aria-hidden="true" class="fa fa-edit"
                                                      style="color: #f0ad4e;"></span></a>
                                   @endif
                                   {!! Form::hidden("id",$row->id) !!}
                                    @if(!$row->is_approve)
                                        @if(checkUserPermission($user_per, 'vehicle-delete'))
                                            <i>|</i>
                                            <a data-id="{{$row->id}}" data-toggle="modal"
                                                data-target="#myModal" href=""><span aria-hidden="true" class="fa fa-trash"
                                                                                    style="color: #dd4b39"></span>
                                            </a>
                                        @endif
                                    @endif

{{--                                    <div class="btn-group">--}}

{{--                                        <button type="button" class="btn btn-success dropdown-toggle"--}}
{{--                                                data-toggle="dropdown">--}}
{{--                                            <span class="fa fa-gear"></span>--}}
{{--                                            <span class="sr-only">Toggle Dropdown</span>--}}
{{--                                        </button>--}}
{{--                                        <div class="dropdown-menu custom" role="menu">--}}
{{--                                            @if(checkUserPermission($user_per, 'vehicle-update'))--}}
{{--                                            <a class="dropdown-item" href="{{ url("vehicles/".$row->id."/edit") }}">--}}
{{--                                                <span aria-hidden="true" class="fa fa-edit"--}}
{{--                                                      style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>--}}
{{--                                            @endif--}}
{{--                                            {!! Form::hidden("id",$row->id) !!}--}}
{{--                                                @if(checkUserPermission($user_per, 'vehicle-delete'))--}}
{{--                                            <a class="dropdown-item" data-id="{{$row->id}}" data-toggle="modal"--}}
{{--                                               data-target="#myModal" href=""><span aria-hidden="true" class="fa fa-trash"--}}
{{--                                                                            style="color: #dd4b39"></span> @lang('fleet.delete')--}}
{{--                                            </a>--}}
{{--                                                @endif--}}
{{--                                        </div>--}}
{{--                                   @if(checkUserPermission($user_per, 'vehicle-update'))--}}
{{--                                       <a href="{{ url("vehicles/".$row->id."/edit") }}">--}}
{{--                                                <span aria-hidden="true" class="fa fa-edit"--}}
{{--                                                      style="color: #f0ad4e;"></span></a>--}}
{{--                                   @endif--}}
{{--                                   {!! Form::hidden("id",$row->id) !!}--}}
{{--                                   @if(checkUserPermission($user_per, 'vehicle-delete'))--}}
{{--                                       <i>|</i>--}}
{{--                                       <a data-id="{{$row->id}}" data-toggle="modal"--}}
{{--                                          data-target="#myModal" href=""><span aria-hidden="true" class="fa fa-trash"--}}
{{--                                                                               style="color: #dd4b39"></span>--}}
{{--                                       </a>--}}
{{--                                @endif--}}
{{--                                            <a class="dropdown-item openBtn"  href="" data-id="{{$row->id}}" data-toggle="modal"--}}
{{--                                               data-target="#myModal2" id="openBtn">--}}
{{--                                                <span class="fa fa-eye" aria-hidden="true"--}}
{{--                                                      style="color: #398439"></span> @lang('fleet.view_vehicle')--}}
{{--                                            </a>--}}

                                    {!! Form::open(['url' => 'vehicles/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

                                    {!! Form::hidden("id",$row->id) !!}

                                    {!! Form::close() !!}
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="999" class="text-center">No Record</td>
                            </tr>
                        @endforelse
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
        <div class="modal-dialog" role="document">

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

    <!--model 2 -->

    <div id="myModal2" class="modal fade" role="dialog" tabindex="-1">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.vehicle')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!--model 2 -->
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

        $('.openBtn').click(function () {

            // alert($(this).data("id"));
            var id = $(this).attr("data-id");
            $('#myModal2 .modal-body').load('{{ url("vehicle/event")}}/' + id, function (result) {
                $('#myModal2').modal({show: true});
            });
        });
    </script>

@endsection
