@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-history float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.fuel')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">Fuel</li>
@endsection
@section('extra_css')
<link rel="stylesheet" href="{{asset('assets/css/css_table.css')}}" type="text/css">
@endsection
@section('content')
   <div class="row">
       <div class="col-md-12">
           <div class="card card-success">
               <div class="card-header">
                   <h3 class="card-title">Fuel
                       @if(checkUserPermission($user_per, 'fuel-create'))
                           <a href="{{url("fuel/create")}}" class="btn btn-warning pull-right">
                            <i class="fa fa-plus"></i> Add Fuel
                           </a>
                       @endif
                   </h3>
               </div>
               <div class="card-body">

                <div class="row card-body">
                    <div class="col-md-12">
                        <div class="card card-success collapsed-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    Search
                                    <span class="pull-right" style="cursor: pointer;"
                                                    data-widget="collapse" data-toggle="tooltip" title=""
                                                    data-original-title="Collapse">
                                                <i class="fa fa-chevron-down"></i></span>
                                </h3>
                            </div>
                            <div class="card-body table-responsive" style="display: none">
                                <div class="row form-group">
                                    <div class="col-md-4">
                                        <label for="">Vehicle</label>
                                        <input type="text" name="name" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="">Check By</label>
                                        <input type="text" name="name" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="">Approved By</label>
                                        <input type="text" name="name" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-2" style="margin-left: 1320px;">
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-append">
                                                <button class="btn btn-success" type="submit" title="Search" style="border-radius: 3px">
                                                    <i class="fa fa-search"></i>
                                                    <span>Search</span>
                                                </button>&nbsp;
                                                <a href="{{url('customers')}}" style="color: white; border-radius: 3px" class="btn btn-danger">
                                                    <i class="fa fa-refresh"></i>
                                                    <span>Clear</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                   {{-- <div class="row">
                       <div class="col-md-6"></div>
                       <div class="col-md-6" >
                           <form action="{{route('fuel.index')}}" method="GET" class="form-inline pull-right" id="search_form">
                               <div class="input-group">
                                   <input class="form-control" type="text" name="search"
                                          value="{{ request()->get('search') }}" placeholder="Search">
                                   <div class="input-group-append">
                                       <button class="btn btn-success" type="submit" title="Search">
                                           <i class="fa fa-search"></i>
                                           <span>Search</span>
                                       </button>
                                           <a href="{{route('fuel.index')}}" style="color: white" class="btn btn-danger">
                                               <i class="fa fa-refresh"></i>
                                               <span>Clear</span>
                                           </a>
                                   </div>
                               </div>
                           </form>
                       </div>
                   </div> --}}
                   <br>
                   <table class="table table-bordered table-striped table-responsive-stack" id="tableOne">
                       <thead>
                       <tr>
                           <th>Vehicle Image</th>
                           <th style="cursor:pointer;"
                               class="{{ getClassSorting('licence_plate', request('order'), request('sort')) }}"
                               onclick="location.href = '{{ getUrlOrderAndSort('licence_plate', request('order'), request('sort')) }}';">Vehicle</th>
                           <th>Created Date</th>
                           <th>Prepare By</th>
                           <th>Check By</th>
                           <th>Approved By</th>
                           <th>Status</th>
                           <th>Action</th>
                       </tr>
                       </thead>
                       <tbody>
                           @foreach($data as $row)
                               <tr>
                                   <td>
                                   @if(isset($row->vehicle->vehicle_image))
                                           <img src="{{url('uploads/'.$row->vehicle->vehicle_image)}}" height="70px" width="70px">
                                   @else
                                       <img src="{{ asset("img/vehicle.jpeg")}}" height="70px" width="70px">
                                   @endif
                                   </td>
                                   <td>{{$row->vehicle->license_plate ?? 'N/A'}}</td>
                                   <td>{{formatDateTime($row->created_at) ?? 'N/A'}}</td>
                                   <td></td>
                                   <td>{{$row->checker->name ?? 'N/A'}}</td>
                                   <td>{{$row->approver->name  ?? 'N/A'}}</td>
                                   <td class="td" style="color:
                                        @if($row->approved_by)
                                                #00ad4e
                                        @elseif($row->checked_by)
                                                #3674B3
                                        @endif
                                    ">
                                        {{ $row->approved_by ? 'Approved' : ($row->checked_by ? 'Checked' : 'Pending') }}
                                   </td>
                                   <td class="td">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success dropdown-toggle"
                                                    data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                                <a class="dropdown-item" href="{{ url("fuel/".$row->id."/edit")}}">
                                               @if(checkUserPermission($user_per, 'fuel-update') && !$row->checked_by && !$row->approved_by)
                                                   <span class="fa fa-edit" style="color:#f0ad4e"></span>
                                                   @lang('fleet.edit')
                                               @else
                                                   <span class="fa fa-info-circle" aria-hidden="true"
                                                         style="color:#275380"></span>
                                                         @lang('fleet.detail')
                                               @endif
                                                </a>
                                           {{-- @if(checkUserPermission($user_per, 'fuel-delete'))
                                               <i>|</i>
                                               <a data-id="" data-toggle="modal"
                                                  data-target="#myModal" href="#"><span class="fa fa-trash"
                                                                               aria-hidden="true"
                                                                               style="color: #dd4b39"></span>
                                               </a>
                                           @endif --}}


