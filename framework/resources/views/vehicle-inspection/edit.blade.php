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
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url('/daily-inspection') }}"> Daily Inspection </a></li>
    <li class="breadcrumb-item active">{{ $data->checked_by || $data->approved_by ? 'Detail' : 'Edit' }} Daily Inspection</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">{{ $data->checked_by || $data->approved_by ? 'Detail' : 'Edit' }} Daily Inspection</h3>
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
                    {!! Form::open(['url' => url('/vehicle-inspection/'.$data->id), 'method'=>'patch']) !!}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('vehicle_id',__('fleet.selectVehicle'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                    <select id="vehicle_id" name="vehicle_id" class="form-control select2-vehicle" required @if($data->checked_by || $data->approved_by) disabled @endif>
                                        <option value=""></option>
                                        @foreach($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}"
                                                    @if(old('vehicle_id') ?? $data->vehicle_id == $vehicle->id) selected @endif>{{$vehicle->license_plate}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Registration Number</label><b style="color: red">*</b>
                                    <div class="input-group">
                                        {!! Form::text('registration_number',old('registration_number') ?? $data->registration_number,['class'=>'form-control', 'required', $data->checked_by || $data->approved_by ? 'readonly' : null]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Meter Reading Outgoing (km)</label><b style="color: red">*</b>
                                    <div class="input-group">
                                        {!! Form::number('meter_reading_outgoing', old('meter_reading_outgoing') ?? $data->meter_reading_outgoing,['class'=>'form-control', 'required', $data->checked_by || $data->approved_by ? 'readonly' : null]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Meter Reading Incoming (km)</label><b style="color: red">*</b>
                                    <div class="input-group">
                                        {!! Form::number('meter_reading_incoming', old('meter_reading_incoming') ?? $data->meter_reading_incoming,['class'=>'form-control', 'required', $data->checked_by || $data->approved_by ? 'readonly' : null]) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Note</label>
                                    <div class="input-group">
                                        {!! Form::textarea('note',$data->note,['class'=>'form-control', 'rows' => 5, 'style' => 'resize: vertical;', $data->checked_by || $data->approved_by ? 'readonly' : null]) !!}
                                    </div>
                                </div>
                            </div>

                            @foreach($groups as $group)
                                <div class="col-md-12">
                                    <b>{{ $group->name }}</b>
                                    <hr>
                                </div>
                                @foreach($group->questions as $question)
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <p>{{ $question->name }}</p>
                                            @php($data_question = $vehicle_inspection_questions->where('inspection_question_id', $question->id)->first())
                                            <input type="radio" name="question_ids[{{$question->id}}]" class="flat-red" value="1" @if(old("question_ids." . $question->id) === "1" || (old("question_ids." . $question->id) == null && optional($data_question)->answer === 1)) checked @endif> Yes &nbsp; &nbsp; &nbsp;
                                            <input type="radio" name="question_ids[{{$question->id}}]" class="flat-red" value="0" @if(old("question_ids." . $question->id) === "0" || (old("question_ids." . $question->id) == null && optional($data_question)->answer === 0)) checked @endif> No &nbsp; &nbsp; &nbsp;
                                            <input type="text" name="question_notes[{{$question->id}}]" value="{{old("question_notes." . $question->id) ?? optional($data_question)->note}}" style="width: 300px; margin-top:5px;" @if($data->checked_by || $data->approved_by) readonly @endif>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>

                    <div class="row">
                        <div class="col-md-12">
                            @if(!$data->checked_by && !$data->approved_by)
                                {!! Form::submit('Update', ['class' => 'btn btn-warning']) !!}
                            @endif
                            <a href="{{url("/vehicle-inspection")}}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </div>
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

            $(':radio:not(:checked)').attr('disabled', true);
        });
    </script>
@endsection





