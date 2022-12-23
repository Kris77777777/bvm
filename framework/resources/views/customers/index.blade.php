@extends('layouts.app')
@section("page-tile")
    <i class="nav-icon fa fa-address-card float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
    <div class="page-title">
        <h1>
            @lang('menu.customers')
        </h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.customer')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.customer')
                        @if(checkUserPermission($user_per, 'customer-create'))
                        <a href="{{ route('customers.create')}}" class="btn btn-warning pull-right"><i class="fa fa-plus"></i> 
                        @lang('fleet.add') @lang('fleet.customer')</a>
                        @endif
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-success collapsed-card" >
                                <div class="card-header">
                                    <h3 class="card-title">
                                        Search
                                        <span class="pull-right" style="cursor: pointer;"
                                                        data-widget="collapse" data-toggle="tooltip" title=""
                                                        data-original-title="Collapse">
                                                    <i class="fa fa-chevron-down"></i></span>
                                    </h3>
                                </div>
                                <div class="card-body table-responsive" 
                                    style="@if(request('name') || request('phone') || request('wholesaler') || request('province') || request('approved_by')) 
                                        display: block; @else display: none @endif">
                                    <form action="/customers" method="get">
                                        <div class="row form-group">
                                            <div class="col-md-4">
                                                <label for="name">Name</label>
                                                <input type="text" 
                                                        id="name" 
                                                        name="name" 
                                                        placeholder="Search by name"
                                                        value="{{ request()->name }}" 
                                                        class="form-control"/>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="phone">Phone Number</label>
                                                <input type="text" 
                                                        id="phone" 
                                                        name="phone" 
                                                        placeholder="Search by phone number"
                                                        value="{{ request()->phone }}" 
                                                        class="form-control"/>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="wholesaler">Wholesaler Name</label>
                                                <input type="text" 
                                                        id="wholesaler" 
                                                        name="wholesaler" 
                                                        placeholder="Search by wholesaler name"
                                                        value="{{ request()->wholesaler }}" 
                                                        class="form-control"/>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="province">Province</label>
                                                <select class="form-control select2-data"
                                                    id="province"
                                                    name="province">
                                                    <option value="">All</option>
                                                    @foreach($provinces as $province)
                                                    <option value="{{$province->id}}" @if(request()->province == $province->id) selected @endif>
                                                        {{ $province->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="approved_by">Approved By</label>
                                                <select class="form-control select2-data"
                                                    id="approved_by"
                                                    name="approved_by">
                                                    <option value="">All</option>
                                                    @foreach($users as $user)
                                                    <option value="{{$user->id}}" @if(request()->approved_by == $user->id) selected @endif>
                                                        {{ $user->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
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
                                    </form>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                     
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" style="padding-bottom: 25px">
                            <thead class="thead-inverse" style="border-top: 1px solid #dee2e6">
                            <tr>
                                <th>@lang('fleet.n_o')</th>
                                <th>@lang('fleet.image')</th>
                                <th style="cursor:pointer;"
                                    class="{{ getClassSorting('name', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('name', request('order'), request('sort')) }}';">@lang('fleet.name_en')</th>
                                <th style="cursor:pointer;"
                                    class="{{ getClassSorting('name_kh', request('order'), request('sort')) }}"
                                    onclick="location.href = '{{ getUrlOrderAndSort('name_kh', request('order'), request('sort')) }}';">@lang('fleet.name_kh')</th>
                                <th>@lang('fleet.customer_no')</th>
                                <th>@lang('fleet.customer_type')</th>
                                <th>@lang('fleet.email')</th>
                                <th>@lang('fleet.phone')</th>
                                <th>@lang('fleet.province')</th>
                                <th>@lang('fleet.wholesaler_name')</th>
                                <th>@lang('fleet.created_by')</th>
                                <th>@lang('fleet.approved_by')</th>
                                <th>@lang('fleet.approve')</th>
                                @if(checkUserPermissionOr($user_per, ['customer-update', 'customer-delete']))
                                <th>@lang('fleet.action')</th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($data as $index => $row)
                                <tr>
                                    <td class="td">{{ $data->firstItem() + $index}}</td>
                                    <td><img src="{{ $row->image ? asset($row->image) : asset('img/no-user.jpg') }}" alt="" height="70px" width="70px"></td>
                                    <td class="td">{{$row->name ?? ""}}</td>
                                    <td class="td">{{$row->name_kh ?? ""}}</td>
                                    <td class="td">{{$row->customer_no ?? ""}}</td>
                                    <td class="td">
                                        @if($row->customer_type == 'individual_customer')
                                            <strong>@lang('fleet.individual')</strong>
                                        @else 
                                            <strong>@lang('fleet.entity')</strong>
                                        @endif
                                    </td>
                                    <td class="td">{{$row->email ?? ""}}</td>
                                    <td class="td">{{$row->phone_number ?? ""}}</td>
                                    <td class="td">{{$row->province->name ?? ""}}</td>
                                    <td class="td">{{$row->wholesaler_name ?? ""}}</td>
                                    <td>{{ $row->creator->name ?? 'N\A' }}</td>
                                    <td>{{ $row->approver->name ?? 'N\A' }}</td>
                                    <td class="td">
                                        @if(checkUserPermission($user_per, 'customer-approve'))
                                            @if($row->is_approve)
                                                <button disabled="disabled" class="btn btn-info">@lang('fleet.approved')</button>
                                            @else
                                                <button class="btn btn-warning"  data-toggle="modal" data-target="#approve{{$row->id}}">@lang('fleet.approve')</button>
                                            @endif
                                        @else 
                                            @if($row->is_approve)
                                                <span class="badge badge-info">@lang('fleet.approved')</span>
                                            @else
                                                <span class="badge badge-warning">@lang('fleet.pending')</span>
                                            @endif
                                        @endif
                                        @include('customers.approve')
                                    </td>
                                    @if(checkUserPermissionOr($user_per, ['customer-update', 'customer-delete']))
                                    <td class="td">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                                                <span class="fa fa-gear"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <div class="dropdown-menu custom" role="menu">
                                                @if(checkUserPermission($user_per, 'customer-update'))
                                                <a class="dropdown-item" class="mybtn changepass" data-id="{{$row->id}}"
                                                data-toggle="modal" data-target="#changepass" href="#"
                                                title="@lang('fleet.change_password')"><i class="fa fa-key"
                                                                                            aria-hidden="true"
                                                                                            style="color:#269abc;"></i> @lang('fleet.change_password')
                                                </a>
                                                @endif
                                                @if(checkUserPermission($user_per, 'customer-update'))
                                                <a class="dropdown-item"
                                                href="{{ url("/customers/".$row->id."/edit")}}">
                                                    <span aria-hidden="true" class="fa fa-edit" style="color: #f0ad4e;"></span> @lang('fleet.edit')
                                                </a>
                                                @endif
                                                @if(checkUserPermission($user_per, 'customer-delete'))
                                                    @if(!$row->is_approve)
                                                        <a class="dropdown-item" href="#" data-id="{{$row->id}}" data-toggle="modal"
                                                        data-target="#myModal"><span class="fa fa-trash" aria-hidden="true"
                                                                                        style="color: #dd4b39"></span> @lang('fleet.delete')
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                        {!! Form::open(['url' => 'customers/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

                                        {!! Form::hidden("id",$row->id) !!}

                                        {!! Form::close() !!}
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="999" class="text-center">No Record</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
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
                    <p>@lang('fleet.confirm_delete', ['attribute' => __('fleet.customer')])</p>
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
                    {!! Form::open(['url'=>url('customers/change_password'),'id'=>'changepass_form']) !!}
                    <form id="change" action="{{url('customers/change_password')}}" method="POST">
                        @csrf
                        {!! Form::hidden('customer_id',"",['id'=>'customer_id'])!!}

                        <div class="form-group">
                            {!! Form::label('password',__('fleet.password'),['class'=>"form-label"]) !!}<b style="color: red">*</b>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
{{--                                {!! Form::password('password',['class'=>"form-control",'id'=>'passwd','required']) !!}--}}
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
                            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->
@endsection

@section("script")

    <script type="text/javascript">
        $('.select2-data').select2({
            width: '100%'
        })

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

            $("#customer_id").val(id);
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
                        $('#changepass').modal("hide");
                        document.getElementById("changepass_form").reset();
                    }
                    else{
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
    </script>
@endsection