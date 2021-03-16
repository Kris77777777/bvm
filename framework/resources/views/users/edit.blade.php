@extends('layouts.app')
@section('extra_css')
    <style type="text/css">

        /* The switch - the box around the slider */
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        /* Hide default HTML checkbox */
        .switch input {
            display: none;
        }

        /* The slider */
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
        }

        input:checked + .slider {
            background-color: #2196F3;
        }

        input:focus + .slider {
            box-shadow: 0 0 1px #2196F3;
        }

        input:checked + .slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }
        #permission_list {
            padding-left: 10px;
        }

        .list-unstyled {
            padding-left: 0;
            list-style: none;
        }

        .list-permission-actions {
            padding-left: 30px;
        }

        input[type="checkbox"] + label, input[type="radio"] + label {
            font-weight: 300 !important;
            color: #aaaaaa;
            font-size: 12px;
            letter-spacing: 0.25px;
            line-height: 20px;
            margin-top: 7px;
        }
    </style>
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-user float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.users')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("users.index")}}"> @lang('fleet.users') </a></li>
    <li class="breadcrumb-item active">@lang('fleet.editUser')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.editUser')</h3>

                </div>

                <div class="card-body">
                    @if (count($errors) > 0)
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @php($names = explode(" ", $data->name))
                    {!! Form::open(['route' => ['users.update',$data->id],'files'=>true,'method'=>'PATCH']) !!}
                    {!! Form::hidden('id',$data->id) !!}
                        <p>The<b style="color:red;">*</b> field are required</p>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('first_name', __('fleet.firstname'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                {!! Form::text('first_name', $names[0] ?? null,['class' => 'form-control','required']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('roles', 'Roles', ['class' => 'form-label']) !!}

                                <select id="roles" name="roles[]" class="form-control" multiple>
                                    <option value="">Select Roles</option>
                                    @foreach($roles as $role)
                                        <option value="{{$role->id}}" @if(in_array($role->id, $data->roles->pluck('id')->toArray())) selected @endif>{{$role->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Select Manager</label>
                                <select id="manager_id" name="manager_id" class="form-control">
                                    <option value="">Select Manager</option>
                                    @foreach($users as $user)
                                        <option value="{{$user->id}}" @if($data->manager_id == $user->id) selected @endif>{{$user->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('last_name', __('fleet.lastname'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                {!! Form::text('last_name', $names[1] ?? null,['class' => 'form-control','required']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('email', __('fleet.email'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-envelope"></i></span></div>
{{--                                    {!! Form::email('email', $data->email,['class' => 'form-control','required']) !!}--}}
                                <input type="email" value="{{$data->email}}" name="email" class="form-control" pattern="[a-zA-Z0-9.-_]{1,}@[a-zA-Z.-]{2,}[.]{1}[a-zA-Z]{2,}" required>
                                </div>

                            </div>

                            <div class="form-group">
                                <label>Profile Image</label>

                                <br>
                                <input class="form-control" type="file" name="profile_image" accept=".png, .jpg, .jpeg" onchange="openFileProfileImage(event)"><br>
                                @if($data->getMeta('profile_image') != null)
{{--                                    <a href="{{ asset('uploads/'.$data->getMeta('profile_image')) }}" target="_blank"--}}
{{--                                       class="col-xs-3 control-label">View</a>--}}
                                    <img src="{{asset('uploads/'.$data->getMeta('profile_image'))}}"  class="img-thumbnail" style='width: 70px;height: 70px;' id="show_profile_image">
                                @endif
                            </div>

{{--                            <div class="form-group">--}}
{{--                                {!! Form::label('group_id',__('fleet.selectGroup'), ['class' => 'form-label']) !!}--}}

{{--                                <select id="group_id" name="group_id" class="form-control">--}}
{{--                                    <option value="">@lang('fleet.vehicleGroup')</option>--}}
{{--                                    @foreach($groups as $group)--}}
{{--                                        @if($group->id == $data->group_id)--}}
{{--                                            <option value="{{$group->id}}" selected>{{$group->name}}</option>--}}
{{--                                        @else--}}
{{--                                            <option value="{{$group->id}}">{{$group->name}}</option>--}}
{{--                                        @endif--}}
{{--                                    @endforeach--}}
{{--                                </select>--}}

{{--                            </div>--}}
                        </div>
                    </div>

                    <div class="col-md-12">
                        {!! Form::submit(__('fleet.update'), ['class' => 'btn btn-success']) !!}
                        <a href="{{route("users.index")}}"><button type="button" class="btn btn-secondary">Back</button></a>
                    </div>
                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script type="text/javascript">
        $("#manager_id").select2({placeholder: 'Select manager'});
        $(document).ready(function () {
            // $('#group_id').select2({placeholder: "Vehicle Group"});
            $('#roles').select2({placeholder: "Roles"});
            //Flat green color scheme for iCheck
            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });


        });

        var openFileProfileImage=function (event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function () {
                var dataURL = reader.result;
                var output = document.getElementById('show_profile_image');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        }
    </script>
@endsection