@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .custom .nav-link.active {
            background-color:#3CB371 !important;
            color: inherit;
        }
    </style>
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.daily_inspection')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url('/daily-inspection') }}"> Daily Inspection </a></li>
    <li class="breadcrumb-item active">{{ !checkUserPermission($user_per, 'daily-inspection-update') || $data->checked_by || $data->approved_by ? 'Detail' : 'Edit' }} Daily Inspection</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">{{ !checkUserPermission($user_per, 'daily-inspection-update') || $data->checked_by || $data->approved_by ? 'Detail' : 'Edit' }} Daily Inspection</h3>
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
                    {!! Form::open(['url' => url('/daily-inspection/'.$data->id), 'method'=>'patch']) !!}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    {!! Form::label('vehicle_id',__('fleet.selectVehicle'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                    <select id="vehicle_id" name="vehicle_id" class="form-control select2-vehicle" required @if(!checkUserPermission($user_per, 'daily-inspection-update') || $data->checked_by || $data->approved_by) disabled @endif>
                                        <option value=""></option>
                                        @foreach($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}"
                                                    @if(old('vehicle_id') ?? $data->vehicle_id == $vehicle->id) selected @endif>{{$vehicle->license_plate}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Registration Number</label><b style="color: red">*</b>--}}
{{--                                    <div class="input-group">--}}
{{--                                        {!! Form::text('registration_number',old('registration_number') ?? $data->registration_number,['class'=>'form-control', 'required', !checkUserPermission($user_per, 'daily-inspection-update') || $data->checked_by || $data->approved_by ? 'readonly' : null]) !!}--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Meter Reading Outgoing (km)</label><b style="color: red">*</b>--}}
{{--                                    <div class="input-group">--}}
{{--                                        {!! Form::number('meter_reading_outgoing', old('meter_reading_outgoing') ?? $data->meter_reading_outgoing,['class'=>'form-control', 'required', !checkUserPermission($user_per, 'daily-inspection-update') || $data->checked_by || $data->approved_by ? 'readonly' : null]) !!}--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group">--}}
{{--                                    <label>Meter Reading Incoming (km)</label><b style="color: red">*</b>--}}
{{--                                    <div class="input-group">--}}
{{--                                        {!! Form::number('meter_reading_incoming', old('meter_reading_incoming') ?? $data->meter_reading_incoming,['class'=>'form-control', 'required', !checkUserPermission($user_per, 'daily-inspection-update') || $data->checked_by || $data->approved_by ? 'readonly' : null]) !!}--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Note</label>
                                    <div class="input-group">
                                        {!! Form::textarea('note',$data->note,['class'=>'form-control', 'rows' => 5, 'style' => 'resize: vertical;', !checkUserPermission($user_per, 'daily-inspection-update') || $data->checked_by || $data->approved_by ? 'readonly' : null]) !!}
                                    </div>
                                </div>
                            </div>

                            @foreach($questions as $question)
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <p>{{ $question->name }}</p>
                                        @php($data_answer = $daily_inspection_answers->where('daily_inspection_question_id', $question->id)->first())
                                        <input type="radio" name="question_ids[{{$question->id}}]" class="flat-red" value="1" @if(old("question_ids." . $question->id) === "1" || (old("question_ids." . $question->id) == null && optional($data_answer)->answer === 1)) checked @endif> Yes &nbsp; &nbsp; &nbsp;
                                        <input type="radio" name="question_ids[{{$question->id}}]" class="flat-red" value="0" @if(old("question_ids." . $question->id) === "0" || (old("question_ids." . $question->id) == null && optional($data_answer)->answer === 0)) checked @endif> No &nbsp; &nbsp; &nbsp;
                                        <input type="text" name="question_notes[{{$question->id}}]" value="{{old("question_notes." . $question->id) ?? optional($data_answer)->note}}" style="width: 300px; margin-top:5px;" @if(!checkUserPermission($user_per, 'daily-inspection-update') || $data->checked_by || $data->approved_by) readonly @endif>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    <div class="row">
                        <div class="col-md-12">
                            @if(checkUserPermission($user_per, 'daily-inspection-update') && !$data->checked_by && !$data->approved_by)
                            {!! Form::submit('Update', ['class' => 'btn btn-success']) !!}
                            @endif
                            @if(!$data->checked_by)
                                <button class="btn btn-primary" type="button" data-target="#checkedModal" data-toggle="modal">Checked</button>
                            @elseif(!$data->approved_by)
                                <button class="btn btn-success" type="button" data-target="#approveModal" data-toggle="modal">Approve</button>
                            @endif
                            <a href="{{url("/daily-inspection")}}">&nbsp
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </div>
                    {!! Form::close() !!}
                    @if(!$data->checked_by)
                        <div id="checkedModal" class="modal fade" role="dialog">
                            <div class="modal-dialog">
                                <!-- Modal content-->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Checked</h4>
                                        <button type="button" class="close" data-dismiss="modal">
                                            &times;
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Are you sure you have checked this vehicle inspection?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{ url('daily-inspection/checked/' . $data->id) }}"
                                              method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
                                            <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">@lang('fleet.close')</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(!$data->approved_by)
                        <div id="approveModal" class="modal fade" role="dialog">
                            <div class="modal-dialog">
                                <!-- Modal content-->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Approve</h4>
                                        <button type="button" class="close" data-dismiss="modal">
                                            &times;
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Are you sure you want to approve this vehicle inspection?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{ url('daily-inspection/approve/' . $data->id) }}"
                                              method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-primary save-cancel">@lang('fleet.confirm')</button>
                                            <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">@lang('fleet.close')</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function () {
            $(".select2-vehicle").select2({placeholder: 'Select Vehicle'});

            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });

            @if(!checkUserPermission($user_per, 'daily-inspection-update') || $data->checked_by || $data->approved_by)
                $(':radio:not(:checked)').attr('disabled', true);
            @endif
        });
    </script>
@endsection





