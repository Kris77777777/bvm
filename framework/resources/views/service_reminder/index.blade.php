@extends("layouts.app")
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.serviceReminders')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.serviceReminders')
                        &nbsp; @if(checkUserPermission($user_per, 'service-create'))
                            <a href="{{ route('service-reminder.create')}}" class="btn btn-warning pull-right"
                               style="margin-bottom: 5px">@lang('fleet.add_service_reminder')</a> &nbsp;
                            <a href="{{ route('service-item.create')}}" class="btn btn-warning pull-right"
                               style="margin-bottom: 5px;margin-right: 5px">@lang('fleet.add_service_item')</a>
                        @endif
                    </h3>
                </div>

                <div class="card-body table-responsive">
                    <div class="row">
                        <div class="col-md-7">
                            {{--                            <form action="{{url('service-reminder')}}" method="get" class="form-inline pull-left">--}}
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
                            <form action="{{url('service-reminder')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="License Plate">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <input type="hidden" name="page" value="{{request('page')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="icon-magnifier"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('service-reminder')}}" style="color: white" class="btn btn-danger">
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
                        <thead class="thead-inverse">
                        <tr id="tbl_head">
                            <th>@lang('fleet.picture')</th>
                            <th>@lang('fleet.vehicle')</th>
                            <th>@lang('fleet.service_item')</th>
                            <th>@lang('fleet.last_performed')</th>
                            <th>@lang('fleet.next_due') (@lang('fleet.date'))</th>
                            <th>@lang('fleet.next_due') (@lang('fleet.meter'))</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody id="tbl_body">
                        @forelse($data as $reminder)
                            <tr>
                               <td class="td">
                                    @if($reminder->vehicle['vehicle_image'] != null)
                                        <img src="{{url('uploads/'.$reminder->vehicle['vehicle_image'])}}" height="70px"
                                             width="70px">
                                    @else
                                        <img src="{{ asset("img/vehicle.jpeg")}}" height="70px" width="70px">
                                    @endif
                                </td>
                               <td class="td">
                                    @lang('fleet.unit') #: {{$reminder->vehicle['id']}}
                                    <br>
                                    {{$reminder->vehicle->year}} {{$reminder->vehicle->make}} {{$reminder->vehicle->model}}
                                    <br>
                                    @lang('fleet.vin'):{{$reminder->vehicle->vin}}
                                    <br>
                                    @lang('fleet.plate'):{{$reminder->vehicle->license_plate}}
                                </td>
                               <td class="td">
                                    {{$reminder->services['description']}}
                                    <br>
                                    @lang('fleet.interval')
                                    : {{$reminder->services->overdue_time}} {{$reminder->services->overdue_unit}}
                                    @if($reminder->services->overdue_meter != null)
                                        @lang('fleet.or') {{$reminder->services->overdue_meter}} {{Hyvikk::get('dis_format')}}
                                    @endif


                                </td>
                               <td class="td">
                                    @lang('fleet.date'): {{$reminder->last_date ? date("d-m-Y", strtotime($reminder->last_date)) : null}}
                                    <br>
                                    @lang('fleet.meter'): {{$reminder->last_meter}}
                                </td>
                               <td class="td">
                                    @php($interval = substr($reminder->services->overdue_unit,0,-3))
                                    @php($int = $reminder->services->overdue_time.$interval)
                                    @php($date = date('Y-m-d', strtotime($int, strtotime(date('Y-m-d')))))
                                    {{ date('d-m-Y', strtotime($int, strtotime(date('Y-m-d')))) }}
                                    <br>
                                    @php   ($to = \Carbon\Carbon::now())

                                    @php ($from = \Carbon\Carbon::createFromFormat('Y-m-d', $date))

                                    @php ($diff_in_days = $to->diffInDays($from))
                                    @lang('fleet.after') {{$diff_in_days}} @lang('fleet.days')
                                </td>
                               <td class="td">
                                    @if($reminder->last_meter == 0)
                                        {{$reminder->vehicle->int_mileage + $reminder->services->overdue_meter}} {{Hyvikk::get('dis_format')}}
                                    @else
                                        {{$reminder->last_meter + $reminder->services->overdue_meter}} {{Hyvikk::get('dis_format')}}
                                    @endif
                                </td>
                               <td class="td">
                                    {!! Form::open(['url' => 'service-reminder/'.$reminder->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$reminder->id]) !!}

                                    {!! Form::hidden("id",$reminder->id) !!}
                                    @if(checkUserPermission($user_per, 'service-delete'))
                                        <button type="button" href="" class="btn btn-danger" data-id="{{$reminder->id}}"
                                                data-toggle="modal" data-target="#myModal"
                                                title="@lang('fleet.delete')">
                                            <span class="fa fa-times" aria-hidden="true"></span>
                                        </button>
                                    @endif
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
