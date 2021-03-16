@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-user float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i> 
        <h1>
            @lang('menu.users')
        </h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.users')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.manageUsers')
                        @if(checkUserPermission($user_per, 'user-create'))
                            <a href="{{ route('users.create')}}"
                               class="btn btn-warning pull-right"><i class="fa fa-plus"></i> @lang('fleet.addUser')</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">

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
                                            <label for="">Name</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Email Address</label>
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

                    {{-- <div class="row"> --}}
                        {{-- <div class="col-md-7"> --}}
                            {{--                            <form action="{{url('users')}}" method="get" class="form-inline pull-left">--}}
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
                        {{-- </div> --}}
                        {{-- <div class="col-md-5">
                            <form action="{{url('users')}}" method="GET" class="form-inline pull-right"
                                  id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search"
                                           value="{{ request()->get('search') }}" placeholder="Name">
                                    <input type="hidden" name="order" value="{{request('order')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="fa fa-search"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('users')}}" style="color: white" class="btn btn-danger">
                                            <i class="fa fa-refresh"></i>
                                            <span>Clear</span>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div> --}}
                    {{-- </div> --}}
                    <br>
                    <table class="table table-bordered table-responsive-stack table-striped" style="padding-bottom: 25px">
                        <thead class="thead-inverse" id="tbl_head">
                        <tr>
                            <th>No</th>
                            <th>@lang('fleet.profile_photo')</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">@lang('fleet.name')</th>
                            <th>@lang('fleet.email')</th>
                            <th style="cursor:pointer;"
                                class="{{ getClassSorting('created_at', request('order'), request('sort')) }}"
                                onclick="location.href = '{{ getUrlOrderAndSort('created_at', request('order'), request('sort')) }}';">@lang('fleet.created')</th>
                            <th>@lang('fleet.action')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($data as $index => $row)
                            <tr>
                                <td class="td">{{ $data->firstItem() + $index}}</td>
                                <td class="td">
                                    @if($row->getMeta('profile_image') != null)
                                        <img src="{{url('uploads/'.$row->getMeta('profile_image'))}}" height="70px"
                                             width="70px">
                                    @else
                                        <img src="{{ asset("img/no-user.jpg")}}" height="70px" width="70px">
                                    @endif
                                </td>
                                <td class="td">{{$row->name}}</td>
                                <td class="td">{{$row->email}}</td>
                                <td class="td">{{formatDateTime($row->created_at)}}</td>
                                <td class="td">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success dropdown-toggle"
                                                data-toggle="dropdown">
                                            <span class="fa fa-gear"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu custom" role="menu">
                                            <a class="dropdown-item" class="mybtn changepass" data-id="{{$row->id}}"
                                               data-toggle="modal" data-target="#changepass" href=""
                                               title="@lang('fleet.change_password')"><i class="fa fa-key"
                                                                                         aria-hidden="true"
                                                                                         style="color:#269abc;"></i> @lang('fleet.change_password')
                                            </a>
                                            @if(checkUserPermission($user_per, 'user-update'))
                                                <a class="dropdown-item"
                                                   href="{{ url("/users/".$row->id."/edit") }}"> <span
                                                            aria-hidden="true" class="fa fa-edit"
                                                            style="color: #f0ad4e;"></span> @lang('fleet.edit')</a>
                                            @endif
                                            @if(checkUserPermission($user_per, 'user-delete'))
                                                <a class="dropdown-item" href="" data-id="{{$row->id}}" data-toggle="modal"
                                                   data-target="#myModal"><span aria-hidden="true" class="fa fa-trash"
                                                                                style="color: #dd4b39"></span> @lang('fleet.delete')
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    {!! Form::open(['url' => 'users/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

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

    <!-- Modal -->
    <div id="changepass" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('fleet.change_password')</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
{{--                    <div class="alert alert-danger print-error-msg" style="display:none">--}}
{{--                        <ul></ul>--}}
{{--                    </div>--}}
                    {!! Form::open(['url'=>url('users/change_password'),'id'=>'changepass_form']) !!}
                    <form id="change" action="{{url('users/change_password')}}" method="POST">
                        {!! Form::hidden('user_id',"",['id'=>'user_id'])!!}
                        <div class="form-group">
                            {!! Form::label('passwd',__('fleet.password'),['class'=>"form-label"]) !!}<b style="color: red">*</b>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
{{--                                {!! Form::password('password',['class'=>"form-control",'id'=>'passwd','']) !!}--}}
                                <input type="password" class="form-control" id="passwd" name="password" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label><b style="color: red">*</b>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="password" class="btn btn-info"
                                    type="submit">@lang('fleet.change_password')</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">
                                @lang('fleet.close')
                            </button>
                        </div>
                    </form>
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

        $('#changepass').on('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.id;

            $("#user_id").val(id);
        });

        $("#changepass_form").on("submit", function (e) {
            e.preventDefault();
            $.ajax({
                type: "POST",
                url: $(this).attr("action"),
                data: $(this).serialize(),
                success: function (data) {
                    var new_data = JSON.parse(data);
                    if($.isEmptyObject(new_data.error)){
                        new PNotify({
                            title: 'Success!',
                            text: 'Password has been changed',
                            type: 'info'
                        });
                        document.getElementById("changepass_form").reset();
                        $('#changepass').modal("hide");

                    }else{
                        $.confirm({
                            title: 'Message!',
                            content:  new_data.error,
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'Close',
                                },
                            }
                        });
                    }
                },
                error: function(){
                    alert('failure');
                },

                dataType: "html"
            });
        });
        function printErrorMsg (msg) {
            $(".print-error-msg").find("ul").html('');
            $(".print-error-msg").css('display','block');
            $.each( msg, function( key, value ) {
                $(".print-error-msg").find("ul").append('<li>'+value+'</li>');
            });
        }
    </script>
@endsection