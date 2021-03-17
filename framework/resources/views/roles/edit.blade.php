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

        .checkbox-inline {
            position: relative;
            display: inline-block;
            padding-left: 20px;
            margin-bottom: 0;
            font-weight: 400;
            vertical-align: middle;
            cursor: pointer;
        }
    </style>
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-key float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.roles')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('/roles') }}"> Roles </a></li>
    <li class="breadcrumb-item active">Edit Role</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Edit Role</h3>

                </div>

                <div class="card-body">
                    <form @submit.prevent="submit" id="editRole" v-cloak>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    {!! Form::label('role', 'Role', ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                    {!! Form::text('role', null,['class' => 'form-control','required', 'v-model' => 'data.name']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea class="form-control" v-model="data.description"  rows="3" placeholder="Enter ..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" v-model="data.enable_status" >
                                    Active
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Select Permission</label>
                            <ul id="permission_list" class="list-unstyled">
                                @foreach($permissions as $key => $items)
                                    <li style="margin-top: 10px">
                                        <input type="checkbox" class="main-module-permission" data-main-module="{{$key}}" id="module{{$key}}" @click="checkModule('{{$key}}')" value="{{$key}}">
                                        <label for="module{{$key}}"><span></span></label>
                                        <span class="text-success" style="text-transform: capitalize">{{str_replace('-', ' ', $key)}}:</span>
                                        {{--                <span class="text-warning" style="text-transform: capitalize">{{ implode(', ', array_column($permission, 'action')) }}</span>--}}
                                        <ul class="list-unstyled list-permission-actions">
                                            @foreach($items as $item)
                                                <li class="checkbox-inline">
                                                    <input type="checkbox" data-module="{{$key}}" @click="checkAction" id="permission{{$item->id}}" v-model="data.permissions" value="{{$item->id}}">
                                                    <label for="permission{{$item->id}}"><span></span></label>
                                                    <span class="text-info" style="text-transform: capitalize">{{str_replace('-', ' ', $item->action->slug)}}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="col-md-12">
                            {!! Form::submit('Update', ['class' => 'btn btn-success', ':readonly' => '!button_submit', '@click' => 'button_submit = false']) !!}
                            <a href="{{ url('roles') }}"><button type="button" class="btn btn-secondary">Back</button></a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script>
        const data = @json($data);
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/roles/edit.js')) }}"></script>
@endsection