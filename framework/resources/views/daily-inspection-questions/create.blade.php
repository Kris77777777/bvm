@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.daily_inspection_question')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('/daily-inspection-question') }}">Daily Inspection Question</a></li>
    <li class="breadcrumb-item active">Add Daily Inspection Question</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Manage Daily Inspection Question</h3>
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
                    <p>The<b style="color:red;">*</b> field are required</p>
                    {!! Form::open(['url' => url('/daily-inspection-question'), 'method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Name</label><b style="color: red">*</b>
                                <div class="input-group">
                                    {!! Form::text('name',null,['class'=>'form-control', 'required']) !!}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('group_id', 'Select Group', ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                <select id="group_id" name="group_id" class="form-control select2-group" required>
                                    <option></option>
                                    @foreach($groups as $group)
                                        <option value="{{$group->id}}" @if(old('group_id') == $group->id) selected @endif>{{$group->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sort</label><b style="color: red">*</b>
                                <div class="input-group">
                                    {!! Form::number('sort', 1,['class'=>'form-control', 'required']) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-3">
                            {!! Form::submit('Add Daily Inspection Question', ['class' => 'btn btn-success']) !!} &nbsp
                            <a href="{{ url('/daily-inspection-question') }}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function () {
            $(".select2-group").select2({placeholder: 'Select Group'});
        });
    </script>
@endsection