{{--                                       <div class="btn-group">--}}
{{--                                           <button type="button" class="btn btn-success dropdown-toggle"--}}
{{--                                                   data-toggle="dropdown">--}}
{{--                                               <span class="fa fa-gear"></span>--}}
{{--                                               <span class="sr-only">Toggle Dropdown</span>--}}
{{--                                           </button>--}}
{{--                                           <div class="dropdown-menu custom" role="menu">--}}
{{--                                                   <a class="dropdown-item"--}}
{{--                                                      href="{{ url("fuel/".$row->id."/edit")}}">--}}
{{--                                                           @if(checkUserPermission($user_per, 'fuel-update') && !$row->checked_by && !$row->approved_by)--}}
{{--                                                               <span class="fa fa-edit" style="color:#f0ad4e"></span>--}}
{{--                                                               @lang('fleet.edit')--}}
{{--                                                           @else--}}
{{--                                                               <span class="fa fa-info-circle" aria-hidden="true"--}}
{{--                                                                     style="color:#275380"></span>--}}
{{--                                                               @lang('fleet.detail')--}}
{{--                                                           @endif--}}
{{--                                                   </a>--}}
{{--                                               @if(checkUserPermission($user_per, 'fuel-delete'))--}}
{{--                                                   <a class="dropdown-item" data-id="" data-toggle="modal"--}}
{{--                                                      data-target="#myModal"><span class="fa fa-trash"--}}
{{--                                                                                   aria-hidden="true"--}}
{{--                                                                                   style="color: #dd4b39"></span> @lang('fleet.delete')--}}
{{--                                                   </a>--}}
{{--                                               @endif--}}
{{--                                           </div>--}}
{{--                                       </div>--}}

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
                                                       <a href="{{url('fuel/'.$row->id)}}"><button class="btn btn-danger">@lang('fleet.delete')</button></a>
                                                       <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                                                   </div>
                                               </div>
                                           </div>
                                       </div>
                                            </div>
                                        </div>
                                   </td>
                               </tr>
                           @endforeach
                       </tbody>
                   </table>
                   {{--                    <table class="table" id="data_table" style="padding-bottom: 25px">--}}
                   {{--                        <thead class="thead-inverse">--}}
                   {{--                        <tr>--}}
                   {{--                            <th></th>--}}
                   {{--                            <th>Vehicle</th>--}}
                   {{--                            <th>Location Customer</th>--}}
                   {{--                            <th>Created Date</th>--}}
                   {{--                            <th>Prepare By</th>--}}
                   {{--                            <th>Check By</th>--}}
                   {{--                            <th>Approved By</th>--}}
                   {{--                            <th>@lang('fleet.action')</th>--}}
                   {{--                        </tr>--}}
                   {{--                        </thead>--}}
                   {{--                        <tbody>--}}
                   {{--                        @foreach($data as $row)--}}
                   {{--                            <tr>--}}
                   {{--                                <td>--}}

                   {{--                                    --}}{{--                                    @if($row->image != null)--}}
                   {{--                                    <img src="{{URL::to('./uploads')}}/f1f0f86e-a465-4a79-8a53-1ffe6baa2c5b.png"--}}
                   {{--                                         style='width: 70px;height: 70px;'>--}}
                   {{--                                    --}}{{--                                    @else--}}
                   {{--                                    --}}{{--                                        <img src="{{ asset("img/no-user.jpg")}}" height="70px" width="70px">--}}
                   {{--                                    --}}{{--                                    @endif--}}
                   {{--                                </td>--}}
                   {{--                                <td>1</td>--}}
                   {{--                                <td>str1</td>--}}
                   {{--                                <td>{{$row->created_at->format('d/m/Y H:i:s')}}</td>--}}
                   {{--                                <td>Thida</td>--}}
                   {{--                                <td>Saorin Phan</td>--}}
                   {{--                                <td>Lacey Hammond</td>--}}
                   {{--                                <td>--}}
                   {{--                                    <div class="btn-group">--}}
                   {{--                                        <button type="button" class="btn btn-info dropdown-toggle"--}}
                   {{--                                                data-toggle="dropdown">--}}
                   {{--                                            <span class="fa fa-gear"></span>--}}
                   {{--                                            <span class="sr-only">Toggle Dropdown</span>--}}
                   {{--                                        </button>--}}
                   {{--                                        <div class="dropdown-menu custom" role="menu">--}}
                   {{--                                            @if(checkUserPermission($user_per, 'fuel-update'))--}}
                   {{--                                                <a class="dropdown-item"--}}
                   {{--                                                   href="{{ url("fuel/".$row->id."/edit")}}"><span aria-hidden="true"--}}
                   {{--                                                                                                   class="fa fa-edit"--}}
                   {{--                                                                                                   style="color: #f0ad4e;"></span> @lang('fleet.edit')--}}
                   {{--                                                </a>--}}
                   {{--                                            @endif--}}
                   {{--                                            @if(checkUserPermission($user_per, 'fuel-delete'))--}}
                   {{--                                                <a class="dropdown-item" data-id="" data-toggle="modal"--}}
                   {{--                                                   data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"--}}
                   {{--                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')--}}
                   {{--                                                </a>--}}
                   {{--                                            @endif--}}
                   {{--                                        </div>--}}
                   {{--                                    </div>--}}

                   {{--                                    {!! Form::open(['url' => 'fuel/','method'=>'DELETE','class'=>'form-horizontal','id'=>'form_']) !!}--}}

                   {{--                                    {!! Form::hidden("id") !!}--}}

                   {{--                                    {!! Form::close() !!}--}}
                   {{--                                </td>--}}
                   {{--                            </tr>--}}
                   {{--                        @endforeach--}}
                   {{--                        </tbody>--}}
                   {{--                    </table>--}}
                   <br>
                   @include('layouts.paginate')
               </div>
           </div>
       </div>
   </div>


@endsection
@section("script")
    <script src="{{ asset('assets/js/javascript_table.js') }}"></script>
{{--    <script type="text/javascript">--}}
{{--        $("#del_btn").on("click", function () {--}}
{{--            var id = $(this).data("submit");--}}
{{--            $("#form_" + id).submit();--}}
{{--        });--}}
{{--        $('#myModal').on('show.bs.modal', function (e) {--}}
{{--            var id = e.relatedTarget.dataset.id;--}}
{{--            $("#del_btn").attr("data-submit", id);--}}
{{--        });--}}
{{--    </script>--}}

{{--   <script>--}}
{{--       $(document).ready(function () {--}}
{{--           $('.table-responsive-stack').find("th").each(function (i) {--}}
{{--               $('.table-responsive-stack td:nth-child(' + (i + 1) + ')').prepend('<span class="table-responsive-stack-thead">' + $(this).text() + ':</span> ');--}}
{{--               $('.table-responsive-stack-thead').hide();--}}
{{--           });--}}
{{--           $('.table-responsive-stack').each(function () {--}}
{{--               var thCount = $(this).find("th").length;--}}
{{--               var rowGrow = 100 / thCount + '%';--}}
{{--               //console.log(rowGrow);--}}
{{--               $(this).find("th, td").css('flex-basis', rowGrow);--}}
{{--           });--}}

{{--           function flexTable() {--}}
{{--               if ($(window).width() < 768) {--}}
{{--                   $(".table-responsive-stack").each(function (i) {--}}
{{--                       $(this).find(".table-responsive-stack-thead").show();--}}
{{--                       $(this).find('thead').hide();--}}
{{--                   });--}}
{{--               } else {--}}


{{--                   $(".table-responsive-stack").each(function (i) {--}}
{{--                       $(this).find(".table-responsive-stack-thead").hide();--}}
{{--                       $(this).find('thead').show();--}}
{{--                   });--}}
{{--               }--}}
{{--           }--}}

{{--           flexTable();--}}
{{--           window.onresize = function (event) {--}}
{{--               flexTable();--}}
{{--           };--}}
{{--       });--}}
{{--   </script>--}}
@endsection

